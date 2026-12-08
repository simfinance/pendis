"""WARLOG BL-06 backend tests — geotagged handover evidence points on the
Peta Resiliensi Nasional (GET /api/map/evidence-points), plus the demo severity
mix (CRITICAL + WARNING notifications in the demo dataset).

Coverage groups:
  * TestEvidencePointsShape   — payload contract + demo seed presence
  * TestEvidencePointsRbac    — gis.view gate, evidence.geo.view redaction, 401
  * TestEvidencePointsScope   — geographic scoping (C7 = region 32 only)
  * TestEvidencePointsFilter  — status filter + validation
  * TestDemoSeverityMix       — WARNING notifications exist and are filterable
  * TestBl06Regression        — existing map endpoints unchanged, download works

Additive only: no existing endpoint contract is modified.
"""
import os

import pytest
import requests

BASE_URL = os.environ.get("REACT_APP_BACKEND_URL", "").rstrip("/")
API = f"{BASE_URL}/api"

ADMIN = (os.environ.get("ADMIN_EMAIL", "arieftrisula@gmail.com"), "Warlog#Admin2026")
DEMO_PW = "Warlog#2026"

REQUIRED_KEYS = ("items", "count", "geo_visible", "redacted_count", "status_counts", "scope_label")
POINT_KEYS = ("id", "shipment_id", "shipment_status", "region_code", "region_name",
              "from_warehouse", "items_summary", "filename", "sha256", "sha256_short",
              "uploaded_by", "uploaded_at", "geo_source", "captured_at")


def _login(email, password=DEMO_PW):
    s = requests.Session()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    assert r.status_code == 200, f"login failed for {email}: {r.status_code} {r.text}"
    return s


@pytest.fixture(scope="module")
def admin_sess():
    return _login(*ADMIN)


@pytest.fixture(scope="module")
def c6_sess():
    """Distribution officer — gis.view + evidence.geo.view, national scope."""
    return _login("c6@warlog.go.id")


@pytest.fixture(scope="module")
def c8_sess():
    """Has distribution.view/gis.view but NOT evidence.geo.view (redaction)."""
    return _login("c8@warlog.go.id")


@pytest.fixture(scope="module")
def c7_sess():
    """BPBD Jawa Barat — geo scope limited to region 32."""
    return _login("c7@warlog.go.id")


@pytest.fixture(scope="module")
def c10_sess():
    """Audit/notification cluster used for the severity-mix checks."""
    return _login("c10@warlog.go.id")


# --------------------------------------------------------------------------
# shape / seed
# --------------------------------------------------------------------------
class TestEvidencePointsShape:
    def test_payload_contract(self, c6_sess):
        r = c6_sess.get(f"{API}/map/evidence-points")
        assert r.status_code == 200, r.text
        d = r.json()
        for k in REQUIRED_KEYS:
            assert k in d, f"missing key {k}"
        assert d["geo_visible"] is True
        assert d["redacted_count"] == 0
        assert isinstance(d["items"], list)
        assert d["count"] == len(d["items"])

    def test_demo_seed_present(self, c6_sess):
        d = c6_sess.get(f"{API}/map/evidence-points").json()
        assert d["count"] >= 5, f"demo geotagged evidence missing: {d['count']}"
        ids = {p["id"] for p in d["items"]}
        assert {"DOC-DEMO-001", "DOC-DEMO-003", "DOC-DEMO-005"} <= ids, ids

    def test_point_fields_and_coordinates(self, c6_sess):
        d = c6_sess.get(f"{API}/map/evidence-points").json()
        for p in d["items"]:
            for k in POINT_KEYS:
                assert k in p, f"point {p.get('id')} missing {k}"
            assert p["lat"] is not None and p["lng"] is not None
            assert -90 <= float(p["lat"]) <= 90
            assert -180 <= float(p["lng"]) <= 180
            assert p["shipment_status"] in ("DELIVERED", "CONFIRMED"), p["shipment_status"]
            assert p["geo_source"] in ("DEVICE_GPS", "EXIF")
            assert len(p["sha256"]) == 64
            assert p["sha256_short"] == p["sha256"][:12]
            # roster/internal storage details must never leak
            assert "storage_ref" not in p
            assert "target_emails" not in p

    def test_status_counts_match_items(self, c6_sess):
        d = c6_sess.get(f"{API}/map/evidence-points").json()
        counted = {}
        for p in d["items"]:
            counted[p["shipment_status"]] = counted.get(p["shipment_status"], 0) + 1
        for k, v in counted.items():
            assert d["status_counts"].get(k) == v, (k, d["status_counts"], counted)

    def test_admin_sees_at_least_as_much_as_regional(self, admin_sess, c7_sess):
        nat = admin_sess.get(f"{API}/map/evidence-points").json()["count"]
        reg = c7_sess.get(f"{API}/map/evidence-points").json()["count"]
        assert nat >= reg >= 1, (nat, reg)


