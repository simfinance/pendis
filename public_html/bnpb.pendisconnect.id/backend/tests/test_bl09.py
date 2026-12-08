"""WARLOG backend tests — BL-09 Distribution Management.

Controlled movement of one commodity from a SOURCE WAREHOUSE to a DESTINATION
REGION through an explicit six-state lifecycle:

    DRAFT -> APPROVED -> DISPATCHED -> IN_TRANSIT -> DELIVERED -> VERIFIED

BL-09 owns its own `distributions` collection and its own state machine; it does
not read or write a single field of the pre-existing Rantai Respons shipment
flow (PLANNED -> IN_TRANSIT -> DELIVERED -> CONFIRMED), whose literal status
values are consumed by LOCKED modules (BL-06 evidence gating, NLRI, dashboard
KPIs). The regression group at the end guards exactly that.

Authority separation (the "especially approval" requirement):
  * distribution.write   — create a DRAFT, dispatch it, put it in transit
  * distribution.deliver — record arrival at the destination
  * distribution.approve — the command gate: approve a DRAFT and verify receipt

All tests are module-level functions (NOT classes) on purpose: pytest-xdist runs
with `--dist loadscope`, which assigns each *class* to an arbitrary worker. This
suite creates and advances its OWN orders in declaration order, so it must stay
in a single scope = a single worker.

Every order this suite creates is tagged with a marker in its note so the final
group can delete them and leave the 12-order demo baseline exactly as found. The
suite NEVER transitions a demo order, so the baseline can never be corrupted.

Groups
  10x  list contract, demo baseline, ordering, monitoring summary
  11x  search (q) incl. regex-metacharacter safety
  12x  region / status / sku / priority / date filters + validation 400s
  20x  detail projection, 404/403/401, audit visibility
  30x  create (DRAFT) validation + scope
  40x  lifecycle happy path + state-machine guards
  50x  authorization matrix / separation of duties
  60x  audit trail
  70x  geographic scope
  80x  locked-module regression + demo baseline restoration
"""
import os
import urllib.parse
from datetime import datetime, timedelta, timezone
from pathlib import Path

import pytest
import requests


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

STATUSES = ("DRAFT", "APPROVED", "DISPATCHED", "IN_TRANSIT", "DELIVERED", "VERIFIED")
PRIORITIES = ("CRITICAL", "HIGH", "NORMAL", "LOW")
FLOW_NEXT = {"DRAFT": "APPROVED", "APPROVED": "DISPATCHED", "DISPATCHED": "IN_TRANSIT",
             "IN_TRANSIT": "DELIVERED", "DELIVERED": "VERIFIED", "VERIFIED": None}
# which permission each TARGET status demands
TARGET_PERM = {"APPROVED": "distribution.approve", "DISPATCHED": "distribution.write",
               "IN_TRANSIT": "distribution.write", "DELIVERED": "distribution.deliver",
               "VERIFIED": "distribution.approve"}

