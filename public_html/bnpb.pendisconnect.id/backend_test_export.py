"""
Comprehensive backend test for REPORT EXPORT endpoints (BL-09 + BL-08).

Verification requirements:
1. Response contract (200, Content-Type, Content-Disposition, X-Export-Rows, format)
2. Filters honored and can only narrow
3. Authorization (403/401)
4. GEO SCOPE (most important) - c7 must export ONLY region 32
5. AUDIT - each successful export writes ONE export.generate row
6. CONTENT SANITY - region cells show "Nama (kode)", mismatch difference is prose
7. Full regression
"""
import os
import re
import requests
from datetime import datetime

# Environment
BASE_URL = os.environ.get("REACT_APP_BACKEND_URL", "https://github-pull-request.preview.emergentagent.com")
API_URL = f"{BASE_URL}/api"

# Test credentials
SUPERADMIN = {"email": "arieftrisula@gmail.com", "password": "Warlog#Admin2026"}
CREDENTIALS = {
    "c1": {"email": "c1@warlog.go.id", "password": "Warlog#2026"},
    "c2": {"email": "c2@warlog.go.id", "password": "Warlog#2026"},
    "c3": {"email": "c3@warlog.go.id", "password": "Warlog#2026"},
    "c7": {"email": "c7@warlog.go.id", "password": "Warlog#2026"},  # region 32 only
    "c9": {"email": "c9@warlog.go.id", "password": "Warlog#2026"},  # NO distribution.view
    "c10": {"email": "c10@warlog.go.id", "password": "Warlog#2026"},
}

def login(email, password):
    """Login and return session with cookies."""
    s = requests.Session()
    r = s.post(f"{API_URL}/auth/login", json={"email": email, "password": password})
    assert r.status_code == 200, f"Login failed for {email}: {r.status_code} {r.text}"
    return s

def test_group_1_distributions_response_contract():
    """GROUP 1: Response contract for /exports/distributions"""
    print("\n=== GROUP 1: DISTRIBUTIONS RESPONSE CONTRACT ===")
    s = login(**CREDENTIALS["c2"])
    
    # Test 1.1: CSV format
    print("TEST 1.1: CSV format response contract")
    r = s.get(f"{API_URL}/exports/distributions?format=csv")
    assert r.status_code == 200, f"Expected 200, got {r.status_code}"
    assert r.headers["Content-Type"] == "text/csv; charset=utf-8", f"Wrong Content-Type: {r.headers['Content-Type']}"
    
    # Check Content-Disposition
    cd = r.headers.get("Content-Disposition", "")
    assert "attachment" in cd, f"Missing 'attachment' in Content-Disposition: {cd}"
    assert "WARLOG-Distribusi-" in cd, f"Wrong filename pattern: {cd}"
    assert cd.endswith('.csv"'), f"Filename should end with .csv: {cd}"
    
    # Extract filename and validate format WARLOG-Distribusi-YYYYMMDD-HHMM.csv
    filename_match = re.search(r'filename="(WARLOG-Distribusi-\d{8}-\d{4}\.csv)"', cd)
    assert filename_match, f"Filename doesn't match pattern: {cd}"
    filename = filename_match.group(1)
    print(f"  ✓ Filename: {filename}")
    
    # Check X-Export-Rows header
    assert "X-Export-Rows" in r.headers, "Missing X-Export-Rows header"
    rows = int(r.headers["X-Export-Rows"])
    print(f"  ✓ X-Export-Rows: {rows}")
    
    # Check CSV format: UTF-8 BOM + semicolon delimiter + header row
    content = r.content
    assert content.startswith(b'\xef\xbb\xbf'), "CSV missing UTF-8 BOM"
    text = content.decode('utf-8')
    lines = text.strip().split('\r\n')
    assert len(lines) >= 1, "CSV should have at least header row"
    header = lines[0]
    assert ';' in header, "CSV should use ';' as delimiter"
    assert "No. Perintah" in header, f"CSV header missing expected column: {header}"
    
    # Count data rows (excluding header)
    data_rows = len(lines) - 1
    assert rows == data_rows, f"X-Export-Rows ({rows}) doesn't match actual data rows ({data_rows})"
    print(f"  ✓ CSV format valid: UTF-8 BOM, ';' delimiter, {data_rows} data rows")
    
    # Test 1.2: PDF format
    print("TEST 1.2: PDF format response contract")
    r = s.get(f"{API_URL}/exports/distributions?format=pdf")
    assert r.status_code == 200, f"Expected 200, got {r.status_code}"
    assert r.headers["Content-Type"] == "application/pdf", f"Wrong Content-Type: {r.headers['Content-Type']}"
    
    cd = r.headers.get("Content-Disposition", "")
    assert "WARLOG-Distribusi-" in cd, f"Wrong filename pattern: {cd}"
    assert cd.endswith('.pdf"'), f"Filename should end with .pdf: {cd}"
    
    # Check PDF magic bytes
    assert r.content.startswith(b'%PDF'), "PDF should start with %PDF magic bytes"
    print(f"  ✓ PDF format valid: starts with %PDF, size {len(r.content)} bytes")
    
    # Test 1.3: Unknown format returns 400
    print("TEST 1.3: Unknown format returns 400 with Bahasa message")
    r = s.get(f"{API_URL}/exports/distributions?format=xlsx")
    assert r.status_code == 400, f"Expected 400, got {r.status_code}"
    error = r.json()
    assert "tidak dikenal" in error.get("detail", "").lower(), f"Error message should be in Bahasa: {error}"
    assert "xlsx" in error.get("detail", ""), f"Error should mention the unknown format: {error}"
    print(f"  ✓ Unknown format rejected: {error.get('detail')}")
    
    print("✅ GROUP 1 PASSED")

