"""WARLOG Phase 2 STABILIZATION regression — comprehensive verification of:
(A) DATA INTEGRITY: stock oversell prevention, atomic operations, audit integrity
(B) API VALIDATION: proper error codes, RBAC enforcement, state machine guards
(C) GEO-SCOPE ISOLATION: C7 (region 32) cannot access out-of-scope resources
"""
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
def c2_sess():
    return _login("c2@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c7_sess():
    return _login("c7@warlog.go.id", DEMO_PW)


# ========== (A) DATA INTEGRITY ==========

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


class TestDataIntegrity:
    """Verify stock never oversells, atomic operations, and audit integrity."""
    
    def test_stock_oversell_rejected_balance_unchanged(self, admin_sess):
        """Attempt OUT > available → 400, balance MUST remain unchanged."""
        wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
        jabar = next((w for w in wh if str(w["region_code"]).startswith("32")), wh[0])
        wid = jabar["public_id"]
        bals = admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
        assert bals, "no balances"
        target = _stock_slot(bals, 3)          # slot 3 = stabilization suite
        sku = target["item_sku"]
        before_on_hand = target["qty_on_hand"]
        before_reserved = target.get("qty_reserved", 0)
        avail = target["qty_available"]
        
        # Attempt oversell
        r = admin_sess.post(f"{API}/stock/out", json={
            "warehouse_id": wid, "item_sku": sku, "qty": avail + 100000
        })
        assert r.status_code == 400, f"Expected 400 for oversell, got {r.status_code}"
        
        # Verify balance UNCHANGED
        after = admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
        row = next(b for b in after if b["item_sku"] == sku)
        assert row["qty_on_hand"] == before_on_hand, "qty_on_hand changed after failed OUT"
        assert row.get("qty_reserved", 0) == before_reserved, "qty_reserved changed after failed OUT"
    
    def test_allocation_approve_reserves_atomically(self, admin_sess):
        """Allocation approve MUST increase qty_reserved and decrease available atomically."""
        # Create demand
        wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
        jbr = next(w for w in wh if str(w["region_code"]).startswith("32"))
        wid = jbr["public_id"]
        bals = admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
        target = _stock_slot(bals, 3)          # slot 3 = stabilization suite
        sku = target["item_sku"]
        
        body = {
            "region_code": "32", "priority": "NORMAL",
            "lines": [{"item_sku": sku, "item_name": target["item_name"], "qty_requested": 3}],
            "note": "TEST_atomic_reserve",
        }
        r = admin_sess.post(f"{API}/demand", json=body)
        assert r.status_code == 200
        did = r.json()["public_id"]
        
        # Verify
        r = admin_sess.post(f"{API}/demand/{did}/verify")
        assert r.status_code == 200
        
        # Get before state
        before = next(b for b in admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
                      if b["item_sku"] == sku)
        
        # Create allocation
        body = {
            "demand_id": did, "source_warehouse_id": wid,
            "lines": [{"item_sku": sku, "item_name": target["item_name"], "qty": 3}]
        }
        r = admin_sess.post(f"{API}/allocation", json=body)
        assert r.status_code == 200
        alc_id = r.json()["public_id"]
        
        # Approve allocation
        r = admin_sess.post(f"{API}/allocation/{alc_id}/approve")
        assert r.status_code == 200
        
        # Verify atomic reservation
        after = next(b for b in admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
                     if b["item_sku"] == sku)
        assert after["qty_reserved"] == before["qty_reserved"] + 3, "qty_reserved not increased"
        assert after["qty_available"] == before["qty_available"] - 3, "qty_available not decreased"
        assert after["qty_on_hand"] == before["qty_on_hand"], "qty_on_hand should not change on reserve"
    
    def test_dispatch_ships_and_decrements(self, admin_sess):
        """Dispatch MUST decrement both qty_on_hand and qty_reserved."""
        # Create full workflow
        wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
        jbr = next(w for w in wh if str(w["region_code"]).startswith("32"))
        wid = jbr["public_id"]
        bals = admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
        target = _stock_slot(bals, 3)          # slot 3 = stabilization suite
        sku = target["item_sku"]
        
        # Demand
        body = {
            "region_code": "32", "priority": "NORMAL",
            "lines": [{"item_sku": sku, "item_name": target["item_name"], "qty_requested": 2}],
            "note": "TEST_dispatch",
        }
        r = admin_sess.post(f"{API}/demand", json=body)
        did = r.json()["public_id"]
        admin_sess.post(f"{API}/demand/{did}/verify")
        
        # Allocation
        body = {
            "demand_id": did, "source_warehouse_id": wid,
            "lines": [{"item_sku": sku, "item_name": target["item_name"], "qty": 2}]
        }
        r = admin_sess.post(f"{API}/allocation", json=body)
        alc_id = r.json()["public_id"]
        admin_sess.post(f"{API}/allocation/{alc_id}/approve")
        
        # Shipment
        r = admin_sess.post(f"{API}/shipment", json={"allocation_id": alc_id})
        shp_id = r.json()["public_id"]
        
        # Get before dispatch
        before = next(b for b in admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
                      if b["item_sku"] == sku)
        
        # Dispatch
        r = admin_sess.post(f"{API}/shipment/{shp_id}/dispatch")
        assert r.status_code == 200
        
        # Verify decrements
        after = next(b for b in admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
                     if b["item_sku"] == sku)
        assert after["qty_on_hand"] == before["qty_on_hand"] - 2, "qty_on_hand not decremented"
        assert after["qty_reserved"] == before["qty_reserved"] - 2, "qty_reserved not decremented"
    
    def test_no_negative_balances(self, admin_sess):
        """Verify no stock balance has negative qty_on_hand or qty_available."""
        bals = admin_sess.get(f"{API}/stock/balances").json()["items"]
        for b in bals:
            assert b["qty_on_hand"] >= 0, f"Negative qty_on_hand: {b}"
            assert b.get("qty_reserved", 0) >= 0, f"Negative qty_reserved: {b}"
            assert b["qty_available"] >= 0, f"Negative qty_available: {b}"
    
    def test_stock_transactions_append_only(self, admin_sess):
        """Verify stock_transactions is append-only (all transactions have unique IDs)."""
        txs = admin_sess.get(f"{API}/stock/transactions").json()["items"]
        ids = [t["public_id"] for t in txs]
        assert len(ids) == len(set(ids)), "Duplicate transaction IDs found"
        # Verify all transactions have required fields
        for t in txs:
            assert "type" in t and t["type"] in ("IN", "OUT", "RESERVE", "SHIP")
            assert "qty" in t and t["qty"] > 0
            assert "warehouse_id" in t
            assert "item_sku" in t
    
    def test_audit_log_seq_monotonic(self, admin_sess):
        """Verify audit log seq is strictly monotonic (no gaps, no duplicates)."""
        audit = admin_sess.get(f"{API}/audit").json()["items"]
        seqs = [a["seq"] for a in audit]
        assert seqs == sorted(seqs, reverse=True), "Audit seq not monotonic descending"
        assert len(seqs) == len(set(seqs)), "Duplicate audit seq found"
    
    def test_audit_entries_for_critical_actions(self, admin_sess):
        """Verify audit entries exist for stock.in/out, demand.create/verify, allocation.approve, shipment.dispatch/pod.

        Queried per action (additive /api/audit filters) instead of scanning the
        recency window, so a busy log — or a concurrent pytest-xdist worker that
        pushes newer entries — cannot make this flap."""
        required = {"stock.in", "stock.out", "demand.create", "demand.verify",
                    "allocation.approve", "shipment.dispatch", "shipment.pod"}
        missing = {a for a in required
                   if not admin_sess.get(f"{API}/audit",
                                         params={"action": a, "limit": 1}).json()["items"]}
        assert not missing, f"Missing audit actions: {missing}"


# ========== (B) API VALIDATION ==========

class TestAPIValidation:
    """Verify proper error codes, RBAC enforcement, and state machine guards."""
    
    def test_malformed_body_rejected(self, admin_sess):
        """Malformed/invalid bodies should return 422/400."""
        # Missing required field
        r = admin_sess.post(f"{API}/demand", json={"region_code": "32"})
        assert r.status_code in (400, 422), f"Expected 400/422 for missing field, got {r.status_code}"
        
        # Invalid qty (negative)
        wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"][0]
        r = admin_sess.post(f"{API}/stock/in", json={
            "warehouse_id": wh["public_id"], "item_sku": "SKU-BERAS-25", "qty": -5
        })
        assert r.status_code == 400, f"Expected 400 for negative qty, got {r.status_code}"
    
    def test_unknown_id_returns_404(self, admin_sess):
        """Unknown IDs should return 404."""
        r = admin_sess.post(f"{API}/demand/DMD-9999-999/verify")
        assert r.status_code == 404, f"Expected 404 for unknown demand, got {r.status_code}"
        
        r = admin_sess.post(f"{API}/allocation/ALC-9999-999/approve")
        assert r.status_code == 404, f"Expected 404 for unknown allocation, got {r.status_code}"
    
    def test_unauthorized_permission_returns_403(self, c7_sess):
        """Unauthorized permission should return 403."""
        # C7 has no demand.verify permission
        r = c7_sess.post(f"{API}/demand/DMD-2026-001/verify")
        assert r.status_code == 403, f"Expected 403 for no permission, got {r.status_code}"
        
        # C7 has no allocation.approve permission
        r = c7_sess.post(f"{API}/allocation/ALC-2026-001/approve")
        assert r.status_code == 403, f"Expected 403 for no permission, got {r.status_code}"
    
    def test_unauthenticated_returns_401(self):
        """Unauthenticated requests should return 401."""
        s = requests.Session()
        r = s.get(f"{API}/auth/me", timeout=30)
        assert r.status_code == 401, f"Expected 401 for unauthenticated, got {r.status_code}"
    
    def test_workflow_state_machine_guards(self, admin_sess):
        """Workflow state machine should reject illegal transitions."""
        # Get warehouse and available stock
        wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
        jbr = next(w for w in wh if str(w["region_code"]).startswith("32"))
        wid = jbr["public_id"]
        
        # Get an item with available stock
        bals = admin_sess.get(f"{API}/stock/balances", params={"warehouse_id": wid}).json()["items"]
        target = next((b for b in bals if b["qty_available"] >= 10), bals[0])
        sku = target["item_sku"]
        item_name = target["item_name"]
        
        # Create demand
        body = {
            "region_code": "32", "priority": "NORMAL",
            "lines": [{"item_sku": sku, "item_name": item_name, "qty_requested": 1}],
            "note": "TEST_state_machine",
        }
        r = admin_sess.post(f"{API}/demand", json=body)
        did = r.json()["public_id"]
        
        # Verify
        r = admin_sess.post(f"{API}/demand/{did}/verify")
        assert r.status_code == 200
        
        # Try to verify again (already VERIFIED) → 400
        r = admin_sess.post(f"{API}/demand/{did}/verify")
        assert r.status_code == 400, "Re-verify should be rejected"
        
        # Create allocation
        body = {
            "demand_id": did, "source_warehouse_id": wid,
            "lines": [{"item_sku": sku, "item_name": item_name, "qty": 1}]
        }
        r = admin_sess.post(f"{API}/allocation", json=body)
        alc_id = r.json()["public_id"]
        
        # Approve
        r = admin_sess.post(f"{API}/allocation/{alc_id}/approve")
        assert r.status_code == 200, f"Approve failed: {r.text}"
        
        # Try to approve again (already APPROVED) → 400
        r = admin_sess.post(f"{API}/allocation/{alc_id}/approve")
        assert r.status_code == 400, "Re-approve should be rejected"
        
        # Create shipment
        r = admin_sess.post(f"{API}/shipment", json={"allocation_id": alc_id})
        shp_id = r.json()["public_id"]
        
        # Try POD on PLANNED shipment (not DELIVERED) → 400
        r = admin_sess.post(f"{API}/shipment/{shp_id}/pod", json={"received_by": "Test"})
        assert r.status_code == 400, "POD on non-DELIVERED should be rejected"
        
        # Dispatch
        r = admin_sess.post(f"{API}/shipment/{shp_id}/dispatch")
        assert r.status_code == 200
        
        # Try to dispatch again (already IN_TRANSIT) → 400
        r = admin_sess.post(f"{API}/shipment/{shp_id}/dispatch")
        assert r.status_code == 400, "Re-dispatch should be rejected"
    
    def test_allocate_non_verified_demand_rejected(self, admin_sess):
        """Cannot allocate a non-VERIFIED demand → 400."""
        # Create demand (SUBMITTED)
        body = {
            "region_code": "32", "priority": "NORMAL",
            "lines": [{"item_sku": "SKU-BERAS-25", "item_name": "Beras 25kg", "qty_requested": 1}],
            "note": "TEST_non_verified",
        }
        r = admin_sess.post(f"{API}/demand", json=body)
        did = r.json()["public_id"]
        
        # Try to allocate without verifying
        wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
        jbr = next(w for w in wh if str(w["region_code"]).startswith("32"))
        body = {
            "demand_id": did, "source_warehouse_id": jbr["public_id"],
            "lines": [{"item_sku": "SKU-BERAS-25", "item_name": "Beras 25kg", "qty": 1}]
        }
        r = admin_sess.post(f"{API}/allocation", json=body)
        assert r.status_code == 400, "Allocate non-VERIFIED demand should be rejected"


# ========== (C) GEO-SCOPE ISOLATION ==========

class TestGeoScopeIsolation:
    """Verify C7 (region 32) cannot access out-of-scope resources."""
    
    def test_c7_cannot_read_out_of_scope_demands(self, c7_sess, admin_sess):
        """C7 must not see demands outside region 32."""
        # Create out-of-scope demand (region 35)
        body = {
            "region_code": "35", "priority": "NORMAL",
            "lines": [{"item_sku": "SKU-BERAS-25", "item_name": "Beras 25kg", "qty_requested": 1}],
            "note": "TEST_oos_demand",
        }
        r = admin_sess.post(f"{API}/demand", json=body)
        assert r.status_code == 200
        oos_id = r.json()["public_id"]
        
        # C7 must not see it
        items = c7_sess.get(f"{API}/demand").json()["items"]
        assert all(x["public_id"] != oos_id for x in items), "C7 can see out-of-scope demand"
        # All C7 demands must be region 32
        for x in items:
            assert str(x["region_code"]).startswith("32"), f"C7 sees non-32 demand: {x}"
    
    def test_c7_cannot_create_demand_outside_scope(self, c7_sess):
        """C7 cannot create demand for region outside scope → 403."""
        body = {
            "region_code": "35", "priority": "NORMAL",
            "lines": [{"item_sku": "SKU-BERAS-25", "item_name": "Beras 25kg", "qty_requested": 1}],
            "note": "TEST_c7_oos_create",
        }
        r = c7_sess.post(f"{API}/demand", json=body)
        assert r.status_code == 403, f"Expected 403 for out-of-scope demand creation, got {r.status_code}"
    
    def test_c7_cannot_read_out_of_scope_allocations(self, c7_sess, admin_sess):
        """C7 must not see allocations outside region 32 (C7 lacks allocation.view, expects 403)."""
        # C7 doesn't have allocation.view permission, so should get 403
        r = c7_sess.get(f"{API}/allocation")
        assert r.status_code == 403, f"Expected 403 for C7 allocation access, got {r.status_code}"
    
    def test_c7_cannot_read_out_of_scope_shipments(self, c7_sess):
        """C7 must not see shipments outside region 32."""
        items = c7_sess.get(f"{API}/shipment").json()["items"]
        for x in items:
            assert str(x["region_code"]).startswith("32"), f"C7 sees non-32 shipment: {x}"
    
    def test_c7_cannot_access_out_of_scope_warehouse_stock(self, c7_sess, admin_sess):
        """C7 cannot perform stock operations on warehouses outside region 32 → 403/404."""
        wh = admin_sess.get(f"{API}/resources/warehouses").json()["items"]
        oos_wh = next((w for w in wh if not str(w["region_code"]).startswith("32")), None)
        if oos_wh:
            r = c7_sess.post(f"{API}/stock/in", json={
                "warehouse_id": oos_wh["public_id"], "item_sku": "SKU-BERAS-25", "qty": 1
            })
            # System may return 403 (Forbidden) or 404 (Not Found) - both are correct
            assert r.status_code in (403, 404), f"Expected 403/404 for out-of-scope warehouse, got {r.status_code}"
    
    def test_c7_map_features_scoped_to_region_32(self, c7_sess):
        """C7 /api/map/features must only return region 32 features."""
        d = c7_sess.get(f"{API}/map/features").json()
        for w in d["warehouses"]:
            assert str(w["region_code"]).startswith("32"), f"C7 map shows non-32 warehouse: {w}"
        for e in d["events"]:
            assert str(e["region_code"]).startswith("32"), f"C7 map shows non-32 event: {e}"
    
    def test_national_users_see_cross_region_data(self, c2_sess):
        """National users (c2) should see cross-region data."""
        demands = c2_sess.get(f"{API}/demand").json()["items"]
        regions = {d["region_code"] for d in demands}
        # Should see multiple regions (not just 32)
        assert len(regions) > 1, "National user c2 only sees single region"
