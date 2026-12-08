"""
Verify specific region name mappings are correct
"""
import requests
import os

BACKEND_URL = os.environ.get("REACT_APP_BACKEND_URL", "https://github-pull-request.preview.emergentagent.com")
API_BASE = f"{BACKEND_URL}/api"

# Expected mappings
EXPECTED_NAMES = {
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

def login(email, password):
    session = requests.Session()
    resp = session.post(f"{API_BASE}/auth/login", json={"email": email, "password": password})
    if resp.status_code != 200:
        raise Exception(f"Login failed: {resp.status_code}")
    return session

def main():
    print("="*80)
    print("REGION NAME MAPPING VERIFICATION")
    print("="*80)
    
    session = login("c2@warlog.go.id", "Warlog#2026")
    
    # Get regions list
    resp = session.get(f"{API_BASE}/regions")
    data = resp.json()
    
    print("\nVerifying region name mappings:")
    print("-" * 80)
    
    all_correct = True
    for item in data["items"]:
        code = item["code"]
        name = item["name"]
        expected = EXPECTED_NAMES.get(code)
        
        if expected:
            if name == expected:
                print(f"✅ {code:3s} → {name:30s} (CORRECT)")
            else:
                print(f"❌ {code:3s} → {name:30s} (EXPECTED: {expected})")
                all_correct = False
        else:
            print(f"ℹ️  {code:3s} → {name:30s} (not in expected list)")
    
    print("-" * 80)
    if all_correct:
        print("✅ ALL REGION NAMES ARE CORRECT")
        return 0
    else:
        print("❌ SOME REGION NAMES ARE INCORRECT")
        return 1

if __name__ == "__main__":
    import sys
    sys.exit(main())
