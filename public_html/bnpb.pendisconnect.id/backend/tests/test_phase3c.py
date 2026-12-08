"""WARLOG Phase 3 backend tests — BL-03 (admin-configurable alert thresholds).

Covers:
  * TestAlertConfigRead        — GET /api/alerts/rules/config (shape, defaults, RBAC read)
  * TestAlertConfigValidation  — band sanity, range, unknown rule, non-numeric
  * TestAlertConfigRBAC        — only alert.configure holders (C1/C2/superadmin) may write
  * TestAlertConfigLifecycle   — versioning, audit before/after, reversibility
  * TestAlertConfigEffect      — evaluate() uses live thresholds, INFO band, NotificationBell integration
  * TestAlertConfigRestore     — restores defaults so other suites stay deterministic
"""
import os

import pytest
import requests

BASE_URL = os.environ.get("REACT_APP_BACKEND_URL", "").rstrip("/")
API = f"{BASE_URL}/api"

ADMIN = (os.environ.get("ADMIN_EMAIL", "arieftrisula@gmail.com"), "Warlog#Admin2026")
DEMO_PW = "Warlog#2026"

# cutover-invariant defaults (original constants)
DEFAULTS = {
    "STOCK_SHORTAGE": {"critical": 40, "warning": 70, "info": None},
    "WAREHOUSE_READINESS": {"critical": 55, "warning": 65, "info": None},
    "RISK_OPEN": {"critical": 80, "warning": 70, "info": None},
}


def _login_ok(email, password):
    s = requests.Session()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    assert r.status_code == 200, f"login failed for {email}: {r.status_code} {r.text}"
    return s


@pytest.fixture(scope="module")
def admin_sess():
    return _login_ok(*ADMIN)


@pytest.fixture(scope="module")
def c1_sess():
    return _login_ok("c1@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c2_sess():
    return _login_ok("c2@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c3_sess():
    return _login_ok("c3@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c7_sess():
    return _login_ok("c7@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c9_sess():
    return _login_ok("c9@warlog.go.id", DEMO_PW)


def _rule(items, code):
    return next(r for r in items if r["code"] == code)


# =====================================================================
class TestAlertConfigRead:
    def test_get_shape(self, c3_sess):
        """intelligence.view holders can read the config (transparency)."""
        r = c3_sess.get(f"{API}/alerts/rules/config")
        assert r.status_code == 200, r.text
        data = r.json()
        assert len(data["items"]) == 3
        for it in data["items"]:
            for k in ("code", "name", "kind", "unit", "thresholds", "desc", "version", "history"):
                assert k in it, f"missing {k}"
            assert it["version"] >= 1

    def test_defaults_seeded(self, admin_sess):
        """Cutover-invariant: untouched rules still carry the original constants."""
        items = admin_sess.get(f"{API}/alerts/rules/config").json()["items"]
        # WAREHOUSE_READINESS + RISK_OPEN were not modified by this suite
        for code in ("WAREHOUSE_READINESS", "RISK_OPEN"):
            th = _rule(items, code)["thresholds"]
            assert th == DEFAULTS[code], f"{code} defaults drifted: {th}"

    def test_c9_cannot_read(self, c9_sess):
        """C9 lacks intelligence.view → 403 even for read."""
        r = c9_sess.get(f"{API}/alerts/rules/config")
        assert r.status_code == 403, r.text


class TestAlertConfigRBAC:
    def test_c3_cannot_update(self, c3_sess):
        """C3 has intelligence.view but NOT alert.configure (L2) → 403."""
        r = c3_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "STOCK_SHORTAGE",
                              "thresholds": {"critical": 30, "warning": 60}})
        assert r.status_code == 403, r.text

    def test_c7_cannot_update(self, c7_sess):
        r = c7_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "RISK_OPEN",
                              "thresholds": {"critical": 90, "warning": 75}})
        assert r.status_code == 403, r.text

    def test_unauthenticated_401(self):
        r = requests.put(f"{API}/alerts/rules/config",
                         json={"rule_code": "RISK_OPEN",
                               "thresholds": {"critical": 90, "warning": 75}}, timeout=15)
        assert r.status_code == 401, r.text


class TestAlertConfigValidation:
    def test_unknown_rule_404(self, c2_sess):
        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "NO_SUCH_RULE",
                              "thresholds": {"critical": 10, "warning": 20}})
        assert r.status_code == 404, r.text

    def test_below_kind_requires_critical_less_than_warning(self, c2_sess):
        """STOCK_SHORTAGE is 'below': critical=80 > warning=50 is nonsensical → 400."""
        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "STOCK_SHORTAGE",
                              "thresholds": {"critical": 80, "warning": 50}})
        assert r.status_code == 400, r.text

    def test_above_kind_requires_critical_greater_than_warning(self, c2_sess):
        """RISK_OPEN is 'at_or_above': critical=60 < warning=75 is nonsensical → 400."""
        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "RISK_OPEN",
                              "thresholds": {"critical": 60, "warning": 75}})
        assert r.status_code == 400, r.text

    def test_out_of_range_400(self, c2_sess):
        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "STOCK_SHORTAGE",
                              "thresholds": {"critical": -5, "warning": 70}})
        assert r.status_code == 400, r.text
        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "STOCK_SHORTAGE",
                              "thresholds": {"critical": 30, "warning": 150}})
        assert r.status_code == 400, r.text

    def test_non_numeric_400(self, c2_sess):
        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "STOCK_SHORTAGE",
                              "thresholds": {"critical": "abc", "warning": 70}})
        assert r.status_code == 400, r.text

    def test_info_band_ordering_400(self, c2_sess):
        """Below-kind: INFO must be above WARNING (info=50 < warning=60 → 400)."""
        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "STOCK_SHORTAGE",
                              "thresholds": {"critical": 30, "warning": 60, "info": 50}})
        assert r.status_code == 400, r.text