# --------------------------------------------------------------------------
# RBAC
# --------------------------------------------------------------------------
class TestEvidencePointsRbac:
    def test_unauthenticated_401(self):
        r = requests.get(f"{API}/map/evidence-points", timeout=30)
        assert r.status_code == 401, r.status_code

    def test_redaction_without_geo_permission(self, c8_sess):
        r = c8_sess.get(f"{API}/map/evidence-points")
        assert r.status_code == 200, r.text
        d = r.json()
        assert d["geo_visible"] is False
        assert d["items"] == [], "coordinates leaked to a principal without evidence.geo.view"
        assert d["count"] == 0
        assert d["redacted_count"] >= 5, d["redacted_count"]

    def test_gis_view_required(self):
        """A principal without gis.view must be rejected (403)."""
        for email in ("c10@warlog.go.id", "c9@warlog.go.id"):
            s = _login(email)
            perms = s.get(f"{API}/auth/me").json().get("permissions", [])
            if "gis.view" in perms:
                continue
            r = s.get(f"{API}/map/evidence-points")
            assert r.status_code == 403, f"{email} expected 403, got {r.status_code}"
            return
        pytest.skip("every demo cluster holds gis.view")


# --------------------------------------------------------------------------
# geo scope
# --------------------------------------------------------------------------
class TestEvidencePointsScope:
    def test_regional_actor_sees_only_own_region(self, c7_sess):
        d = c7_sess.get(f"{API}/map/evidence-points").json()
        assert d["count"] >= 1, "region 32 demo evidence missing"
        for p in d["items"]:
            assert p["region_code"] == "32", p

    def test_scope_cannot_be_widened_by_filter(self, c7_sess):
        d = c7_sess.get(f"{API}/map/evidence-points", params={"status": "ALL"}).json()
        for p in d["items"]:
            assert p["region_code"] == "32", p

    def test_out_of_scope_document_not_downloadable(self, c7_sess):
        """DOC-DEMO-001 lives in region 52 — C7 must get a 404."""
        r = c7_sess.get(f"{API}/documents/DOC-DEMO-001/download")
        assert r.status_code == 404, r.status_code


# --------------------------------------------------------------------------
# status filter
# --------------------------------------------------------------------------
class TestEvidencePointsFilter:
    def test_filter_confirmed(self, c6_sess):
        d = c6_sess.get(f"{API}/map/evidence-points", params={"status": "CONFIRMED"}).json()
        assert d["items"], "no CONFIRMED evidence in demo state"
        assert all(p["shipment_status"] == "CONFIRMED" for p in d["items"])
        assert d["status_filter"] == ["CONFIRMED"]

    def test_filter_delivered(self, c6_sess):
        d = c6_sess.get(f"{API}/map/evidence-points", params={"status": "DELIVERED"}).json()
        assert d["items"], "no DELIVERED evidence in demo state"
        assert all(p["shipment_status"] == "DELIVERED" for p in d["items"])

    def test_filter_comma_list_and_all(self, c6_sess):
        both = c6_sess.get(f"{API}/map/evidence-points",
                           params={"status": "delivered,confirmed"}).json()
        every = c6_sess.get(f"{API}/map/evidence-points", params={"status": "ALL"}).json()
        plain = c6_sess.get(f"{API}/map/evidence-points").json()
        assert both["count"] == every["count"] == plain["count"]

    def test_unknown_status_400(self, c6_sess):
        r = c6_sess.get(f"{API}/map/evidence-points", params={"status": "BOGUS"})
        assert r.status_code == 400, r.status_code
        assert "BOGUS" in r.text


# --------------------------------------------------------------------------
# demo severity mix
# --------------------------------------------------------------------------
class TestDemoSeverityMix:
    def test_warning_notifications_exist(self, c10_sess):
        d = c10_sess.get(f"{API}/notifications", params={"severity": "WARNING"}).json()
        assert d["severity_counts"]["WARNING"]["total"] >= 1, "demo WARNING notifications missing"
        assert all(n["severity"] == "WARNING" for n in d["items"])

    def test_critical_still_present(self, c10_sess):
        d = c10_sess.get(f"{API}/notifications", params={"severity": "CRITICAL"}).json()
        assert d["severity_counts"]["CRITICAL"]["total"] >= 1
        assert all(n["severity"] == "CRITICAL" for n in d["items"])

    def test_no_info_notifications_in_demo_state(self, c10_sess):
        d = c10_sess.get(f"{API}/notifications").json()
        assert d["severity_counts"]["INFO"]["total"] == 0, "INFO band should stay opt-in"

    def test_history_severity_partition(self, c10_sess):
        total = c10_sess.get(f"{API}/notifications/history",
                             params={"severity": "ALL", "page_size": 100}).json()["total"]
        crit = c10_sess.get(f"{API}/notifications/history",
                            params={"severity": "CRITICAL", "page_size": 100}).json()["total"]
        warn = c10_sess.get(f"{API}/notifications/history",
                            params={"severity": "WARNING", "page_size": 100}).json()["total"]
        assert crit >= 1 and warn >= 1
        assert crit + warn <= total

    def test_dispatch_default_still_critical_only(self, admin_sess):
        r = admin_sess.post(f"{API}/notifications/dispatch")
        assert r.status_code == 200, r.text
        body = r.json()
        assert body["severities"] == ["CRITICAL"]
        # idempotent: nothing new created for an unchanged alert state
        assert body["created"] == 0, body


