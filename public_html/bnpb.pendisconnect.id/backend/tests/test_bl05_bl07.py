"""WARLOG backend tests — BL-05 (notification preferences: mark individual read,
mark all read, severity filter) and BL-07 (notification history: search, date
range, severity filter, pagination).

All tests are module-level (NOT classes) on purpose: pytest-xdist runs with
`--dist loadscope`, which assigns each *class* to an arbitrary worker. This
suite mutates shared state (`notifications.read_by`, and temporarily creates
WARNING notifications), so it must stay in a single scope = a single worker,
executing in declaration order.

Actors
  c10 notification.view + audit.view, NO intelligence.view -> actor under test
  c8  notification.view + intelligence.view    -> can dispatch
  c7  regional (region 32)                     -> geo scope
  c2  national                                 -> scope superset
  c9  NO notification.view                     -> RBAC 403

Groups
  10x  list contract + severity filter (BL-05)
  11x  mark individual notification read (BL-05)
  20x  history contract, pagination, filters (BL-07)
  30x  WARNING severity end-to-end + severity-scoped mark-all-read
  40x  mark ALL as read: effect, idempotency, audit (BL-05)
  50x  RBAC + geo scope + roster-leak safety
  60x  demo-state restoration (INFO cleared, c5 read state cleared)

State hygiene: this suite always restores the demo severity mix baseline
(CRITICAL + WARNING, no INFO). The signed-off BL-01 contract is preserved by
asserting the CRITICAL feed explicitly via ?severity=CRITICAL.
"""
import os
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
DEMO_PW = "Warlog#2026"
ACTOR = "c10@warlog.go.id"   # national scope + notification.view + audit.view, NO intelligence.view

STATE = {}


def _login_ok(email, password=DEMO_PW):
    s = requests.Session()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    assert r.status_code == 200, f"login failed for {email}: {r.status_code} {r.text}"
    return s


@pytest.fixture(scope="module")
def actor_sess():
    return _login_ok(ACTOR)


@pytest.fixture(scope="module")
def c8_sess():
    return _login_ok("c8@warlog.go.id")


@pytest.fixture(scope="module")
def c7_sess():
    return _login_ok("c7@warlog.go.id")


@pytest.fixture(scope="module")
def c2_sess():
    return _login_ok("c2@warlog.go.id")


@pytest.fixture(scope="module")
def c9_sess():
    return _login_ok("c9@warlog.go.id")


def _db():
    """Test-only direct DB access, used exclusively to restore the demo baseline."""
    from pymongo import MongoClient
    client = MongoClient(_env("MONGO_URL") or os.environ["MONGO_URL"])
    return client[_env("DB_NAME") or os.environ["DB_NAME"]]


def _restore_baseline():
    """Restore the demo notification baseline = CRITICAL + WARNING severity mix
    (presentation dataset), i.e. drop only INFO rows and clear the actor's read
    state. WARNING notifications are part of the demo dataset since the severity
    mix was enabled, so they must NOT be deleted here."""
    db = _db()
    removed = db.notifications.delete_many({"severity": {"$nin": ["CRITICAL", "WARNING"]}}).deleted_count
    cleared = db.notifications.update_many({}, {"$pull": {"read_by": ACTOR}}).modified_count
    return removed, cleared


@pytest.fixture(scope="module", autouse=True)
def _baseline_guard():
    yield
    _restore_baseline()


# --------------------------------------------------------------------------
# 10x — list contract + severity filter (BL-05)
# --------------------------------------------------------------------------
def test_101_list_exposes_severity_metadata(actor_sess):
    r = actor_sess.get(f"{API}/notifications")
    assert r.status_code == 200, r.text
    d = r.json()
    for k in ("items", "count", "unread_count", "realtime", "fallback",
              "severity_filter", "severity_counts"):
        assert k in d, f"missing {k}"
    assert d["severity_filter"] == []
    for sev in ("CRITICAL", "WARNING", "INFO"):
        assert sev in d["severity_counts"]
        assert {"total", "unread"} <= set(d["severity_counts"][sev])
    for n in d["items"]:
        assert "target_emails" not in n and "read_by" not in n, "recipient roster leaked"
    STATE["unfiltered_count"] = d["count"]
    STATE["critical_count"] = d["severity_counts"]["CRITICAL"]["total"]
    assert d["count"] > 0, "demo state has no notifications for c5"


