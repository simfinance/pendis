"""BL-06 Enhancement — Adversarial verification of capture-time filter.

Independent verification beyond the test suite, focusing on edge cases and
partition completeness as requested in the review.
"""
import os
import requests
from datetime import datetime, timedelta

BASE_URL = os.environ.get("REACT_APP_BACKEND_URL", "https://github-pull-request.preview.emergentagent.com").rstrip("/")
API = f"{BASE_URL}/api"

def login(email, password="Warlog#2026"):
    s = requests.Session()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    assert r.status_code == 200, f"Login failed: {r.status_code} {r.text}"
    return s

def test_narrowing_filters():
    """Verify open-ended date_from, open-ended date_to, and single-day window."""
    print("\n=== TEST 1: NARROWING FILTERS ===")
    s = login("c6@warlog.go.id")
    
    # Get full dataset
    full = s.get(f"{API}/map/evidence-points").json()
    print(f"✓ Full dataset: {full['count']} points")
    
    # Get all capture timestamps
    captures = sorted([p["captured_at"] for p in full["items"]])
    earliest_day = captures[0][:10]
    latest_day = captures[-1][:10]
    middle_day = captures[len(captures)//2][:10]
    
    print(f"  Date range: {earliest_day} to {latest_day}")
    
    # Test open-ended date_from
    from_result = s.get(f"{API}/map/evidence-points", params={"date_from": middle_day}).json()
    print(f"✓ Open-ended FROM ({middle_day}): {from_result['count']} points (narrowed from {full['count']})")
    assert from_result['count'] <= full['count'], "date_from should narrow results"
    assert all(p["captured_at"][:10] >= middle_day for p in from_result["items"]), "date_from filter failed"
    
    # Test open-ended date_to
    to_result = s.get(f"{API}/map/evidence-points", params={"date_to": middle_day}).json()
    print(f"✓ Open-ended TO ({middle_day}): {to_result['count']} points (narrowed from {full['count']})")
    assert to_result['count'] <= full['count'], "date_to should narrow results"
    assert all(p["captured_at"][:10] <= middle_day for p in to_result["items"]), "date_to filter failed"
    
    # Test single-day window (end-of-day inclusivity)
    # Pick a day we know has a point
    target_point = full["items"][0]
    target_day = target_point["captured_at"][:10]
    single_day = s.get(f"{API}/map/evidence-points", 
                       params={"date_from": target_day, "date_to": target_day}).json()
    print(f"✓ Single-day window ({target_day}): {single_day['count']} points")
    assert target_point["id"] in [p["id"] for p in single_day["items"]], \
        f"Single-day window must include point {target_point['id']} captured on {target_day}"
    assert all(p["captured_at"][:10] == target_day for p in single_day["items"]), \
        "Single-day window should only contain points from that day"
    
    print("✅ NARROWING FILTERS: ALL PASSED")

def test_partition_completeness():
    """Verify splitting the full range at a pivot reproduces every point exactly once."""
    print("\n=== TEST 2: PARTITION COMPLETENESS ===")
    s = login("c6@warlog.go.id")
    
    full = s.get(f"{API}/map/evidence-points").json()
    captures = sorted([p["captured_at"] for p in full["items"]])
    pivot_day = captures[len(captures)//2][:10]
    
    print(f"✓ Full dataset: {full['count']} points")
    print(f"  Pivot day: {pivot_day}")
    
    # Split at pivot
    before = s.get(f"{API}/map/evidence-points", params={"date_to": pivot_day}).json()
    after = s.get(f"{API}/map/evidence-points", params={"date_from": pivot_day}).json()
    
    print(f"✓ Before pivot (date_to={pivot_day}): {before['count']} points")
    print(f"✓ After pivot (date_from={pivot_day}): {after['count']} points")
    
    ids_before = set(p["id"] for p in before["items"])
    ids_after = set(p["id"] for p in after["items"])
    ids_full = set(p["id"] for p in full["items"])
    
    # Union should equal full set
    union = ids_before | ids_after
    assert union == ids_full, f"Union mismatch: {len(union)} vs {len(ids_full)}"
    print(f"✓ Union of partitions equals full set: {len(union)} points")
    
    # Overlap should only be points on the pivot day
    overlap = ids_before & ids_after
    print(f"✓ Overlap: {len(overlap)} points (should only be from pivot day)")
    for pid in overlap:
        point = next(p for p in full["items"] if p["id"] == pid)
        assert point["captured_at"][:10] == pivot_day, \
            f"Overlapping point {pid} not on pivot day: {point['captured_at'][:10]}"
    
    print("✅ PARTITION COMPLETENESS: ALL PASSED")

def test_validation_errors():
    """Verify validation: inverted range, malformed values, blank strings, ISO timestamps."""
    print("\n=== TEST 3: VALIDATION ===")
    s = login("c6@warlog.go.id")
    
    # Inverted range
    r = s.get(f"{API}/map/evidence-points", 
              params={"date_from": "2026-09-10", "date_to": "2026-09-01"})
    assert r.status_code == 400, f"Inverted range should return 400, got {r.status_code}"
    print("✓ Inverted range (date_from > date_to) → 400")
    
    # Malformed values
    malformed = ["bogus", "2026-13-45", "10/09/2026", "2026-09-99T00:00:00"]
    for bad in malformed:
        r = s.get(f"{API}/map/evidence-points", params={"date_from": bad})
        assert r.status_code == 400, f"Malformed '{bad}' should return 400, got {r.status_code}"
    print(f"✓ Malformed values {malformed} → 400")
    
    # Blank strings ignored
    full = s.get(f"{API}/map/evidence-points").json()
    blank = s.get(f"{API}/map/evidence-points", params={"date_from": "", "date_to": ""}).json()
    assert blank["count"] == full["count"], "Blank strings should be ignored"
    assert blank["filters"]["date_from"] is None and blank["filters"]["date_to"] is None
    print("✓ Blank strings ignored (same result as no filter)")
    
    # ISO timestamp accepted
    iso = s.get(f"{API}/map/evidence-points", 
                params={"date_from": "2000-01-01T00:00:00+00:00"}).json()
    assert iso["count"] >= 1, "ISO timestamp should be accepted"
    assert iso["filters"]["date_from"].startswith("2000-01-01"), \
        f"ISO timestamp not normalized: {iso['filters']['date_from']}"
    print("✓ ISO timestamp accepted and normalized in filters.date_from")
    
    print("✅ VALIDATION: ALL PASSED")

def test_far_past_window():
    """Verify far-past window returns count=0 but total_in_scope and date_bounds populated."""
    print("\n=== TEST 4: FAR-PAST WINDOW ===")
    s = login("c6@warlog.go.id")
    
    far_past = s.get(f"{API}/map/evidence-points", 
                     params={"date_from": "1970-01-01", "date_to": "1971-12-31"}).json()
    
    print(f"✓ Far-past window (1970-1971): count={far_past['count']}, items={len(far_past['items'])}")
    assert far_past["count"] == 0, "Far-past window should have count=0"
    assert far_past["items"] == [], "Far-past window should have empty items"
    
    # But total_in_scope and date_bounds should still be populated
    assert far_past["total_in_scope"] >= 1, \
        f"total_in_scope should show data exists: {far_past['total_in_scope']}"
    assert far_past["date_bounds"]["earliest"] is not None, \
        "date_bounds.earliest should be populated"
    assert far_past["date_bounds"]["latest"] is not None, \
        "date_bounds.latest should be populated"
    
    print(f"✓ total_in_scope={far_past['total_in_scope']} (data exists outside window)")
    print(f"✓ date_bounds: {far_past['date_bounds']['earliest'][:10]} to {far_past['date_bounds']['latest'][:10]}")
    print("✅ FAR-PAST WINDOW: ALL PASSED")

def test_combined_filters():
    """Verify combined status + date filters behave as AND."""
    print("\n=== TEST 5: COMBINED FILTERS ===")
    s = login("c6@warlog.go.id")
    
    # Get CONFIRMED points
    confirmed = s.get(f"{API}/map/evidence-points", params={"status": "CONFIRMED"}).json()
    print(f"✓ CONFIRMED status: {confirmed['count']} points")
    
    # Apply date filter to CONFIRMED
    combined = s.get(f"{API}/map/evidence-points", 
                     params={"status": "CONFIRMED", "date_from": "2000-01-01"}).json()
    print(f"✓ CONFIRMED + date_from=2000-01-01: {combined['count']} points")
    
    assert combined["count"] <= confirmed["count"], "Combined filter should narrow or maintain count"
    assert all(p["shipment_status"] == "CONFIRMED" for p in combined["items"]), \
        "All items should be CONFIRMED"
    assert combined["filters"]["status"] == ["CONFIRMED"], "status filter should be in response"
    assert combined["filters"]["date_from"] is not None, "date_from should be in response"
    
    # Test with narrow date range that should return 0
    narrow = s.get(f"{API}/map/evidence-points", 
                   params={"status": "CONFIRMED", "date_to": "1971-01-01"}).json()
    assert narrow["count"] == 0, "Narrow date range should return 0"
    print("✓ CONFIRMED + date_to=1971-01-01: 0 points (filters work as AND)")
    
    print("✅ COMBINED FILTERS: ALL PASSED")

def test_security_scope_and_redaction():
    """Verify filters cannot widen scope and redaction still holds."""
    print("\n=== TEST 6: SECURITY (SCOPE & REDACTION) ===")
    
    # Test c7 (region 32 only) with wide date range
    c7 = login("c7@warlog.go.id")
    c7_wide = c7.get(f"{API}/map/evidence-points", 
                     params={"date_from": "2000-01-01", "date_to": "2099-12-31", 
                             "status": "ALL"}).json()
    print(f"✓ c7 (region 32) with wide date range + status=ALL: {c7_wide['count']} points")
    assert all(p["region_code"] == "32" for p in c7_wide["items"]), \
        "c7 should only see region 32 points even with wide filters"
    print("  All points are region 32 (scope cannot be widened)")
    
    # Test c8 (no evidence.geo.view) with date filter
    c8 = login("c8@warlog.go.id")
    c8_filtered = c8.get(f"{API}/map/evidence-points", 
                         params={"date_from": "2000-01-01"}).json()
    print(f"✓ c8 (no evidence.geo.view) with date_from=2000-01-01:")
    assert c8_filtered["geo_visible"] is False, "c8 should have geo_visible=false"
    assert c8_filtered["items"] == [], "c8 should get empty items (redacted)"
    assert c8_filtered["redacted_count"] >= 1, \
        f"c8 should see redacted_count: {c8_filtered['redacted_count']}"
    print(f"  geo_visible=false, items=[], redacted_count={c8_filtered['redacted_count']}")
    
    # Test far-past window for c8 (redacted_count should be 0)
    c8_past = c8.get(f"{API}/map/evidence-points", 
                     params={"date_to": "1971-01-01"}).json()
    assert c8_past["redacted_count"] == 0, \
        "redacted_count should honour the window (0 for far-past)"
    print(f"✓ c8 with date_to=1971-01-01: redacted_count={c8_past['redacted_count']} (honours window)")
    
    # Test unauthenticated
    r = requests.get(f"{API}/map/evidence-points", 
                     params={"date_from": "2000-01-01"}, timeout=30)
    assert r.status_code == 401, f"Unauthenticated should return 401, got {r.status_code}"
    print("✓ Unauthenticated request → 401")
    
    print("✅ SECURITY: ALL PASSED")

def test_regression():
    """Verify existing endpoints unchanged."""
    print("\n=== TEST 7: REGRESSION ===")
    s = login("c6@warlog.go.id")
    
    # Unfiltered /map/evidence-points still returns full contract
    full = s.get(f"{API}/map/evidence-points").json()
    required = ["items", "count", "geo_visible", "redacted_count", "status_counts", 
                "scope_label", "status_filter", "filters", "total_in_scope", "date_bounds"]
    for key in required:
        assert key in full, f"Missing key in unfiltered response: {key}"
    print(f"✓ Unfiltered /map/evidence-points has all required keys: {required}")
    
    # /map/features unchanged
    features = s.get(f"{API}/map/features").json()
    assert "warehouses" in features and "events" in features, "/map/features broken"
    print("✓ /map/features unchanged (warehouses, events present)")
    
    # /map/regions-geojson unchanged
    regions = s.get(f"{API}/map/regions-geojson").json()
    assert regions["type"] == "FeatureCollection", "/map/regions-geojson broken"
    print("✓ /map/regions-geojson unchanged (FeatureCollection)")
    
    # Document download works
    r = s.get(f"{API}/documents/DOC-DEMO-003/download")
    assert r.status_code == 200, f"Document download failed: {r.status_code}"
    print("✓ /documents/DOC-DEMO-003/download returns 200")
    
    # Shipment evidence list still redacts for c8
    c6_evidence = s.get(f"{API}/shipment/SHP-DEMO-002/evidence").json()
    assert c6_evidence["geo_visible"] is True, "c6 should see coordinates"
    
    c8 = login("c8@warlog.go.id")
    c8_evidence = c8.get(f"{API}/shipment/SHP-DEMO-002/evidence").json()
    assert c8_evidence["geo_visible"] is False, "c8 should not see coordinates"
    print("✓ /shipment/SHP-DEMO-002/evidence still redacts for c8")
    
    # Evidence upload on IN_TRANSIT still 400
    files = {"file": ("test.png", b"\x89PNG\r\n\x1a\n", "image/png")}
    r = s.post(f"{API}/shipment/SHP-2026-002/evidence", files=files)
    assert r.status_code == 400, f"IN_TRANSIT upload should be 400, got {r.status_code}"
    print("✓ Evidence upload on IN_TRANSIT SHP-2026-002 still returns 400")
    
    # Demo severity mix intact
    c10 = login("c10@warlog.go.id")
    notifs = c10.get(f"{API}/notifications").json()
    assert notifs["severity_counts"]["CRITICAL"]["total"] > 0, "CRITICAL notifications missing"
    assert notifs["severity_counts"]["WARNING"]["total"] > 0, "WARNING notifications missing"
    assert notifs["severity_counts"]["INFO"]["total"] == 0, "INFO should be 0"
    print(f"✓ Demo severity mix intact: CRITICAL={notifs['severity_counts']['CRITICAL']['total']}, "
          f"WARNING={notifs['severity_counts']['WARNING']['total']}, INFO=0")
    
    # Dispatch default still CRITICAL-only
    admin = login("arieftrisula@gmail.com", "Warlog#Admin2026")
    dispatch = admin.post(f"{API}/notifications/dispatch").json()
    assert dispatch["severities"] == ["CRITICAL"], \
        f"Dispatch default should be CRITICAL-only, got {dispatch['severities']}"
    assert dispatch["created"] == 0, "Dispatch should be idempotent"
    print("✓ POST /notifications/dispatch (no params) returns severities=['CRITICAL'], idempotent")
    
    print("✅ REGRESSION: ALL PASSED")

if __name__ == "__main__":
    print("=" * 70)
    print("BL-06 ENHANCEMENT — ADVERSARIAL VERIFICATION")
    print("Capture-time (date range) filter on GET /api/map/evidence-points")
    print("=" * 70)
    
    try:
        test_narrowing_filters()
        test_partition_completeness()
        test_validation_errors()
        test_far_past_window()
        test_combined_filters()
        test_security_scope_and_redaction()
        test_regression()
        
        print("\n" + "=" * 70)
        print("✅ ALL ADVERSARIAL TESTS PASSED")
        print("=" * 70)
    except AssertionError as e:
        print(f"\n❌ TEST FAILED: {e}")
        raise
    except Exception as e:
        print(f"\n❌ ERROR: {e}")
        raise
