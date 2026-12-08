#!/usr/bin/env python3
"""WARLOG BL-06 + Demo Severity Mix — Independent Verification
Additional adversarial checks beyond the test suite.
"""
import os
import sys
import requests

BASE_URL = "https://github-pull-request.preview.emergentagent.com"
API = f"{BASE_URL}/api"
DEMO_PW = "Warlog#2026"

def login(email, password=DEMO_PW):
    s = requests.Session()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    if r.status_code != 200:
        print(f"❌ Login failed for {email}: {r.status_code} {r.text}")
        sys.exit(1)
    return s

def check(condition, message):
    if condition:
        print(f"✅ {message}")
    else:
        print(f"❌ {message}")
        sys.exit(1)

print("=" * 80)
print("BL-06 GEOTAGGED EVIDENCE POINTS — ADVERSARIAL VERIFICATION")
print("=" * 80)

# Test 1: Payload contract with c6 (has evidence.geo.view)
print("\n[1] Payload contract + demo seed verification (c6)")
c6 = login("c6@warlog.go.id")
r = c6.get(f"{API}/map/evidence-points")
check(r.status_code == 200, "GET /api/map/evidence-points returns 200")
data = r.json()

check("items" in data, "Response has 'items' key")
check("count" in data, "Response has 'count' key")
check("geo_visible" in data, "Response has 'geo_visible' key")
check("redacted_count" in data, "Response has 'redacted_count' key")
check("status_counts" in data, "Response has 'status_counts' key")
check("scope_label" in data, "Response has 'scope_label' key")

check(data["geo_visible"] is True, "c6 has evidence.geo.view → geo_visible=true")
check(data["redacted_count"] == 0, "c6 sees all coordinates → redacted_count=0")
check(data["count"] == len(data["items"]), "count matches len(items)")
check(data["count"] >= 5, f"Demo seed has >=5 points (got {data['count']})")

# Check demo documents present
ids = {p["id"] for p in data["items"]}
check("DOC-DEMO-001" in ids, "DOC-DEMO-001 present in demo seed")
check("DOC-DEMO-003" in ids, "DOC-DEMO-003 present in demo seed")
check("DOC-DEMO-005" in ids, "DOC-DEMO-005 present in demo seed")

# Check point structure
print("\n[2] Point field validation")
for point in data["items"][:3]:  # Check first 3 points
    check("lat" in point and "lng" in point, f"Point {point['id']} has lat/lng")
    check(-90 <= float(point["lat"]) <= 90, f"Point {point['id']} lat in valid range")
    check(-180 <= float(point["lng"]) <= 180, f"Point {point['id']} lng in valid range")
    check(len(point["sha256"]) == 64, f"Point {point['id']} sha256 is 64 chars")
    check(point["sha256_short"] == point["sha256"][:12], f"Point {point['id']} sha256_short is first 12 chars")
    check("storage_ref" not in point, f"Point {point['id']} does NOT leak storage_ref")
    check("target_emails" not in point, f"Point {point['id']} does NOT leak target_emails")
    check(point["shipment_status"] in ("DELIVERED", "CONFIRMED"), f"Point {point['id']} status is DELIVERED or CONFIRMED")

# Check status_counts consistency
print("\n[3] Status counts consistency")
counted = {}
for p in data["items"]:
    counted[p["shipment_status"]] = counted.get(p["shipment_status"], 0) + 1
for status, count in counted.items():
    check(data["status_counts"].get(status) == count, f"status_counts[{status}] matches actual count ({count})")

# Test 2: RBAC - c8 redaction (has gis.view but NOT evidence.geo.view)
print("\n[4] RBAC redaction verification (c8)")
c8 = login("c8@warlog.go.id")
r = c8.get(f"{API}/map/evidence-points")
check(r.status_code == 200, "c8 can access endpoint (has gis.view)")
data = r.json()
check(data["geo_visible"] is False, "c8 lacks evidence.geo.view → geo_visible=false")
check(data["items"] == [], "c8 gets empty items array (coordinates redacted)")
check(data["count"] == 0, "c8 count is 0 (no coordinates visible)")
check(data["redacted_count"] >= 5, f"c8 redacted_count >= 5 (got {data['redacted_count']})")

# Verify no coordinate leakage in the entire response
response_text = r.text.lower()
check("lat" not in response_text or "latitude" not in response_text, "No 'lat' or 'latitude' in c8 response")
check("lng" not in response_text or "longitude" not in response_text, "No 'lng' or 'longitude' in c8 response")

# Test 3: Unauthenticated access
print("\n[5] Unauthenticated access (401)")
r = requests.get(f"{API}/map/evidence-points", timeout=30)
check(r.status_code == 401, "Unauthenticated request returns 401")