def test_102_severity_filter_narrows(actor_sess):
    r = actor_sess.get(f"{API}/notifications", params={"severity": "CRITICAL"})
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["severity_filter"] == ["CRITICAL"]
    assert d["items"], "no CRITICAL notifications in demo state"
    assert all(n["severity"] == "CRITICAL" for n in d["items"])
    assert d["count"] <= STATE["unfiltered_count"]


def test_103_severity_filter_empty_result_is_not_an_error(actor_sess):
    r = actor_sess.get(f"{API}/notifications", params={"severity": "INFO"})
    assert r.status_code == 200, r.text
    assert r.json()["count"] == 0


def test_104_severity_all_and_case_insensitive(actor_sess):
    a = actor_sess.get(f"{API}/notifications", params={"severity": "ALL"}).json()
    assert a["severity_filter"] == [] and a["count"] == STATE["unfiltered_count"]
    lower = actor_sess.get(f"{API}/notifications", params={"severity": "critical"})
    assert lower.status_code == 200 and lower.json()["severity_filter"] == ["CRITICAL"]
    multi = actor_sess.get(f"{API}/notifications", params={"severity": "CRITICAL,WARNING"})
    assert multi.status_code == 200
    assert multi.json()["severity_filter"] == ["CRITICAL", "WARNING"]


def test_105_unknown_severity_rejected(actor_sess):
    r = actor_sess.get(f"{API}/notifications", params={"severity": "BOGUS"})
    assert r.status_code == 400, r.text
    assert "BOGUS" in r.json()["detail"]


def test_106_unread_only_still_works(actor_sess):
    r = actor_sess.get(f"{API}/notifications", params={"unread_only": "true"})
    assert r.status_code == 200, r.text
    assert all(n["is_read"] is False for n in r.json()["items"])


# --------------------------------------------------------------------------
# 11x — mark individual notification as read (BL-05)
# --------------------------------------------------------------------------
def test_111_mark_individual_read(actor_sess):
    items = actor_sess.get(f"{API}/notifications").json()["items"]
    unread = [n for n in items if not n["is_read"] and n["status"] == "OPEN"]
    assert unread, "no unread OPEN notification for the actor (baseline broken)"
    nid = unread[0]["public_id"]
    before = actor_sess.get(f"{API}/notifications").json()["unread_count"]
    r = actor_sess.post(f"{API}/notifications/{nid}/read")
    assert r.status_code == 200, r.text
    assert r.json()["is_read"] is True
    after = actor_sess.get(f"{API}/notifications").json()
    match = next(n for n in after["items"] if n["public_id"] == nid)
    assert match["is_read"] is True
    assert after["unread_count"] == before - 1
    STATE["read_id"] = nid


def test_112_mark_individual_read_is_idempotent(actor_sess):
    nid = STATE["read_id"]
    before = actor_sess.get(f"{API}/notifications").json()["unread_count"]
    r = actor_sess.post(f"{API}/notifications/{nid}/read")
    assert r.status_code == 200, r.text
    assert actor_sess.get(f"{API}/notifications").json()["unread_count"] == before


def test_113_mark_unknown_read_404(actor_sess):
    r = actor_sess.post(f"{API}/notifications/NOTIF-9999-999/read")
    assert r.status_code == 404, r.text


