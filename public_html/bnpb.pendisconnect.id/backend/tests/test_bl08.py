"""WARLOG backend tests — BL-08 Mismatch Management.

The operational workflow layer on top of the signed-off BL-04 commodity
mismatch DETECTION engine: a persistent OPEN → UNDER_REVIEW → RESOLVED
lifecycle, search + filters, a detail projection, mandatory resolution
justification with resolver + timestamp, and an audit trail.

All tests are module-level functions (NOT classes) on purpose: pytest-xdist runs
with `--dist loadscope`, which assigns each *class* to an arbitrary worker. This
suite mutates one shared collection set (`data_mappings`, `mapping_resolutions`,
`mismatch_state`, the InaLOGPAL mirror) and therefore must stay in a single
scope = a single worker, executing in declaration order. The module also takes
`sku_suite_lock()` so it can never run concurrently with the BL-04 suite, which
wipes the very same collections.

Groups
  10x  mismatch list contract, baseline, ordering, RBAC
  11x  search (q)
  12x  severity / status / type / region filters + validation
  20x  mismatch detail projection
  30x  lifecycle OPEN → UNDER_REVIEW (start / release)
  40x  lifecycle → RESOLVED (justification, resolver, timestamp, guards)
  50x  audit trail (D18)
  60x  re-detection safety (reopen when a resolution stops applying)
  70x  BL-04 regression guard + demo-state restoration
"""
import os
from datetime import datetime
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

MISSING_KEY = "INA-HYG-KIT:MISSING_MASTER"   # CRITICAL — pointer → non-existent HYGKIT
UOM_KEY = "INA-BLK-STD:UOM_MISMATCH"         # WARNING — 'lembar' vs 'unit' (SELIMUT)

STATUSES = ("OPEN", "UNDER_REVIEW", "RESOLVED")
SEVERITIES = ("CRITICAL", "WARNING", "INFO")
TYPES = ("MISSING_MASTER", "CATEGORY_MISMATCH", "UOM_MISMATCH", "NAME_DIVERGENCE")

STATE = {}


# ------------------------------------------------------------------ fixtures
def _login_ok(email, password):
    s = requests.Session()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    assert r.status_code == 200, f"login failed for {email}: {r.status_code} {r.text}"
    return s


@pytest.fixture(scope="module")
def admin_sess():
    return _login_ok(*ADMIN)