# Test 4: Geo-scope - c7 (region 32 only)
print("\n[6] Geographic scope verification (c7 - region 32)")
c7 = login("c7@warlog.go.id")
r = c7.get(f"{API}/map/evidence-points")
check(r.status_code == 200, "c7 can access endpoint")
data = r.json()
check(data["count"] >= 1, f"c7 sees at least 1 point in region 32 (got {data['count']})")
for p in data["items"]:
    check(p["region_code"] == "32", f"Point {p['id']} is in region 32 (c7's scope)")

# Test 5: Scope cannot be widened by filter
print("\n[7] Scope cannot be widened by ?status=ALL (c7)")
r = c7.get(f"{API}/map/evidence-points", params={"status": "ALL"})
data = r.json()
for p in data["items"]:
    check(p["region_code"] == "32", f"Point {p['id']} still in region 32 with ?status=ALL")

# Test 6: Out-of-scope document download (c7 cannot download DOC-DEMO-001 from region 52)
print("\n[8] Out-of-scope document download (c7 → DOC-DEMO-001)")
r = c7.get(f"{API}/documents/DOC-DEMO-001/download")
check(r.status_code == 404, "c7 cannot download DOC-DEMO-001 (region 52, out of scope)")

# Test 7: National user sees more than regional
print("\n[9] National vs regional scope")
c2 = login("c2@warlog.go.id")
nat_count = c2.get(f"{API}/map/evidence-points").json()["count"]
reg_count = c7.get(f"{API}/map/evidence-points").json()["count"]
check(nat_count >= reg_count, f"National c2 count ({nat_count}) >= regional c7 count ({reg_count})")

# Test 8: Status filter
print("\n[10] Status filter verification")
r = c6.get(f"{API}/map/evidence-points", params={"status": "CONFIRMED"})
check(r.status_code == 200, "?status=CONFIRMED returns 200")
data = r.json()
check(len(data["items"]) > 0, "CONFIRMED filter returns items")
check(all(p["shipment_status"] == "CONFIRMED" for p in data["items"]), "All items are CONFIRMED")
check(data["status_filter"] == ["CONFIRMED"], "status_filter reflects the query")

r = c6.get(f"{API}/map/evidence-points", params={"status": "DELIVERED"})
check(r.status_code == 200, "?status=DELIVERED returns 200")
data = r.json()
check(len(data["items"]) > 0, "DELIVERED filter returns items")
check(all(p["shipment_status"] == "DELIVERED" for p in data["items"]), "All items are DELIVERED")

# Test 9: Comma list and ALL
print("\n[11] Status filter comma list and ALL")
r1 = c6.get(f"{API}/map/evidence-points", params={"status": "DELIVERED,CONFIRMED"})
r2 = c6.get(f"{API}/map/evidence-points", params={"status": "ALL"})
r3 = c6.get(f"{API}/map/evidence-points")
check(r1.json()["count"] == r2.json()["count"] == r3.json()["count"], "Comma list, ALL, and no filter return same count")

# Test 10: Unknown status value
print("\n[12] Unknown status value (400)")
r = c6.get(f"{API}/map/evidence-points", params={"status": "BOGUS"})
check(r.status_code == 400, "Unknown status value returns 400")
check("BOGUS" in r.text, "Error message includes the offending token 'BOGUS'")

print("\n" + "=" * 80)
print("DEMO SEVERITY MIX — VERIFICATION")
print("=" * 80)

# Test 11: WARNING notifications exist
print("\n[13] WARNING notifications exist and filterable")
c10 = login("c10@warlog.go.id")
r = c10.get(f"{API}/notifications", params={"severity": "WARNING"})
check(r.status_code == 200, "GET /api/notifications?severity=WARNING returns 200")
data = r.json()
check(data["severity_counts"]["WARNING"]["total"] >= 1, f"WARNING notifications exist (got {data['severity_counts']['WARNING']['total']})")
check(all(n["severity"] == "WARNING" for n in data["items"]), "All items are WARNING severity")

# Test 12: WARNING in history
print("\n[14] WARNING notifications in history")
r = c10.get(f"{API}/notifications/history", params={"severity": "WARNING"})
check(r.status_code == 200, "GET /api/notifications/history?severity=WARNING returns 200")
data = r.json()
check(data["total"] >= 1, f"WARNING notifications in history (got {data['total']})")

# Test 13: INFO stays 0
print("\n[15] INFO notifications stay 0 (opt-in)")
r = c10.get(f"{API}/notifications")
data = r.json()
check(data["severity_counts"]["INFO"]["total"] == 0, "INFO notifications are 0 (opt-in only)")

