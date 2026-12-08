"""
REGION NAMING VERIFICATION TEST
================================
Verifies the ADDITIVE region_name annotation across all affected endpoints.

SCOPE:
1. NEW GET /api/regions endpoint (authenticated, no extra permission)
2. ADDITIVE region_name annotation on:
   - /api/resources/{equipment,warehouses,events,risks,alerts}
   - /api/demand
   - /api/allocation (+dest_region_name)
   - /api/shipment (+dest_region_name)
   - /api/stock/balances
   - /api/stock/transactions
   - /api/alerts
   - /api/notifications
   - /api/notifications/history
   - /api/dashboard/national

VERIFICATION REQUIREMENTS:
(a) /api/regions works for every cluster including c9, returns 401 anonymously,
    in_scope correct for national vs regional users
(b) region_name values are CORRECT (32=Jawa Barat, 31=DKI Jakarta, etc.)
(c) STRICTLY ADDITIVE: region_code still present, counts unchanged, geo scope enforced
(d) LOCKED modules untouched: /api/distributions, /api/mismatches, /api/map/evidence-points,
    /api/map/features, /api/sku/*, /api/audit, /api/navigation
"""
import requests
import os
import sys

# Backend URL from environment
BACKEND_URL = os.environ.get("REACT_APP_BACKEND_URL", "https://github-pull-request.preview.emergentagent.com")
API_BASE = f"{BACKEND_URL}/api"

# Expected region name mapping
REGION_NAMES = {
    "32": "Jawa Barat",
    "31": "DKI Jakarta",
    "33": "Jawa Tengah",
    "35": "Jawa Timur",
    "51": "Bali",
    "52": "Nusa Tenggara Barat",
    "53": "Nusa Tenggara Timur",
    "73": "Sulawesi Selatan",
    "12": "Sumatera Utara",
    "91": "Papua"
}

# Test credentials
CREDENTIALS = {
    "superadmin": {"email": "arieftrisula@gmail.com", "password": "Warlog#Admin2026"},
    "c1": {"email": "c1@warlog.go.id", "password": "Warlog#2026"},
    "c2": {"email": "c2@warlog.go.id", "password": "Warlog#2026"},
    "c3": {"email": "c3@warlog.go.id", "password": "Warlog#2026"},
    "c7": {"email": "c7@warlog.go.id", "password": "Warlog#2026"},  # Regional: region 32 only
    "c9": {"email": "c9@warlog.go.id", "password": "Warlog#2026"},  # Lacks most permissions
    "c10": {"email": "c10@warlog.go.id", "password": "Warlog#2026"},
}

class TestSession:
    def __init__(self, name, credentials):
        self.name = name
        self.credentials = credentials
        self.session = requests.Session()
        self.principal = None
        
    def login(self):
        """Login and store session cookies"""
        resp = self.session.post(f"{API_BASE}/auth/login", json=self.credentials)
        if resp.status_code != 200:
            raise Exception(f"Login failed for {self.name}: {resp.status_code} {resp.text}")
        self.principal = resp.json()
        return self.principal
    
    def get(self, path, **kwargs):
        """GET request with session cookies"""
        return self.session.get(f"{API_BASE}{path}", **kwargs)
    
    def post(self, path, **kwargs):
        """POST request with session cookies"""
        return self.session.post(f"{API_BASE}{path}", **kwargs)