@pytest.fixture(scope="module")
def c2_sess():   # sku.map.view only — NO sku.map.manage
    return _login_ok("c2@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c3_sess():   # neither view nor manage
    return _login_ok("c3@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c8_sess():   # analyst — view + manage, NO audit.view
    return _login_ok("c8@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c9_sess():   # IT admin — view + manage + audit.view
    return _login_ok("c9@warlog.go.id", DEMO_PW)


def _mongo():
    from pymongo import MongoClient
    cli = MongoClient(_env("MONGO_URL"))
    return cli, cli[_env("DB_NAME")]


def _wipe_and_resync(admin):
    cli, dbx = _mongo()
    dbx.data_mappings.delete_many({})
    dbx.mapping_resolutions.delete_many({})
    dbx.mismatch_state.delete_many({})
    cli.close()
    r = admin.post(f"{API}/integrations/inalogpal/sync")
    assert r.status_code == 200, r.text


@pytest.fixture(scope="module", autouse=True)
def reset_state(admin_sess):
    """Deterministic slate for the whole module, serialised against BL-04."""
    with sku_suite_lock():
        try:
            _wipe_and_resync(admin_sess)
        except Exception as e:                                   # pragma: no cover
            pytest.skip(f"cannot reset mismatch state: {e}")
        yield
        # leave the demo in the documented clean baseline
        try:
            _wipe_and_resync(admin_sess)
        except Exception:                                        # pragma: no cover
            pass


# ------------------------------------------------------------------- helpers
def _list(sess, **params):
    return sess.get(f"{API}/mismatches", params=params or None)


def _listed(sess, **params):
    r = _list(sess, **params)
    assert r.status_code == 200, r.text
    return r.json()


def _detail(sess, key):
    return sess.get(f"{API}/mismatches/{key}")


def _detailed(sess, key):
    r = _detail(sess, key)
    assert r.status_code == 200, r.text
    return r.json()


def _review(sess, key, action="START", note=None):
    return sess.post(f"{API}/mismatches/{key}/review", json={"action": action, "note": note})


def _resolve(sess, key, **body):
    return sess.post(f"{API}/mismatches/{key}/resolve", json=body)


def _row(data, key):
    return next((i for i in data["items"] if i["key"] == key), None)


def _iso(value):
    assert value, "timestamp missing"
    datetime.fromisoformat(str(value).replace("Z", "+00:00"))
    return True


# =====================================================================
# 10x — list contract, baseline, ordering, RBAC
# =====================================================================
def test_100_list_requires_authentication():
    r = requests.get(f"{API}/mismatches", timeout=30)
    assert r.status_code == 401, f"expected 401 for anonymous, got {r.status_code}"


def test_101_list_rbac(c3_sess, c2_sess, c8_sess, c9_sess, admin_sess):
    assert _list(c3_sess).status_code == 403, "C3 has neither sku.map.view nor manage"
    for name, sess in (("c2", c2_sess), ("c8", c8_sess), ("c9", c9_sess), ("admin", admin_sess)):
        assert _list(sess).status_code == 200, f"{name} should hold sku.map.view"


def test_102_list_contract(admin_sess):
    d = _listed(admin_sess)
    for k in ("items", "count", "total", "summary", "filters", "catalogue", "is_demo"):
        assert k in d, f"missing top-level key {k}"
    for k in ("total", "by_severity", "by_status", "by_type", "open_by_severity", "outstanding"):
        assert k in d["summary"], f"missing summary key {k}"
    cat = d["catalogue"]
    for k in ("severities", "statuses", "status_labels", "types", "resolutions",
              "resolution_labels", "regions", "unmapped_count"):
        assert k in cat, f"missing catalogue key {k}"
    assert list(cat["statuses"]) == list(STATUSES), cat["statuses"]
    assert set(cat["types"]) == set(TYPES), cat["types"]
    assert set(cat["resolutions"]) == {"ACCEPT", "REMAP", "UOM_CONVERSION", "IGNORE"}
    assert d["count"] == len(d["items"])


def test_103_baseline_three_detected_all_open(admin_sess):
    d = _listed(admin_sess)
    s = d["summary"]
    assert d["total"] == 3, f"clean demo baseline should detect 3 mismatches, got {d['total']}: {[i['key'] for i in d['items']]}"
    assert s["by_severity"] == {"CRITICAL": 1, "WARNING": 1, "INFO": 1}, s["by_severity"]
    assert s["by_status"]["OPEN"] == 3, s["by_status"]
    assert s["by_status"]["UNDER_REVIEW"] == 0 and s["by_status"]["RESOLVED"] == 0
    assert s["outstanding"] == 3
    keys = {i["key"] for i in d["items"]}
    assert MISSING_KEY in keys and UOM_KEY in keys, keys
    info = [i for i in d["items"] if i["severity"] == "INFO"]
    assert len(info) == 1
    STATE["info_key"] = info[0]["key"]
    for i in d["items"]:
        assert i["status"] == "OPEN" and i["status_label"] == "Terbuka"
        assert i["review"] is None and i["resolution"] is None
        assert _iso(i["detected_at"]) and _iso(i["last_seen_at"])
        assert i["reopened_count"] == 0


def test_104_item_projection_shape(admin_sess):
    d = _listed(admin_sess)
    for i in d["items"]:
        assert i["severity"] in SEVERITIES and i["type"] in TYPES
        for block, keys in (("commodity", ("ext_sku", "ext_name", "warlog_sku", "warlog_name")),
                            ("source", ("system", "sku", "name", "category", "uom")),
                            ("target", ("system", "sku", "name", "category", "uom", "exists")),
                            ("difference", ("field", "source_value", "target_value", "message")),
                            ("location", ("region_codes", "regions", "warehouses",
                                          "warehouse_count", "total_on_hand", "scope_label"))):
            assert isinstance(i[block], dict), block
            for k in keys:
                assert k in i[block], f"{i['key']}: {block}.{k} missing"
        assert i["source"]["system"] == "InaLOGPAL"
        assert i["target"]["system"] == "WARLOG"
        assert i["message"] and i["difference"]["field"]
        assert "_id" not in i
    missing = _row(d, MISSING_KEY)
    assert missing["target"]["exists"] is False, "MISSING_MASTER target must not exist in master"
    assert missing["severity"] == "CRITICAL"
    uom = _row(d, UOM_KEY)
    assert uom["target"]["exists"] is True
    assert uom["difference"]["source_value"] != uom["difference"]["target_value"]


def test_105_ordering_status_then_severity(admin_sess):
    d = _listed(admin_sess)
    order_s = {s: n for n, s in enumerate(STATUSES)}
    order_v = {s: n for n, s in enumerate(SEVERITIES)}
    seq = [(order_s[i["status"]], order_v[i["severity"]]) for i in d["items"]]
    assert seq == sorted(seq), f"queue must be triage-ordered, got {seq}"
    assert d["items"][0]["severity"] == "CRITICAL"


def test_106_view_only_cluster_can_read(c2_sess):
    d = _listed(c2_sess)
    assert d["total"] == 3 and d["count"] == 3


# =====================================================================
# 11x — search
# =====================================================================
def test_110_search_by_ext_sku(admin_sess):
    d = _listed(admin_sess, q="INA-HYG-KIT")
    assert d["count"] == 1 and d["items"][0]["key"] == MISSING_KEY
    assert d["total"] == 3, "total must stay the unfiltered universe"
    assert d["filters"]["q"] == "INA-HYG-KIT"


def test_111_search_is_case_insensitive(admin_sess):
    assert _listed(admin_sess, q="ina-hyg-kit")["count"] == 1
    assert _listed(admin_sess, q="InA-HyG-KiT")["count"] == 1


def test_112_search_by_type_code(admin_sess):
    d = _listed(admin_sess, q="UOM_MISMATCH")
    assert d["count"] >= 1
    assert all("UOM_MISMATCH" in i["type"] or "UOM" in (i["message"] or "").upper()
               for i in d["items"])
    assert UOM_KEY in {i["key"] for i in d["items"]}


def test_113_search_by_commodity_name(admin_sess):
    d = _listed(admin_sess, q="kebersihan")
    assert d["count"] == 1 and d["items"][0]["key"] == MISSING_KEY


def test_114_search_without_match_is_empty(admin_sess):
    d = _listed(admin_sess, q="zzz-tidak-ada-sama-sekali")
    assert d["count"] == 0 and d["items"] == []
    assert d["total"] == 3


@pytest.mark.parametrize("needle", ["(", ")", "[", "]", ".*", "\\", "a{2,", "^", "$", "+", "?", "|"])
def test_115_search_metacharacters_never_500(admin_sess, needle):
    r = _list(admin_sess, q=needle)
    assert r.status_code == 200, f"q={needle!r} → {r.status_code} {r.text[:200]}"
    assert r.json()["count"] <= r.json()["total"]


def test_116_blank_search_is_ignored(admin_sess):
    d = _listed(admin_sess, q="   ")
    assert d["count"] == d["total"] == 3
    assert d["filters"]["q"] is None


# =====================================================================
# 12x — filters + validation
# =====================================================================
def test_120_filter_severity_single(admin_sess):
    d = _listed(admin_sess, severity="CRITICAL")
    assert d["count"] == 1 and d["items"][0]["severity"] == "CRITICAL"
    assert d["filters"]["severity"] == ["CRITICAL"]


def test_121_filter_severity_comma_list(admin_sess):
    d = _listed(admin_sess, severity="CRITICAL,WARNING")
    assert d["count"] == 2
    assert {i["severity"] for i in d["items"]} == {"CRITICAL", "WARNING"}


def test_122_filter_severity_lowercase_and_all(admin_sess):
    assert _listed(admin_sess, severity="critical")["count"] == 1
    d = _listed(admin_sess, severity="ALL")
    assert d["count"] == d["total"] == 3 and d["filters"]["severity"] is None


def test_123_filter_severity_unknown_rejected(admin_sess):
    r = _list(admin_sess, severity="BOGUS")
    assert r.status_code == 400, r.text
    assert "BOGUS" in r.json()["detail"]


def test_124_filter_status(admin_sess):
    assert _listed(admin_sess, status="OPEN")["count"] == 3
    assert _listed(admin_sess, status="RESOLVED")["count"] == 0
    assert _listed(admin_sess, status="OPEN,UNDER_REVIEW")["count"] == 3


def test_125_filter_status_unknown_rejected(admin_sess):
    r = _list(admin_sess, status="CLOSED")
    assert r.status_code == 400 and "CLOSED" in r.json()["detail"]


def test_126_filter_type(admin_sess):
    d = _listed(admin_sess, type="MISSING_MASTER")
    assert d["count"] == 1 and d["items"][0]["type"] == "MISSING_MASTER"
    r = _list(admin_sess, type="NOPE")
    assert r.status_code == 400 and "NOPE" in r.json()["detail"]


def test_127_filter_region(admin_sess):
    d = _listed(admin_sess)
    regions = d["catalogue"]["regions"]
    assert regions, "region facets should be derived from inventory coverage"
    code = regions[0]["code"]
    scoped = _listed(admin_sess, region=code)
    assert scoped["count"] >= 1
    assert all(code in i["region_codes"] for i in scoped["items"])
    # MISSING_MASTER points at a SKU with no inventory → region NONE bucket
    none_bucket = _listed(admin_sess, region="NONE")
    assert MISSING_KEY in {i["key"] for i in none_bucket["items"]}
    assert all(not i["region_codes"] for i in none_bucket["items"])
    r = _list(admin_sess, region="ZZ")
    assert r.status_code == 400 and "ZZ" in r.json()["detail"]


def test_128_filters_can_only_narrow(admin_sess):
    total = _listed(admin_sess)["total"]
    for params in ({"severity": "CRITICAL"}, {"status": "RESOLVED"},
                   {"type": "UOM_MISMATCH"}, {"q": "INA"},
                   {"severity": "CRITICAL", "status": "RESOLVED"}):
        d = _listed(admin_sess, **params)
        assert d["count"] <= total and d["total"] == total, params


def test_129_combined_filters_intersect(admin_sess):
    assert _listed(admin_sess, severity="CRITICAL", status="RESOLVED")["count"] == 0
    d = _listed(admin_sess, severity="CRITICAL", status="OPEN", q="HYG")
    assert d["count"] == 1 and d["items"][0]["key"] == MISSING_KEY


# =====================================================================
# 20x — detail projection
# =====================================================================
def test_200_detail_contract(admin_sess):
    d = _detailed(admin_sess, MISSING_KEY)
    for k in ("key", "type", "severity", "status", "status_label", "commodity", "source",
              "target", "difference", "location", "detected_at", "last_seen_at",
              "history", "history_count", "audit", "audit_visible",
              "resolutions", "resolution_labels"):
        assert k in d, f"detail missing {k}"
    assert d["key"] == MISSING_KEY and d["status"] == "OPEN"
    assert isinstance(d["history"], list) and d["history_count"] == len(d["history"]) >= 1
    first = d["history"][-1]          # oldest entry
    assert first["to"] == "OPEN" and first["reason"] == "DETECTED"
    assert first["by"] == "system" and _iso(first["at"])


def test_201_detail_matches_list_row(admin_sess):
    row = _row(_listed(admin_sess), UOM_KEY)
    d = _detailed(admin_sess, UOM_KEY)
    for k in ("key", "type", "severity", "status", "message", "commodity",
              "source", "target", "difference"):
        assert d[k] == row[k], f"detail/list divergence on {k}"


def test_202_detail_unknown_key_404(admin_sess):
    r = _detail(admin_sess, "TIDAK-ADA:MISSING_MASTER")
    assert r.status_code == 404, r.text


def test_203_detail_rbac(c3_sess, c2_sess):
    assert _detail(c3_sess, MISSING_KEY).status_code == 403
    assert _detail(c2_sess, MISSING_KEY).status_code == 200
    assert requests.get(f"{API}/mismatches/{MISSING_KEY}", timeout=30).status_code == 401


def test_204_audit_visibility_follows_permission(c8_sess, c9_sess):
    assert _detailed(c8_sess, MISSING_KEY)["audit_visible"] is False, "C8 has no audit.view"
    d9 = _detailed(c9_sess, MISSING_KEY)
    assert d9["audit_visible"] is True and isinstance(d9["audit"], list)
    assert _detailed(c8_sess, MISSING_KEY)["audit"] == [], "audit rows must not leak"


# =====================================================================
# 30x — lifecycle OPEN → UNDER_REVIEW
# =====================================================================
def test_300_review_requires_manage_permission(c2_sess, c3_sess):
    assert _review(c2_sess, UOM_KEY).status_code == 403, "sku.map.view alone must not act"
    assert _review(c3_sess, UOM_KEY).status_code == 403
    r = requests.post(f"{API}/mismatches/{UOM_KEY}/review", json={"action": "START"}, timeout=30)
    assert r.status_code == 401


def test_301_start_review_transitions_to_under_review(c8_sess):
    r = _review(c8_sess, UOM_KEY, "START", note="Verifikasi satuan dengan operator gudang")
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["status"] == "UNDER_REVIEW" and d["status_label"] == "Sedang Ditinjau"
    assert d["review"]["by"] == "c8@warlog.go.id"
    assert _iso(d["review"]["at"])
    assert d["review"]["note"] == "Verifikasi satuan dengan operator gudang"
    STATE["review_at"] = d["review"]["at"]


def test_302_review_transition_recorded_in_history(c8_sess):
    d = _detailed(c8_sess, UOM_KEY)
    entry = d["history"][0]           # newest first
    assert entry["from"] == "OPEN" and entry["to"] == "UNDER_REVIEW"
    assert entry["by"] == "c8@warlog.go.id" and entry["reason"] == "REVIEW_START"
    assert entry["note"] == "Verifikasi satuan dengan operator gudang"
    assert _iso(entry["at"])
    assert d["history_count"] >= 2


def test_303_double_start_is_rejected(c9_sess):
    r = _review(c9_sess, UOM_KEY, "START", note="ambil alih")
    assert r.status_code == 400, r.text
    assert "c8@warlog.go.id" in r.json()["detail"], r.json()["detail"]


def test_304_list_reflects_under_review(admin_sess):
    d = _listed(admin_sess)
    s = d["summary"]
    assert s["by_status"] == {"OPEN": 2, "UNDER_REVIEW": 1, "RESOLVED": 0}, s["by_status"]
    assert s["outstanding"] == 3, "UNDER_REVIEW is still outstanding work"
    scoped = _listed(admin_sess, status="UNDER_REVIEW")
    assert scoped["count"] == 1 and scoped["items"][0]["key"] == UOM_KEY
    assert scoped["items"][0]["review"]["by"] == "c8@warlog.go.id"
    assert _listed(admin_sess, status="OPEN")["count"] == 2


def test_305_invalid_review_action_rejected(c8_sess):
    r = _review(c8_sess, UOM_KEY, "BOGUS")
    assert r.status_code == 400 and "START" in r.json()["detail"]


def test_306_release_returns_to_open(c9_sess):
    r = _review(c9_sess, UOM_KEY, "RELEASE", note="Diserahkan kembali ke antrean")
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["status"] == "OPEN" and d["review"] is None
    entry = d["history"][0]
    assert entry["from"] == "UNDER_REVIEW" and entry["to"] == "OPEN"
    assert entry["by"] == "c9@warlog.go.id" and entry["reason"] == "REVIEW_RELEASE"
    assert entry["note"] == "Diserahkan kembali ke antrean"


def test_307_release_when_not_under_review_rejected(c8_sess):
    r = _review(c8_sess, UOM_KEY, "RELEASE")
    assert r.status_code == 400 and "UNDER_REVIEW" in r.json()["detail"]


def test_308_review_unknown_key_404(c8_sess):
    assert _review(c8_sess, "TIDAK-ADA:UOM_MISMATCH").status_code == 404


def test_309_review_note_is_optional(c8_sess):
    r = _review(c8_sess, UOM_KEY, "START")
    assert r.status_code == 200, r.text
    assert r.json()["review"]["note"] is None
    assert _review(c8_sess, UOM_KEY, "RELEASE").status_code == 200


# =====================================================================
# 40x — lifecycle → RESOLVED
# =====================================================================
def test_400_resolve_requires_manage_permission(c2_sess, c3_sess):
    body = {"resolution": "IGNORE", "note": "x"}
    assert c2_sess.post(f"{API}/mismatches/{UOM_KEY}/resolve", json=body).status_code == 403
    assert c3_sess.post(f"{API}/mismatches/{UOM_KEY}/resolve", json=body).status_code == 403
    r = requests.post(f"{API}/mismatches/{UOM_KEY}/resolve", json=body, timeout=30)
    assert r.status_code == 401


def test_401_justification_is_mandatory(c8_sess, admin_sess):
    for note in (None, "", "   "):
        r = _resolve(c8_sess, UOM_KEY, resolution="IGNORE", note=note)
        assert r.status_code == 400, f"note={note!r} → {r.status_code}"
        assert "ustifikasi" in r.json()["detail"] or "atatan" in r.json()["detail"]
    assert _row(_listed(admin_sess), UOM_KEY)["status"] == "OPEN", "rejected resolve must not mutate state"


def test_402_unknown_resolution_rejected(c8_sess):
    r = _resolve(c8_sess, UOM_KEY, resolution="BOGUS", note="tidak valid")
    assert r.status_code == 400, r.text


def test_403_accept_forbidden_for_missing_master(c8_sess):
    r = _resolve(c8_sess, MISSING_KEY, resolution="ACCEPT", note="biarkan saja")
    assert r.status_code == 400, r.text
    assert "MISSING_MASTER" in r.json()["detail"]


def test_404_uom_conversion_only_for_uom_mismatch(c8_sess):
    r = _resolve(c8_sess, MISSING_KEY, resolution="UOM_CONVERSION", note="salah jenis", uom_factor=2)
    assert r.status_code == 400 and "UOM_MISMATCH" in r.json()["detail"]


@pytest.mark.parametrize("factor", [0, -1, "abc", None])
def test_405_uom_factor_is_validated(c8_sess, factor):
    r = _resolve(c8_sess, UOM_KEY, resolution="UOM_CONVERSION",
                 note="faktor tidak sah", uom_factor=factor)
    assert r.status_code in (400, 422), f"factor={factor!r} → {r.status_code} {r.text[:160]}"


def test_406_full_lifecycle_open_review_resolved(c8_sess, c9_sess, admin_sess):
    assert _review(c8_sess, UOM_KEY, "START", note="Tinjau satuan").status_code == 200
    r = _resolve(c9_sess, UOM_KEY, resolution="UOM_CONVERSION",
                 note="1 lembar = 1 unit, faktor konversi ditetapkan 1", uom_factor=1)
    assert r.status_code == 200, r.text
    out = r.json()
    assert out["previous_status"] == "UNDER_REVIEW", out["previous_status"]
    assert out["key"] == UOM_KEY
    res = out["resolution"]
    assert res["resolution"] == "UOM_CONVERSION" and res["version"] == 1
    assert res["resolved_by"] == "c9@warlog.go.id" and _iso(res["resolved_at"])
    assert res["note"].startswith("1 lembar = 1 unit")
    assert out["summary"]["by_status"]["RESOLVED"] == 1
    assert out["summary"]["outstanding"] == 2

    d = _detailed(admin_sess, UOM_KEY)
    assert d["status"] == "RESOLVED" and d["status_label"] == "Selesai"
    assert d["review"] is None, "review claim is cleared on resolution"
    assert d["resolution"]["by"] == "c9@warlog.go.id"
    assert _iso(d["resolution"]["at"])
    assert d["resolution"]["version"] == 1 and d["resolution"]["label"]
    assert d["resolution"]["note"].startswith("1 lembar = 1 unit")
    entry = d["history"][0]
    assert entry["from"] == "UNDER_REVIEW" and entry["to"] == "RESOLVED"
    assert entry["by"] == "c9@warlog.go.id" and entry["reason"] == "RESOLVED_UOM_CONVERSION"


def test_407_resolving_a_resolved_mismatch_is_rejected(c8_sess):
    r = _resolve(c8_sess, UOM_KEY, resolution="IGNORE", note="sekali lagi")
    assert r.status_code == 400 and "selesai" in r.json()["detail"].lower()


def test_408_resolved_is_filterable_and_counted(admin_sess):
    d = _listed(admin_sess, status="RESOLVED")
    assert d["count"] == 1 and d["items"][0]["key"] == UOM_KEY
    s = _listed(admin_sess)["summary"]
    assert s["by_status"] == {"OPEN": 2, "UNDER_REVIEW": 0, "RESOLVED": 1}, s["by_status"]
    assert s["outstanding"] == 2
    assert s["open_by_severity"]["WARNING"] == 0, "resolved WARNING no longer outstanding"
    # RESOLVED rows sort to the bottom of the triage queue
    assert _listed(admin_sess)["items"][-1]["key"] == UOM_KEY


def test_409_open_can_resolve_directly_without_review(c8_sess):
    key = STATE["info_key"]
    r = _resolve(c8_sess, key, resolution="IGNORE",
                 note="Perbedaan nomenklatur diterima, tidak berdampak operasional")
    assert r.status_code == 200, r.text
    out = r.json()
    assert out["previous_status"] == "OPEN"
    assert out["resolution"]["resolved_by"] == "c8@warlog.go.id"
    assert out["summary"]["outstanding"] == 1


def test_410_remap_requires_a_valid_target(c8_sess):
    r = _resolve(c8_sess, MISSING_KEY, resolution="REMAP", note="tanpa tujuan")
    assert r.status_code == 400 and "warlog_sku" in r.json()["detail"]
    r = _resolve(c8_sess, MISSING_KEY, resolution="REMAP",
                 note="tujuan tidak ada", warlog_sku="SKU-TIDAK-ADA")
    assert r.status_code == 400, r.text


def test_411_remap_clears_the_missing_master_finding(c8_sess, admin_sess):
    catalog = admin_sess.get(f"{API}/sku/catalog").json()
    target = next(i["sku"] for i in catalog["items"] if i["sku"] != "HYGKIT")
    assert _review(c8_sess, MISSING_KEY, "START", note="Cari SKU master yang sah").status_code == 200
    r = _resolve(c8_sess, MISSING_KEY, resolution="REMAP", warlog_sku=target,
                 note=f"Dipetakan ulang ke SKU master {target} setelah verifikasi")
    assert r.status_code == 200, r.text
    out = r.json()
    assert out["previous_status"] == "UNDER_REVIEW"
    assert out["resolution"]["resolution"] == "REMAP"
    assert out["mapping"] and out["mapping"]["warlog_sku"] == target
    # the CRITICAL finding is gone from detection entirely
    assert _detail(admin_sess, MISSING_KEY).status_code == 404
    assert MISSING_KEY not in {i["key"] for i in _listed(admin_sess)["items"]}
    assert out["mismatch"] is None
    assert _listed(admin_sess)["summary"]["by_severity"]["CRITICAL"] == 0


# =====================================================================
# 50x — audit trail (D18)
# =====================================================================
def test_500_audit_records_review_start(admin_sess):
    rows = admin_sess.get(f"{API}/audit", params={"action": "mismatch.review.start",
                                                  "entity_id": UOM_KEY}).json()["items"]
    assert rows, "mismatch.review.start must be audited"
    r0 = rows[0]
    assert r0["entity"] == "mismatch" and r0["entity_id"] == UOM_KEY
    assert r0["actor_email"] in ("c8@warlog.go.id", "c9@warlog.go.id")
    assert r0["extra"]["type"] == "UOM_MISMATCH"
    assert r0["extra"]["status"] == "UNDER_REVIEW"
    assert r0["extra"]["ext_sku"] == "INA-BLK-STD"


def test_501_audit_records_review_release(admin_sess):
    rows = admin_sess.get(f"{API}/audit", params={"action": "mismatch.review.release",
                                                  "entity_id": UOM_KEY}).json()["items"]
    assert rows, "mismatch.review.release must be audited"
    assert rows[0]["extra"]["status"] == "OPEN"
    assert any(r["extra"].get("note") == "Diserahkan kembali ke antrean" for r in rows)


def test_502_audit_records_resolution_with_transition(admin_sess):
    rows = admin_sess.get(f"{API}/audit", params={"action": "mismatch.resolve",
                                                  "entity_id": UOM_KEY}).json()["items"]
    assert rows, "mismatch.resolve must be audited"
    e = rows[0]["extra"]
    assert e["resolution"] == "UOM_CONVERSION"
    assert e["from_status"] == "UNDER_REVIEW" and e["to_status"] == "RESOLVED"
    assert e["version"] == 1 and e["severity"] == "WARNING"
    assert e["outstanding_after"] == 2
    assert e["note"].startswith("1 lembar = 1 unit")
    assert rows[0]["actor_email"] == "c9@warlog.go.id"
    assert rows[0]["cluster"] == "C9"


def test_503_audit_covers_every_bl08_action(admin_sess):
    missing = {a for a in ("mismatch.review.start", "mismatch.review.release", "mismatch.resolve")
               if not admin_sess.get(f"{API}/audit", params={"action": a, "limit": 1}).json()["items"]}
    assert not missing, f"unaudited BL-08 actions: {missing}"
    rows = admin_sess.get(f"{API}/audit", params={"entity": "mismatch", "limit": 100}).json()["items"]
    seqs = [r["seq"] for r in rows]
    assert seqs == sorted(seqs, reverse=True), "audit must stay append-only / monotonic"
    assert all(r.get("hash") or r.get("prev_hash") or r.get("seq") for r in rows)


def test_504_detail_exposes_audit_to_oversight(c9_sess):
    d = _detailed(c9_sess, UOM_KEY)
    assert d["audit_visible"] is True
    actions = {a["action"] for a in d["audit"]}
    assert "mismatch.resolve" in actions, actions
    assert all(a["entity_id"] == UOM_KEY for a in d["audit"])


def test_505_audit_endpoint_still_permission_gated(c8_sess):
    assert c8_sess.get(f"{API}/audit").status_code == 403


# =====================================================================
# 60x — re-detection safety
# =====================================================================
def test_600_reopens_when_resolution_stops_applying(admin_sess):
    key = STATE["info_key"]
    assert _row(_listed(admin_sess), key)["status"] == "RESOLVED"
    cli, dbx = _mongo()
    deleted = dbx.mapping_resolutions.delete_one({"key": key}).deleted_count
    cli.close()
    assert deleted == 1
    row = _row(_listed(admin_sess), key)
    assert row["status"] == "OPEN", "a retracted resolution must reopen the mismatch"
    assert row["resolution"] is None and row["reopened_count"] >= 1
    d = _detailed(admin_sess, key)
    entry = d["history"][0]
    assert entry["to"] == "OPEN" and entry["by"] == "system"
    assert entry["reason"] in ("REOPENED", "RE_DETECTED"), entry["reason"]
    assert _listed(admin_sess)["summary"]["outstanding"] >= 2


def test_601_reopened_mismatch_can_be_reviewed_again(c8_sess):
    key = STATE["info_key"]
    r = _review(c8_sess, key, "START", note="Tinjau ulang setelah dibuka kembali")
    assert r.status_code == 200, r.text
    assert r.json()["status"] == "UNDER_REVIEW"
    assert _review(c8_sess, key, "RELEASE").status_code == 200


# =====================================================================
# 70x — BL-04 regression guard + demo-state restoration
# =====================================================================
def test_700_bl04_detection_endpoint_unchanged(admin_sess):
    r = admin_sess.get(f"{API}/sku/mismatches", params={"include_resolved": "true"})
    assert r.status_code == 200, r.text
    d = r.json()
    for k in ("items", "count", "open_count", "by_severity", "by_type", "resolutions"):
        assert k in d, f"BL-04 contract lost key {k}"
    assert set(d["resolutions"]) == {"ACCEPT", "REMAP", "UOM_CONVERSION", "IGNORE"}


def test_701_bl04_mapping_surfaces_unchanged(admin_sess):
    cat = admin_sess.get(f"{API}/sku/catalog").json()
    assert cat["items"] and all("sku" in i and "uom" in i for i in cat["items"])
    un = admin_sess.get(f"{API}/sku/unmatched").json()
    assert "items" in un
    mp = admin_sess.get(f"{API}/sku/mappings").json()
    assert "items" in mp
    assert admin_sess.post(f"{API}/sku/validate",
                           json={"ext_sku": "INA-TRP-STD", "warlog_sku": "TERPAL"}).status_code == 200


def test_702_restores_clean_demo_baseline(admin_sess):
    _wipe_and_resync(admin_sess)
    d = _listed(admin_sess)
    assert d["total"] == 3, d["total"]
    assert d["summary"]["by_status"] == {"OPEN": 3, "UNDER_REVIEW": 0, "RESOLVED": 0}
    assert d["summary"]["by_severity"] == {"CRITICAL": 1, "WARNING": 1, "INFO": 1}
    assert d["summary"]["outstanding"] == 3
    bl04 = admin_sess.get(f"{API}/sku/mismatches").json()
    assert bl04["open_count"] == 3, bl04["open_count"]