class TestAlertConfigLifecycle:
    def test_c1_can_update_and_versions(self, c1_sess, admin_sess):
        """C1 (L1) updates RISK_OPEN → new version, before/after echoed."""
        before = _rule(admin_sess.get(f"{API}/alerts/rules/config").json()["items"],
                       "RISK_OPEN")
        r = c1_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "RISK_OPEN",
                              "thresholds": {"critical": 85, "warning": 72},
                              "note": "Uji BL-03 lifecycle"})
        assert r.status_code == 200, r.text
        data = r.json()
        assert data["config"]["version"] == before["version"] + 1
        assert data["config"]["previous_version"] == before["version"]
        assert data["config"]["updated_by"] == "c1@warlog.go.id"
        assert data["before"]["critical"] == before["thresholds"]["critical"]
        assert data["after"] == {"critical": 85.0, "warning": 72.0, "info": None}
        # PUT response carries the immediate re-evaluation + notification refresh
        assert "evaluation" in data and "generated" in data["evaluation"]
        assert "notifications" in data and "created" in data["notifications"]

    def test_history_grows(self, admin_sess):
        items = admin_sess.get(f"{API}/alerts/rules/config").json()["items"]
        rk = _rule(items, "RISK_OPEN")
        versions = [h["version"] for h in rk["history"]]
        assert versions == sorted(versions, reverse=True), versions
        assert len(versions) >= 2
        assert any(h["updated_by"] == "c1@warlog.go.id" for h in rk["history"])

    def test_audit_has_before_after(self, admin_sess):
        rows = admin_sess.get(f"{API}/audit").json().get("items", [])
        entries = [r for r in rows if r.get("action") == "alert.config.update"
                   and r.get("entity_id") == "RISK_OPEN"]
        assert entries, "alert.config.update not audited"
        latest = entries[0]  # audit list is seq-desc
        extra = latest.get("extra") or {}
        assert "before" in extra and "after" in extra and "version" in extra
        assert extra["after"]["critical"] == 85.0

    def test_reversible(self, c2_sess, admin_sess):
        """Change can be rolled back by writing the defaults as a NEW version."""
        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "RISK_OPEN",
                              "thresholds": {"critical": 80, "warning": 70},
                              "note": "Kembalikan bawaan (reversibilitas)"})
        assert r.status_code == 200, r.text
        assert r.json()["after"] == {"critical": 80.0, "warning": 70.0, "info": None}
        items = admin_sess.get(f"{API}/alerts/rules/config").json()["items"]
        assert _rule(items, "RISK_OPEN")["thresholds"] == DEFAULTS["RISK_OPEN"]


class TestAlertConfigEffect:
    def test_evaluate_uses_live_thresholds_and_info_band(self, c2_sess, c3_sess):
        """Enable INFO band on STOCK_SHORTAGE → INFO alerts appear; tighter bands
        reduce CRITICAL alerts. Then NotificationBell integration stays deduplicated."""
        base = c3_sess.get(f"{API}/alerts").json()["by_severity"]
        assert "INFO" not in base or base["INFO"] == 0

        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "STOCK_SHORTAGE",
                              "thresholds": {"critical": 30, "warning": 60, "info": 90},
                              "note": "Uji efek threshold"})
        assert r.status_code == 200, r.text

        after = c3_sess.get(f"{API}/alerts").json()["by_severity"]
        # INFO band (ratio < 90%) now produces INFO alerts
        assert after.get("INFO", 0) > 0, f"INFO band had no effect: {after}"
        # tighter critical band (40→30) can only reduce or keep CRITICAL count
        assert after.get("CRITICAL", 0) <= base.get("CRITICAL", 0), (base, after)

        # NotificationBell integration: the PUT already dispatched; re-dispatch is idempotent
        n1 = c3_sess.get(f"{API}/notifications").json()["count"]
        d2 = c3_sess.post(f"{API}/notifications/dispatch").json()
        assert d2["created"] == 0, d2
        n2 = c3_sess.get(f"{API}/notifications").json()["count"]
        assert n2 == n1, (n1, n2)

    def test_rules_catalogue_reflects_live_thresholds(self, c3_sess):
        rules = c3_sess.get(f"{API}/alerts").json()["rules"]
        stock = _rule(rules, "STOCK_SHORTAGE")
        assert stock["thresholds"] == {"critical": 30.0, "warning": 60.0, "info": 90.0}
        assert "90" in stock["desc"], stock["desc"]


class TestAlertConfigRestore:
    def test_restore_defaults(self, c2_sess, admin_sess):
        """Leave the system on cutover defaults so other suites stay deterministic."""
        r = c2_sess.put(f"{API}/alerts/rules/config",
                        json={"rule_code": "STOCK_SHORTAGE",
                              "thresholds": {"critical": 40, "warning": 70},
                              "note": "Restore defaults pasca uji"})
        assert r.status_code == 200, r.text
        items = admin_sess.get(f"{API}/alerts/rules/config").json()["items"]
        for code, default in DEFAULTS.items():
            th = _rule(items, code)["thresholds"]
            assert th == default, f"{code} not restored: {th}"
        # final evaluation reflects defaults again
        final = admin_sess.post(f"{API}/alerts/evaluate").json()["by_severity"]
        assert final.get("INFO", 0) == 0, f"INFO band still active: {final}"
        assert final.get("CRITICAL", 0) > 0
