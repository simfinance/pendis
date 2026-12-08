"""WARLOG Phase 5 backend tests — AI recommendation governance lifecycle.
Foundation §11: AI RECOMMENDATION → HUMAN VALIDATION → AUTHORIZED DECISION.
Tests the mandatory human-validation chain for AI recommendations before
allocation approval."""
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
def c3_sess():
    return _login("c3@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c7_sess():
    return _login("c7@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c9_sess():
    return _login("c9@warlog.go.id", DEMO_PW)


# --- AI RECOMMENDATION LIST ---
class TestAIRecommendationList:
    def test_c3_can_list_recommendations(self, c3_sess):
        """C3 has intelligence.view → should see recommendations"""
        r = c3_sess.get(f"{API}/ai/recommendations")
        assert r.status_code == 200, r.text
        d = r.json()
        assert "items" in d and "count" in d
        assert isinstance(d["items"], list)

    def test_c2_can_list_recommendations(self, c2_sess):
        """C2 has intelligence.view → should see recommendations"""
        r = c2_sess.get(f"{API}/ai/recommendations")
        assert r.status_code == 200, r.text
        d = r.json()
        assert "items" in d

    def test_c9_cannot_list_recommendations(self, c9_sess):
        """C9 does NOT have intelligence.view → 403"""
        r = c9_sess.get(f"{API}/ai/recommendations")
        assert r.status_code == 403, f"expected 403, got {r.status_code}"

    def test_c7_geo_scoped_recommendations(self, c7_sess, admin_sess):
        """C7 (region 32 only) should only see region 32 recommendations"""
        r = c7_sess.get(f"{API}/ai/recommendations")
        assert r.status_code == 200, r.text
        items = r.json()["items"]
        # All items must be region 32
        for item in items:
            assert str(item.get("region_code", "")).startswith("32"), \
                f"c7 saw non-32 recommendation: {item}"


# --- AI RECOMMENDATION VALIDATION ---
@pytest.fixture(scope="module")
def test_demand_and_rec(c3_sess):
    """Create a test demand + AI recommendation for validation tests"""
    # Create demand in region 32 with real SKU
    body = {
        "region_code": "32", "priority": "HIGH",
        "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty_requested": 5}],
        "note": "TEST_phase5_validation",
    }
    r = c3_sess.post(f"{API}/demand", json=body)
    assert r.status_code == 200, r.text
    demand = r.json()
    did = demand["public_id"]
    
    # Verify demand
    r = c3_sess.post(f"{API}/demand/{did}/verify")
    assert r.status_code == 200, r.text
    
    # Get AI suggestion (creates PENDING recommendation)
    r = c3_sess.post(f"{API}/ai/allocation-suggestion", json={"demand_id": did})
    assert r.status_code == 200, r.text
    rec_id = r.json()["recommendation_id"]
    
    return {"demand_id": did, "rec_id": rec_id}


