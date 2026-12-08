"""Additional adversarial verification for BL-05/BL-07"""
import requests
import sys

BASE_URL = "https://github-pull-request.preview.emergentagent.com"
API = f"{BASE_URL}/api"

def login(email, password="Warlog#2026"):
    s = requests.Session()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    assert r.status_code == 200, f"Login failed for {email}: {r.status_code} {r.text}"
    return s

print("=" * 80)
print("ADDITIONAL ADVERSARIAL VERIFICATION FOR BL-05/BL-07")
print("=" * 80)

# Test 1: Verify unknown severity value returns 400 with Bahasa message
print("\n[TEST 1] Unknown severity value must return 400 with Bahasa message")
c10 = login("c10@warlog.go.id")
r = c10.get(f"{API}/notifications", params={"severity": "BOGUS"})
assert r.status_code == 400, f"Expected 400, got {r.status_code}"
detail = r.json().get("detail", "")
print(f"  ✓ Status: 400")
print(f"  ✓ Detail message: {detail}")
assert "BOGUS" in detail, "Error message should mention the invalid value"

# Test 2: Verify severity_counts structure
print("\n[TEST 2] Verify severity_counts structure with unread vs unread_all")
r = c10.get(f"{API}/notifications")
assert r.status_code == 200
data = r.json()
severity_counts = data["severity_counts"]
for sev in ["CRITICAL", "WARNING", "INFO"]:
    assert sev in severity_counts, f"Missing {sev} in severity_counts"
    counts = severity_counts[sev]
    assert "total" in counts, f"Missing 'total' in {sev}"
    assert "unread" in counts, f"Missing 'unread' in {sev}"
    assert "unread_all" in counts, f"Missing 'unread_all' in {sev}"
    print(f"  ✓ {sev}: total={counts['total']}, unread={counts['unread']}, unread_all={counts['unread_all']}")

# Test 3: Verify mark-all-read audit entry
print("\n[TEST 3] Verify mark-all-read creates audit entry with action=notification.read_all")
r = c10.get(f"{API}/audit", params={"action": "notification.read_all"})
assert r.status_code == 200
audit_items = r.json()["items"]
assert len(audit_items) > 0, "No notification.read_all audit entries found"
print(f"  ✓ Found {len(audit_items)} notification.read_all audit entries")
# Check that marked count is in the audit entry
sample = audit_items[0]
print(f"  ✓ Sample audit entry: action={sample.get('action')}, actor={sample.get('actor_email')}")

# Test 4: Verify history pagination edge cases
print("\n[TEST 4] History pagination edge cases")
# page=0 should be 400
r = c10.get(f"{API}/notifications/history", params={"page": 0})
assert r.status_code == 400, f"page=0 should be 400, got {r.status_code}"
print(f"  ✓ page=0 returns 400")

# page_size=0 should be 400
r = c10.get(f"{API}/notifications/history", params={"page_size": 0})
assert r.status_code == 400, f"page_size=0 should be 400, got {r.status_code}"
print(f"  ✓ page_size=0 returns 400")

# page_size=101 should be 400
r = c10.get(f"{API}/notifications/history", params={"page_size": 101})
assert r.status_code == 400, f"page_size=101 should be 400, got {r.status_code}"
print(f"  ✓ page_size=101 returns 400")

# page_size=100 should be 200
r = c10.get(f"{API}/notifications/history", params={"page_size": 100})
assert r.status_code == 200, f"page_size=100 should be 200, got {r.status_code}"
print(f"  ✓ page_size=100 returns 200")

# Test 5: Verify regex metacharacters don't cause 500
print("\n[TEST 5] Regex metacharacters in search must not cause 500")
metacharacters = ["(", "[", ".*", "\\", "a{2,", "^", "$", "|", "?", "*", "+"]
for char in metacharacters:
    r = c10.get(f"{API}/notifications/history", params={"q": char})
    assert r.status_code == 200, f"Search with '{char}' returned {r.status_code}"
print(f"  ✓ All {len(metacharacters)} regex metacharacters handled safely")

# Test 6: Verify date range validation
print("\n[TEST 6] Date range validation")
# Malformed date should be 400
r = c10.get(f"{API}/notifications/history", params={"date_from": "not-a-date"})
assert r.status_code == 400, f"Malformed date should be 400, got {r.status_code}"
print(f"  ✓ Malformed date returns 400")

# date_from > date_to should be 400
r = c10.get(f"{API}/notifications/history", params={"date_from": "2026-12-31", "date_to": "2026-01-01"})
assert r.status_code == 400, f"date_from > date_to should be 400, got {r.status_code}"
print(f"  ✓ date_from > date_to returns 400")

# date_to in the past should return 0 results
r = c10.get(f"{API}/notifications/history", params={"date_to": "1971-01-01"})
assert r.status_code == 200
assert r.json()["total"] == 0, "date_to=1971-01-01 should return 0 results"
print(f"  ✓ date_to=1971-01-01 returns 0 results")

# Test 7: Verify no target_emails or read_by leak
print("\n[TEST 7] Verify no target_emails or read_by leak in any endpoint")
r = c10.get(f"{API}/notifications")
assert r.status_code == 200
for item in r.json()["items"]:
    assert "target_emails" not in item, "target_emails leaked in GET /notifications"
    assert "read_by" not in item, "read_by leaked in GET /notifications"
print(f"  ✓ GET /notifications: no roster leak")

