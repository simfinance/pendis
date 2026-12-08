#!/usr/bin/env python3
"""
Test entity_id filter specifically for notification.read audit entries.
"""
import requests

BASE_URL = "https://github-pull-request.preview.emergentagent.com/api"

def login(email, password):
    s = requests.Session()
    resp = s.post(f"{BASE_URL}/auth/login", json={"email": email, "password": password})
    if resp.status_code != 200:
        raise Exception(f"Login failed: {resp.status_code}")
    return s

print("Testing entity_id filter for notification.read audit entries...")

# Login as C10 (audit.view)
c10 = login("c10@warlog.go.id", "Warlog#2026")

# Get notification.read entries
resp = c10.get(f"{BASE_URL}/audit", params={"action": "notification.read"})
data = resp.json()
read_items = data["items"]

print(f"\nFound {len(read_items)} notification.read audit entries")

if len(read_items) > 0:
    # Show first few entries
    print("\nFirst 3 notification.read entries:")
    for i, item in enumerate(read_items[:3]):
        print(f"\n  Entry {i+1}:")
        print(f"    action: {item.get('action')}")
        print(f"    entity: {item.get('entity')}")
        print(f"    entity_id: {item.get('entity_id')}")
        print(f"    extra: {item.get('extra')}")
        print(f"    actor_email: {item.get('actor_email')}")
    
    # Test entity_id filter with the first notification ID
    first_notif_id = read_items[0].get("entity_id")
    if first_notif_id:
        print(f"\n✅ Testing entity_id filter with: {first_notif_id}")
        resp = c10.get(f"{BASE_URL}/audit", params={"entity_id": first_notif_id})
        filtered_data = resp.json()
        filtered_items = filtered_data["items"]
        print(f"   Got {len(filtered_items)} entries for entity_id={first_notif_id}")
        
        # Verify all have the same entity_id
        for item in filtered_items:
            assert item.get("entity_id") == first_notif_id, f"Mismatch: {item.get('entity_id')} != {first_notif_id}"
        print(f"   ✅ All entries have entity_id={first_notif_id}")
        
        # Test combined filter
        print(f"\n✅ Testing combined filter: action=notification.read + entity_id={first_notif_id}")
        resp = c10.get(f"{BASE_URL}/audit", params={
            "action": "notification.read",
            "entity_id": first_notif_id
        })
        combined_data = resp.json()
        combined_items = combined_data["items"]
        print(f"   Got {len(combined_items)} entries with combined filter")
        
        for item in combined_items:
            assert item.get("action") == "notification.read", f"Action mismatch: {item.get('action')}"
            assert item.get("entity_id") == first_notif_id, f"Entity ID mismatch: {item.get('entity_id')}"
        print(f"   ✅ All entries match both filters")
    else:
        print("   ⚠️  No entity_id found in first entry")
else:
    print("   ⚠️  No notification.read entries found")

print("\n✅ entity_id filter verification complete")