class TestAIRecommendationValidation:
    def test_c7_cannot_validate(self, c7_sess, test_demand_and_rec):
        """C7 does NOT have ai.validate permission → 403"""
        rec_id = test_demand_and_rec["rec_id"]
        r = c7_sess.post(f"{API}/ai/recommendations/{rec_id}/validate",
                        json={"decision": "ACCEPT", "rationale": "Test rationale"})
        assert r.status_code == 403, f"expected 403, got {r.status_code}"

    def test_invalid_decision_rejected(self, c3_sess, test_demand_and_rec):
        """Decision must be ACCEPT|MODIFY|REJECT"""
        rec_id = test_demand_and_rec["rec_id"]
        r = c3_sess.post(f"{API}/ai/recommendations/{rec_id}/validate",
                        json={"decision": "INVALID", "rationale": "Test rationale"})
        assert r.status_code == 400, r.text
        assert "ACCEPT" in r.text or "MODIFY" in r.text or "REJECT" in r.text

    def test_short_rationale_rejected(self, c3_sess, test_demand_and_rec):
        """Rationale must be at least 5 characters"""
        rec_id = test_demand_and_rec["rec_id"]
        r = c3_sess.post(f"{API}/ai/recommendations/{rec_id}/validate",
                        json={"decision": "ACCEPT", "rationale": "OK"})
        assert r.status_code == 400, r.text
        assert "5" in r.text or "min" in r.text.lower()

    def test_c3_can_validate_accept(self, c3_sess, test_demand_and_rec):
        """C3 has ai.validate → can validate with ACCEPT"""
        rec_id = test_demand_and_rec["rec_id"]
        r = c3_sess.post(f"{API}/ai/recommendations/{rec_id}/validate",
                        json={"decision": "ACCEPT", "rationale": "Rekomendasi sesuai dengan kebutuhan lapangan"})
        assert r.status_code == 200, r.text
        rec = r.json()
        assert rec["status"] == "VALIDATED"
        assert rec["validation_decision"] == "ACCEPT"
        assert rec["validated_by"] == "c3@warlog.go.id"
        assert rec["validated_at"] is not None
        assert rec["validation_note"] == "Rekomendasi sesuai dengan kebutuhan lapangan"

    def test_re_validate_rejected(self, c3_sess, test_demand_and_rec):
        """Cannot re-validate an already validated recommendation"""
        rec_id = test_demand_and_rec["rec_id"]
        r = c3_sess.post(f"{API}/ai/recommendations/{rec_id}/validate",
                        json={"decision": "MODIFY", "rationale": "Trying to change decision"})
        assert r.status_code == 400, r.text
        assert "final" in r.text.lower() or "sudah" in r.text.lower()

    def test_unknown_rec_id_404(self, c3_sess):
        """Unknown recommendation ID → 404"""
        r = c3_sess.post(f"{API}/ai/recommendations/AIR-9999-999/validate",
                        json={"decision": "ACCEPT", "rationale": "Test rationale"})
        assert r.status_code == 404, r.text


# --- ALLOCATION WITH RECOMMENDATION LINK ---
@pytest.fixture(scope="module")
def test_demand_rec_for_allocation(c3_sess):
    """Create demand + rec for allocation link tests"""
    body = {
        "region_code": "32", "priority": "HIGH",
        "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty_requested": 3}],
        "note": "TEST_phase5_allocation_link",
    }
    r = c3_sess.post(f"{API}/demand", json=body)
    assert r.status_code == 200, r.text
    demand = r.json()
    did = demand["public_id"]
    
    r = c3_sess.post(f"{API}/demand/{did}/verify")
    assert r.status_code == 200, r.text
    
    r = c3_sess.post(f"{API}/ai/allocation-suggestion", json={"demand_id": did})
    assert r.status_code == 200, r.text
    rec_data = r.json()
    rec_id = rec_data["recommendation_id"]
    wh_id = rec_data["best"]["warehouse_id"]
    
    return {"demand_id": did, "rec_id": rec_id, "warehouse_id": wh_id}


class TestAllocationRecommendationLink:
    def test_allocation_with_unknown_rec_404(self, c3_sess, test_demand_rec_for_allocation):
        """Allocation with unknown recommendation_id → 404"""
        did = test_demand_rec_for_allocation["demand_id"]
        wh_id = test_demand_rec_for_allocation["warehouse_id"]
        r = c3_sess.post(f"{API}/allocation", json={
            "demand_id": did,
            "source_warehouse_id": wh_id,
            "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty": 3}],
            "recommendation_id": "AIR-9999-999"
        })
        assert r.status_code == 404, r.text

    def test_allocation_with_mismatched_demand_400(self, c3_sess, test_demand_rec_for_allocation):
        """Allocation with rec that doesn't match demand → 400"""
        # Create another demand
        body = {
            "region_code": "32", "priority": "NORMAL",
            "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty_requested": 1}],
            "note": "TEST_mismatch",
        }
        r = c3_sess.post(f"{API}/demand", json=body)
        assert r.status_code == 200, r.text
        other_did = r.json()["public_id"]
        r = c3_sess.post(f"{API}/demand/{other_did}/verify")
        assert r.status_code == 200, r.text
        
        # Try to use rec from first demand with second demand
        rec_id = test_demand_rec_for_allocation["rec_id"]
        wh_id = test_demand_rec_for_allocation["warehouse_id"]
        r = c3_sess.post(f"{API}/allocation", json={
            "demand_id": other_did,
            "source_warehouse_id": wh_id,
            "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty": 1}],
            "recommendation_id": rec_id
        })
        assert r.status_code == 400, r.text
        assert "kebutuhan" in r.text.lower() or "demand" in r.text.lower()

    def test_allocation_with_valid_rec_creates(self, c3_sess, test_demand_rec_for_allocation):
        """Allocation with valid recommendation_id creates successfully"""
        did = test_demand_rec_for_allocation["demand_id"]
        rec_id = test_demand_rec_for_allocation["rec_id"]
        wh_id = test_demand_rec_for_allocation["warehouse_id"]
        
        r = c3_sess.post(f"{API}/allocation", json={
            "demand_id": did,
            "source_warehouse_id": wh_id,
            "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty": 3}],
            "recommendation_id": rec_id
        })
        assert r.status_code == 200, r.text
        alc = r.json()
        assert alc["status"] == "PROPOSED"
        assert alc["ai_recommendation_id"] == rec_id
        # Store for approval gate tests
        test_demand_rec_for_allocation["allocation_id"] = alc["public_id"]


