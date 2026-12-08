"""WARLOG Phase 2 backend tests — stock backbone, workflow, map, dashboard integration, RBAC."""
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
    assert r.status_code == 200, f"login failed for {email}: {r.status_code} {r.text}"
    return s


@pytest.fixture(scope="module")
def admin_sess():
    return _login(*ADMIN)


@pytest.fixture(scope="module")
def c5_sess():
    return _login("c5@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c7_sess():
    return _login("c7@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c3_sess():
    return _login("c3@warlog.go.id", DEMO_PW)


# --- STOCK BACKBONE ---
# --- deterministic stock slots -------------------------------------------------
# Several suites mutate stock in the same Jawa Barat warehouse. pytest runs with
# xdist (--dist loadscope), so different classes/modules execute concurrently and
# absolute balance assertions race if they share an item. Each scope therefore
# reserves its OWN item ("slot"); TENDA is excluded because the Phase-3/5 AI &
# workflow suites use it explicitly.
def _stock_slot(bals, slot):
    rows = sorted([b for b in bals if b["item_sku"] != "TENDA"], key=lambda b: b["item_sku"])
    assert rows, "no balances"
    return rows[slot % len(rows)]


class TestStock:
    def test_admin_can_list_balances(self, admin_sess):
        r = admin_sess.get(f"{API}/stock/balances")
        assert r.status_code == 200
        d = r.json()
        assert d["count"] > 0
        b = d["items"][0]
        for k in ["qty_on_hand", "qty_reserved", "qty_available", "standard", "fulfillment_pct", "warehouse_id", "item_sku"]:
            assert k in b, f"missing {k}"

    def test_stock_in_increases_available(self, admin_sess):
        # pick jabar warehouse
        wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
        jabar = next((w for w in wh if str(w["region_code"]).startswith("32")), wh[0])
        wid = jabar["public_id"]
        bals = admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
        assert bals, "no balances"
        target = _stock_slot(bals, 0)          # slot 0 = this test only
        sku = target["item_sku"]
        before = target["qty_on_hand"]
        r = admin_sess.post(f"{API}/stock/in", json={"warehouse_id": wid, "item_sku": sku, "qty": 5, "note": "TEST_in"})
        assert r.status_code == 200, r.text
        after = admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
        row = next(b for b in after if b["item_sku"] == sku)
        assert row["qty_on_hand"] == before + 5
        # transaction appended
        tx = admin_sess.get(f"{API}/stock/transactions", params={"warehouse_id": wid}).json()["items"]
        assert any(t["type"] == "IN" and t["item_sku"] == sku and t["qty"] == 5 for t in tx)

    def test_stock_out_reduces_and_over_out_rejected(self, admin_sess):
        wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
        jabar = next((w for w in wh if str(w["region_code"]).startswith("32")), wh[0])
        wid = jabar["public_id"]
        bals = admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
        target = _stock_slot(bals, 1)          # slot 1 = this test only
        sku = target["item_sku"]
        avail = target["qty_available"]

        def _row():
            return next(b for b in admin_sess.get(f"{API}/stock/balances",
                                                  params={"warehouse_id": wid}).json()["items"]
                        if b["item_sku"] == sku)

        # over-out rejected — balance must be untouched by the failed attempt
        before = _row()["qty_on_hand"]
        r = admin_sess.post(f"{API}/stock/out", json={"warehouse_id": wid, "item_sku": sku, "qty": avail + 100000})
        assert r.status_code == 400, r.text
        assert _row()["qty_on_hand"] == before, "balance changed on failed OUT"
        # valid out — re-snapshot right before the mutation, because other suites
        # (and other pytest-xdist workers) may move this warehouse+sku concurrently
        before = _row()["qty_on_hand"]
        r = admin_sess.post(f"{API}/stock/out", json={"warehouse_id": wid, "item_sku": sku, "qty": 3, "note": "TEST_out"})
        assert r.status_code == 200, r.text
        assert _row()["qty_on_hand"] == before - 3

    def test_c5_scope_restricted(self, c5_sess, admin_sess):
        # find a warehouse outside region 32
        all_wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
        outside = next((w for w in all_wh if not str(w["region_code"]).startswith("32")), None)
        assert outside, "no outside-32 warehouse in seed"
        r = c5_sess.post(f"{API}/stock/in", json={"warehouse_id": outside["public_id"],
                                                   "item_sku": "SKU-BERAS-25", "qty": 1})
        assert r.status_code == 404, r.text
        # inside is allowed (need a jabar wh + item)
        jbr = next(w for w in all_wh if str(w["region_code"]).startswith("32"))
        bals = c5_sess.get(f"{API}/stock/balances", params={"warehouse_id": jbr["public_id"]}).json()["items"]
        assert bals
        r = c5_sess.post(f"{API}/stock/in", json={"warehouse_id": jbr["public_id"],
                                                    "item_sku": _stock_slot(bals, 1)["item_sku"], "qty": 1, "note": "TEST_c5"})
        assert r.status_code == 200, r.text


# --- FULL WORKFLOW ---
@pytest.fixture(scope="module")
def workflow_ids(admin_sess):
    """Runs full workflow once; other tests validate state transitions."""
    wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
    jbr = next(w for w in wh if str(w["region_code"]).startswith("32"))
    bals = admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": jbr["public_id"]}).json()["items"]
    line_item = _stock_slot(bals, 2)           # slot 2 = workflow chain
    # Create demand
    body = {
        "region_code": "32", "priority": "HIGH",
        "lines": [{"item_sku": line_item["item_sku"], "item_name": line_item["item_name"], "qty_requested": 2}],
        "note": "TEST_wf",
    }
    r = admin_sess.post(f"{API}/demand", json=body)
    assert r.status_code == 200, r.text
    demand = r.json()
    return {"demand": demand, "wh": jbr, "line": line_item}


class TestWorkflow:
    def test_create_demand_submitted(self, workflow_ids):
        assert workflow_ids["demand"]["status"] == "SUBMITTED"

    def test_verify(self, admin_sess, workflow_ids):
        did = workflow_ids["demand"]["public_id"]
        r = admin_sess.post(f"{API}/demand/{did}/verify")
        assert r.status_code == 200, r.text
        assert r.json()["status"] == "VERIFIED"
        # already-verified guard
        r2 = admin_sess.post(f"{API}/demand/{did}/verify")
        assert r2.status_code == 400

    def test_create_allocation_and_reserve_on_approve(self, admin_sess, workflow_ids):
        did = workflow_ids["demand"]["public_id"]
        wid = workflow_ids["wh"]["public_id"]
        sku = workflow_ids["line"]["item_sku"]
        before = next(b for b in admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
                      if b["item_sku"] == sku)
        body = {"demand_id": did, "source_warehouse_id": wid,
                "lines": [{"item_sku": sku, "item_name": workflow_ids["line"]["item_name"], "qty": 2}]}
        r = admin_sess.post(f"{API}/allocation", json=body)
        assert r.status_code == 200, r.text
        alc = r.json()
        assert alc["status"] == "PROPOSED"
        workflow_ids["allocation"] = alc
        # demand -> ALLOCATED
        d = next(x for x in admin_sess.get(f"{API}/demand").json()["items"] if x["public_id"] == did)
        assert d["status"] == "ALLOCATED"
        # approve
        r = admin_sess.post(f"{API}/allocation/{alc['public_id']}/approve")
        assert r.status_code == 200, r.text
        assert r.json()["status"] == "APPROVED"
        # reserved increased
        after = next(b for b in admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
                     if b["item_sku"] == sku)
        assert after["qty_reserved"] == before["qty_reserved"] + 2
        # already-approved guard
        r2 = admin_sess.post(f"{API}/allocation/{alc['public_id']}/approve")
        assert r2.status_code == 400

    def test_shipment_full_flow(self, admin_sess, workflow_ids):
        alc_id = workflow_ids["allocation"]["public_id"]
        wid = workflow_ids["wh"]["public_id"]
        sku = workflow_ids["line"]["item_sku"]
        r = admin_sess.post(f"{API}/shipment", json={"allocation_id": alc_id})
        assert r.status_code == 200, r.text
        shp = r.json()
        assert shp["status"] == "PLANNED"
        sid = shp["public_id"]
        # pod on not-DELIVERED
        r = admin_sess.post(f"{API}/shipment/{sid}/pod", json={"received_by": "X"})
        assert r.status_code == 400
        # snapshot immediately before dispatch: other suites/workers may move stock
        # for this warehouse+sku concurrently, so the delta must be measured tightly
        before = next(b for b in admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
                      if b["item_sku"] == sku)
        # dispatch
        r = admin_sess.post(f"{API}/shipment/{sid}/dispatch")
        assert r.status_code == 200, r.text
        assert r.json()["status"] == "IN_TRANSIT"
        after = next(b for b in admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
                     if b["item_sku"] == sku)
        assert after["qty_on_hand"] == before["qty_on_hand"] - 2
        assert after["qty_reserved"] == before["qty_reserved"] - 2
        # dispatch again should fail
        r = admin_sess.post(f"{API}/shipment/{sid}/dispatch")
        assert r.status_code == 400
        # deliver
        r = admin_sess.post(f"{API}/shipment/{sid}/deliver")
        assert r.status_code == 200
        assert r.json()["status"] == "DELIVERED"
        # pod
        r = admin_sess.post(f"{API}/shipment/{sid}/pod", json={"received_by": "Kepala Desa TEST"})
        assert r.status_code == 200
        assert r.json()["status"] == "CONFIRMED"
        # close demand
        did = workflow_ids["demand"]["public_id"]
        r = admin_sess.post(f"{API}/demand/{did}/close")
        assert r.status_code == 200, r.text
        assert r.json()["status"] == "CLOSED"

    def test_audit_has_phase2_actions(self, admin_sess):
        """Audit coverage of the whole Phase-2 chain.

        Lives inside TestWorkflow (not a separate class) so pytest-xdist
        --dist loadscope runs it on the same worker AFTER the flow above has
        produced the actions; and it queries per-action so the assertion is not
        limited by the /api/audit recency window."""
        expected = {"stock.in", "stock.out", "demand.create", "demand.verify",
                    "allocation.approve", "shipment.dispatch", "shipment.pod"}
        missing = set()
        for action in sorted(expected):
            rows = admin_sess.get(f"{API}/audit", params={"action": action, "limit": 1}).json()["items"]
            if not rows:
                missing.add(action)
        assert not missing, f"missing audit actions: {missing}"


# --- RBAC ---
class TestWorkflowRBAC:
    def test_c7_can_create_demand_no_verify(self, c7_sess):
        body = {"region_code": "32", "priority": "NORMAL",
                "lines": [{"item_sku": "SKU-BERAS-25", "item_name": "Beras 25kg", "qty_requested": 1}],
                "note": "TEST_c7"}
        r = c7_sess.post(f"{API}/demand", json=body)
        assert r.status_code == 200, r.text
        did = r.json()["public_id"]
        # c7 has no demand.verify perm -> 403
        r = c7_sess.post(f"{API}/demand/{did}/verify")
        assert r.status_code == 403
        # c7 has no allocation.approve -> pick any allocation id, should still 403 by perm
        r = c7_sess.post(f"{API}/allocation/ALC-2026-001/approve")
        assert r.status_code == 403

    def test_c3_cannot_approve_allocation(self, c3_sess):
        r = c3_sess.post(f"{API}/allocation/ALC-2026-001/approve")
        assert r.status_code == 403

    def test_c7_geo_scope_on_demands(self, c7_sess, admin_sess):
        # create out-of-scope demand via admin (region 35)
        body = {"region_code": "35", "priority": "NORMAL",
                "lines": [{"item_sku": "SKU-BERAS-25", "item_name": "Beras 25kg", "qty_requested": 1}],
                "note": "TEST_reg35"}
        r = admin_sess.post(f"{API}/demand", json=body)
        assert r.status_code == 200, r.text
        oos_id = r.json()["public_id"]
        # c7 must not see it
        items = c7_sess.get(f"{API}/demand").json()["items"]
        assert all(x["public_id"] != oos_id for x in items)
        for x in items:
            assert str(x["region_code"]).startswith("32"), x


# --- MAP ---
class TestMap:
    def test_admin_map_features(self, admin_sess):
        r = admin_sess.get(f"{API}/map/features")
        assert r.status_code == 200, r.text
        d = r.json()
        for k in ["warehouses", "events", "routes", "region_readiness"]:
            assert k in d
        assert len(d["warehouses"]) > 0

    def test_c7_map_scoped(self, c7_sess):
        d = c7_sess.get(f"{API}/map/features").json()
        for w in d["warehouses"]:
            assert str(w["region_code"]).startswith("32")
        for e in d["events"]:
            assert str(e["region_code"]).startswith("32")


# --- DASHBOARD live integration ---
class TestDashboardLive:
    def test_dashboard_uses_live_balances(self, admin_sess):
        d = admin_sess.get(f"{API}/dashboard/national").json()
        assert "inventory_availability_pct" in d["kpis"]
        assert isinstance(d["kpis"]["critical_shortages_count"], int)
        assert isinstance(d["kpis"]["active_distributions"], int)