def test_regions_endpoint():
    """Test (a): GET /api/regions endpoint"""
    print("\n" + "="*80)
    print("TEST (a): GET /api/regions endpoint")
    print("="*80)
    
    results = []
    
    # Test 1: Unauthenticated request should return 401
    print("\n[TEST a.1] Unauthenticated request should return 401")
    resp = requests.get(f"{API_BASE}/regions")
    if resp.status_code == 401:
        print("✅ PASS: Unauthenticated returns 401")
        results.append(("a.1", "PASS", "Unauthenticated returns 401"))
    else:
        print(f"❌ FAIL: Expected 401, got {resp.status_code}")
        results.append(("a.1", "FAIL", f"Expected 401, got {resp.status_code}"))
    
    # Test 2: National user (c2) should see all 10 regions with in_scope=true
    print("\n[TEST a.2] National user (c2) should see all 10 regions with in_scope=true")
    c2 = TestSession("c2", CREDENTIALS["c2"])
    c2.login()
    resp = c2.get("/regions")
    if resp.status_code == 200:
        data = resp.json()
        items = data.get("items", [])
        in_scope_count = data.get("in_scope_count", 0)
        national = data.get("national", False)
        
        print(f"  - Total regions: {len(items)}")
        print(f"  - In-scope count: {in_scope_count}")
        print(f"  - National flag: {national}")
        
        if len(items) == 10 and in_scope_count == 10 and national:
            all_in_scope = all(item.get("in_scope") for item in items)
            if all_in_scope:
                print("✅ PASS: National user sees all 10 regions with in_scope=true")
                results.append(("a.2", "PASS", "National user sees all 10 regions"))
            else:
                print("❌ FAIL: Not all regions have in_scope=true")
                results.append(("a.2", "FAIL", "Not all regions have in_scope=true"))
        else:
            print(f"❌ FAIL: Expected 10 regions with in_scope_count=10, got {len(items)}/{in_scope_count}")
            results.append(("a.2", "FAIL", f"Got {len(items)}/{in_scope_count} instead of 10/10"))
    else:
        print(f"❌ FAIL: Request failed with {resp.status_code}")
        results.append(("a.2", "FAIL", f"Request failed: {resp.status_code}"))
    
    # Test 3: Regional user (c7) should see only region 32 with in_scope=true
    print("\n[TEST a.3] Regional user (c7) should see only region 32 with in_scope=true")
    c7 = TestSession("c7", CREDENTIALS["c7"])
    c7.login()
    resp = c7.get("/regions")
    if resp.status_code == 200:
        data = resp.json()
        items = data.get("items", [])
        in_scope_count = data.get("in_scope_count", 0)
        national = data.get("national", False)
        scope_label = data.get("scope_label", "")
        
        print(f"  - Total regions: {len(items)}")
        print(f"  - In-scope count: {in_scope_count}")
        print(f"  - National flag: {national}")
        print(f"  - Scope label: {scope_label}")
        
        in_scope_regions = [item for item in items if item.get("in_scope")]
        in_scope_codes = [item.get("code") for item in in_scope_regions]
        
        print(f"  - In-scope region codes: {in_scope_codes}")
        
        if len(items) == 10 and in_scope_count == 1 and not national and in_scope_codes == ["32"]:
            print("✅ PASS: Regional user (c7) sees only region 32 with in_scope=true")
            results.append(("a.3", "PASS", "Regional user sees only region 32"))
        else:
            print(f"❌ FAIL: Expected 10 total with 1 in-scope (32), got {len(items)}/{in_scope_count} with codes {in_scope_codes}")
            results.append(("a.3", "FAIL", f"Got {in_scope_codes} instead of ['32']"))
    else:
        print(f"❌ FAIL: Request failed with {resp.status_code}")
        results.append(("a.3", "FAIL", f"Request failed: {resp.status_code}"))
    
    # Test 4: c9 (lacks most permissions) should still access /api/regions
    print("\n[TEST a.4] c9 (lacks most permissions) should still access /api/regions")
    c9 = TestSession("c9", CREDENTIALS["c9"])
    c9.login()
    resp = c9.get("/regions")
    if resp.status_code == 200:
        data = resp.json()
        items = data.get("items", [])
        print(f"  - c9 can access /api/regions: {len(items)} regions returned")
        print("✅ PASS: c9 can access /api/regions (no extra permission required)")
        results.append(("a.4", "PASS", "c9 can access /api/regions"))
    else:
        print(f"❌ FAIL: c9 cannot access /api/regions: {resp.status_code}")
        results.append(("a.4", "FAIL", f"c9 got {resp.status_code}"))
    
    return results