# --- APPROVAL GATE ---
@pytest.fixture(scope="module")
def approval_gate_alloc(c3_sess):
    """Self-contained demand → rec → allocation for the approval-gate tests.

    Kept independent of TestAllocationRecommendationLink so the class can run on
    any pytest-xdist worker (--dist loadscope assigns classes to workers
    independently, so cross-class state hand-off is not reliable)."""
    body = {
        "region_code": "32", "priority": "HIGH",
        "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty_requested": 3}],
        "note": "TEST_phase5_approval_gate",
    }
    r = c3_sess.post(f"{API}/demand", json=body)
    assert r.status_code == 200, r.text
    did = r.json()["public_id"]
    assert c3_sess.post(f"{API}/demand/{did}/verify").status_code == 200

    r = c3_sess.post(f"{API}/ai/allocation-suggestion", json={"demand_id": did})
    assert r.status_code == 200, r.text
    rec = r.json()
    rec_id, wh_id = rec["recommendation_id"], rec["best"]["warehouse_id"]

    r = c3_sess.post(f"{API}/allocation", json={
        "demand_id": did, "source_warehouse_id": wh_id,
        "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty": 3}],
        "recommendation_id": rec_id,
    })
    assert r.status_code == 200, r.text
    return {"demand_id": did, "rec_id": rec_id, "warehouse_id": wh_id,
            "allocation_id": r.json()["public_id"]}


class TestApprovalGate:
    def test_approve_blocked_when_rec_pending(self, c2_sess, approval_gate_alloc):
        """Allocation linked to PENDING recommendation cannot be approved"""
        alc_id = approval_gate_alloc["allocation_id"]
        r = c2_sess.post(f"{API}/allocation/{alc_id}/approve")
        assert r.status_code == 400, r.text
        assert "validasi" in r.text.lower() or "pending" in r.text.lower()

    def test_approve_succeeds_after_validation(self, c2_sess, c3_sess, approval_gate_alloc):
        """After validation, allocation can be approved"""
        rec_id = approval_gate_alloc["rec_id"]
        alc_id = approval_gate_alloc["allocation_id"]
        
        # C3 validates the recommendation
        r = c3_sess.post(f"{API}/ai/recommendations/{rec_id}/validate",
                        json={"decision": "ACCEPT", "rationale": "Validasi untuk approval gate test"})
        assert r.status_code == 200, r.text
        
        # C2 approves allocation
        r = c2_sess.post(f"{API}/allocation/{alc_id}/approve")
        assert r.status_code == 200, r.text
        alc = r.json()
        assert alc["status"] == "APPROVED"
        assert alc["approved_by"] == "c2@warlog.go.id"


