"""WARLOG backend tests — BL-04 SKU master, external↔WARLOG data mapping,
commodity mismatch identification / resolution, validation & audit trail.

All tests are module-level (NOT classes) on purpose: pytest-xdist runs with
`--dist loadscope`, which assigns each *class* to an arbitrary worker. This
suite mutates one shared collection set (`data_mappings`, `mapping_resolutions`,
the InaLOGPAL mirror), so it must stay in a single scope = a single worker,
executing in declaration order.

Groups
  10x  SKU master catalogue (+ inventory relations, RBAC)
  11x  unmatched external items
  12x  mapping creation validation & RBAC
  13x  mapping lifecycle SUGGESTED → CONFIRMED / REJECTED
  20x  mapping compatibility validation (/api/sku/validate)
  30x  commodity mismatch identification
  40x  mismatch resolution (ACCEPT / IGNORE / UOM_CONVERSION / REMAP)
  50x  editable mapping (PUT, versioned)
  60x  audit trail
  70x  master-data / inventory integration + read-only-source safety
"""
import os
from pathlib import Path

import pytest
import requests

from _suite_lock import sku_suite_lock


def _env(key, path="/app/backend/.env"):
    try:
        for line in Path(path).read_text().splitlines():
            if line.startswith(f"{key}="):
                return line.split("=", 1)[1].strip().strip('"').strip("'")
    except OSError:
        pass
    return None


BASE_URL = (os.environ.get("REACT_APP_BACKEND_URL")
            or _env("REACT_APP_BACKEND_URL", "/app/frontend/.env") or "").rstrip("/")
API = f"{BASE_URL}/api"

ADMIN = (_env("ADMIN_EMAIL") or "arieftrisula@gmail.com",
         _env("ADMIN_PASSWORD") or "Warlog#Admin2026")
DEMO_PW = "Warlog#2026"

MAPPABLE_EXT = "INA-TRP-STD"                 # unmatched SHELTER item → WARLOG TERPAL
EQUIP_EXT = ["INA-VEL-4X4", "INA-PMP-DWT"]   # unmatched EQUIPMENT items
UOM_KEY = "INA-BLK-STD:UOM_MISMATCH"         # 'lembar' vs 'unit' (SELIMUT)
MISSING_KEY = "INA-HYG-KIT:MISSING_MASTER"   # source pointer → non-existent HYGKIT

STATE = {}


def _login_ok(email, password):
    s = requests.Session()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    assert r.status_code == 200, f"login failed for {email}: {r.status_code} {r.text}"
    return s


@pytest.fixture(scope="module")
def admin_sess():
    return _login_ok(*ADMIN)