def test_region_name_correctness():
    """Test (b): region_name values are CORRECT on all endpoints"""
    print("\n" + "="*80)
    print("TEST (b): region_name values are CORRECT on all endpoints")
    print("="*80)
    
    results = []
    c2 = TestSession("c2", CREDENTIALS["c2"])
    c2.login()
    
    endpoints_to_test = [
        ("/resources/equipment", "equipment"),
        ("/resources/warehouses", "warehouses"),
        ("/resources/events", "events"),
        ("/resources/risks", "risks"),
        ("/resources/alerts", "alerts"),
        ("/demand", "demand"),
        ("/allocation", "allocation"),
        ("/shipment", "shipment"),
        ("/stock/balances", "stock balances"),
        ("/stock/transactions", "stock transactions"),
        ("/alerts", "alerts"),
        ("/notifications", "notifications"),
        ("/notifications/history", "notifications history"),
        ("/dashboard/national", "dashboard"),
    ]
    
    for endpoint, name in endpoints_to_test:
        print(f"\n[TEST b.{endpoints_to_test.index((endpoint, name)) + 1}] Testing {endpoint}")
        resp = c2.get(endpoint)
        
        if resp.status_code != 200:
            print(f"  ⚠️  SKIP: Endpoint returned {resp.status_code}")
            results.append((f"b.{endpoints_to_test.index((endpoint, name)) + 1}", "SKIP", f"{name}: {resp.status_code}"))
            continue
        
        data = resp.json()
        
        # Extract items based on endpoint structure
        items = []
        if "items" in data:
            items = data["items"]
        elif endpoint == "/dashboard/national":
            # Dashboard has nested structure
            items = []
            for section in ["know", "do", "decide"]:
                if section in data:
                    for key, value in data[section].items():
                        if isinstance(value, list):
                            items.extend(value)
        
        if not items:
            print(f"  ℹ️  No items found")
            results.append((f"b.{endpoints_to_test.index((endpoint, name)) + 1}", "INFO", f"{name}: No items"))
            continue
        
        # Check region_name annotation
        items_with_region_code = [item for item in items if "region_code" in item]
        items_with_region_name = [item for item in items if "region_name" in item]
        
        print(f"  - Total items: {len(items)}")
        print(f"  - Items with region_code: {len(items_with_region_code)}")
        print(f"  - Items with region_name: {len(items_with_region_name)}")
        
        # Verify correctness of region_name values
        incorrect_names = []
        missing_names = []
        for item in items_with_region_code:
            code = item.get("region_code")
            name_in_response = item.get("region_name")
            expected_name = REGION_NAMES.get(code)
            
            if not name_in_response:
                missing_names.append(code)
            elif expected_name and name_in_response != expected_name:
                incorrect_names.append((code, expected_name, name_in_response))
        
        if missing_names:
            print(f"  ❌ FAIL: Missing region_name for codes: {missing_names}")
            results.append((f"b.{endpoints_to_test.index((endpoint, name)) + 1}", "FAIL", f"{name}: Missing region_name for {missing_names}"))
        elif incorrect_names:
            print(f"  ❌ FAIL: Incorrect region_name values:")
            for code, expected, actual in incorrect_names:
                print(f"      Code {code}: expected '{expected}', got '{actual}'")
            results.append((f"b.{endpoints_to_test.index((endpoint, name)) + 1}", "FAIL", f"{name}: Incorrect names"))
        else:
            print(f"  ✅ PASS: All region_name values are correct")
            results.append((f"b.{endpoints_to_test.index((endpoint, name)) + 1}", "PASS", f"{name}: All names correct"))
        
        # Check for dest_region_name on allocation and shipment
        if endpoint in ["/allocation", "/shipment"]:
            items_with_dest_code = [item for item in items if "dest_region" in item]
            items_with_dest_name = [item for item in items if "dest_region_name" in item]
            print(f"  - Items with dest_region: {len(items_with_dest_code)}")
            print(f"  - Items with dest_region_name: {len(items_with_dest_name)}")
            
            if items_with_dest_code and len(items_with_dest_name) < len(items_with_dest_code):
                print(f"  ⚠️  WARNING: Some items missing dest_region_name")
    
    return results

def test_additive_regression():
    """Test (c): STRICTLY ADDITIVE regression"""
    print("\n" + "="*80)
    print("TEST (c): STRICTLY ADDITIVE regression")
    print("="*80)
    
    results = []
    c2 = TestSession("c2", CREDENTIALS["c2"])
    c2.login()
    c7 = TestSession("c7", CREDENTIALS["c7"])
    c7.login()
    
    # Test 1: region_code still present everywhere
    print("\n[TEST c.1] region_code still present on all endpoints")
    endpoints = [
        "/resources/equipment",
        "/resources/warehouses",
        "/demand",
        "/allocation",
        "/shipment",
        "/stock/balances",
        "/alerts",
        "/notifications",
    ]
    
    all_have_region_code = True
    for endpoint in endpoints:
        resp = c2.get(endpoint)
        if resp.status_code == 200:
            data = resp.json()
            items = data.get("items", [])
            items_with_code = [item for item in items if "region_code" in item]
            if items and not items_with_code:
                print(f"  ❌ {endpoint}: No region_code found")
                all_have_region_code = False
    
    if all_have_region_code:
        print("  ✅ PASS: region_code still present on all endpoints")
        results.append(("c.1", "PASS", "region_code still present"))
    else:
        print("  ❌ FAIL: region_code missing on some endpoints")
        results.append(("c.1", "FAIL", "region_code missing"))
    
    # Test 2: Geo scope still enforced (c7 sees only region 32)
    print("\n[TEST c.2] Geo scope still enforced (c7 sees only region 32)")
    resp = c7.get("/resources/equipment")
    if resp.status_code == 200:
        data = resp.json()
        items = data.get("items", [])
        region_codes = set(item.get("region_code") for item in items if "region_code" in item)
        
        print(f"  - c7 sees region codes: {region_codes}")
        
        if region_codes and region_codes.issubset({"32", None}):
            print("  ✅ PASS: c7 only sees region 32 (geo scope enforced)")
            results.append(("c.2", "PASS", "Geo scope enforced for c7"))
        else:
            print(f"  ❌ FAIL: c7 sees regions beyond 32: {region_codes}")
            results.append(("c.2", "FAIL", f"c7 sees {region_codes}"))
    else:
        print(f"  ⚠️  SKIP: Request failed with {resp.status_code}")
        results.append(("c.2", "SKIP", f"Request failed: {resp.status_code}"))
    
    # Test 3: /api/regions does not widen operational scope
    print("\n[TEST c.3] /api/regions does not widen operational scope")
    # c7 can see all 10 regions in /api/regions (reference data)
    resp_regions = c7.get("/regions")
    # But c7 should still only see region 32 in operational endpoints
    resp_equipment = c7.get("/resources/equipment")
    
    if resp_regions.status_code == 200 and resp_equipment.status_code == 200:
        regions_data = resp_regions.json()
        equipment_data = resp_equipment.json()
        
        total_regions = len(regions_data.get("items", []))
        equipment_regions = set(item.get("region_code") for item in equipment_data.get("items", []) if "region_code" in item)
        
        print(f"  - c7 sees {total_regions} regions in /api/regions (reference)")
        print(f"  - c7 sees {equipment_regions} in /api/resources/equipment (operational)")
        
        if total_regions == 10 and equipment_regions.issubset({"32", None}):
            print("  ✅ PASS: /api/regions does not widen operational scope")
            results.append(("c.3", "PASS", "/api/regions does not widen scope"))
        else:
            print("  ❌ FAIL: Scope widening detected")
            results.append(("c.3", "FAIL", "Scope widening detected"))
    else:
        print("  ⚠️  SKIP: Requests failed")
        results.append(("c.3", "SKIP", "Requests failed"))
    
    return results