# --------------------------------------------------------------------------
# regression
# --------------------------------------------------------------------------
class TestBl06Regression:
    def test_map_features_unchanged(self, c6_sess):
        d = c6_sess.get(f"{API}/map/features").json()
        for k in ("warehouses", "events", "routes", "region_readiness", "scope_label"):
            assert k in d, f"missing {k}"
        assert d["warehouses"] and d["events"]

    def test_regions_geojson_unchanged(self, c6_sess):
        d = c6_sess.get(f"{API}/map/regions-geojson").json()
        assert d["type"] == "FeatureCollection"
        assert d["features"], "choropleth features missing"

    def test_demo_evidence_downloadable(self, c6_sess):
        r = c6_sess.get(f"{API}/documents/DOC-DEMO-003/download")
        assert r.status_code == 200, r.status_code
        assert len(r.content) > 0

    def test_shipment_evidence_list_still_geo_redacts(self, c6_sess, c8_sess):
        full = c6_sess.get(f"{API}/shipment/SHP-DEMO-002/evidence").json()
        assert full["geo_visible"] is True and full["items"]
        assert full["items"][0]["geo"]["latitude"] is not None
        red = c8_sess.get(f"{API}/shipment/SHP-DEMO-002/evidence").json()
        assert red["geo_visible"] is False
        assert "latitude" not in red["items"][0]["geo"]
        assert red["items"][0]["geo"].get("redacted") is True

    def test_evidence_upload_gate_still_enforced(self, c6_sess):
        """IN_TRANSIT shipment must still reject evidence uploads."""
        files = {"file": ("x.png", b"\x89PNG\r\n\x1a\n", "image/png")}
        r = c6_sess.post(f"{API}/shipment/SHP-2026-002/evidence", files=files)
        assert r.status_code == 400, r.status_code


# --------------------------------------------------------------------------
# capture-time (date range) filter — BL-06 enhancement
# --------------------------------------------------------------------------
def _day(iso):
    return str(iso)[:10]