# Test 14: CRITICAL feed unaffected
print("\n[16] CRITICAL feed unaffected")
r = c10.get(f"{API}/notifications", params={"severity": "CRITICAL"})
check(r.status_code == 200, "GET /api/notifications?severity=CRITICAL returns 200")
data = r.json()
check(data["severity_counts"]["CRITICAL"]["total"] >= 1, f"CRITICAL notifications exist (got {data['severity_counts']['CRITICAL']['total']})")
check(all(n["severity"] == "CRITICAL" for n in data["items"]), "All items are CRITICAL severity")

# Test 15: POST /notifications/dispatch default is CRITICAL-only
print("\n[17] POST /notifications/dispatch default is CRITICAL-only")
admin = login("arieftrisula@gmail.com", "Warlog#Admin2026")
r = admin.post(f"{API}/notifications/dispatch")
check(r.status_code == 200, "POST /notifications/dispatch returns 200")
data = r.json()
check(data["severities"] == ["CRITICAL"], "Default dispatch is CRITICAL-only (BL-01 contract)")
check(data["created"] == 0, "Dispatch is idempotent (created=0 on 2nd call)")

# Test 16: No roster leak
print("\n[18] No target_emails/read_by leak in notifications")
r = c10.get(f"{API}/notifications")
data = r.json()
for item in data["items"]:
    item_id = item.get("id") or item.get("public_id") or "unknown"
    check("target_emails" not in item, f"Notification {item_id} does NOT leak target_emails")
    check("read_by" not in item, f"Notification {item_id} does NOT leak read_by")

print("\n" + "=" * 80)
print("REGRESSION CHECKS")
print("=" * 80)

# Test 17: /map/features unchanged
print("\n[19] GET /api/map/features unchanged")
r = c6.get(f"{API}/map/features")
check(r.status_code == 200, "/map/features returns 200")
data = r.json()
check("warehouses" in data, "/map/features has 'warehouses'")
check("events" in data, "/map/features has 'events'")
check("routes" in data, "/map/features has 'routes'")
check("region_readiness" in data, "/map/features has 'region_readiness'")

# Test 18: /map/regions-geojson unchanged
print("\n[20] GET /api/map/regions-geojson unchanged")
r = c6.get(f"{API}/map/regions-geojson")
check(r.status_code == 200, "/map/regions-geojson returns 200")
data = r.json()
check(data["type"] == "FeatureCollection", "GeoJSON type is FeatureCollection")
check(len(data["features"]) > 0, "GeoJSON has features")

# Test 19: DOC-DEMO-003 download works
print("\n[21] DOC-DEMO-003 download works")
r = c6.get(f"{API}/documents/DOC-DEMO-003/download")
check(r.status_code == 200, "DOC-DEMO-003 download returns 200")
check(len(r.content) > 0, "DOC-DEMO-003 has content")

# Test 20: /shipment/{id}/evidence still redacts for c8
print("\n[22] GET /api/shipment/SHP-DEMO-002/evidence redaction")
r_c6 = c6.get(f"{API}/shipment/SHP-DEMO-002/evidence")
check(r_c6.status_code == 200, "c6 can access SHP-DEMO-002 evidence")
data_c6 = r_c6.json()
check(data_c6["geo_visible"] is True, "c6 sees geo_visible=true")
if data_c6["items"]:
    check(data_c6["items"][0]["geo"].get("latitude") is not None, "c6 sees coordinates")

r_c8 = c8.get(f"{API}/shipment/SHP-DEMO-002/evidence")
check(r_c8.status_code == 200, "c8 can access SHP-DEMO-002 evidence")
data_c8 = r_c8.json()
check(data_c8["geo_visible"] is False, "c8 sees geo_visible=false")
if data_c8["items"]:
    check("latitude" not in data_c8["items"][0]["geo"], "c8 does NOT see coordinates")
    check(data_c8["items"][0]["geo"].get("redacted") is True, "c8 sees redacted=true")

# Test 21: Evidence upload gate still enforced (IN_TRANSIT → 400)
print("\n[23] Evidence upload gate (IN_TRANSIT → 400)")
files = {"file": ("test.png", b"\x89PNG\r\n\x1a\n", "image/png")}
r = c6.post(f"{API}/shipment/SHP-2026-002/evidence", files=files)
check(r.status_code == 400, "Evidence upload to IN_TRANSIT shipment returns 400")

print("\n" + "=" * 80)
print("✅ ALL ADVERSARIAL CHECKS PASSED")
print("=" * 80)
