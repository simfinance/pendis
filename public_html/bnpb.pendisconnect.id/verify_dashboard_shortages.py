"""
Verify dashboard critical_shortages has both region_code and region_name
"""
import requests
import os

BACKEND_URL = os.environ.get("REACT_APP_BACKEND_URL", "https://github-pull-request.preview.emergentagent.com")
API_BASE = f"{BACKEND_URL}/api"

def login(email, password):
    session = requests.Session()
    resp = session.post(f"{API_BASE}/auth/login", json={"email": email, "password": password})
    if resp.status_code != 200:
        raise Exception(f"Login failed: {resp.status_code}")
    return session

def main():
    print("="*80)
    print("DASHBOARD CRITICAL_SHORTAGES VERIFICATION")
    print("="*80)
    
    session = login("c2@warlog.go.id", "Warlog#2026")
    
    # Get dashboard
    resp = session.get(f"{API_BASE}/dashboard/national")
    data = resp.json()
    
    critical_shortages = data.get("decide", {}).get("critical_shortages", [])
    
    print(f"\nFound {len(critical_shortages)} critical shortages")
    print("-" * 80)
    
    if not critical_shortages:
        print("ℹ️  No critical shortages found (this is OK)")
        return 0
    
    all_have_code = True
    all_have_name = True
    
    for i, shortage in enumerate(critical_shortages[:5], 1):  # Check first 5
        has_code = "region_code" in shortage
        has_name = "region_name" in shortage
        
        code = shortage.get("region_code", "MISSING")
        name = shortage.get("region_name", "MISSING")
        item = shortage.get("item", "?")
        warehouse = shortage.get("warehouse", "?")
        
        print(f"{i}. {item} @ {warehouse}")
        print(f"   region_code: {code} {'✅' if has_code else '❌'}")
        print(f"   region_name: {name} {'✅' if has_name else '❌'}")
        
        if not has_code:
            all_have_code = False
        if not has_name:
            all_have_name = False
    
    print("-" * 80)
    
    if all_have_code and all_have_name:
        print("✅ ALL critical_shortages have both region_code and region_name")
        return 0
    else:
        if not all_have_code:
            print("❌ Some critical_shortages missing region_code")
        if not all_have_name:
            print("❌ Some critical_shortages missing region_name")
        return 1

if __name__ == "__main__":
    import sys
    sys.exit(main())