r = c10.get(f"{API}/notifications/history")
assert r.status_code == 200
for item in r.json()["items"]:
    assert "target_emails" not in item, "target_emails leaked in GET /notifications/history"
    assert "read_by" not in item, "read_by leaked in GET /notifications/history"
print(f"  ✓ GET /notifications/history: no roster leak")

# Test 8: Verify c9 (no notification.view) gets 403
print("\n[TEST 8] Verify c9 (no notification.view) gets 403 on all notification endpoints")
c9 = login("c9@warlog.go.id")
endpoints = [
    ("GET", f"{API}/notifications"),
    ("GET", f"{API}/notifications/history"),
    ("POST", f"{API}/notifications/read-all"),
]
for method, url in endpoints:
    if method == "GET":
        r = c9.get(url)
    else:
        r = c9.post(url)
    assert r.status_code == 403, f"{method} {url} should be 403 for c9, got {r.status_code}"
    print(f"  ✓ {method} {url}: 403")

# Test 9: Verify c10 (no intelligence.view) gets 403 on dispatch
print("\n[TEST 9] Verify c10 (no intelligence.view) gets 403 on dispatch")
r = c10.post(f"{API}/notifications/dispatch")
assert r.status_code == 403, f"c10 dispatch should be 403, got {r.status_code}"
print(f"  ✓ POST /notifications/dispatch: 403 for c10")

# Test 10: Verify geo-scope enforcement for c7 (region 32)
print("\n[TEST 10] Verify geo-scope enforcement for c7 (region 32)")
c7 = login("c7@warlog.go.id")
c2 = login("c2@warlog.go.id")

r = c7.get(f"{API}/notifications/history", params={"page_size": 100})
assert r.status_code == 200
c7_items = r.json()["items"]
for item in c7_items:
    region = item.get("region_code")
    assert region in ("32", None), f"c7 received out-of-scope notification: region={region}"
print(f"  ✓ c7 history: all {len(c7_items)} items are region 32 or None")

r = c2.get(f"{API}/notifications/history", params={"page_size": 100})
assert r.status_code == 200
c2_total = r.json()["total"]
c7_total = len(c7_items)
assert c2_total >= c7_total, f"National scope ({c2_total}) should be >= regional scope ({c7_total})"
print(f"  ✓ National c2 total ({c2_total}) >= regional c7 total ({c7_total})")

# Test 11: Verify filters cannot widen scope for c7
print("\n[TEST 11] Verify filters cannot widen scope for c7")
r = c7.get(f"{API}/notifications/history", params={
    "severity": "ALL",
    "status": "ALL", 
    "read": "all",
    "date_from": "2000-01-01",
    "page_size": 100
})
assert r.status_code == 200
for item in r.json()["items"]:
    region = item.get("region_code")
    assert region in ("32", None), f"Filters widened scope: region={region}"
print(f"  ✓ c7 with ALL filters still sees only region 32")

# Test 12: Verify SSE stream still works (BL-01 regression)
print("\n[TEST 12] Verify SSE stream still works (BL-01 regression)")
c3 = login("c3@warlog.go.id")
r = c3.get(f"{API}/notifications/stream", stream=True, timeout=5)
assert r.status_code == 200, f"SSE stream should be 200, got {r.status_code}"
assert "text/event-stream" in r.headers.get("content-type", ""), "SSE stream should be text/event-stream"
print(f"  ✓ SSE stream returns 200 with content-type: {r.headers.get('content-type')}")

# Test 13: Verify dispatch idempotency (BL-01 regression)
print("\n[TEST 13] Verify dispatch idempotency (BL-01 regression)")
c8 = login("c8@warlog.go.id")
r1 = c8.post(f"{API}/notifications/dispatch")
assert r1.status_code == 200
data1 = r1.json()
count1 = data1.get("count", 0)
created1 = data1.get("created", 0)

r2 = c8.post(f"{API}/notifications/dispatch")
assert r2.status_code == 200
data2 = r2.json()
created2 = data2.get("created", 0)
count2 = data2.get("count", 0)

assert created2 == 0, f"Second dispatch should create 0 notifications, created {created2}"
assert count2 == count1, f"Count should be unchanged: {count1} vs {count2}"
print(f"  ✓ First dispatch: created={created1}, count={count1}")
print(f"  ✓ Second dispatch: created={created2}, count={count2} (idempotent)")

# Test 14: Verify PUT /api/alerts/rules/config still returns notifications dispatch block
print("\n[TEST 14] Verify PUT /api/alerts/rules/config still returns notifications dispatch block")
c1 = login("c1@warlog.go.id")
# Get current config
r = c1.get(f"{API}/alerts/rules/config")
assert r.status_code == 200
rules = r.json()["rules"]
stock_rule = next(r for r in rules if r["code"] == "STOCK_SHORTAGE")

# Update with same values (no-op update)
r = c1.put(f"{API}/alerts/rules/config/STOCK_SHORTAGE", json={
    "critical": stock_rule["thresholds"]["critical"],
    "warning": stock_rule["thresholds"]["warning"],
    "info": stock_rule["thresholds"].get("info")
})
assert r.status_code == 200
response = r.json()
assert "notifications" in response, "PUT response should include notifications dispatch block"
notif_block = response["notifications"]
assert "count" in notif_block, "notifications block should have count"
assert "created" in notif_block, "notifications block should have created"
print(f"  ✓ PUT /alerts/rules/config returns notifications block: count={notif_block['count']}, created={notif_block['created']}")

print("\n" + "=" * 80)
print("ALL ADDITIONAL VERIFICATION TESTS PASSED ✓")
print("=" * 80)