def test_group_2_mismatches_response_contract():
    """GROUP 2: Response contract for /exports/mismatches"""
    print("\n=== GROUP 2: MISMATCHES RESPONSE CONTRACT ===")
    s = login(**CREDENTIALS["c9"])  # c9 has sku.map.view
    
    # Test 2.1: CSV format
    print("TEST 2.1: CSV format response contract")
    r = s.get(f"{API_URL}/exports/mismatches?format=csv")
    assert r.status_code == 200, f"Expected 200, got {r.status_code}"
    assert r.headers["Content-Type"] == "text/csv; charset=utf-8", f"Wrong Content-Type: {r.headers['Content-Type']}"
    
    cd = r.headers.get("Content-Disposition", "")
    assert "WARLOG-Ketidaksesuaian-" in cd, f"Wrong filename pattern: {cd}"
    assert cd.endswith('.csv"'), f"Filename should end with .csv: {cd}"
    
    # Check CSV format
    content = r.content
    assert content.startswith(b'\xef\xbb\xbf'), "CSV missing UTF-8 BOM"
    text = content.decode('utf-8')
    lines = text.strip().split('\r\n')
    header = lines[0]
    assert ';' in header, "CSV should use ';' as delimiter"
    assert "Kunci Temuan" in header, f"CSV header missing expected column: {header}"
    print(f"  ✓ CSV format valid")
    
    # Test 2.2: PDF format
    print("TEST 2.2: PDF format response contract")
    r = s.get(f"{API_URL}/exports/mismatches?format=pdf")
    assert r.status_code == 200, f"Expected 200, got {r.status_code}"
    assert r.headers["Content-Type"] == "application/pdf", f"Wrong Content-Type: {r.headers['Content-Type']}"
    assert r.content.startswith(b'%PDF'), "PDF should start with %PDF magic bytes"
    print(f"  ✓ PDF format valid")
    
    print("✅ GROUP 2 PASSED")

def test_group_3_filters_honored():
    """GROUP 3: Filters are honored and can only narrow"""
    print("\n=== GROUP 3: FILTERS HONORED ===")
    s = login(**CREDENTIALS["c2"])
    
    # Test 3.1: Get baseline list
    print("TEST 3.1: Compare export with list endpoint (distributions)")
    r_list = s.get(f"{API_URL}/distributions?status=DRAFT")
    assert r_list.status_code == 200
    list_data = r_list.json()
    list_ids = [item["distribution_id"] for item in list_data["items"]]
    print(f"  List endpoint returned {len(list_ids)} DRAFT orders")
    
    # Export with same filter
    r_export = s.get(f"{API_URL}/exports/distributions?format=csv&status=DRAFT")
    assert r_export.status_code == 200
    csv_text = r_export.content.decode('utf-8')
    lines = csv_text.strip().split('\r\n')
    
    # Extract IDs from CSV (first column after header)
    export_ids = []
    for line in lines[1:]:  # Skip header
        if line.strip():
            cols = line.split(';')
            if cols:
                export_ids.append(cols[0])
    
    print(f"  Export returned {len(export_ids)} rows")
    assert set(export_ids) == set(list_ids), f"Export IDs don't match list IDs"
    print(f"  ✓ Export matches list endpoint exactly")
    
    # Test 3.2: Unknown filter value returns 400
    print("TEST 3.2: Unknown filter value returns 400")
    r = s.get(f"{API_URL}/exports/distributions?format=csv&status=BOGUS")
    assert r.status_code == 400, f"Expected 400 for unknown status, got {r.status_code}"
    print(f"  ✓ Unknown status rejected")
    
    # Test 3.3: Multiple filters narrow results
    print("TEST 3.3: Multiple filters narrow results")
    r_all = s.get(f"{API_URL}/exports/distributions?format=csv")
    assert r_all.status_code == 200
    all_rows = int(r_all.headers["X-Export-Rows"])
    
    r_filtered = s.get(f"{API_URL}/exports/distributions?format=csv&priority=CRITICAL")
    assert r_filtered.status_code == 200
    filtered_rows = int(r_filtered.headers["X-Export-Rows"])
    
    assert filtered_rows <= all_rows, f"Filtered ({filtered_rows}) should be <= all ({all_rows})"
    print(f"  ✓ Filter narrowed from {all_rows} to {filtered_rows} rows")
    
    print("✅ GROUP 3 PASSED")

