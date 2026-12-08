#!/usr/bin/env python3
"""
Test script to verify /api/audit filter functionality after the fix.
Verifies: action filter, entity_id filter, limit parameter, backward compatibility, RBAC.
"""
import requests
import os

BASE_URL = "https://github-pull-request.preview.emergentagent.com/api"

def login(email, password):
    """Login and return session with cookie."""
    s = requests.Session()
    resp = s.post(f"{BASE_URL}/auth/login", json={"email": email, "password": password})
    if resp.status_code != 200:
        raise Exception(f"Login failed for {email}: {resp.status_code} {resp.text}")
    return s

def test_audit_filters():
    """Test audit filter API functionality."""
    print("=" * 80)
    print("AUDIT FILTER API VERIFICATION")
    print("=" * 80)
    
    # Test 1: C10 (audit.view) can access audit endpoint
    print("\n[TEST 1] C10 (audit.view) can access /api/audit")
    c10 = login("c10@warlog.go.id", "Warlog#2026")
    resp = c10.get(f"{BASE_URL}/audit")
    assert resp.status_code == 200, f"Expected 200, got {resp.status_code}"
    data = resp.json()
    assert "items" in data and "count" in data, "Response missing items/count"
    default_count = len(data["items"])
    print(f"   ✅ C10 can access audit, got {default_count} items (default limit)")
    
    # Test 2: Backward compatibility - no params returns same shape as before
    print("\n[TEST 2] Backward compatibility - no params returns default behavior")
    assert default_count <= 300, f"Default should be <=300, got {default_count}"
    print(f"   ✅ Default limit honored (got {default_count} items, max 300)")
    
    # Test 3: action filter - notification.read
    print("\n[TEST 3] Filter by action=notification.read")
    resp = c10.get(f"{BASE_URL}/audit", params={"action": "notification.read"})
    assert resp.status_code == 200, f"Expected 200, got {resp.status_code}"
    data = resp.json()
    read_items = data["items"]
    if len(read_items) > 0:
        # Verify all items have action=notification.read
        for item in read_items:
            assert item["action"] == "notification.read", f"Expected notification.read, got {item['action']}"
        print(f"   ✅ action filter works, got {len(read_items)} notification.read entries")
    else:
        print(f"   ⚠️  No notification.read entries found (may be expected if no reads yet)")
    
    # Test 4: action filter - notification.dispatch
    print("\n[TEST 4] Filter by action=notification.dispatch")
    resp = c10.get(f"{BASE_URL}/audit", params={"action": "notification.dispatch"})
    assert resp.status_code == 200, f"Expected 200, got {resp.status_code}"
    data = resp.json()
    dispatch_items = data["items"]
    if len(dispatch_items) > 0:
        for item in dispatch_items:
            assert item["action"] == "notification.dispatch", f"Expected notification.dispatch, got {item['action']}"
        print(f"   ✅ action filter works, got {len(dispatch_items)} notification.dispatch entries")
    else:
        print(f"   ⚠️  No notification.dispatch entries found")
    
    # Test 5: entity_id filter (if we have notification.read entries)
    if len(read_items) > 0:
        print("\n[TEST 5] Filter by entity_id (notification ID)")
        # Get a notification ID from the extra field
        sample_item = read_items[0]
        if "extra" in sample_item and "notification_id" in sample_item["extra"]:
            notif_id = sample_item["extra"]["notification_id"]
            resp = c10.get(f"{BASE_URL}/audit", params={"entity_id": notif_id})
            assert resp.status_code == 200, f"Expected 200, got {resp.status_code}"
            data = resp.json()
            filtered_items = data["items"]
            # All items should have this notification_id in extra
            for item in filtered_items:
                if "extra" in item and "notification_id" in item["extra"]:
                    assert item["extra"]["notification_id"] == notif_id, "entity_id filter mismatch"
            print(f"   ✅ entity_id filter works, got {len(filtered_items)} entries for notification {notif_id}")
        else:
            print(f"   ⚠️  Cannot test entity_id filter (no notification_id in extra)")
    else:
        print("\n[TEST 5] Skipping entity_id filter test (no notification.read entries)")
    
    # Test 6: Combined filters - action + entity_id
    if len(read_items) > 0:
        print("\n[TEST 6] Combined filters: action=notification.read + entity_id")
        sample_item = read_items[0]
        if "extra" in sample_item and "notification_id" in sample_item["extra"]:
            notif_id = sample_item["extra"]["notification_id"]
            resp = c10.get(f"{BASE_URL}/audit", params={
                "action": "notification.read",
                "entity_id": notif_id
            })
            assert resp.status_code == 200, f"Expected 200, got {resp.status_code}"
            data = resp.json()
            combined_items = data["items"]
            for item in combined_items:
                assert item["action"] == "notification.read", "Combined filter: action mismatch"
                if "extra" in item and "notification_id" in item["extra"]:
                    assert item["extra"]["notification_id"] == notif_id, "Combined filter: entity_id mismatch"
            print(f"   ✅ Combined filters work, got {len(combined_items)} entries")
        else:
            print(f"   ⚠️  Cannot test combined filters (no notification_id in extra)")
    else:
        print("\n[TEST 6] Skipping combined filter test (no notification.read entries)")
    
    # Test 7: limit parameter
    print("\n[TEST 7] Custom limit parameter (limit=5)")
    resp = c10.get(f"{BASE_URL}/audit", params={"limit": 5})
    assert resp.status_code == 200, f"Expected 200, got {resp.status_code}"
    data = resp.json()
    limited_items = data["items"]
    assert len(limited_items) <= 5, f"Expected <=5 items, got {len(limited_items)}"
    print(f"   ✅ limit parameter works, got {len(limited_items)} items (requested 5)")
    
    # Test 8: limit parameter max (1000)
    print("\n[TEST 8] Maximum limit parameter (limit=1000)")
    resp = c10.get(f"{BASE_URL}/audit", params={"limit": 1000})
    assert resp.status_code == 200, f"Expected 200, got {resp.status_code}"
    data = resp.json()
    max_items = data["items"]
    assert len(max_items) <= 1000, f"Expected <=1000 items, got {len(max_items)}"
    print(f"   ✅ max limit honored, got {len(max_items)} items (requested 1000)")
    
    # Test 9: RBAC - C3 (no audit.view) should get 403
    print("\n[TEST 9] RBAC: C3 (no audit.view) should get 403")
    c3 = login("c3@warlog.go.id", "Warlog#2026")
    resp = c3.get(f"{BASE_URL}/audit")
    assert resp.status_code == 403, f"Expected 403 for C3, got {resp.status_code}"
    print(f"   ✅ C3 correctly denied (403)")
    
    # Test 10: RBAC - C3 with filters should also get 403
    print("\n[TEST 10] RBAC: C3 with action filter should also get 403")
    resp = c3.get(f"{BASE_URL}/audit", params={"action": "notification.read"})
    assert resp.status_code == 403, f"Expected 403 for C3 with filter, got {resp.status_code}"
    print(f"   ✅ C3 correctly denied even with filters (403)")
    
    print("\n" + "=" * 80)
    print("✅ ALL AUDIT FILTER TESTS PASSED")
    print("=" * 80)

if __name__ == "__main__":
    try:
        test_audit_filters()
    except Exception as e:
        print(f"\n❌ TEST FAILED: {e}")
        import traceback
        traceback.print_exc()
        exit(1)