@pytest.fixture(scope="module")
def test_rejected_rec(c3_sess):
    """Create a REJECTED recommendation for testing"""
    body = {
        "region_code": "32", "priority": "NORMAL",
        "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty_requested": 2}],
        "note": "TEST_rejected_rec",
    }
    r = c3_sess.post(f"{API}/demand", json=body)
    assert r.status_code == 200, r.text
    did = r.json()["public_id"]
    
    r = c3_sess.post(f"{API}/demand/{did}/verify")
    assert r.status_code == 200, r.text
    
    r = c3_sess.post(f"{API}/ai/allocation-suggestion", json={"demand_id": did})
    assert r.status_code == 200, r.text
    rec_data = r.json()
    rec_id = rec_data["recommendation_id"]
    wh_id = rec_data["best"]["warehouse_id"]
    
    # Validate as REJECT
    r = c3_sess.post(f"{API}/ai/recommendations/{rec_id}/validate",
                    json={"decision": "REJECT", "rationale": "Rekomendasi tidak sesuai dengan kondisi lapangan"})
    assert r.status_code == 200, r.text
    
    # Create allocation linked to rejected rec
    r = c3_sess.post(f"{API}/allocation", json={
        "demand_id": did,
        "source_warehouse_id": wh_id,
        "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty": 2}],
        "recommendation_id": rec_id
    })
    assert r.status_code == 200, r.text
    alc_id = r.json()["public_id"]
    
    return {"rec_id": rec_id, "allocation_id": alc_id}


class TestApprovalGateRejected:
    def test_approve_blocked_when_rec_rejected(self, c2_sess, test_rejected_rec):
        """Allocation linked to REJECTED recommendation cannot be approved"""
        alc_id = test_rejected_rec["allocation_id"]
        r = c2_sess.post(f"{API}/allocation/{alc_id}/approve")
        assert r.status_code == 400, r.text
        assert "reject" in r.text.lower() or "ditolak" in r.text.lower()


# --- ALLOCATION WITHOUT RECOMMENDATION (REGRESSION) ---
class TestAllocationWithoutRecommendation:
    def test_allocation_without_rec_approves_normally(self, c2_sess, c3_sess):
        """Allocations WITHOUT recommendation_id should approve normally (regression)"""
        # Create demand
        body = {
            "region_code": "32", "priority": "NORMAL",
            "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty_requested": 1}],
            "note": "TEST_no_rec",
        }
        r = c3_sess.post(f"{API}/demand", json=body)
        assert r.status_code == 200, r.text
        did = r.json()["public_id"]
        
        r = c3_sess.post(f"{API}/demand/{did}/verify")
        assert r.status_code == 200, r.text
        
        # Get a warehouse
        wh = c3_sess.get(f"{API}/resources/warehouses").json()["items"][0]
        wh_id = wh["public_id"]
        
        # Create allocation WITHOUT recommendation_id
        r = c3_sess.post(f"{API}/allocation", json={
            "demand_id": did,
            "source_warehouse_id": wh_id,
            "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty": 1}],
        })
        assert r.status_code == 200, r.text
        alc_id = r.json()["public_id"]
        
        # C2 approves without validation requirement
        r = c2_sess.post(f"{API}/allocation/{alc_id}/approve")
        assert r.status_code == 200, r.text
        assert r.json()["status"] == "APPROVED"


# --- AUDIT TRAIL ---
class TestAuditPhase5:
    def test_audit_has_ai_validate(self, admin_sess):
        """Audit log should contain ai.validate entries"""
        r = admin_sess.get(f"{API}/audit")
        assert r.status_code == 200, r.text
        actions = {e["action"] for e in r.json()["items"]}
        assert "ai.validate" in actions, f"ai.validate missing; actions={actions}"
    
    def test_audit_ai_validate_has_decision_detail(self, admin_sess):
        """ai.validate audit entries should contain decision details"""
        r = admin_sess.get(f"{API}/audit")
        assert r.status_code == 200, r.text
        items = r.json()["items"]
        validate_entries = [e for e in items if e["action"] == "ai.validate"]
        assert len(validate_entries) > 0, "No ai.validate entries found"
        # Check first entry has decision
        entry = validate_entries[0]
        assert "extra" in entry
        assert "decision" in entry["extra"]
        assert entry["extra"]["decision"] in ["ACCEPT", "MODIFY", "REJECT"]