def test_group_4_authorization():
    """GROUP 4: Authorization checks"""
    print("\n=== GROUP 4: AUTHORIZATION ===")
    
    # Test 4.1: c9 (NO distribution.view) gets 403 on distributions export
    print("TEST 4.1: c9 (NO distribution.view) gets 403 on distributions export")
    s = login(**CREDENTIALS["c9"])
    r = s.get(f"{API_URL}/exports/distributions?format=csv")
    assert r.status_code == 403, f"Expected 403, got {r.status_code}"
    print(f"  ✓ c9 correctly rejected (403)")
    
    # Test 4.2: c3 (NO sku.map.view) gets 403 on mismatches export
    print("TEST 4.2: c3 (NO sku.map.view) gets 403 on mismatches export")
    s = login(**CREDENTIALS["c3"])
    r = s.get(f"{API_URL}/exports/mismatches?format=csv")
    assert r.status_code == 403, f"Expected 403, got {r.status_code}"
    print(f"  ✓ c3 correctly rejected (403)")
    
    # Test 4.3: Anonymous gets 401
    print("TEST 4.3: Anonymous gets 401 on both endpoints")
    anon = requests.Session()
    r1 = anon.get(f"{API_URL}/exports/distributions?format=csv")
    assert r1.status_code == 401, f"Expected 401, got {r1.status_code}"
    r2 = anon.get(f"{API_URL}/exports/mismatches?format=csv")
    assert r2.status_code == 401, f"Expected 401, got {r2.status_code}"
    print(f"  ✓ Anonymous correctly rejected (401)")
    
    print("✅ GROUP 4 PASSED")

