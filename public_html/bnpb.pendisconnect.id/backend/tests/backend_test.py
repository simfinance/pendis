"""WARLOG Phase 1 backend tests — auth, RBAC, geo scope, mode, dashboard, audit."""
import os
import pytest
import requests

BASE_URL = os.environ.get("REACT_APP_BACKEND_URL", "https://github-pull-request.preview.emergentagent.com").rstrip("/")
API = f"{BASE_URL}/api"

ADMIN = ("arieftrisula@gmail.com", "Warlog#Admin2026")
DEMO_PW = "Warlog#2026"


def _login(email, password):
    s = requests.Session()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    return s, r


# --- Auth ---
class TestAuth:
    def test_admin_login_success(self):
        s, r = _login(*ADMIN)
        assert r.status_code == 200, r.text
        d = r.json()
        assert d["email"] == ADMIN[0]
        assert d["is_superadmin"] is True
        assert d["cluster"] == "C2"
        assert "dashboard.view" in d["permissions"]
        assert "mode.manage" in d["permissions"]
        assert "admin.view" in d["permissions"]
        assert "audit.view" in d["permissions"]
        # cookies set
        assert "access_token" in s.cookies

    def test_wrong_password_fails(self):
        _, r = _login(ADMIN[0], "wrongpassword")
        assert r.status_code == 401
        assert "salah" in r.json().get("detail", "").lower() or "email" in r.json().get("detail", "").lower()

    def test_me_requires_auth(self):
        r = requests.get(f"{API}/auth/me", timeout=15)
        assert r.status_code == 401

    def test_me_returns_principal(self):
        s, _ = _login(*ADMIN)
        r = s.get(f"{API}/auth/me")
        assert r.status_code == 200
        assert r.json()["email"] == ADMIN[0]

    def test_logout(self):
        s, _ = _login(*ADMIN)
        r = s.post(f"{API}/auth/logout")
        assert r.status_code == 200


# --- Dashboard + scope ---
class TestDashboardAndScope:
    def test_admin_national_dashboard(self):
        s, _ = _login(*ADMIN)
        r = s.get(f"{API}/dashboard/national")
        assert r.status_code == 200
        d = r.json()
        # KPI keys
        for k in ["active_disasters_count", "critical_shortages_count",
                  "inventory_availability_pct", "equipment_readiness_pct",
                  "warehouse_readiness_pct", "active_distributions",
                  "critical_risks_count", "nlri_score"]:
            assert k in d["kpis"], f"missing kpi {k}"
        assert "know" in d and "decide" in d and "do" in d
        assert isinstance(d["nlri_dimensions"], list)
        assert len(d["nlri_dimensions"]) > 0
        assert d["scope_label"].lower().startswith("nasional")

    def test_c7_regional_scope_jabar(self):
        s, r = _login("c7@warlog.go.id", DEMO_PW)
        assert r.status_code == 200
        d = s.get(f"{API}/dashboard/national").json()
        assert d["scope_label"] in ("Provinsi: Jawa Barat", "Provinsi Jawa Barat"), d["scope_label"]
        # warehouses must all be in region 32
        wh = s.get(f"{API}/resources/warehouses").json()["items"]
        assert len(wh) > 0
        for w in wh:
            assert str(w.get("region_code", "")).startswith("32"), w

    def test_c7_data_smaller_than_admin(self):
        s_admin, _ = _login(*ADMIN)
        s_c7, _ = _login("c7@warlog.go.id", DEMO_PW)
        admin_wh = s_admin.get(f"{API}/resources/warehouses").json()["count"]
        c7_wh = s_c7.get(f"{API}/resources/warehouses").json()["count"]
        assert c7_wh <= admin_wh
        # Admin has data outside region 32 (should be more overall)
        assert admin_wh >= c7_wh


# --- Navigation ---
class TestNavigation:
    def test_admin_nav_includes_admin_audit(self):
        s, _ = _login(*ADMIN)
        d = s.get(f"{API}/navigation?mode=NORMAL").json()
        routes = {i["route"] for g in d["groups"] for i in g["items"]}
        assert "/administrasi" in routes
        assert "/audit" in routes
        assert "/dashboard" in routes

    def test_c5_reduced_nav(self):
        s, _ = _login("c5@warlog.go.id", DEMO_PW)
        d = s.get(f"{API}/navigation?mode=NORMAL").json()
        routes = {i["route"] for g in d["groups"] for i in g["items"]}
        # Reduced: dashboard, inventaris, gudang, distribusi
        assert "/dashboard" in routes
        assert "/inventaris" in routes
        assert "/gudang" in routes
        assert "/distribusi" in routes
        # NOT
        assert "/administrasi" not in routes
        assert "/audit" not in routes
        assert "/alokasi" not in routes

    def test_c10_sees_audit(self):
        s, _ = _login("c10@warlog.go.id", DEMO_PW)
        d = s.get(f"{API}/navigation?mode=NORMAL").json()
        routes = {i["route"] for g in d["groups"] for i in g["items"]}
        assert "/audit" in routes

    def test_disaster_mode_priority(self):
        s, _ = _login(*ADMIN)
        d = s.get(f"{API}/navigation?mode=DISASTER").json()
        assert d["mode"] == "DISASTER"
        assert "/operasi" in d["priority_routes"]
        assert "/distribusi" in d["priority_routes"]


# --- RBAC 403s + mode change ---
class TestAuthz:
    def test_c5_cannot_access_admin_users(self):
        s, _ = _login("c5@warlog.go.id", DEMO_PW)
        r = s.get(f"{API}/admin/users")
        assert r.status_code == 403

    def test_c5_cannot_access_audit(self):
        s, _ = _login("c5@warlog.go.id", DEMO_PW)
        r = s.get(f"{API}/audit")
        assert r.status_code == 403

    def test_c5_cannot_change_mode(self):
        s, _ = _login("c5@warlog.go.id", DEMO_PW)
        r = s.post(f"{API}/mode", json={"mode": "DISASTER", "scope": "national"})
        assert r.status_code == 403

    def test_c10_cannot_change_mode(self):
        s, _ = _login("c10@warlog.go.id", DEMO_PW)
        r = s.post(f"{API}/mode", json={"mode": "DISASTER", "scope": "national"})
        assert r.status_code == 403

    def test_admin_can_change_mode(self):
        s, _ = _login(*ADMIN)
        r = s.post(f"{API}/mode", json={"mode": "ALERT", "scope": "national"})
        assert r.status_code == 200, r.text
        assert r.json()["mode"] == "ALERT"
        # Reset back to NORMAL for repeatability
        s.post(f"{API}/mode", json={"mode": "NORMAL", "scope": "national"})

    def test_admin_users_list(self):
        s, _ = _login(*ADMIN)
        r = s.get(f"{API}/admin/users")
        assert r.status_code == 200
        d = r.json()
        assert d["count"] >= 10
        assert not any("password_hash" in u for u in d["items"])


# --- Audit trail ---
class TestAudit:
    def test_audit_records_login(self):
        s, _ = _login(*ADMIN)
        r = s.get(f"{API}/audit")
        assert r.status_code == 200
        actions = [e["action"] for e in r.json()["items"]]
        assert "auth.login" in actions


# --- Module resources ---
class TestResources:
    @pytest.mark.parametrize("name", ["warehouses", "equipment", "events", "risks", "alerts"])
    def test_resource_admin(self, name):
        s, _ = _login(*ADMIN)
        r = s.get(f"{API}/resources/{name}")
        assert r.status_code == 200
        d = r.json()
        assert "items" in d
        assert d["is_demo"] is True
