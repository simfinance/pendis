"""WARLOG Phase 3 backend tests — BL-01 (real-time CRITICAL notifications, SSE)
and BL-02 (geotagged / time-stamped proof-of-delivery evidence).

Coverage groups (see class names):
  * TestNotifications*         — functional + RBAC + geo-scope + data/audit for BL-01
  * TestEvidenceGeo*           — functional + validation + RBAC redaction + geo-scope + audit for BL-02
  * TestPhase3bRegression      — pre-existing behaviour still intact (evidence without geo, status gate)

These are additive; they do not modify Phase 1/2/5 behaviour.
"""
import io
import os
import uuid

import pytest
import requests

BASE_URL = os.environ.get("REACT_APP_BACKEND_URL", "").rstrip("/")
API = f"{BASE_URL}/api"

ADMIN = (os.environ.get("ADMIN_EMAIL", "arieftrisula@gmail.com"), "Warlog#Admin2026")
DEMO_PW = "Warlog#2026"


def _sess():
    return requests.Session()


def _login_ok(email, password):
    s = _sess()
    r = s.post(f"{API}/auth/login", json={"email": email, "password": password}, timeout=30)
    assert r.status_code == 200, f"login failed for {email}: {r.status_code} {r.text}"
    return s


@pytest.fixture(scope="module")
def admin_sess():
    return _login_ok(*ADMIN)