def test_group_5_geo_scope():
    """GROUP 5: GEO SCOPE - most important test"""
    print("\n=== GROUP 5: GEO SCOPE (MOST IMPORTANT) ===")
    
    # Test 5.1: c7 (region 32 only) exports only region 32 distributions
    print("TEST 5.1: c7 (region 32) exports ONLY region 32 distributions")
    s_c7 = login(**CREDENTIALS["c7"])
    
    # Get c7's list
    r_list = s_c7.get(f"{API_URL}/distributions")
    assert r_list.status_code == 200
    list_data = r_list.json()
    c7_list_count = list_data["count"]
    print(f"  c7 list endpoint shows {c7_list_count} distributions")
    
    # Export for c7
    r_export = s_c7.get(f"{API_URL}/exports/distributions?format=csv")
    assert r_export.status_code == 200
    c7_export_rows = int(r_export.headers["X-Export-Rows"])
    print(f"  c7 export shows {c7_export_rows} rows")
    
    assert c7_export_rows == c7_list_count, f"Export count ({c7_export_rows}) must match list count ({c7_list_count})"
    
    # Verify all rows are region 32 (Jawa Barat)
    csv_text = r_export.content.decode('utf-8')
    lines = csv_text.strip().split('\r\n')
    for i, line in enumerate(lines[1:], 1):  # Skip header
        if line.strip():
            # Region is 3rd column (Wilayah Tujuan)
            cols = line.split(';')
            if len(cols) >= 3:
                region_cell = cols[2]
                assert "Jawa Barat" in region_cell or "32" in region_cell, \
                    f"Row {i} should be region 32: {region_cell}"
    print(f"  ✓ All {c7_export_rows} rows are region 32 (Jawa Barat)")
    
    # Test 5.2: c7 with status=ALL cannot widen scope
    print("TEST 5.2: c7 with status=ALL cannot widen scope")
    r = s_c7.get(f"{API_URL}/exports/distributions?format=csv&status=ALL")
    assert r.status_code == 200
    rows_with_all = int(r.headers["X-Export-Rows"])
    assert rows_with_all == c7_export_rows, \
        f"status=ALL should not widen scope: {rows_with_all} vs {c7_export_rows}"
    print(f"  ✓ status=ALL did not widen scope (still {rows_with_all} rows)")
    
    # Test 5.3: c7 with region=52 should get 400 (out of scope)
    print("TEST 5.3: c7 with region=52 filter should return 400 (out of scope)")
    r = s_c7.get(f"{API_URL}/exports/distributions?format=csv&region=52")
    # Should either return 400 (validation rejects out-of-scope region) or 200 with 0 rows
    if r.status_code == 400:
        print(f"  ✓ c7 cannot access region 52 (400 validation error)")
    elif r.status_code == 200:
        rows_52 = int(r.headers["X-Export-Rows"])
        assert rows_52 == 0, f"c7 should not see region 52 rows, got {rows_52}"
        print(f"  ✓ c7 cannot access region 52 (0 rows)")
    else:
        raise AssertionError(f"Unexpected status code: {r.status_code}")
    
    # Test 5.4: National user (c2) sees more than c7
    print("TEST 5.4: National user (c2) sees more distributions than c7")
    s_c2 = login(**CREDENTIALS["c2"])
    r = s_c2.get(f"{API_URL}/exports/distributions?format=csv")
    assert r.status_code == 200
    c2_rows = int(r.headers["X-Export-Rows"])
    assert c2_rows >= c7_export_rows, f"National c2 ({c2_rows}) should see >= regional c7 ({c7_export_rows})"
    print(f"  ✓ National c2 sees {c2_rows} rows >= c7's {c7_export_rows} rows")
    
    print("✅ GROUP 5 PASSED")

def test_group_6_audit():
    """GROUP 6: AUDIT trail"""
    print("\n=== GROUP 6: AUDIT TRAIL ===")
    s = login(**CREDENTIALS["c10"])  # c10 has audit.view
    
    # Test 6.1: Successful export writes audit entry
    print("TEST 6.1: Successful export writes ONE audit entry")
    
    # Get current audit count
    r = s.get(f"{API_URL}/audit?action=export.generate")
    assert r.status_code == 200
    before_count = r.json()["count"]
    print(f"  Audit entries before export: {before_count}")
    
    # Perform export
    r = s.get(f"{API_URL}/exports/distributions?format=csv&status=DRAFT")
    assert r.status_code == 200
    export_rows = int(r.headers["X-Export-Rows"])
    
    # Check audit increased by exactly 1
    r = s.get(f"{API_URL}/audit?action=export.generate")
    assert r.status_code == 200
    after_count = r.json()["count"]
    print(f"  Audit entries after export: {after_count}")
    
    assert after_count == before_count + 1, \
        f"Audit should increase by 1: {before_count} -> {after_count}"
    
    # Verify audit entry content
    audit_items = r.json()["items"]
    latest = audit_items[0]  # Most recent
    assert latest["action"] == "export.generate"
    assert latest["entity"] == "report"
    assert latest["entity_id"] == "distributions"
    
    extra = latest["extra"]
    assert extra["format"] == "csv"
    assert extra["rows"] == export_rows
    assert "total_in_scope" in extra
    assert "filters" in extra
    assert "filename" in extra
    assert "WARLOG-Distribusi-" in extra["filename"]
    print(f"  ✓ Audit entry correct: {extra['filename']}, {extra['rows']} rows")
    
    # Test 6.2: Failed export (403) writes NO audit entry
    print("TEST 6.2: Failed export (403) writes NO audit entry")
    s_c9 = login(**CREDENTIALS["c9"])
    
    # Get audit count
    s_audit = login(**CREDENTIALS["c10"])
    r = s_audit.get(f"{API_URL}/audit?action=export.generate")
    before_fail = r.json()["count"]
    
    # Try export that will fail
    r = s_c9.get(f"{API_URL}/exports/distributions?format=csv")
    assert r.status_code == 403
    
    # Check audit unchanged
    r = s_audit.get(f"{API_URL}/audit?action=export.generate")
    after_fail = r.json()["count"]
    assert after_fail == before_fail, \
        f"Failed export should not write audit: {before_fail} -> {after_fail}"
    print(f"  ✓ Failed export (403) did not write audit entry")
    
    # Test 6.3: Mismatches export also audited
    print("TEST 6.3: Mismatches export also writes audit entry")
    s_c9 = login(**CREDENTIALS["c9"])  # c9 has sku.map.view
    
    r = s_audit.get(f"{API_URL}/audit?action=export.generate&entity_id=mismatches")
    before_mm = r.json()["count"]
    
    r = s_c9.get(f"{API_URL}/exports/mismatches?format=pdf")
    assert r.status_code == 200
    
    r = s_audit.get(f"{API_URL}/audit?action=export.generate&entity_id=mismatches")
    after_mm = r.json()["count"]
    assert after_mm == before_mm + 1, \
        f"Mismatches export should write audit: {before_mm} -> {after_mm}"
    print(f"  ✓ Mismatches export audited correctly")
    
    print("✅ GROUP 6 PASSED")