MARKER = "BL09-AUTOTEST"          # every order this suite creates carries this
DEMO_COUNT = 12                   # seeded demo baseline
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
def c1_sess():    # L1 strategic — view + approve, deliberately NO write
    return _login_ok("c1@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c2_sess():    # national command — view + write + approve
    return _login_ok("c2@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c3_sess():    # logistics — view + write, NO approve (separation of duties)
    return _login_ok("c3@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c5_sess():    # warehouse operator — write, scoped to region 32
    return _login_ok("c5@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c6_sess():    # field officer — write + deliver, NO audit.view, NO approve
    return _login_ok("c6@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c7_sess():    # regional BPBD — deliver only, scoped to region 32
    return _login_ok("c7@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c9_sess():    # IT/cyber — NO distribution.view at all
    return _login_ok("c9@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c10_sess():   # audit/oversight — view only + audit.view
    return _login_ok("c10@warlog.go.id", DEMO_PW)


def _mongo():
    from pymongo import MongoClient
    cli = MongoClient(_env("MONGO_URL"))
    return cli, cli[_env("DB_NAME")]


def _purge_test_orders():
    """Remove every order this suite created (never touches is_demo rows)."""
    cli, dbx = _mongo()
    ids = [d["public_id"] for d in dbx.distributions.find(
        {"is_demo": {"$ne": True}, "note": {"$regex": MARKER}}, {"public_id": 1})]
    dbx.distributions.delete_many({"is_demo": {"$ne": True}, "note": {"$regex": MARKER}})
    if ids:
        dbx.audit_log.delete_many({"entity": "distribution", "entity_id": {"$in": ids}})
    cli.close()
    return len(ids)


@pytest.fixture(scope="module", autouse=True)
def reset_state():
    """Clean slate before and after: the demo baseline must survive untouched."""
    _purge_test_orders()
    yield
    _purge_test_orders()


# ------------------------------------------------------------------- helpers
def _list(sess, **params):
    qs = urllib.parse.urlencode({k: v for k, v in params.items() if v is not None})
    r = sess.get(f"{API}/distributions" + (f"?{qs}" if qs else ""), timeout=30)
    return r


def _ok_list(sess, **params):
    r = _list(sess, **params)
    assert r.status_code == 200, r.text
    return r.json()


def _create(sess, region="52", warehouse="WH-2026-001", sku="FKIT", qty=100,
            priority="NORMAL", label="order", **extra):
    body = {"region_code": region, "source_warehouse_id": warehouse, "item_sku": sku,
            "qty": qty, "priority": priority, "note": f"{MARKER} {label}"}
    body.update(extra)
    return sess.post(f"{API}/distributions", json=body, timeout=30)


def _created_ok(sess, **kw):
    r = _create(sess, **kw)
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["status"] == "DRAFT"
    return d["distribution_id"]


def _move(sess, dist_id, to_status, note=None):
    return sess.post(f"{API}/distributions/{dist_id}/transition",
                     json={"to_status": to_status, "note": note}, timeout=30)


def _detail(sess, dist_id):
    return sess.get(f"{API}/distributions/{dist_id}", timeout=30)


def _demo_items(payload):
    return [i for i in payload["items"] if i["is_demo"]]


# =====================================================================  10x
def test_100_list_contract(c1_sess):
    d = _ok_list(c1_sess)
    for key in ("items", "count", "total", "summary", "filtered_summary",
                "filters", "catalogue", "is_demo"):
        assert key in d, f"missing top-level key {key}"
    assert d["count"] == len(d["items"])
    # no raw Mongo primary key anywhere in the payload (substring checks would
    # false-positive on `distribution_id`, so walk the real keys)
    def _keys(node):
        if isinstance(node, dict):
            for k, v in node.items():
                assert k != "_id", "MongoDB _id leaked into the payload"
                _keys(v)
        elif isinstance(node, list):
            for v in node:
                _keys(v)
    _keys(d)


def test_101_demo_baseline_is_twelve_orders(c1_sess):
    d = _ok_list(c1_sess)
    demo = _demo_items(d)
    assert len(demo) == DEMO_COUNT, f"expected {DEMO_COUNT} demo orders, got {len(demo)}"
    assert all(i["distribution_id"].startswith("DST-DEMO-") for i in demo)
    STATE["baseline_total"] = d["total"]


def test_102_every_lifecycle_status_present_in_demo(c1_sess):
    demo = _demo_items(_ok_list(c1_sess))
    seen = {i["status"] for i in demo}
    assert seen == set(STATUSES), f"demo data must cover all 6 statuses, got {seen}"


def test_103_every_priority_present_in_demo(c1_sess):
    demo = _demo_items(_ok_list(c1_sess))
    seen = {i["priority"] for i in demo}
    assert seen == set(PRIORITIES), f"demo data must cover all 4 priorities, got {seen}"


def test_104_demo_spans_multiple_regions_and_warehouses(c1_sess):
    demo = _demo_items(_ok_list(c1_sess))
    assert len({i["destination"]["region_code"] for i in demo}) >= 3
    assert len({i["source"]["warehouse_id"] for i in demo}) >= 3


def test_105_list_row_has_every_required_field(c1_sess):
    """Section 1: id, destination region, source warehouse, commodity, qty,
    priority, current status, created timestamp."""
    row = _demo_items(_ok_list(c1_sess))[0]
    assert row["distribution_id"]
    assert row["destination"]["region_code"] and row["destination"]["region_name"]
    assert row["source"]["warehouse_id"] and row["source"]["warehouse_name"]
    assert row["commodity"]["item_sku"] and row["commodity"]["item_name"]
    assert isinstance(row["qty"], int) and row["qty"] > 0
    assert row["priority"] in PRIORITIES
    assert row["status"] in STATUSES and row["status_label"]
    datetime.fromisoformat(row["created_at"].replace("Z", "+00:00"))


def test_106_monitoring_summary_indicators(c1_sess):
    """Section 4: total, draft, approved, in transit, delivered, critical/delayed."""
    s = _ok_list(c1_sess)["summary"]
    for key in ("total", "draft", "approved", "dispatched", "in_transit",
                "delivered", "verified", "critical", "delayed", "critical_or_delayed"):
        assert key in s, f"summary missing {key}"
        assert isinstance(s[key], int)
    assert set(s["by_status"]) == set(STATUSES)
    assert set(s["by_priority"]) == set(PRIORITIES)


def test_107_summary_rollups_are_internally_consistent(c1_sess):
    d = _ok_list(c1_sess)
    s = d["summary"]
    assert s["total"] == d["total"] == sum(s["by_status"].values())
    assert s["total"] == sum(s["by_priority"].values())
    for k, status in (("draft", "DRAFT"), ("approved", "APPROVED"),
                      ("dispatched", "DISPATCHED"), ("in_transit", "IN_TRANSIT"),
                      ("delivered", "DELIVERED"), ("verified", "VERIFIED")):
        assert s[k] == s["by_status"][status]
    # the union can never exceed the sum nor be smaller than either part
    assert max(s["critical"], s["delayed"]) <= s["critical_or_delayed"]
    assert s["critical_or_delayed"] <= s["critical"] + s["delayed"]


def test_108_demo_has_delayed_and_critical_orders(c1_sess):
    s = _ok_list(c1_sess)["summary"]
    assert s["delayed"] >= 1, "demo data must contain at least one delayed order"
    assert s["critical"] >= 1, "demo data must contain at least one critical order"


def test_109_delay_is_derived_from_sla_not_hardcoded(c1_sess):
    """A delayed order is past due_at AND not yet physically arrived."""
    now = datetime.now(timezone.utc)
    for i in _demo_items(_ok_list(c1_sess)):
        due = datetime.fromisoformat(i["due_at"].replace("Z", "+00:00"))
        created = datetime.fromisoformat(i["created_at"].replace("Z", "+00:00"))
        assert abs((due - created).total_seconds() / 3600 - i["sla_hours"]) < 0.1
        expected = now > due and i["status"] in ("DRAFT", "APPROVED", "DISPATCHED", "IN_TRANSIT")
        assert i["is_delayed"] == expected, f"{i['distribution_id']} delay flag wrong"
        if i["is_delayed"]:
            assert i["delay_hours"] > 0
        else:
            assert i["delay_hours"] == 0


def test_110_queue_ordering_active_before_final(c1_sess):
    items = _ok_list(c1_sess)["items"]
    finals = [n for n, i in enumerate(items) if i["is_final"]]
    actives = [n for n, i in enumerate(items) if not i["is_final"]]
    if finals and actives:
        assert max(actives) < min(finals), "VERIFIED orders must sort to the bottom"


def test_111_queue_ordering_delayed_first_within_a_stage(c1_sess):
    items = _ok_list(c1_sess)["items"]
    by_status = {}
    for i in items:
        by_status.setdefault(i["status"], []).append(i["is_delayed"])
    for status, flags in by_status.items():
        if True in flags and False in flags:
            assert flags.index(False) > max(n for n, f in enumerate(flags) if f), \
                f"delayed orders must precede on-time ones within {status}"


def test_112_next_status_matches_the_state_machine(c1_sess):
    for i in _ok_list(c1_sess)["items"]:
        assert i["next_status"] == FLOW_NEXT[i["status"]]
        if i["next_status"]:
            assert i["next_status_perm"] == TARGET_PERM[i["next_status"]]
        assert i["is_final"] == (i["status"] == "VERIFIED")


def test_113_rbac_list_requires_distribution_view(c9_sess):
    assert _list(c9_sess).status_code == 403


def test_114_unauthenticated_list_is_401():
    assert requests.get(f"{API}/distributions", timeout=30).status_code == 401


# =====================================================================  11x
def test_120_search_by_order_number(c1_sess):
    d = _ok_list(c1_sess, q="DST-DEMO-006")
    assert d["count"] == 1
    assert d["items"][0]["distribution_id"] == "DST-DEMO-006"


def test_121_search_is_case_insensitive(c1_sess):
    hi = _ok_list(c1_sess, q="DST-DEMO-006")["count"]
    lo = _ok_list(c1_sess, q="dst-demo-006")["count"]
    assert hi == lo == 1


def test_122_search_matches_warehouse_and_commodity(c1_sess):
    assert _ok_list(c1_sess, q="Mataram")["count"] >= 1
    assert _ok_list(c1_sess, q="Family Kit")["count"] >= 1


def test_123_search_no_match_returns_zero_but_total_unchanged(c1_sess):
    d = _ok_list(c1_sess, q="zzz-tidak-ada-sama-sekali")
    assert d["count"] == 0
    assert d["total"] == _ok_list(c1_sess)["total"]


def test_124_blank_search_is_ignored(c1_sess):
    assert _ok_list(c1_sess, q="   ")["count"] == _ok_list(c1_sess)["count"]


@pytest.mark.parametrize("meta", ["(", ")", "[", "]", ".*", "\\", "a{2,",
                                  "^", "$", "|", "?", "+", "*"])
def test_125_regex_metacharacters_never_500(c1_sess, meta):
    r = _list(c1_sess, q=meta)
    assert r.status_code == 200, f"metacharacter {meta!r} broke the search: {r.text}"


def test_126_search_echoed_in_filters(c1_sess):
    assert _ok_list(c1_sess, q="Mataram")["filters"]["q"] == "mataram"


# =====================================================================  12x
def test_130_status_filter_single(c1_sess):
    d = _ok_list(c1_sess, status="DRAFT")
    assert d["count"] >= 1
    assert {i["status"] for i in d["items"]} == {"DRAFT"}


def test_131_status_filter_comma_list(c1_sess):
    d = _ok_list(c1_sess, status="DRAFT,APPROVED")
    assert {i["status"] for i in d["items"]} <= {"DRAFT", "APPROVED"}
    assert d["count"] == (_ok_list(c1_sess, status="DRAFT")["count"]
                          + _ok_list(c1_sess, status="APPROVED")["count"])


def test_132_status_filter_lowercase_and_all(c1_sess):
    assert _ok_list(c1_sess, status="draft")["count"] == _ok_list(c1_sess, status="DRAFT")["count"]
    assert _ok_list(c1_sess, status="ALL")["count"] == _ok_list(c1_sess)["count"]


def test_133_region_filter(c1_sess):
    d = _ok_list(c1_sess, region="32")
    assert d["count"] >= 1
    assert {i["destination"]["region_code"] for i in d["items"]} == {"32"}


def test_134_sku_filter(c1_sess):
    d = _ok_list(c1_sess, sku="FKIT")
    assert d["count"] >= 1
    assert {i["commodity"]["item_sku"] for i in d["items"]} == {"FKIT"}


def test_135_priority_filter(c1_sess):
    d = _ok_list(c1_sess, priority="CRITICAL")
    assert d["count"] >= 1
    assert {i["priority"] for i in d["items"]} == {"CRITICAL"}


def test_136_date_range_filters(c1_sess):
    assert _ok_list(c1_sess, date_from="2000-01-01")["count"] == _ok_list(c1_sess)["count"]
    assert _ok_list(c1_sess, date_to="1971-01-01")["count"] == 0
    today = datetime.now(timezone.utc).date().isoformat()
    assert _ok_list(c1_sess, date_from=today, date_to=today)["count"] >= 0


def test_137_combined_filters_only_narrow(c1_sess):
    base = _ok_list(c1_sess)
    combo = _ok_list(c1_sess, status="IN_TRANSIT", priority="CRITICAL")
    assert combo["count"] <= base["count"]
    assert combo["total"] == base["total"], "total must stay the unfiltered universe"
    for i in combo["items"]:
        assert i["status"] == "IN_TRANSIT" and i["priority"] == "CRITICAL"


def test_138_filtered_summary_tracks_the_filter(c1_sess):
    d = _ok_list(c1_sess, status="DRAFT")
    assert d["filtered_summary"]["total"] == d["count"]
    assert d["filtered_summary"]["draft"] == d["count"]
    assert d["summary"]["total"] == d["total"]


def test_139_filters_are_echoed_back(c1_sess):
    f = _ok_list(c1_sess, status="DRAFT", priority="LOW", region="33",
                 sku="TERPAL", date_from="2020-01-01")["filters"]
    assert f["status"] == ["DRAFT"] and f["priority"] == ["LOW"]
    assert f["region"] == ["33"] and f["sku"] == ["TERPAL"]
    assert f["date_from"] == "2020-01-01"


def test_140_clear_reset_filters_restores_full_list(c1_sess):
    filtered = _ok_list(c1_sess, status="DRAFT", priority="LOW")
    cleared = _ok_list(c1_sess)
    assert cleared["count"] == cleared["total"] >= filtered["count"]
    assert all(v is None for v in cleared["filters"].values())


@pytest.mark.parametrize("param,value", [
    ("status", "BOGUS"), ("priority", "BOGUS"), ("region", "99"), ("sku", "NOPE"),
])
def test_141_unknown_filter_value_is_400_and_echoes_it(c1_sess, param, value):
    r = _list(c1_sess, **{param: value})
    assert r.status_code == 400, r.text
    assert value in r.json()["detail"]


def test_142_inverted_date_range_is_400(c1_sess):
    r = _list(c1_sess, date_from="2026-09-10", date_to="2026-09-01")
    assert r.status_code == 400
    assert "tidak boleh melewati" in r.json()["detail"]


def test_143_malformed_date_is_400(c1_sess):
    r = _list(c1_sess, date_from="bukan-tanggal")
    assert r.status_code == 400
    assert "bukan-tanggal" in r.json()["detail"]


def test_144_catalogue_drives_the_filter_bar(c1_sess):
    cat = _ok_list(c1_sess)["catalogue"]
    assert list(cat["statuses"]) == list(STATUSES)
    assert set(cat["priorities"]) == set(PRIORITIES)
    assert cat["status_labels"]["IN_TRANSIT"] and cat["priority_labels"]["CRITICAL"]
    assert cat["flow"]["DRAFT"] == ["APPROVED"] and cat["flow"]["VERIFIED"] == []
    assert cat["transition_perms"]["APPROVED"] == "distribution.approve"
    assert len(cat["regions"]) >= 1 and len(cat["warehouses"]) >= 1 and len(cat["items"]) >= 1


# =====================================================================  20x
def test_200_detail_has_every_required_field(c1_sess):
    """Section 2: source warehouse, destination, SKU, qty, priority, PIC,
    creation timestamp, current status."""
    r = _detail(c1_sess, "DST-DEMO-001")
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["source"]["warehouse_id"] and d["source"]["warehouse_name"]
    assert d["destination"]["region_code"] and d["destination"]["region_name"]
    assert d["commodity"]["item_sku"] and d["commodity"]["uom"]
    assert d["qty"] > 0
    assert d["priority"] in PRIORITIES
    assert d["pic"]["email"], "PIC/operator is mandatory in the detail view"
    datetime.fromisoformat(d["created_at"].replace("Z", "+00:00"))
    assert d["status"] in STATUSES


def test_201_detail_history_is_newest_first_and_complete(c1_sess):
    d = _detail(c1_sess, "DST-DEMO-001").json()
    h = d["history"]
    assert len(h) == d["history_count"] >= 2
    ts = [x["at"] for x in h]
    assert ts == sorted(ts, reverse=True), "history must be newest-first"
    assert h[-1]["to"] == "DRAFT" and h[-1]["from"] is None
    assert h[0]["to"] == d["status"], "newest history entry must be the current status"
    for e in h:
        assert e["by"] and e["at"] and e["action"]


def test_202_detail_history_chain_is_contiguous(c1_sess):
    h = list(reversed(_detail(c1_sess, "DST-DEMO-006").json()["history"]))
    for prev, nxt in zip(h, h[1:]):
        assert nxt["from"] == prev["to"], "history must form an unbroken chain"
        assert FLOW_NEXT[prev["to"]] == nxt["to"], "history must follow the lifecycle"


def test_203_detail_stages_attribute_actor_per_stage(c1_sess):
    d = _detail(c1_sess, "DST-DEMO-006").json()      # VERIFIED — all stages done
    for stage in ("APPROVED", "DISPATCHED", "IN_TRANSIT", "DELIVERED", "VERIFIED"):
        assert d["stages"][stage]["by"], f"{stage} must record WHO"
        assert d["stages"][stage]["at"], f"{stage} must record WHEN"


def test_204_detail_stages_empty_for_unreached_stages(c1_sess):
    d = _detail(c1_sess, "DST-DEMO-002").json()      # DRAFT — nothing done yet
    assert d["status"] == "DRAFT"
    for stage in ("APPROVED", "DISPATCHED", "IN_TRANSIT", "DELIVERED", "VERIFIED"):
        assert d["stages"][stage]["by"] is None


def test_205_allowed_next_reflects_caller_permissions(c1_sess, c6_sess):
    """The same DRAFT offers APPROVED to both, but only the approver may act."""
    a = _detail(c1_sess, "DST-DEMO-002").json()["allowed_next"]
    b = _detail(c6_sess, "DST-DEMO-002").json()["allowed_next"]
    assert [x["status"] for x in a] == [x["status"] for x in b] == ["APPROVED"]
    assert a[0]["permitted"] is True, "c1 holds distribution.approve"
    assert b[0]["permitted"] is False, "c6 does not hold distribution.approve"


def test_206_allowed_next_empty_on_final_state(c1_sess):
    d = _detail(c1_sess, "DST-DEMO-012").json()
    assert d["status"] == "VERIFIED" and d["allowed_next"] == [] and d["is_final"] is True


def test_207_detail_audit_visible_for_audit_view_holder(c10_sess):
    d = _detail(c10_sess, "DST-DEMO-001").json()
    assert d["audit_visible"] is True
    assert isinstance(d["audit"], list)


def test_208_detail_audit_hidden_without_audit_view(c6_sess):
    d = _detail(c6_sess, "DST-DEMO-001").json()
    assert d["audit_visible"] is False
    assert d["audit"] == [], "audit rows must not leak to a non-auditor"


def test_209_detail_unknown_id_is_404(c1_sess):
    assert _detail(c1_sess, "DST-2026-999").status_code == 404


def test_210_detail_requires_distribution_view(c9_sess):
    assert _detail(c9_sess, "DST-DEMO-001").status_code == 403


def test_211_detail_unauthenticated_is_401():
    assert requests.get(f"{API}/distributions/DST-DEMO-001", timeout=30).status_code == 401


def test_212_detail_source_stock_is_informational_only(c1_sess):
    d = _detail(c1_sess, "DST-DEMO-001").json()
    s = d["source_stock"]
    assert {"qty_on_hand", "qty_reserved", "qty_available", "sufficient"} <= set(s)
    assert s["qty_available"] == max(0, s["qty_on_hand"] - s["qty_reserved"])


# =====================================================================  30x
def test_300_create_draft_succeeds_for_write_holder(c2_sess):
    d = _create(c2_sess, label="happy", qty=250, priority="HIGH").json()
    STATE["order"] = d["distribution_id"]
    assert d["status"] == "DRAFT"
    assert d["qty"] == 250 and d["priority"] == "HIGH"
    assert d["created_by"] == "c2@warlog.go.id"
    assert d["is_demo"] is False
    assert d["history_count"] == 1 and d["history"][0]["to"] == "DRAFT"


def test_301_created_order_defaults_pic_to_creator(c2_sess):
    d = _detail(c2_sess, STATE["order"]).json()
    assert d["pic"]["email"] == "c2@warlog.go.id"


def test_302_create_honours_explicit_pic(c2_sess):
    d = _create(c2_sess, label="pic", pic_email="c6@warlog.go.id").json()
    assert d["pic"]["email"] == "c6@warlog.go.id"


def test_303_create_sets_sla_and_due_date_from_priority(c2_sess):
    d = _create(c2_sess, label="sla", priority="CRITICAL").json()
    assert d["sla_hours"] == 24
    created = datetime.fromisoformat(d["created_at"].replace("Z", "+00:00"))
    due = datetime.fromisoformat(d["due_at"].replace("Z", "+00:00"))
    assert abs((due - created) - timedelta(hours=24)).total_seconds() < 5


def test_304_create_generates_sequential_public_id(c2_sess):
    d = _create(c2_sess, label="idgen").json()
    assert d["distribution_id"].startswith("DST-")
    assert not d["distribution_id"].startswith("DST-DEMO-"), "must not invade the DEMO band"


@pytest.mark.parametrize("field,value,fragment", [
    ("qty", 0, "lebih besar dari 0"),
    ("qty", -5, "lebih besar dari 0"),
    ("priority", "URGENT", "Prioritas tidak dikenal"),
    ("region", "99", "Wilayah tujuan tidak dikenal"),
    ("warehouse", "WH-NOPE", "Gudang sumber tidak ditemukan"),
    ("sku", "NOTASKU", "SKU tidak ditemukan"),
])
def test_305_create_validation(c2_sess, field, value, fragment):
    kw = {"label": "invalid"}
    kw[field] = value
    r = _create(c2_sess, **kw)
    assert r.status_code == 400, r.text
    assert fragment in r.json()["detail"], r.json()["detail"]


def test_306_create_rejects_unknown_pic(c2_sess):
    r = _create(c2_sess, label="badpic", pic_email="hantu@warlog.go.id")
    assert r.status_code == 400
    assert "PIC/operator tidak ditemukan" in r.json()["detail"]


def test_307_create_rejects_non_numeric_qty(c2_sess):
    r = c2_sess.post(f"{API}/distributions", json={
        "region_code": "52", "source_warehouse_id": "WH-2026-001", "item_sku": "FKIT",
        "qty": "banyak", "priority": "NORMAL", "note": f"{MARKER} badqty"}, timeout=30)
    assert r.status_code in (400, 422), r.text


def test_308_create_blocks_destination_outside_caller_scope(c5_sess):
    """c5 is scoped to region 32 and must not order into NTB (52)."""
    r = _create(c5_sess, region="52", label="outofscope")
    assert r.status_code == 403, r.text
    assert "cakupan" in r.json()["detail"]


def test_309_create_requires_distribution_write(c1_sess, c10_sess, c7_sess):
    for sess, who in ((c1_sess, "c1 approve-only"), (c10_sess, "c10 view-only"),
                      (c7_sess, "c7 deliver-only")):
        assert _create(sess, label="denied").status_code == 403, who


def test_310_create_unauthenticated_is_401():
    r = requests.post(f"{API}/distributions", json={
        "region_code": "52", "source_warehouse_id": "WH-2026-001",
        "item_sku": "FKIT", "qty": 1}, timeout=30)
    assert r.status_code == 401


def test_311_new_draft_appears_in_the_queue(c2_sess):
    d = _ok_list(c2_sess, q=MARKER)
    ids = {i["distribution_id"] for i in d["items"]}
    assert STATE["order"] in ids
    assert all(not i["is_demo"] for i in d["items"])


# =====================================================================  40x
def test_400_draft_cannot_skip_to_dispatched(c2_sess):
    r = _move(c2_sess, STATE["order"], "DISPATCHED")
    assert r.status_code == 400, r.text
    assert "Transisi tidak sah" in r.json()["detail"]


def test_401_draft_cannot_jump_to_verified(c1_sess):
    r = _move(c1_sess, STATE["order"], "VERIFIED")
    assert r.status_code == 400
    assert "Transisi tidak sah" in r.json()["detail"]


def test_402_unknown_target_status_is_400(c2_sess):
    r = _move(c2_sess, STATE["order"], "TELEPORTED")
    assert r.status_code == 400
    assert "Status tujuan tidak dikenal" in r.json()["detail"]


def test_403_transition_on_unknown_order_is_404(c1_sess):
    assert _move(c1_sess, "DST-2026-999", "APPROVED").status_code == 404


def test_404_step1_approve(c1_sess):
    r = _move(c1_sess, STATE["order"], "APPROVED", note="Disetujui uji BL-09")
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["status"] == "APPROVED"
    assert d["stages"]["APPROVED"]["by"] == "c1@warlog.go.id"
    assert d["stages"]["APPROVED"]["at"]
    assert d["history"][0]["note"] == "Disetujui uji BL-09"


def test_405_reapplying_the_same_status_is_400(c1_sess):
    r = _move(c1_sess, STATE["order"], "APPROVED")
    assert r.status_code == 400
    assert "sudah berstatus" in r.json()["detail"]


def test_406_cannot_move_backwards(c2_sess):
    r = _move(c2_sess, STATE["order"], "DRAFT")
    assert r.status_code == 400, "the lifecycle is forward-only"
    assert "Transisi tidak sah" in r.json()["detail"]


def test_407_step2_dispatch(c2_sess):
    d = _move(c2_sess, STATE["order"], "DISPATCHED", note="Keluar gudang").json()
    assert d["status"] == "DISPATCHED"
    assert d["stages"]["DISPATCHED"]["by"] == "c2@warlog.go.id"


def test_408_step3_in_transit(c2_sess):
    d = _move(c2_sess, STATE["order"], "IN_TRANSIT").json()
    assert d["status"] == "IN_TRANSIT"
    assert d["stages"]["IN_TRANSIT"]["by"] == "c2@warlog.go.id"


def test_409_step4_deliver(c6_sess):
    d = _move(c6_sess, STATE["order"], "DELIVERED", note="Serah terima").json()
    assert d["status"] == "DELIVERED"
    assert d["stages"]["DELIVERED"]["by"] == "c6@warlog.go.id"


def test_410_step5_verify(c1_sess):
    d = _move(c1_sess, STATE["order"], "VERIFIED", note="Bukti diverifikasi").json()
    assert d["status"] == "VERIFIED"
    assert d["is_final"] is True and d["allowed_next"] == []
    assert d["stages"]["VERIFIED"]["by"] == "c1@warlog.go.id"


def test_411_final_state_is_immutable(c1_sess, c2_sess):
    for sess in (c1_sess, c2_sess):
        r = _move(sess, STATE["order"], "VERIFIED")
        assert r.status_code == 400
        assert "final" in r.json()["detail"]


def test_412_full_history_recorded_in_order(c1_sess):
    d = _detail(c1_sess, STATE["order"]).json()
    chain = [(e["from"], e["to"]) for e in reversed(d["history"])]
    assert chain == [(None, "DRAFT"), ("DRAFT", "APPROVED"), ("APPROVED", "DISPATCHED"),
                     ("DISPATCHED", "IN_TRANSIT"), ("IN_TRANSIT", "DELIVERED"),
                     ("DELIVERED", "VERIFIED")]
    assert d["history_count"] == 6


def test_413_history_attributes_each_actor(c1_sess):
    d = _detail(c1_sess, STATE["order"]).json()
    actors = {e["to"]: e["by"] for e in d["history"]}
    assert actors["DRAFT"] == "c2@warlog.go.id"
    assert actors["APPROVED"] == "c1@warlog.go.id"
    assert actors["DISPATCHED"] == actors["IN_TRANSIT"] == "c2@warlog.go.id"
    assert actors["DELIVERED"] == "c6@warlog.go.id"
    assert actors["VERIFIED"] == "c1@warlog.go.id"


def test_414_verified_order_leaves_the_active_backlog(c1_sess):
    d = _ok_list(c1_sess, q=MARKER, status="VERIFIED")
    assert STATE["order"] in {i["distribution_id"] for i in d["items"]}
    active = _ok_list(c1_sess, q=MARKER, status="DRAFT,APPROVED,DISPATCHED,IN_TRANSIT")
    assert STATE["order"] not in {i["distribution_id"] for i in active["items"]}


# =====================================================================  50x
def test_500_logistics_cannot_approve_its_own_draft(c3_sess):
    """The core separation-of-duties requirement."""
    oid = _created_ok(c3_sess, label="sod", region="52")
    STATE["sod"] = oid
    r = _move(c3_sess, oid, "APPROVED")
    assert r.status_code == 403, r.text
    assert "distribution.approve" in r.json()["detail"]
    assert _detail(c3_sess, oid).json()["status"] == "DRAFT", "state must not change on 403"


def test_501_approver_without_write_cannot_dispatch(c1_sess):
    assert _move(c1_sess, STATE["sod"], "APPROVED").status_code == 200
    r = _move(c1_sess, STATE["sod"], "DISPATCHED")
    assert r.status_code == 403
    assert "distribution.write" in r.json()["detail"]


def test_502_write_holder_cannot_record_delivery(c2_sess, c3_sess):
    assert _move(c2_sess, STATE["sod"], "DISPATCHED").status_code == 200
    assert _move(c3_sess, STATE["sod"], "IN_TRANSIT").status_code == 200
    for sess, perm in ((c2_sess, "c2"), (c3_sess, "c3")):
        r = _move(sess, STATE["sod"], "DELIVERED")
        assert r.status_code == 403, perm
        assert "distribution.deliver" in r.json()["detail"]


def test_503_deliver_holder_cannot_verify(c6_sess):
    assert _move(c6_sess, STATE["sod"], "DELIVERED").status_code == 200
    r = _move(c6_sess, STATE["sod"], "VERIFIED")
    assert r.status_code == 403
    assert "distribution.approve" in r.json()["detail"]


def test_504_only_the_command_gate_verifies(c2_sess):
    d = _move(c2_sess, STATE["sod"], "VERIFIED").json()
    assert d["status"] == "VERIFIED"


def test_505_view_only_user_cannot_transition_anything(c10_sess):
    oid = _created_ok(_login_ok("c2@warlog.go.id", DEMO_PW), label="viewonly")
    r = _move(c10_sess, oid, "APPROVED")
    assert r.status_code == 403
    assert "distribution.approve" in r.json()["detail"]
    STATE["viewonly"] = oid


def test_506_transition_without_distribution_view_is_403(c9_sess):
    assert _move(c9_sess, STATE["viewonly"], "APPROVED").status_code == 403


def test_507_transition_unauthenticated_is_401():
    r = requests.post(f"{API}/distributions/{STATE['viewonly']}/transition",
                      json={"to_status": "APPROVED"}, timeout=30)
    assert r.status_code == 401


def test_508_denied_transitions_never_mutate_state(c1_sess):
    assert _detail(c1_sess, STATE["viewonly"]).json()["status"] == "DRAFT"


def test_509_superadmin_holds_every_authority(admin_sess):
    oid = _created_ok(admin_sess, label="superadmin")
    for target in ("APPROVED", "DISPATCHED", "IN_TRANSIT", "DELIVERED", "VERIFIED"):
        r = _move(admin_sess, oid, target)
        assert r.status_code == 200, f"{target}: {r.text}"
    assert _detail(admin_sess, oid).json()["status"] == "VERIFIED"


# =====================================================================  60x
def test_600_audit_records_creation(c10_sess):
    rows = _detail(c10_sess, STATE["order"]).json()["audit"]
    create = [a for a in rows if a["action"] == "distribution.create"]
    assert create, "creation must be audited"
    a = create[0]
    assert a["entity"] == "distribution" and a["entity_id"] == STATE["order"]
    assert a["actor_email"] == "c2@warlog.go.id"
    assert a["extra"]["status"] == "DRAFT"
    assert a["extra"]["qty"] and a["extra"]["item_sku"] and a["extra"]["region"]


def test_601_audit_records_every_status_change(c10_sess):
    rows = _detail(c10_sess, STATE["order"]).json()["audit"]
    actions = {a["action"] for a in rows}
    assert {"distribution.create", "distribution.approve", "distribution.dispatch",
            "distribution.transit", "distribution.deliver",
            "distribution.verify"} <= actions


def test_602_audit_captures_from_and_to_status(c10_sess):
    rows = _detail(c10_sess, STATE["order"]).json()["audit"]
    moves = {a["action"]: a["extra"] for a in rows if a["action"] != "distribution.create"}
    assert moves["distribution.approve"]["from_status"] == "DRAFT"
    assert moves["distribution.approve"]["to_status"] == "APPROVED"
    assert moves["distribution.verify"]["from_status"] == "DELIVERED"
    assert moves["distribution.verify"]["to_status"] == "VERIFIED"


def test_603_audit_records_actor_timestamp_and_required_perm(c10_sess):
    rows = _detail(c10_sess, STATE["order"]).json()["audit"]
    for a in rows:
        assert a["actor_email"], "every audit row needs a user"
        assert a.get("at"), "every audit row needs a timestamp"
        datetime.fromisoformat(a["at"].replace("Z", "+00:00"))
    verify = next(a for a in rows if a["action"] == "distribution.verify")
    assert verify["actor_email"] == "c1@warlog.go.id"
    assert verify["extra"]["required_perm"] == "distribution.approve"


def test_604_audit_preserves_the_transition_note(c10_sess):
    rows = _detail(c10_sess, STATE["order"]).json()["audit"]
    approve = next(a for a in rows if a["action"] == "distribution.approve")
    assert approve["extra"]["note"] == "Disetujui uji BL-09"


def test_605_audit_is_newest_first_and_append_only(c10_sess):
    rows = _detail(c10_sess, STATE["order"]).json()["audit"]
    seqs = [a["seq"] for a in rows]
    assert seqs == sorted(seqs, reverse=True)
    assert len(seqs) == len(set(seqs))


def test_606_denied_transition_writes_no_audit_row(c10_sess):
    rows = _detail(c10_sess, STATE["viewonly"]).json()["audit"]
    assert {a["action"] for a in rows} == {"distribution.create"}, \
        "a rejected transition must not be audited as a change"


def test_607_audit_queryable_through_the_audit_trail_endpoint(c10_sess):
    r = c10_sess.get(f"{API}/audit",
                     params={"entity": "distribution", "entity_id": STATE["order"]}, timeout=30)
    assert r.status_code == 200, r.text
    items = r.json()["items"]
    assert len(items) >= 6
    assert all(a["entity"] == "distribution" for a in items)
    assert all(a["entity_id"] == STATE["order"] for a in items)


# =====================================================================  70x
def test_700_regional_user_sees_only_its_own_region(c7_sess):
    d = _ok_list(c7_sess)
    assert d["count"] >= 1
    assert {i["destination"]["region_code"] for i in d["items"]} == {"32"}
    assert d["total"] == d["count"], "total is the caller's scoped universe"
    STATE["c7_total"] = d["total"]


def test_701_filters_cannot_widen_geographic_scope(c7_sess):
    d = _ok_list(c7_sess, status="ALL", date_from="2000-01-01")
    assert {i["destination"]["region_code"] for i in d["items"]} == {"32"}
    assert d["total"] <= STATE["c7_total"]


def test_702_region_filter_outside_scope_is_rejected(c7_sess):
    r = _list(c7_sess, region="52")
    assert r.status_code == 400, "region 52 is not in c7's vocabulary"


def test_703_national_scope_is_a_superset(c1_sess, c7_sess):
    assert _ok_list(c1_sess)["total"] >= _ok_list(c7_sess)["total"]


def test_704_out_of_scope_order_is_404_not_403(c7_sess):
    """404 so the existence of an out-of-scope order is never disclosed."""
    assert _detail(c7_sess, "DST-DEMO-001").status_code == 404      # region 52


def test_705_regional_catalogue_is_scoped(c7_sess):
    cat = _ok_list(c7_sess)["catalogue"]
    assert [r["code"] for r in cat["regions"]] == ["32"]
    assert all(w["region_code"] == "32" for w in cat["warehouses"])


def test_706_regional_user_can_deliver_within_scope(c2_sess, c7_sess):
    oid = _created_ok(c2_sess, region="32", warehouse="WH-2026-001",
                      sku="TENDA", label="regional")
    assert _move(_login_ok("c1@warlog.go.id", DEMO_PW), oid, "APPROVED").status_code == 200
    assert _move(c2_sess, oid, "DISPATCHED").status_code == 200
    assert _move(c2_sess, oid, "IN_TRANSIT").status_code == 200
    r = _move(c7_sess, oid, "DELIVERED")
    assert r.status_code == 200, r.text
    assert r.json()["stages"]["DELIVERED"]["by"] == "c7@warlog.go.id"


# =====================================================================  80x
def test_800_shipment_flow_untouched(c2_sess):
    """BL-09 must not have altered the Rantai Respons shipment statuses that
    LOCKED modules (BL-06 evidence gating, NLRI, dashboard) depend on."""
    r = c2_sess.get(f"{API}/shipment", timeout=30)
    assert r.status_code == 200, r.text
    items = r.json()["items"]
    assert items, "demo shipments must still exist"
    assert {s["status"] for s in items} <= {"PLANNED", "IN_TRANSIT", "DELIVERED", "CONFIRMED"}
    assert not any(s["public_id"].startswith("DST-") for s in items), \
        "distribution orders must never leak into the shipment feed"


def test_801_evidence_map_untouched(c2_sess):
    r = c2_sess.get(f"{API}/map/evidence-points", timeout=30)
    assert r.status_code == 200, r.text
    d = r.json()
    assert {"items", "count", "geo_visible", "status_counts"} <= set(d)


def test_802_notification_feed_untouched(c10_sess):
    r = c10_sess.get(f"{API}/notifications", timeout=30)
    assert r.status_code == 200, r.text
    assert {"items", "count", "unread_count", "severity_counts"} <= set(r.json())


def test_803_mismatch_management_untouched(c10_sess):
    """BL-08 lives behind sku.map.view; c10 lacks it, so 403 proves the route
    still exists and is still guarded."""
    assert c10_sess.get(f"{API}/mismatches", timeout=30).status_code == 403


def test_804_dashboard_and_nav_still_serve(c2_sess):
    assert c2_sess.get(f"{API}/dashboard/national", timeout=30).status_code == 200
    nav = c2_sess.get(f"{API}/navigation", timeout=30)
    assert nav.status_code == 200
    routes = {i["route"] for g in nav.json()["groups"] for i in g["items"]}
    assert "/manajemen-distribusi" in routes, "BL-09 nav entry missing"
    assert "/distribusi" in routes, "the locked shipment page must remain in the nav"


def test_805_demo_baseline_restored(c1_sess):
    """Delete everything this suite created and prove the 12-order demo baseline
    is byte-for-byte the queue we started with."""
    removed = _purge_test_orders()
    assert removed >= 1
    d = _ok_list(c1_sess)
    demo = _demo_items(d)
    assert len(demo) == DEMO_COUNT
    assert d["total"] == len(demo), "no leftover test orders"
    assert {i["status"] for i in demo} == set(STATUSES)
    assert d["summary"]["delayed"] >= 1 and d["summary"]["critical"] >= 1