@pytest.fixture(scope="module")
def c2_sess():
    return _login_ok("c2@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c3_sess():
    return _login_ok("c3@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c6_sess():
    return _login_ok("c6@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c7_sess():
    return _login_ok("c7@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c8_sess():
    return _login_ok("c8@warlog.go.id", DEMO_PW)


@pytest.fixture(scope="module")
def c9_sess():
    return _login_ok("c9@warlog.go.id", DEMO_PW)


# =====================================================================
# BL-01 — Real-time CRITICAL notifications
# =====================================================================
class TestNotificationsFunctional:
    def test_dispatch_is_idempotent(self, c3_sess):
        """Two dispatches in a row must not multiply notifications (dedupe_key)."""
        r1 = c3_sess.post(f"{API}/notifications/dispatch")
        assert r1.status_code == 200, r1.text
        first = r1.json()
        assert "critical_alerts" in first and "created" in first
        # snapshot count for this principal
        n1 = c3_sess.get(f"{API}/notifications").json()["count"]
        r2 = c3_sess.post(f"{API}/notifications/dispatch")
        assert r2.status_code == 200, r2.text
        second = r2.json()
        # second run creates nothing new (everything deduplicated)
        assert second["created"] == 0, second
        n2 = c3_sess.get(f"{API}/notifications").json()["count"]
        assert n2 == n1, f"notification count changed on re-dispatch: {n1} -> {n2}"

    def test_list_shape(self, c3_sess):
        # demo dataset now carries a CRITICAL+WARNING severity mix, so the
        # BL-01 CRITICAL contract is asserted through the explicit filter
        r = c3_sess.get(f"{API}/notifications", params={"severity": "CRITICAL"})
        assert r.status_code == 200, r.text
        data = r.json()
        for k in ("items", "count", "unread_count", "realtime", "fallback"):
            assert k in data, f"missing {k}"
        assert data["realtime"] is True
        assert data["fallback"] == "POLL"
        for n in data["items"]:
            assert n["severity"] == "CRITICAL"
            # recipient roster must never leak to a recipient
            assert "target_emails" not in n
            assert "read_by" not in n
            assert "recipient_count" in n
            assert "is_read" in n
            assert "region_code" in n

    def test_unread_only_filter(self, c3_sess):
        r = c3_sess.get(f"{API}/notifications", params={"unread_only": "true"})
        assert r.status_code == 200, r.text
        for n in r.json()["items"]:
            assert n["is_read"] is False

    def test_mark_read(self, c3_sess):
        items = c3_sess.get(f"{API}/notifications").json()["items"]
        unread = [n for n in items if not n["is_read"]]
        if not unread:
            pytest.skip("no unread notification available for this principal")
        nid = unread[0]["public_id"]
        r = c3_sess.post(f"{API}/notifications/{nid}/read")
        assert r.status_code == 200, r.text
        assert r.json()["is_read"] is True
        # reflected on next read
        again = c3_sess.get(f"{API}/notifications").json()["items"]
        match = next((n for n in again if n["public_id"] == nid), None)
        assert match and match["is_read"] is True

    def test_mark_read_unknown_404(self, c3_sess):
        r = c3_sess.post(f"{API}/notifications/NOTIF-DOES-NOT-EXIST/read")
        assert r.status_code == 404, r.text

    def test_sse_stream_opens(self, c3_sess):
        """Stream returns event-stream content-type and emits the ready event."""
        with c3_sess.get(f"{API}/notifications/stream", stream=True, timeout=20) as r:
            assert r.status_code == 200, r.text
            assert "text/event-stream" in r.headers.get("content-type", "")
            got_ready = False
            for i, line in enumerate(r.iter_lines(decode_unicode=True)):
                if line and "event: ready" in line:
                    got_ready = True
                    break
                if i > 20:
                    break
            assert got_ready, "SSE did not emit ready event"


class TestNotificationsRBAC:
    def test_c9_cannot_list(self, c9_sess):
        """C9 lacks notification.view."""
        r = c9_sess.get(f"{API}/notifications")
        assert r.status_code == 403, r.text

    def test_c9_cannot_stream(self, c9_sess):
        r = c9_sess.get(f"{API}/notifications/stream", stream=True, timeout=15)
        assert r.status_code == 403
        r.close()

    def test_unauthenticated_401(self):
        r = requests.get(f"{API}/notifications", timeout=15)
        assert r.status_code == 401, r.text


class TestNotificationsGeoScope:
    def test_c7_only_sees_own_region(self, c7_sess):
        """C7 (region 32) must only receive notifications for region 32."""
        r = c7_sess.get(f"{API}/notifications")
        assert r.status_code == 200, r.text
        for n in r.json()["items"]:
            assert n["region_code"] == "32", f"C7 saw out-of-scope region {n['region_code']}"

    def test_national_sees_multiple_regions(self, c2_sess, c7_sess):
        """A national user should see at least as many notifications as C7."""
        nat = c2_sess.get(f"{API}/notifications").json()
        reg = c7_sess.get(f"{API}/notifications").json()
        assert nat["count"] >= reg["count"]


class TestNotificationsAudit:
    def test_dispatch_and_read_audited(self, admin_sess, c3_sess, c7_sess):
        """dispatch is always audited; a FRESH mark-read must also be audited.
        notification.read is only logged on the first read per user, so drive a
        fresh read using the first candidate user that still has an unread item.
        Audit queries use the action/entity_id filters (not the recency window)."""
        fresh_read = None
        for sess in (admin_sess, c7_sess, c3_sess):
            items = sess.get(f"{API}/notifications").json()["items"]
            unread = [n for n in items if not n["is_read"]]
            if unread:
                nid = unread[0]["public_id"]
                r = sess.post(f"{API}/notifications/{nid}/read")
                assert r.status_code == 200, r.text
                fresh_read = nid
                break
        disp = admin_sess.get(f"{API}/audit",
                              params={"action": "notification.dispatch"}).json()["items"]
        assert disp, "notification.dispatch not audited"
        if fresh_read:
            # the fresh read must be retrievable via the filtered audit query
            rows = admin_sess.get(f"{API}/audit",
                                  params={"action": "notification.read",
                                          "entity_id": fresh_read}).json()["items"]
            assert rows, f"notification.read for {fresh_read} not audited"
        else:
            # every targeted user already read all current notifications in
            # earlier runs; historical read entries must still be queryable
            rows = admin_sess.get(f"{API}/audit",
                                  params={"action": "notification.read"}).json()["items"]
            assert rows, "no notification.read audit entries found at all"


# =====================================================================
# BL-02 — Geotagged / time-stamped evidence
# =====================================================================
def _drive_to_delivered(c3_sess, c2_sess, region="32", sku="TENDA", name="Tenda Keluarga", qty=2):
    """Full workflow → a DELIVERED shipment in `region`, returns shipment_id."""
    body = {"region_code": region, "priority": "HIGH",
            "lines": [{"item_sku": sku, "item_name": name, "qty_requested": qty}],
            "note": f"TEST_bl02_{uuid.uuid4().hex[:6]}"}
    did = c3_sess.post(f"{API}/demand", json=body).json()["public_id"]
    assert c3_sess.post(f"{API}/demand/{did}/verify").status_code == 200
    sug = c3_sess.post(f"{API}/ai/allocation-suggestion", json={"demand_id": did}).json()
    rec_id = sug["recommendation_id"]
    wh_id = sug["best"]["warehouse_id"]
    alc = c3_sess.post(f"{API}/allocation", json={
        "demand_id": did, "source_warehouse_id": wh_id,
        "lines": [{"item_sku": sku, "item_name": name, "qty": qty}],
        "recommendation_id": rec_id}).json()
    alc_id = alc["public_id"]
    # validate rec so approval gate passes (c3 has ai.validate)
    assert c3_sess.post(f"{API}/ai/recommendations/{rec_id}/validate",
                        json={"decision": "ACCEPT",
                              "rationale": "Validasi rekomendasi untuk uji bukti geotag"}).status_code == 200
    assert c2_sess.post(f"{API}/allocation/{alc_id}/approve").status_code == 200
    shp = c3_sess.post(f"{API}/shipment", json={"allocation_id": alc_id}).json()
    sid = shp["public_id"]
    assert c3_sess.post(f"{API}/shipment/{sid}/dispatch").status_code == 200
    assert c3_sess.post(f"{API}/shipment/{sid}/deliver").status_code == 200
    return sid


def _png_bytes():
    # 1x1 transparent PNG
    import base64
    b64 = ("iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk"
           "+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==")
    return base64.b64decode(b64)


@pytest.fixture(scope="module")
def delivered_shipment(c3_sess, c2_sess):
    return _drive_to_delivered(c3_sess, c2_sess, region="32")


class TestEvidenceGeoFunctional:
    def test_upload_with_geo(self, c6_sess, delivered_shipment):
        sid = delivered_shipment
        files = {"file": ("pod.png", _png_bytes(), "image/png")}
        data = {"latitude": "-6.914744", "longitude": "107.609810",
                "accuracy_m": "12", "captured_at": "2026-09-01T03:15:00Z"}
        r = c6_sess.post(f"{API}/shipment/{sid}/evidence", files=files, data=data)
        assert r.status_code == 200, r.text
        doc = r.json()
        assert doc["sha256"]
        geo = doc["geo"]
        assert geo["present"] is True
        assert geo["source"] == "DEVICE_GPS"
        assert abs(geo["latitude"] - (-6.914744)) < 1e-4
        assert abs(geo["longitude"] - 107.609810) < 1e-4
        assert geo["accuracy_m"] == 12.0
        assert geo["captured_at"].startswith("2026-09-01")

    def test_list_shows_geo_for_authorized(self, c6_sess, delivered_shipment):
        sid = delivered_shipment
        r = c6_sess.get(f"{API}/shipment/{sid}/evidence")
        assert r.status_code == 200, r.text
        body = r.json()
        assert body["geo_visible"] is True
        assert body["count"] >= 1
        geo = body["items"][0]["geo"]
        assert "latitude" in geo and geo.get("redacted") is not True


class TestEvidenceGeoValidation:
    def _upload(self, sess, sid, data):
        files = {"file": ("pod.png", _png_bytes(), "image/png")}
        return sess.post(f"{API}/shipment/{sid}/evidence", files=files, data=data)

    def test_only_one_coordinate_400(self, c6_sess, delivered_shipment):
        r = self._upload(c6_sess, delivered_shipment, {"latitude": "-6.9"})
        assert r.status_code == 400, r.text

    def test_out_of_range_coordinate_400(self, c6_sess, delivered_shipment):
        r = self._upload(c6_sess, delivered_shipment,
                         {"latitude": "200", "longitude": "10"})
        assert r.status_code == 400, r.text

    def test_future_captured_at_400(self, c6_sess, delivered_shipment):
        r = self._upload(c6_sess, delivered_shipment,
                         {"latitude": "-6.9", "longitude": "107.6",
                          "captured_at": "2099-01-01T00:00:00Z"})
        assert r.status_code == 400, r.text

    def test_negative_accuracy_400(self, c6_sess, delivered_shipment):
        r = self._upload(c6_sess, delivered_shipment,
                         {"latitude": "-6.9", "longitude": "107.6", "accuracy_m": "-5"})
        assert r.status_code == 400, r.text


class TestEvidenceGeoRBAC:
    def test_geo_redacted_without_permission(self, c6_sess, c8_sess, delivered_shipment):
        """C8 has distribution.view but NOT evidence.geo.view → coordinates hidden."""
        sid = delivered_shipment
        # ensure an evidence with geo exists
        files = {"file": ("pod.png", _png_bytes(), "image/png")}
        c6_sess.post(f"{API}/shipment/{sid}/evidence", files=files,
                     data={"latitude": "-6.90", "longitude": "107.60"})
        r = c8_sess.get(f"{API}/shipment/{sid}/evidence")
        assert r.status_code == 200, r.text
        body = r.json()
        assert body["geo_visible"] is False
        for it in body["items"]:
            geo = it.get("geo") or {}
            if geo.get("present"):
                assert "latitude" not in geo, "coordinates leaked to non-geo principal"
                assert "longitude" not in geo
                assert geo.get("redacted") is True


class TestEvidenceGeoScope:
    def test_c7_cannot_read_out_of_region_evidence(self, c7_sess):
        """C7 (region 32) cannot list evidence for a region-35 shipment (404)."""
        r = c7_sess.get(f"{API}/shipment/SHP-2026-001/evidence")  # region 35 seed shipment
        assert r.status_code == 404, r.text

    def test_c7_cannot_upload_out_of_region(self, c7_sess):
        files = {"file": ("pod.png", _png_bytes(), "image/png")}
        r = c7_sess.post(f"{API}/shipment/SHP-2026-001/evidence", files=files,
                         data={"latitude": "-6.9", "longitude": "107.6"})
        assert r.status_code == 404, r.text


class TestEvidenceGeoAudit:
    def test_evidence_upload_audited_with_geo(self, admin_sess, c6_sess, delivered_shipment):
        sid = delivered_shipment
        files = {"file": ("pod.png", _png_bytes(), "image/png")}
        up = c6_sess.post(f"{API}/shipment/{sid}/evidence", files=files,
                          data={"latitude": "-6.95", "longitude": "107.65",
                                "captured_at": "2026-09-02T01:00:00Z"})
        assert up.status_code == 200, up.text
        doc_id = up.json()["public_id"]
        rows = admin_sess.get(f"{API}/audit").json().get("items", [])
        ev = [r for r in rows if r.get("action") == "evidence.upload"
              and (r.get("extra") or {}).get("geo_present") is True]
        assert ev, "no audited evidence.upload with geo_present=True"
        # at least one audit row carries the coordinates + source
        assert any((r.get("extra") or {}).get("geo_source") == "DEVICE_GPS" for r in ev)


# =====================================================================
# Regression — pre-existing evidence behaviour intact
# =====================================================================
class TestPhase3bRegression:
    def test_upload_without_geo_still_valid(self, c6_sess, delivered_shipment):
        sid = delivered_shipment
        files = {"file": ("pod.png", _png_bytes(), "image/png")}
        r = c6_sess.post(f"{API}/shipment/{sid}/evidence", files=files)
        assert r.status_code == 200, r.text
        geo = r.json()["geo"]
        assert geo["present"] is False
        assert geo["source"] == "NONE"

    def test_bad_content_type_rejected(self, c6_sess, delivered_shipment):
        sid = delivered_shipment
        files = {"file": ("note.txt", io.BytesIO(b"hello"), "text/plain")}
        r = c6_sess.post(f"{API}/shipment/{sid}/evidence", files=files)
        assert r.status_code == 400, r.text

    def test_evidence_only_on_delivered(self, c6_sess):
        """SHP-2026-002 is IN_TRANSIT (region 32) → evidence upload rejected 400.
        C6 is national scope so it is in-scope; the status gate must reject."""
        files = {"file": ("pod.png", _png_bytes(), "image/png")}
        r = c6_sess.post(f"{API}/shipment/SHP-2026-002/evidence", files=files)
        assert r.status_code == 400, r.text