def test_group_7_content_sanity():
    """GROUP 7: Content sanity checks"""
    print("\n=== GROUP 7: CONTENT SANITY ===")
    
    # Test 7.1: Region cells show "Nama (kode)" not bare code
    print("TEST 7.1: Region cells show 'Nama (kode)' format")
    s = login(**CREDENTIALS["c2"])
    r = s.get(f"{API_URL}/exports/distributions?format=csv")
    assert r.status_code == 200
    
    csv_text = r.content.decode('utf-8')
    lines = csv_text.strip().split('\r\n')
    
    # Check region column (3rd column: Wilayah Tujuan)
    region_pattern = re.compile(r'[A-Za-z\s]+\s*\(\d{2}\)')  # "Name (code)"
    found_regions = []
    for line in lines[1:]:  # Skip header
        if line.strip():
            cols = line.split(';')
            if len(cols) >= 3:
                region_cell = cols[2]
                if region_cell and region_cell != '—':
                    found_regions.append(region_cell)
                    # Should match pattern like "Jawa Barat (32)"
                    assert region_pattern.search(region_cell), \
                        f"Region should be 'Nama (kode)' format: {region_cell}"
    
    print(f"  ✓ Checked {len(found_regions)} region cells, all in 'Nama (kode)' format")
    if found_regions:
        print(f"    Example: {found_regions[0]}")
    
    # Test 7.2: Mismatch "Perbedaan" column contains prose, not dict repr
    print("TEST 7.2: Mismatch 'Perbedaan' column contains prose (not dict repr)")
    s = login(**CREDENTIALS["c9"])
    r = s.get(f"{API_URL}/exports/mismatches?format=csv")
    assert r.status_code == 200
    
    csv_text = r.content.decode('utf-8')
    lines = csv_text.strip().split('\r\n')
    
    # "Perbedaan" is 7th column
    dict_pattern = re.compile(r"['\"]?field['\"]?\s*:")  # Detect dict-like structure
    found_diffs = []
    for line in lines[1:]:  # Skip header
        if line.strip():
            cols = line.split(';')
            if len(cols) >= 7:
                diff_cell = cols[6]
                if diff_cell and diff_cell != '—':
                    found_diffs.append(diff_cell)
                    # Should NOT contain dict-like patterns
                    assert not dict_pattern.search(diff_cell), \
                        f"Perbedaan should be prose, not dict: {diff_cell}"
                    # Should NOT contain Python dict repr like "{'field': ...}"
                    assert not diff_cell.strip().startswith('{'), \
                        f"Perbedaan should not start with '{{': {diff_cell}"
    
    print(f"  ✓ Checked {len(found_diffs)} difference cells, all are prose (not dict)")
    if found_diffs:
        print(f"    Example: {found_diffs[0][:80]}...")
    
    print("✅ GROUP 7 PASSED")

def main():
    """Run all test groups"""
    print("=" * 70)
    print("REPORT EXPORT BACKEND VERIFICATION")
    print("Environment:", BASE_URL)
    print("=" * 70)
    
    try:
        test_group_1_distributions_response_contract()
        test_group_2_mismatches_response_contract()
        test_group_3_filters_honored()
        test_group_4_authorization()
        test_group_5_geo_scope()
        test_group_6_audit()
        test_group_7_content_sanity()
        
        print("\n" + "=" * 70)
        print("✅ ALL TESTS PASSED")
        print("=" * 70)
        return 0
    except AssertionError as e:
        print(f"\n❌ TEST FAILED: {e}")
        return 1
    except Exception as e:
        print(f"\n❌ ERROR: {e}")
        import traceback
        traceback.print_exc()
        return 1

if __name__ == "__main__":
    exit(main())