class TestEvidenceDateFilter:
    def test_bounds_and_total_in_scope(self, c6_sess):
        d = c6_sess.get(f"{API}/map/evidence-points").json()
        assert "date_bounds" in d and "total_in_scope" in d and "filters" in d
        caps = sorted(p["captured_at"] for p in d["items"])
        assert d["date_bounds"]["earliest"] == caps[0]
        assert d["date_bounds"]["latest"] == caps[-1]
        assert d["total_in_scope"] >= d["count"] >= 1
        assert d["filters"] == {"status": None, "date_from": None, "date_to": None}

    def test_open_ended_from_narrows(self, c6_sess):
        full = c6_sess.get(f"{API}/map/evidence-points").json()
        pivot = _day(sorted(p["captured_at"] for p in full["items"])[-1])
        d = c6_sess.get(f"{API}/map/evidence-points", params={"date_from": pivot}).json()
        assert 1 <= d["count"] <= full["count"]
        assert all(_day(p["captured_at"]) >= pivot for p in d["items"])
        # the in-scope universe must NOT shrink when a filter is applied
        assert d["total_in_scope"] == full["total_in_scope"]

    def test_open_ended_to_narrows(self, c6_sess):
        full = c6_sess.get(f"{API}/map/evidence-points").json()
        pivot = _day(sorted(p["captured_at"] for p in full["items"])[0])
        d = c6_sess.get(f"{API}/map/evidence-points", params={"date_to": pivot}).json()
        assert d["count"] >= 1
        assert all(_day(p["captured_at"]) <= pivot for p in d["items"])

    def test_single_day_window_is_inclusive(self, c6_sess):
        full = c6_sess.get(f"{API}/map/evidence-points").json()
        target = full["items"][0]
        day = _day(target["captured_at"])
        d = c6_sess.get(f"{API}/map/evidence-points",
                        params={"date_from": day, "date_to": day}).json()
        assert target["id"] in {p["id"] for p in d["items"]}, "end-of-day inclusivity broken"
        assert all(_day(p["captured_at"]) == day for p in d["items"])

    def test_window_partition_is_complete(self, c6_sess):
        """Splitting the full range at a pivot must reproduce every point once."""
        full = c6_sess.get(f"{API}/map/evidence-points").json()
        caps = sorted(p["captured_at"] for p in full["items"])
        pivot = _day(caps[len(caps) // 2])
        before = c6_sess.get(f"{API}/map/evidence-points", params={"date_to": pivot}).json()
        after = c6_sess.get(f"{API}/map/evidence-points", params={"date_from": pivot}).json()
        ids_before = {p["id"] for p in before["items"]}
        ids_after = {p["id"] for p in after["items"]}
        assert ids_before | ids_after == {p["id"] for p in full["items"]}
        # the pivot day itself belongs to both halves — overlap only on that day
        for pid in ids_before & ids_after:
            point = next(p for p in full["items"] if p["id"] == pid)
            assert _day(point["captured_at"]) == pivot

    def test_far_past_window_empty(self, c6_sess):
        d = c6_sess.get(f"{API}/map/evidence-points",
                        params={"date_from": "1970-01-01", "date_to": "1971-01-01"}).json()
        assert d["count"] == 0 and d["items"] == []
        # the UI needs to know data exists outside the window
        assert d["total_in_scope"] >= 1
        assert d["date_bounds"]["earliest"] is not None

    def test_wide_window_returns_everything(self, c6_sess):
        full = c6_sess.get(f"{API}/map/evidence-points").json()
        d = c6_sess.get(f"{API}/map/evidence-points",
                        params={"date_from": "2000-01-01", "date_to": "2099-12-31"}).json()
        assert d["count"] == full["count"]

    def test_iso_timestamp_accepted(self, c6_sess):
        d = c6_sess.get(f"{API}/map/evidence-points",
                        params={"date_from": "2000-01-01T00:00:00+00:00"}).json()
        assert d["count"] >= 1
        assert d["filters"]["date_from"].startswith("2000-01-01")

    def test_inverted_range_400(self, c6_sess):
        r = c6_sess.get(f"{API}/map/evidence-points",
                        params={"date_from": "2026-09-10", "date_to": "2026-09-01"})
        assert r.status_code == 400, r.status_code
        assert "date_from" in r.text

    def test_malformed_dates_400(self, c6_sess):
        for bad in ("bogus", "2026-13-45", "10/09/2026", "2026-09-99T00:00:00"):
            r = c6_sess.get(f"{API}/map/evidence-points", params={"date_from": bad})
            assert r.status_code == 400, f"{bad} -> {r.status_code}"

    def test_blank_dates_ignored(self, c6_sess):
        full = c6_sess.get(f"{API}/map/evidence-points").json()
        d = c6_sess.get(f"{API}/map/evidence-points",
                        params={"date_from": "", "date_to": ""}).json()
        assert d["count"] == full["count"]
        assert d["filters"]["date_from"] is None and d["filters"]["date_to"] is None

    def test_combined_with_status_filter(self, c6_sess):
        d = c6_sess.get(f"{API}/map/evidence-points",
                        params={"status": "CONFIRMED", "date_from": "2000-01-01"}).json()
        assert all(p["shipment_status"] == "CONFIRMED" for p in d["items"])
        assert d["filters"]["status"] == ["CONFIRMED"]
        narrow = c6_sess.get(f"{API}/map/evidence-points",
                             params={"status": "CONFIRMED", "date_to": "1971-01-01"}).json()
        assert narrow["count"] == 0

    def test_date_filter_cannot_widen_geo_scope(self, c7_sess):
        d = c7_sess.get(f"{API}/map/evidence-points",
                        params={"date_from": "2000-01-01", "date_to": "2099-12-31",
                                "status": "ALL"}).json()
        assert d["count"] >= 1
        assert all(p["region_code"] == "32" for p in d["items"])

    def test_date_filter_respects_redaction(self, c8_sess):
        d = c8_sess.get(f"{API}/map/evidence-points",
                        params={"date_from": "2000-01-01"}).json()
        assert d["geo_visible"] is False and d["items"] == []
        assert d["redacted_count"] >= 1
        empty = c8_sess.get(f"{API}/map/evidence-points",
                            params={"date_to": "1971-01-01"}).json()
        assert empty["redacted_count"] == 0, "redacted count must honour the window"

    def test_unauthenticated_with_filter_401(self):
        r = requests.get(f"{API}/map/evidence-points",
                         params={"date_from": "2000-01-01"}, timeout=30)
        assert r.status_code == 401