# --- E2E CHAIN (as suggested in review request) ---
class TestE2EChain:
    def test_full_governance_chain(self, c2_sess, c3_sess):
        """Full E2E: create demand → verify → AI suggest → create allocation with rec → 
        c2 approve (blocked) → c3 validate ACCEPT → c2 approve (success)"""
        
        # 1. C3 creates demand in region 32
        body = {
            "region_code": "32", "priority": "HIGH",
            "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty_requested": 5}],
            "note": "TEST_e2e_governance_chain",
        }
        r = c3_sess.post(f"{API}/demand", json=body)
        assert r.status_code == 200, r.text
        did = r.json()["public_id"]
        
        # 2. C3 verifies demand
        r = c3_sess.post(f"{API}/demand/{did}/verify")
        assert r.status_code == 200, r.text
        
        # 3. C3 gets AI suggestion
        r = c3_sess.post(f"{API}/ai/allocation-suggestion", json={"demand_id": did})
        assert r.status_code == 200, r.text
        rec_data = r.json()
        rec_id = rec_data["recommendation_id"]
        wh_id = rec_data["best"]["warehouse_id"]
        
        # 4. C3 creates allocation with recommendation_id
        r = c3_sess.post(f"{API}/allocation", json={
            "demand_id": did,
            "source_warehouse_id": wh_id,
            "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty": 5}],
            "recommendation_id": rec_id
        })
        assert r.status_code == 200, r.text
        alc_id = r.json()["public_id"]
        
        # 5. C2 tries to approve → expect 400 (not validated)
        r = c2_sess.post(f"{API}/allocation/{alc_id}/approve")
        assert r.status_code == 400, f"expected 400, got {r.status_code}: {r.text}"
        assert "validasi" in r.text.lower() or "pending" in r.text.lower()
        
        # 6. C3 validates recommendation with ACCEPT
        r = c3_sess.post(f"{API}/ai/recommendations/{rec_id}/validate",
                        json={"decision": "ACCEPT", "rationale": "Rekomendasi AI sesuai dengan analisis lapangan dan ketersediaan stok"})
        assert r.status_code == 200, r.text
        rec = r.json()
        assert rec["status"] == "VALIDATED"
        
        # 7. C2 approves allocation → expect 200 APPROVED
        r = c2_sess.post(f"{API}/allocation/{alc_id}/approve")
        assert r.status_code == 200, r.text
        alc = r.json()
        assert alc["status"] == "APPROVED"
        assert alc["approved_by"] == "c2@warlog.go.id"
        
        # Verify stock was reserved
        balances = c2_sess.get(f"{API}/stock/balances", params={"warehouse_id": wh_id}).json()["items"]
        tenda_bal = next((b for b in balances if b["item_sku"] == "TENDA"), None)
        assert tenda_bal is not None
        assert tenda_bal["qty_reserved"] >= 5


# --- AI SUGGESTION REGRESSION ---
class TestAISuggestionRegression:
    def test_ai_suggestion_remains_side_effect_free(self, c3_sess):
        """AI suggestion endpoint should remain side-effect free (no auto-allocation)"""
        # Create and verify demand
        body = {
            "region_code": "32", "priority": "NORMAL",
            "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty_requested": 2}],
            "note": "TEST_side_effect_free",
        }
        r = c3_sess.post(f"{API}/demand", json=body)
        assert r.status_code == 200, r.text
        did = r.json()["public_id"]
        
        r = c3_sess.post(f"{API}/demand/{did}/verify")
        assert r.status_code == 200, r.text
        
        # Get allocations before
        allocs_before = [a for a in c3_sess.get(f"{API}/allocation").json()["items"]
                        if a.get("demand_id") == did]
        
        # Call AI suggestion
        r = c3_sess.post(f"{API}/ai/allocation-suggestion", json={"demand_id": did})
        assert r.status_code == 200, r.text
        
        # Get allocations after
        allocs_after = [a for a in c3_sess.get(f"{API}/allocation").json()["items"]
                       if a.get("demand_id") == did]
        
        # No allocation should be created
        assert len(allocs_after) == len(allocs_before), \
            "AI suggestion must not auto-create allocations"