@pytest.fixture(scope="module")
def c2_sess():   # sku.map.view, NOT sku.map.manage
    return _login_ok("c2@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c3_sess():   # neither view nor manage
    return _login_ok("c3@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c8_sess():   # analyst: view + manage
    return _login_ok("c8@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c9_sess():   # IT admin: view + manage
    return _login_ok("c9@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module", autouse=True)
def reset_state(admin_sess):
    """Deterministic slate: drop mappings + resolutions, then re-sync the mirror
    (delete+insert resets any warlog_sku annotations).

    Held under `sku_suite_lock()` because `-n 2 --dist loadscope` can otherwise
    schedule this module and `test_bl08.py` (which wipes the SAME collections)
    on two workers at the same time. Test-only guard; product untouched.
    """
    with sku_suite_lock():
        try:
            from pymongo import MongoClient
            cli = MongoClient(_env("MONGO_URL"))
            dbx = cli[_env("DB_NAME")]
            dbx.data_mappings.delete_many({})
            dbx.mapping_resolutions.delete_many({})
            dbx.mismatch_state.delete_many({})
            cli.close()
        except Exception as e:  # pragma: no cover
            pytest.skip(f"cannot reset mapping state: {e}")
        r = admin_sess.post(f"{API}/integrations/inalogpal/sync")
        assert r.status_code == 200, r.text
        yield


def _new_mapping(sess, ext_sku, warlog_sku, note=None, confirm=False):
    return sess.post(f"{API}/sku/mappings",
                     json={"ext_sku": ext_sku, "warlog_sku": warlog_sku,
                           "note": note, "confirm": confirm})


def _mismatch(sess, key, include_resolved=True):
    data = sess.get(f"{API}/sku/mismatches",
                    params={"include_resolved": str(include_resolved).lower()}).json()
    return next((r for r in data["items"] if r["key"] == key), None)


def _resolve(sess, key, **body):
    return sess.post(f"{API}/sku/mismatches/{key}/resolve", json=body)


# =====================================================================
# 10x — SKU master catalogue
# =====================================================================
def test_101_catalog_shape(c8_sess):
    r = c8_sess.get(f"{API}/sku/catalog")
    assert r.status_code == 200, r.text
    items = r.json()["items"]
    skus = {i["sku"] for i in items}
    assert {"TENDA", "SELIMUT", "MSS", "AIR", "FKIT", "TERPAL"} <= skus
    terpal = next(i for i in items if i["sku"] == "TERPAL")
    assert terpal["category"] == "SHELTER"
    inv = terpal["inventory"]
    assert inv["warehouses"] > 0 and inv["region_count"] > 0
    assert inv["total_on_hand"] > 0 and inv["total_standard"] > 0
    assert "mapped_external" in terpal and "mapped_count" in terpal


def test_102_catalog_view_rbac(c3_sess):
    assert c3_sess.get(f"{API}/sku/catalog").status_code == 403


def test_103_catalog_unauth():
    assert requests.get(f"{API}/sku/catalog", timeout=15).status_code == 401


def test_104_catalog_national_consistent(c8_sess, c9_sess):
    a = c8_sess.get(f"{API}/sku/catalog").json()["count"]
    b = c9_sess.get(f"{API}/sku/catalog").json()["count"]
    assert a == b  # master data is national, not geo-scoped


# =====================================================================
# 11x — unmatched external items
# =====================================================================
def test_111_unmatched_lists_candidates(c8_sess):
    data = c8_sess.get(f"{API}/sku/unmatched").json()
    ext = {i["ext_sku"] for i in data["items"]}
    assert MAPPABLE_EXT in ext
    for e in EQUIP_EXT:
        assert e in ext


def test_112_unmatched_c9_can_view(c9_sess):
    assert c9_sess.get(f"{API}/sku/unmatched").status_code == 200


# =====================================================================
# 12x — mapping creation validation & RBAC
# =====================================================================
def test_121_unknown_warlog_sku_400(c8_sess):
    assert _new_mapping(c8_sess, EQUIP_EXT[0], "NOPE").status_code == 400


def test_122_unknown_ext_sku_404(c8_sess):
    assert _new_mapping(c8_sess, "INA-DOES-NOT-EXIST", "TERPAL").status_code == 404


def test_123_missing_fields_422(c8_sess):
    assert c8_sess.post(f"{API}/sku/mappings", json={"ext_sku": MAPPABLE_EXT}).status_code == 422


def test_124_manage_rbac_c2_view_only(c2_sess):
    """C2 has sku.map.view but NOT sku.map.manage → 403 on write."""
    assert _new_mapping(c2_sess, MAPPABLE_EXT, "TERPAL").status_code == 403


def test_125_manage_rbac_c3_none(c3_sess):
    assert _new_mapping(c3_sess, MAPPABLE_EXT, "TERPAL").status_code == 403


def test_126_duplicate_active_409(c8_sess):
    r1 = _new_mapping(c8_sess, EQUIP_EXT[1], "TERPAL", note="pertama")
    assert r1.status_code == 200, r1.text
    r2 = _new_mapping(c8_sess, EQUIP_EXT[1], "SELIMUT", note="kedua")
    assert r2.status_code == 409, r2.text
    # cleanup: reject so it doesn't block later tests
    assert c8_sess.post(f"{API}/sku/mappings/{r1.json()['public_id']}/reject",
                        json={"note": "bersihkan"}).status_code == 200


# =====================================================================
# 13x — mapping lifecycle
# =====================================================================
def test_131_create_confirm_annotates_and_dedupes(c8_sess):
    r = _new_mapping(c8_sess, MAPPABLE_EXT, "TERPAL", note="Terpal setara")
    assert r.status_code == 200, r.text
    m = r.json()
    assert m["status"] == "SUGGESTED"
    assert m["warlog_name"] and m["ext_name"]
    assert m["inventory"]["warehouses"] > 0
    mid = m["public_id"]
    STATE["mid"] = mid

    c = c8_sess.post(f"{API}/sku/mappings/{mid}/confirm", json={"note": "OK"})
    assert c.status_code == 200, c.text
    cm = c.json()
    assert cm["status"] == "CONFIRMED"
    assert cm["mapped_by"] == "c8@warlog.go.id"
    assert cm["mapped_at"]
    assert any(h["status"] == "CONFIRMED" for h in cm["history"])

    cat = c8_sess.get(f"{API}/sku/catalog").json()["items"]
    terpal = next(i for i in cat if i["sku"] == "TERPAL")
    assert MAPPABLE_EXT in terpal["mapped_external"]
    un = {i["ext_sku"] for i in c8_sess.get(f"{API}/sku/unmatched").json()["items"]}
    assert MAPPABLE_EXT not in un


def test_132_reconfirm_final_400(c8_sess):
    assert c8_sess.post(f"{API}/sku/mappings/{STATE['mid']}/confirm", json={}).status_code == 400


def test_133_reject_frees_ext_for_remap(c8_sess):
    ext = EQUIP_EXT[0]
    r = _new_mapping(c8_sess, ext, "TERPAL", note="sementara")
    assert r.status_code == 200, r.text
    mid = r.json()["public_id"]
    rj = c8_sess.post(f"{API}/sku/mappings/{mid}/reject", json={"note": "tak ada padanan"})
    assert rj.status_code == 200, rj.text
    assert rj.json()["status"] == "REJECTED"
    un = {i["ext_sku"] for i in c8_sess.get(f"{API}/sku/unmatched").json()["items"]}
    assert ext in un
    again = _new_mapping(c8_sess, ext, "TERPAL")
    assert again.status_code == 200, again.text
    STATE["rejected_candidate"] = again.json()["public_id"]
    assert c8_sess.post(f"{API}/sku/mappings/{STATE['rejected_candidate']}/reject",
                        json={"note": "bersihkan"}).status_code == 200


def test_134_reject_then_confirm_400(c8_sess):
    rej = c8_sess.get(f"{API}/sku/mappings", params={"status": "REJECTED"}).json()["items"]
    assert rej, "expected at least one rejected mapping"
    assert c8_sess.post(f"{API}/sku/mappings/{rej[0]['public_id']}/confirm",
                        json={}).status_code == 400


def test_135_confirm_unknown_404(c8_sess):
    assert c8_sess.post(f"{API}/sku/mappings/MAP-9999-999/confirm", json={}).status_code == 404


def test_136_direct_confirm_flag(c9_sess):
    r = _new_mapping(c9_sess, EQUIP_EXT[1], "TERPAL", note="langsung", confirm=True)
    assert r.status_code == 200, r.text
    assert r.json()["status"] == "CONFIRMED"
    STATE["direct_confirmed"] = r.json()["public_id"]


def test_137_lifecycle_audited(admin_sess):
    for action in ("sku.mapping.create", "sku.mapping.confirm", "sku.mapping.reject"):
        rows = admin_sess.get(f"{API}/audit", params={"action": action}).json()["items"]
        assert rows, f"{action} not audited"


def test_138_confirmed_visible_with_inventory(c8_sess):
    data = c8_sess.get(f"{API}/sku/mappings", params={"status": "CONFIRMED"}).json()
    assert data["by_status"].get("CONFIRMED", 0) >= 1
    m = next(x for x in data["items"] if x["ext_sku"] == MAPPABLE_EXT)
    assert m["inventory"] and m["inventory"]["warehouses"] > 0
    assert m["warlog_sku"] == "TERPAL"


# =====================================================================
# 20x — mapping compatibility validation
# =====================================================================
def test_201_validate_compatible_pair(c8_sess):
    r = c8_sess.post(f"{API}/sku/validate", json={"ext_sku": MAPPABLE_EXT, "warlog_sku": "TERPAL"})
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["compatible"] is True and d["warnings"] == []
    assert d["inventory"]["warehouses"] > 0
    assert d["active_mapping"] == STATE["mid"]   # surfaces the existing active mapping


def test_202_validate_reports_category_mismatch(c8_sess):
    d = c8_sess.post(f"{API}/sku/validate",
                     json={"ext_sku": EQUIP_EXT[0], "warlog_sku": "TERPAL"}).json()
    assert d["compatible"] is False
    cat = next(w for w in d["warnings"] if w["code"] == "CATEGORY_MISMATCH")
    assert cat["external"] == "EQUIPMENT" and cat["warlog"] == "SHELTER"


def test_203_validate_reports_uom_mismatch(c8_sess):
    d = c8_sess.post(f"{API}/sku/validate",
                     json={"ext_sku": "INA-BLK-STD", "warlog_sku": "SELIMUT"}).json()
    assert "UOM_MISMATCH" in {w["code"] for w in d["warnings"]}


def test_204_validate_unknown_refs(c8_sess):
    assert c8_sess.post(f"{API}/sku/validate",
                        json={"ext_sku": "NOPE", "warlog_sku": "TERPAL"}).status_code == 404
    assert c8_sess.post(f"{API}/sku/validate",
                        json={"ext_sku": MAPPABLE_EXT, "warlog_sku": "NOPE"}).status_code == 400


def test_205_validate_requires_view_perm(c3_sess):
    assert c3_sess.post(f"{API}/sku/validate",
                        json={"ext_sku": MAPPABLE_EXT, "warlog_sku": "TERPAL"}).status_code == 403


# =====================================================================
# 30x — commodity mismatch identification
# =====================================================================
def test_301_missing_master_is_critical(c8_sess):
    m = _mismatch(c8_sess, MISSING_KEY)
    assert m, "MISSING_MASTER not detected"
    assert m["severity"] == "CRITICAL" and m["warlog_sku"] == "HYGKIT"
    assert m["warlog_name"] is None and m["link_via"] == "NATIVE"


def test_302_uom_mismatch_detected(c8_sess):
    m = _mismatch(c8_sess, UOM_KEY)
    assert m and m["severity"] == "WARNING"
    assert m["ext_uom"] == "lembar" and m["warlog_uom"] == "unit"


def test_303_confirmed_mapping_mismatch_detected(c8_sess):
    """The EQUIPMENT→SHELTER mapping confirmed in 13x must raise CATEGORY_MISMATCH."""
    m = _mismatch(c8_sess, f"{EQUIP_EXT[1]}:CATEGORY_MISMATCH")
    assert m, "category mismatch on a confirmed mapping not detected"
    assert m["link_via"] == "MAPPING" and m["mapping_id"] == STATE["direct_confirmed"]


def test_304_summary_and_severity_ordering(c8_sess):
    d = c8_sess.get(f"{API}/sku/mismatches").json()
    assert d["open_count"] >= 3
    assert d["by_severity"].get("CRITICAL", 0) >= 1
    assert d["items"][0]["severity"] == "CRITICAL"
    assert set(d["resolutions"]) == {"ACCEPT", "IGNORE", "REMAP", "UOM_CONVERSION"}
    assert d["by_type"].get("MISSING_MASTER", 0) >= 1


def test_305_mismatch_view_perm(c3_sess, c2_sess):
    assert c3_sess.get(f"{API}/sku/mismatches").status_code == 403
    assert c2_sess.get(f"{API}/sku/mismatches").status_code == 200


def test_306_resolve_requires_manage_perm(c2_sess):
    assert _resolve(c2_sess, UOM_KEY, resolution="ACCEPT", note="coba").status_code == 403


# =====================================================================
# 40x — mismatch resolution
# =====================================================================
def test_401_note_required(c8_sess):
    r = _resolve(c8_sess, UOM_KEY, resolution="ACCEPT")
    assert r.status_code == 400 and "justifikasi" in r.json()["detail"].lower()


def test_402_invalid_resolution_type(c8_sess):
    assert _resolve(c8_sess, UOM_KEY, resolution="WHATEVER", note="x").status_code == 400


def test_403_unknown_key_404(c8_sess):
    assert _resolve(c8_sess, "INA-NOPE:UOM_MISMATCH",
                    resolution="IGNORE", note="x").status_code == 404


def test_404_uom_factor_must_be_positive(c8_sess):
    assert _resolve(c8_sess, UOM_KEY, resolution="UOM_CONVERSION",
                    uom_factor=0, note="x").status_code == 400
    assert _resolve(c8_sess, UOM_KEY, resolution="UOM_CONVERSION",
                    note="tanpa faktor").status_code == 400


def test_405_uom_conversion_only_for_uom_mismatch(c8_sess):
    assert _resolve(c8_sess, MISSING_KEY, resolution="UOM_CONVERSION",
                    uom_factor=2, note="salah jenis").status_code == 400


def test_406_uom_conversion_resolves_and_hides(c8_sess):
    r = _resolve(c8_sess, UOM_KEY, resolution="UOM_CONVERSION",
                 uom_factor=1.0, note="1 lembar = 1 unit selimut")
    assert r.status_code == 200, r.text
    d = r.json()["resolution"]
    assert d["resolution"] == "UOM_CONVERSION" and d["version"] == 1
    assert _mismatch(c8_sess, UOM_KEY, include_resolved=False) is None
    shown = _mismatch(c8_sess, UOM_KEY, include_resolved=True)
    assert shown["resolved"] is True
    assert shown["resolution"]["type"] == "UOM_CONVERSION"
    assert shown["resolution"]["by"] == "c8@warlog.go.id"


def test_407_re_resolution_increments_version(c8_sess):
    r = _resolve(c8_sess, UOM_KEY, resolution="ACCEPT",
                 note="ditinjau ulang — perbedaan satuan diterima")
    assert r.status_code == 200, r.text
    assert r.json()["resolution"]["version"] == 2


def test_408_missing_master_cannot_be_accepted(c8_sess):
    r = _resolve(c8_sess, MISSING_KEY, resolution="ACCEPT", note="biarkan saja")
    assert r.status_code == 400 and "REMAP" in r.json()["detail"]


def test_409_remap_requires_valid_target(c8_sess):
    assert _resolve(c8_sess, MISSING_KEY, resolution="REMAP",
                    note="tanpa target").status_code == 400
    assert _resolve(c8_sess, MISSING_KEY, resolution="REMAP",
                    warlog_sku="GHOST", note="target ngawur").status_code == 400


def test_410_remap_creates_confirmed_mapping_and_clears_critical(c8_sess):
    before = c8_sess.get(f"{API}/sku/mismatches").json()["by_severity"].get("CRITICAL", 0)
    r = _resolve(c8_sess, MISSING_KEY, resolution="REMAP",
                 warlog_sku="FKIT", note="padanan kanonik: family kit")
    assert r.status_code == 200, r.text
    out = r.json()
    assert out["mapping"]["status"] == "CONFIRMED"
    assert out["mapping"]["warlog_sku"] == "FKIT"
    assert out["mapping"]["ext_sku"] == "INA-HYG-KIT"
    after = c8_sess.get(f"{API}/sku/mismatches").json()["by_severity"].get("CRITICAL", 0)
    assert after == before - 1, "MISSING_MASTER should be gone after REMAP"
    assert _mismatch(c8_sess, MISSING_KEY, include_resolved=False) is None


def test_411_remap_on_existing_mapping_updates_target(c8_sess):
    """REMAP of a mismatch that came from a CONFIRMED mapping edits that mapping."""
    key = f"{EQUIP_EXT[1]}:CATEGORY_MISMATCH"
    mm = _mismatch(c8_sess, key, include_resolved=False)
    assert mm, "expected the confirmed EQUIPMENT→SHELTER mismatch to be open"
    r = _resolve(c8_sess, key, resolution="REMAP", warlog_sku="TENDA",
                 note="dipetakan ke SKU shelter yang benar")
    assert r.status_code == 200, r.text
    assert r.json()["mapping"]["public_id"] == STATE["direct_confirmed"]
    assert r.json()["mapping"]["warlog_sku"] == "TENDA"
    assert r.json()["mapping"]["version"] >= 2


def test_412_ignore_resolution(c8_sess):
    opens = [m for m in c8_sess.get(f"{API}/sku/mismatches").json()["items"]
             if m["type"] == "NAME_DIVERGENCE"]
    assert opens, "expected at least one NAME_DIVERGENCE finding"
    r = _resolve(c8_sess, opens[0]["key"], resolution="IGNORE",
                 note="perbedaan nomenklatur diterima")
    assert r.status_code == 200, r.text
    assert r.json()["resolution"]["resolution"] == "IGNORE"


# =====================================================================
# 50x — editable mapping (PUT)
# =====================================================================
def test_501_update_requires_manage(c2_sess):
    assert c2_sess.put(f"{API}/sku/mappings/{STATE['mid']}",
                       json={"warlog_sku": "TENDA"}).status_code == 403


def test_502_update_guards(c8_sess):
    mid = STATE["mid"]
    same = c8_sess.put(f"{API}/sku/mappings/{mid}", json={"warlog_sku": "TERPAL"})
    assert same.status_code == 400 and "sama" in same.json()["detail"].lower()
    assert c8_sess.put(f"{API}/sku/mappings/{mid}", json={"warlog_sku": "GHOST"}).status_code == 400
    assert c8_sess.put(f"{API}/sku/mappings/MAP-9999-999",
                       json={"warlog_sku": "TENDA"}).status_code == 404


def test_503_update_confirmed_versions_and_reannotates(c8_sess):
    """STATE['mid'] is CONFIRMED (from 131) — editing keeps status, bumps version,
    moves the mirror annotation to the new SKU."""
    r = c8_sess.put(f"{API}/sku/mappings/{STATE['mid']}",
                    json={"warlog_sku": "SELIMUT", "note": "koreksi padanan"})
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["status"] == "CONFIRMED" and d["warlog_sku"] == "SELIMUT"
    assert d["version"] == 2 and d["previous_warlog_sku"] == "TERPAL"
    assert any(h.get("from_sku") == "TERPAL" and h.get("to_sku") == "SELIMUT"
               for h in d["history"])
    cat = c8_sess.get(f"{API}/sku/catalog").json()["items"]
    selimut = next(i for i in cat if i["sku"] == "SELIMUT")
    terpal = next(i for i in cat if i["sku"] == "TERPAL")
    assert MAPPABLE_EXT in selimut["mapped_external"]
    assert MAPPABLE_EXT not in terpal["mapped_external"]


def test_504_update_suggested_mapping(c8_sess):
    r = _new_mapping(c8_sess, EQUIP_EXT[0], "TERPAL", note="usulan")
    assert r.status_code == 200, r.text
    mid = r.json()["public_id"]
    up = c8_sess.put(f"{API}/sku/mappings/{mid}", json={"warlog_sku": "TENDA", "note": "revisi usulan"})
    assert up.status_code == 200, up.text
    assert up.json()["status"] == "SUGGESTED" and up.json()["warlog_sku"] == "TENDA"
    assert up.json()["version"] == 2
    STATE["suggested_edit"] = mid


def test_505_rejected_mapping_not_editable(c8_sess):
    mid = STATE["suggested_edit"]
    assert c8_sess.post(f"{API}/sku/mappings/{mid}/reject",
                        json={"note": "tidak dilanjutkan"}).status_code == 200
    bad = c8_sess.put(f"{API}/sku/mappings/{mid}", json={"warlog_sku": "AIR"})
    assert bad.status_code == 400 and "REJECTED" in bad.json()["detail"]


def test_506_warnings_recorded_on_create_and_update(c8_sess):
    r = _new_mapping(c8_sess, EQUIP_EXT[0], "TERPAL", note="peralatan sementara")
    assert r.status_code == 200, r.text
    mid = r.json()["public_id"]
    assert "CATEGORY_MISMATCH" in {w["code"] for w in r.json()["warnings"]}
    up = c8_sess.put(f"{API}/sku/mappings/{mid}", json={"warlog_sku": "AIR", "note": "uji"})
    assert up.status_code == 200, up.text
    assert "CATEGORY_MISMATCH" in {w["code"] for w in up.json()["warnings"]}
    assert c8_sess.post(f"{API}/sku/mappings/{mid}/reject",
                        json={"note": "bersihkan"}).status_code == 200


# =====================================================================
# 60x — audit trail
# =====================================================================
def test_601_update_audited_with_before_after(admin_sess):
    rows = admin_sess.get(f"{API}/audit", params={"action": "sku.mapping.update"}).json()["items"]
    assert rows, "sku.mapping.update not audited"
    r = rows[0]
    assert r["entity"] == "data_mapping"
    assert {"before", "after", "version"} <= set(r["extra"].keys())
    assert r["extra"]["before"] != r["extra"]["after"]


def test_602_resolution_audited(admin_sess):
    rows = admin_sess.get(f"{API}/audit", params={"action": "sku.mismatch.resolve"}).json()["items"]
    assert rows, "sku.mismatch.resolve not audited"
    kinds = {r["extra"]["resolution"] for r in rows}
    assert {"UOM_CONVERSION", "REMAP", "IGNORE"} <= kinds
    assert all(r["extra"].get("note") for r in rows)


def test_603_audit_filter_by_entity_id(admin_sess):
    rows = admin_sess.get(f"{API}/audit", params={"entity_id": MISSING_KEY}).json()["items"]
    assert rows and all(r["entity_id"] == MISSING_KEY for r in rows)


# =====================================================================
# 70x — master data / inventory integration
# =====================================================================
def test_701_catalog_carries_mismatch_counts_and_uom(c8_sess):
    cat = c8_sess.get(f"{API}/sku/catalog").json()["items"]
    assert all("open_mismatches" in c and "uom" in c for c in cat)
    fkit = next(c for c in cat if c["sku"] == "FKIT")
    assert "INA-HYG-KIT" in fkit["mapped_external"]
    assert fkit["inventory"]["warehouses"] > 0


def test_702_mirror_annotated_master_untouched(admin_sess):
    ext = admin_sess.get(f"{API}/integrations/inalogpal/data").json()["items"]
    hyg = next(e for e in ext if e["ext_sku"] == "INA-HYG-KIT")
    assert hyg["warlog_sku"] == "FKIT" and hyg.get("mapping_resolved") is True
    skus = {c["sku"] for c in admin_sess.get(f"{API}/sku/catalog").json()["items"]}
    assert "HYGKIT" not in skus, "external pointer must never create WARLOG master data"


def test_703_uom_factor_persisted_on_mirror(admin_sess):
    ext = admin_sess.get(f"{API}/integrations/inalogpal/data").json()["items"]
    blk = next(e for e in ext if e["ext_sku"] == "INA-BLK-STD")
    assert blk.get("uom_factor") == 1.0