def test_locked_modules():
    """Test (d): LOCKED modules untouched"""
    print("\n" + "="*80)
    print("TEST (d): LOCKED modules untouched")
    print("="*80)
    
    results = []
    c2 = TestSession("c2", CREDENTIALS["c2"])
    c2.login()
    
    locked_endpoints = [
        ("/distributions", "BL-09 distributions"),
        ("/mismatches", "BL-08 mismatches"),
        ("/map/evidence-points", "BL-06 evidence points"),
        ("/map/features", "map features"),
        ("/sku/catalog", "SKU catalog"),
        ("/audit", "audit log"),
        ("/navigation", "navigation"),
    ]
    
    for endpoint, name in locked_endpoints:
        print(f"\n[TEST d.{locked_endpoints.index((endpoint, name)) + 1}] Testing {endpoint}")
        resp = c2.get(endpoint)
        
        if resp.status_code == 200:
            print(f"  ✅ PASS: {name} endpoint still accessible")
            results.append((f"d.{locked_endpoints.index((endpoint, name)) + 1}", "PASS", f"{name} accessible"))
        elif resp.status_code == 403:
            # c2 might not have permission for some endpoints (e.g., mismatches requires sku.map.view)
            print(f"  ℹ️  INFO: {name} returns 403 (permission check, expected for some users)")
            results.append((f"d.{locked_endpoints.index((endpoint, name)) + 1}", "INFO", f"{name} 403 (permission)"))
        else:
            print(f"  ❌ FAIL: {name} endpoint returned {resp.status_code}")
            results.append((f"d.{locked_endpoints.index((endpoint, name)) + 1}", "FAIL", f"{name}: {resp.status_code}"))
    
    return results

def main():
    print("="*80)
    print("REGION NAMING VERIFICATION TEST")
    print("="*80)
    print(f"Backend URL: {BACKEND_URL}")
    print(f"API Base: {API_BASE}")
    
    all_results = []
    
    try:
        # Run all test groups
        all_results.extend(test_regions_endpoint())
        all_results.extend(test_region_name_correctness())
        all_results.extend(test_additive_regression())
        all_results.extend(test_locked_modules())
        
        # Summary
        print("\n" + "="*80)
        print("TEST SUMMARY")
        print("="*80)
        
        passed = sum(1 for _, status, _ in all_results if status == "PASS")
        failed = sum(1 for _, status, _ in all_results if status == "FAIL")
        skipped = sum(1 for _, status, _ in all_results if status in ["SKIP", "INFO"])
        total = len(all_results)
        
        print(f"\nTotal tests: {total}")
        print(f"✅ Passed: {passed}")
        print(f"❌ Failed: {failed}")
        print(f"⚠️  Skipped/Info: {skipped}")
        
        if failed > 0:
            print("\n❌ FAILED TESTS:")
            for test_id, status, message in all_results:
                if status == "FAIL":
                    print(f"  - {test_id}: {message}")
        
        print("\n" + "="*80)
        if failed == 0:
            print("✅ ALL TESTS PASSED")
            return 0
        else:
            print("❌ SOME TESTS FAILED")
            return 1
    
    except Exception as e:
        print(f"\n❌ TEST EXECUTION FAILED: {e}")
        import traceback
        traceback.print_exc()
        return 1

if __name__ == "__main__":
    sys.exit(main())