# --------------------------------------------------------------------------
# 20x — history contract, pagination, filters (BL-07)
# --------------------------------------------------------------------------
def test_201_history_shape(actor_sess):
    r = actor_sess.get(f"{API}/notifications/history")
    assert r.status_code == 200, r.text
    d = r.json()
    for k in ("items", "count", "page", "page_size", "total", "total_pages",
              "has_next", "has_prev", "unread_count", "severity_counts", "filters"):
        assert k in d, f"missing {k}"
    assert d["page"] == 1 and d["page_size"] == 20
    assert d["total"] >= 1 and d["has_prev"] is False
    for n in d["items"]:
        assert "target_emails" not in n and "read_by" not in n, "recipient roster leaked"
        assert "is_read" in n and "recipient_count" in n
    STATE["total"] = d["total"]


def test_202_history_sorted_newest_first(actor_sess):
    items = actor_sess.get(f"{API}/notifications/history", params={"page_size": 50}).json()["items"]
    stamps = [n["created_at"] for n in items]
    assert stamps == sorted(stamps, reverse=True), "history not sorted by created_at desc"


def test_203_history_pagination_is_disjoint_and_complete(actor_sess):
    p1 = actor_sess.get(f"{API}/notifications/history", params={"page": 1, "page_size": 2}).json()
    assert p1["page_size"] == 2 and len(p1["items"]) <= 2
    assert p1["total"] == STATE["total"]
    assert p1["total_pages"] == max(1, -(-STATE["total"] // 2))
    if STATE["total"] > 2:
        assert p1["has_next"] is True
        p2 = actor_sess.get(f"{API}/notifications/history", params={"page": 2, "page_size": 2}).json()
        assert p2["has_prev"] is True
        ids1 = {n["public_id"] for n in p1["items"]}
        ids2 = {n["public_id"] for n in p2["items"]}
        assert not (ids1 & ids2), "pages overlap"
        # walking every page must reconstruct the full set exactly once
        seen = set()
        page = 1
        while True:
            d = actor_sess.get(f"{API}/notifications/history",
                            params={"page": page, "page_size": 2}).json()
            for n in d["items"]:
                assert n["public_id"] not in seen, "duplicate across pages"
                seen.add(n["public_id"])
            if not d["has_next"]:
                break
            page += 1
        assert len(seen) == STATE["total"]


def test_204_history_page_beyond_last_is_empty(actor_sess):
    d = actor_sess.get(f"{API}/notifications/history",
                    params={"page": 999, "page_size": 20}).json()
    assert d["items"] == [] and d["has_next"] is False and d["total"] == STATE["total"]


def test_205_history_pagination_validation(actor_sess):
    for params in ({"page": 0}, {"page_size": 0}, {"page_size": 101}):
        r = actor_sess.get(f"{API}/notifications/history", params=params)
        assert r.status_code == 400, f"{params} -> {r.status_code} {r.text}"
    ok = actor_sess.get(f"{API}/notifications/history", params={"page_size": 100})
    assert ok.status_code == 200 and ok.json()["page_size"] == 100


def test_211_history_search_by_public_id(actor_sess):
    target = actor_sess.get(f"{API}/notifications/history").json()["items"][0]
    d = actor_sess.get(f"{API}/notifications/history",
                    params={"q": target["public_id"]}).json()
    assert d["total"] == 1 and d["items"][0]["public_id"] == target["public_id"]
    assert d["filters"]["q"] == target["public_id"]
    STATE["rule_code"] = target.get("rule_code")


def test_212_history_search_by_rule_code_and_message(actor_sess):
    rc = STATE.get("rule_code")
    if rc:
        d = actor_sess.get(f"{API}/notifications/history", params={"q": rc.lower()}).json()
        assert d["total"] >= 1
        assert all(rc.lower() in (n.get("rule_code") or "").lower()
                   or rc.lower() in (n.get("message") or "").lower()
                   or rc.lower() in (n.get("title") or "").lower() for n in d["items"])
    nomatch = actor_sess.get(f"{API}/notifications/history",
                          params={"q": "zzz-tidak-ada-zzz"}).json()
    assert nomatch["total"] == 0 and nomatch["items"] == []


def test_213_history_search_escapes_regex_metacharacters(actor_sess):
    for term in ("(", "[", ".*", "\\", "a{2,"):
        r = actor_sess.get(f"{API}/notifications/history", params={"q": term})
        assert r.status_code == 200, f"regex term {term!r} broke the endpoint: {r.text}"


def test_214_history_date_range(actor_sess):
    today = datetime.now(timezone.utc).date().isoformat()
    wide = actor_sess.get(f"{API}/notifications/history",
                       params={"date_from": "2020-01-01", "date_to": today,
                               "page_size": 100}).json()
    assert wide["total"] == STATE["total"], "wide range must not drop rows"
    past = actor_sess.get(f"{API}/notifications/history",
                       params={"date_to": "1971-01-01"}).json()
    assert past["total"] == 0
    future_from = (datetime.now(timezone.utc) + timedelta(days=2)).date().isoformat()
    empty = actor_sess.get(f"{API}/notifications/history",
                        params={"date_from": future_from}).json()
    assert empty["total"] == 0
    iso = actor_sess.get(f"{API}/notifications/history",
                      params={"date_from": "2020-01-01T00:00:00Z"})
    assert iso.status_code == 200, iso.text


def test_215_history_date_validation(actor_sess):
    bad = actor_sess.get(f"{API}/notifications/history", params={"date_from": "10-2026-01"})
    assert bad.status_code == 400, bad.text
    inverted = actor_sess.get(f"{API}/notifications/history",
                           params={"date_from": "2026-05-01", "date_to": "2026-04-01"})
    assert inverted.status_code == 400, inverted.text


def test_216_history_read_filter_partitions(actor_sess):
    total = actor_sess.get(f"{API}/notifications/history").json()["total"]
    read = actor_sess.get(f"{API}/notifications/history",
                       params={"read": "read", "page_size": 100}).json()
    unread = actor_sess.get(f"{API}/notifications/history",
                         params={"read": "unread", "page_size": 100}).json()
    assert read["total"] + unread["total"] == total
    assert all(n["is_read"] is True for n in read["items"])
    assert all(n["is_read"] is False for n in unread["items"])
    assert read["total"] >= 1, "test_111 should have produced one read notification"
    bad = actor_sess.get(f"{API}/notifications/history", params={"read": "BOGUS"})
    assert bad.status_code == 400, bad.text


def test_217_history_status_and_severity_filters(actor_sess):
    op = actor_sess.get(f"{API}/notifications/history",
                     params={"status": "OPEN", "page_size": 100}).json()
    assert all(n["status"] == "OPEN" for n in op["items"])
    assert actor_sess.get(f"{API}/notifications/history",
                       params={"status": "BOGUS"}).status_code == 400
    crit = actor_sess.get(f"{API}/notifications/history",
                       params={"severity": "CRITICAL", "page_size": 100}).json()
    assert crit["total"] >= 1 and all(n["severity"] == "CRITICAL" for n in crit["items"])
    assert crit["filters"]["severity"] == ["CRITICAL"]
    assert actor_sess.get(f"{API}/notifications/history",
                       params={"severity": "BOGUS"}).status_code == 400


def test_218_history_combined_filters(actor_sess):
    today = datetime.now(timezone.utc).date().isoformat()
    d = actor_sess.get(f"{API}/notifications/history",
                    params={"severity": "CRITICAL", "status": "OPEN", "read": "unread",
                            "date_from": "2020-01-01", "date_to": today,
                            "page": 1, "page_size": 5}).json()
    for n in d["items"]:
        assert n["severity"] == "CRITICAL" and n["status"] == "OPEN" and n["is_read"] is False
    assert d["total"] <= STATE["total"]


# --------------------------------------------------------------------------
# 30x — WARNING severity end-to-end + severity-scoped mark-all-read
# --------------------------------------------------------------------------
def test_301_dispatch_warning_creates_warning_notifications(c8_sess):
    r = c8_sess.post(f"{API}/notifications/dispatch", params={"severities": "WARNING"})
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["severities"] == ["WARNING"]
    if d["critical_alerts"] == 0:
        pytest.skip("no OPEN WARNING alerts in the current demo state")
    assert d["created"] + d["deduplicated"] >= 1
    STATE["warning_dispatched"] = True


def test_302_warning_visible_and_filterable(actor_sess):
    if not STATE.get("warning_dispatched"):
        pytest.skip("no WARNING notifications dispatched")
    w = actor_sess.get(f"{API}/notifications", params={"severity": "WARNING"}).json()
    assert w["count"] >= 1 and all(n["severity"] == "WARNING" for n in w["items"])
    counts = w["severity_counts"]
    assert counts["WARNING"]["total"] >= 1 and counts["CRITICAL"]["total"] >= 1
    h = actor_sess.get(f"{API}/notifications/history",
                    params={"severity": "WARNING", "page_size": 100}).json()
    assert h["total"] >= 1 and all(n["severity"] == "WARNING" for n in h["items"])
    # the CRITICAL feed must be unaffected by the WARNING dispatch
    c = actor_sess.get(f"{API}/notifications", params={"severity": "CRITICAL"}).json()
    assert all(n["severity"] == "CRITICAL" for n in c["items"])
    assert c["count"] == STATE["critical_count"], \
        "WARNING dispatch changed the CRITICAL feed"


def test_303_mark_all_read_respects_severity_scope(actor_sess):
    if not STATE.get("warning_dispatched"):
        pytest.skip("no WARNING notifications dispatched")
    crit_unread_before = actor_sess.get(
        f"{API}/notifications", params={"severity": "CRITICAL"}).json()["severity_counts"]["CRITICAL"]["unread"]
    assert crit_unread_before >= 1, "need unread CRITICAL to prove scoping"
    r = actor_sess.post(f"{API}/notifications/read-all", params={"severity": "WARNING"})
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["severity_filter"] == ["WARNING"]
    assert d["marked"] >= 1 and set(d["by_severity"]) == {"WARNING"}
    counts = actor_sess.get(f"{API}/notifications").json()["severity_counts"]
    assert counts["WARNING"]["unread"] == 0, "scoped mark-all-read did not clear WARNING"
    assert counts["CRITICAL"]["unread"] == crit_unread_before, \
        "scoped mark-all-read leaked into CRITICAL"


def test_304_dispatch_default_stays_critical_only(c8_sess):
    """BL-01 contract: dispatch without params must remain CRITICAL-only and must
    NOT resolve notifications of other severities."""
    r = c8_sess.post(f"{API}/notifications/dispatch")
    assert r.status_code == 200, r.text
    assert r.json()["severities"] == ["CRITICAL"]
    if STATE.get("warning_dispatched"):
        w = c8_sess.get(f"{API}/notifications",
                        params={"severity": "WARNING"}).json()["items"]
        assert any(n["status"] == "OPEN" for n in w), \
            "CRITICAL dispatch wrongly resolved WARNING notifications"


# --------------------------------------------------------------------------
# 40x — mark ALL as read (BL-05)
# --------------------------------------------------------------------------
def test_401_mark_all_read_clears_everything(actor_sess):
    r = actor_sess.post(f"{API}/notifications/read-all")
    assert r.status_code == 200, r.text
    d = r.json()
    assert d["severity_filter"] == []
    assert d["unread_count"] == 0
    after = actor_sess.get(f"{API}/notifications").json()
    assert after["unread_count"] == 0
    assert all(n["is_read"] for n in after["items"])
    counts = after["severity_counts"]
    assert sum(v["unread"] for v in counts.values()) == 0
    STATE["marked_all"] = d["marked"]


def test_402_mark_all_read_is_idempotent(actor_sess):
    r = actor_sess.post(f"{API}/notifications/read-all")
    assert r.status_code == 200, r.text
    assert r.json()["marked"] == 0, "second mark-all-read must be a no-op"
    assert actor_sess.get(f"{API}/notifications").json()["unread_count"] == 0


def test_403_mark_all_read_accepts_body_severity(actor_sess):
    r = actor_sess.post(f"{API}/notifications/read-all", json={"severity": "CRITICAL"})
    assert r.status_code == 200, r.text
    assert r.json()["severity_filter"] == ["CRITICAL"]
    bad = actor_sess.post(f"{API}/notifications/read-all", json={"severity": "BOGUS"})
    assert bad.status_code == 400, bad.text


def test_404_mark_all_read_audited(actor_sess):
    rows = actor_sess.get(f"{API}/audit", params={"action": "notification.read_all"})
    assert rows.status_code == 200, rows.text
    items = rows.json()["items"]
    assert items, "notification.read_all not audited"
    mine = [e for e in items if e.get("actor_email") == ACTOR or e.get("actor") == ACTOR
            or ACTOR in str(e)]
    assert mine, "no notification.read_all audit entry for the acting user"
    payload = str(mine[0])
    assert "marked" in payload


def test_405_unread_only_after_mark_all(actor_sess):
    d = actor_sess.get(f"{API}/notifications", params={"unread_only": "true"}).json()
    assert d["items"] == [] and d["count"] == 0


# --------------------------------------------------------------------------
# 50x — RBAC, geo scope, roster safety
# --------------------------------------------------------------------------
def test_501_rbac_without_notification_view(c9_sess):
    assert c9_sess.get(f"{API}/notifications").status_code == 403
    assert c9_sess.get(f"{API}/notifications/history").status_code == 403
    assert c9_sess.post(f"{API}/notifications/read-all").status_code == 403


def test_502_unauthenticated_rejected():
    assert requests.get(f"{API}/notifications/history", timeout=15).status_code == 401
    assert requests.post(f"{API}/notifications/read-all", timeout=15).status_code == 401


def test_503_dispatch_requires_intelligence_view(actor_sess):
    r = actor_sess.post(f"{API}/notifications/dispatch")
    assert r.status_code == 403, r.text


def test_504_history_is_geo_scoped(c7_sess, c2_sess):
    reg = c7_sess.get(f"{API}/notifications/history", params={"page_size": 100}).json()
    nat = c2_sess.get(f"{API}/notifications/history", params={"page_size": 100}).json()
    assert all(n["region_code"] in ("32", None) for n in reg["items"]), \
        "regional user received out-of-scope notifications"
    assert nat["total"] >= reg["total"], "national scope smaller than regional"
    for n in reg["items"] + nat["items"]:
        assert "target_emails" not in n and "read_by" not in n


def test_505_history_filters_cannot_widen_scope(c7_sess):
    """A filter must only narrow: asking for everything still yields region 32."""
    d = c7_sess.get(f"{API}/notifications/history",
                    params={"severity": "ALL", "status": "ALL", "read": "all",
                            "date_from": "2000-01-01", "page_size": 100}).json()
    assert all(n["region_code"] in ("32", None) for n in d["items"])


# --------------------------------------------------------------------------
# 60x — demo-state restoration
# --------------------------------------------------------------------------
def test_601_restores_critical_only_baseline(actor_sess):
    """Demo baseline = CRITICAL + WARNING severity mix, no INFO, read state clean."""
    removed, cleared = _restore_baseline()
    d = actor_sess.get(f"{API}/notifications").json()
    assert all(n["severity"] in ("CRITICAL", "WARNING") for n in d["items"]), \
        "baseline not restored: unexpected severities remain"
    assert d["severity_counts"]["INFO"]["total"] == 0
    assert d["severity_counts"]["CRITICAL"]["total"] >= 1
    assert d["severity_counts"]["WARNING"]["total"] >= 1, "demo severity mix missing WARNING"
    assert d["unread_count"] >= 1, "c5 read state not cleared"
    assert d["count"] == STATE["unfiltered_count"]
    print(f"baseline restored: removed={removed} read_state_cleared={cleared}")
