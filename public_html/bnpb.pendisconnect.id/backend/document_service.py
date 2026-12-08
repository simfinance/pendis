"""Documents & Evidence (D19). Files are stored on persistent disk with a
SHA-256 hash for tamper evidence; metadata lives in the `documents` collection
and is geo-scoped via the linked entity's region_code. storage_ref keeps the
model object-storage-ready (swap disk path for an S3 key later).

Phase 3 / BL-02: evidence carries an auditable geotag (GPS coordinates +
capture timestamp). Coordinates come from the submitting device or, when absent,
from the image's own EXIF GPS block — the uploaded bytes are stored verbatim so
original metadata is preserved. Coordinates are only returned to principals
holding `evidence.geo.view`; everyone else sees a redacted marker."""
import hashlib
import io
import os
from pathlib import Path
from datetime import datetime, timezone, timedelta

from fastapi import HTTPException

from database import db, geo_predicate, next_public_id

NOW = lambda: datetime.now(timezone.utc).isoformat()

EVIDENCE_DIR = Path(__file__).parent / "data" / "evidence"
EVIDENCE_DIR.mkdir(parents=True, exist_ok=True)

ALLOWED_TYPES = {"image/jpeg", "image/png", "image/webp", "application/pdf"}
MAX_BYTES = 10 * 1024 * 1024  # 10 MB
GEO_PERM = "evidence.geo.view"


def _exif_geo(content):
    """Best-effort GPS read from the image's own EXIF. Returns (lat, lon, ts)."""
    try:
        from PIL import Image, ExifTags
        img = Image.open(io.BytesIO(content))
        exif = img.getexif()
        if not exif:
            return None
        gps_ifd = exif.get_ifd(ExifTags.IFD.GPSInfo) or {}
        if not gps_ifd:
            return None
        tags = {ExifTags.GPSTAGS.get(k, k): v for k, v in gps_ifd.items()}

        def dms(val, ref, neg):
            d, m, s = [float(x) for x in val]
            out = d + m / 60 + s / 3600
            return -out if ref in neg else out

        if "GPSLatitude" not in tags or "GPSLongitude" not in tags:
            return None
        lat = dms(tags["GPSLatitude"], tags.get("GPSLatitudeRef", "N"), ("S",))
        lon = dms(tags["GPSLongitude"], tags.get("GPSLongitudeRef", "E"), ("W",))
        return lat, lon
    except Exception:
        return None


def _build_geo(latitude, longitude, accuracy_m, captured_at, content):
    """Validate + normalise the geotag. Raises 400 on malformed input."""
    source = "DEVICE_GPS"
    if latitude is None and longitude is None:
        exif = _exif_geo(content)
        if exif:
            latitude, longitude = exif
            source = "EXIF"
    if (latitude is None) != (longitude is None):
        raise HTTPException(status_code=400, detail="Koordinat harus berisi latitude dan longitude")

    if captured_at:
        try:
            ts = datetime.fromisoformat(str(captured_at).replace("Z", "+00:00"))
        except ValueError:
            raise HTTPException(status_code=400, detail="Format waktu pengambilan tidak valid (ISO-8601)")
        if ts.tzinfo is None:
            ts = ts.replace(tzinfo=timezone.utc)
        if ts > datetime.now(timezone.utc) + timedelta(minutes=5):
            raise HTTPException(status_code=400, detail="Waktu pengambilan tidak boleh di masa depan")
        captured_iso = ts.astimezone(timezone.utc).isoformat()
    else:
        captured_iso = NOW()

    if latitude is None:
        return {"present": False, "source": "NONE", "captured_at": captured_iso,
                "recorded_at": NOW()}

    if not (-90 <= float(latitude) <= 90) or not (-180 <= float(longitude) <= 180):
        raise HTTPException(status_code=400, detail="Koordinat di luar rentang yang valid")
    if accuracy_m is not None and float(accuracy_m) < 0:
        raise HTTPException(status_code=400, detail="Akurasi lokasi tidak valid")

    return {
        "present": True, "source": source,
        "latitude": round(float(latitude), 6), "longitude": round(float(longitude), 6),
        "accuracy_m": round(float(accuracy_m), 1) if accuracy_m is not None else None,
        "captured_at": captured_iso, "recorded_at": NOW(),
    }


def redact_geo(doc, principal):
    """Strip coordinates for principals without evidence.geo.view."""
    geo = doc.get("geo")
    if not geo or GEO_PERM in (principal.get("permissions") or []):
        return doc
    out = dict(doc)
    out["geo"] = {"present": geo.get("present", False), "source": geo.get("source"),
                  "captured_at": geo.get("captured_at"), "redacted": True}
    return out


async def _get_shipment_scoped(principal, shipment_id):
    q = {"public_id": shipment_id}
    q.update(geo_predicate(principal))
    s = await db.shipments.find_one(q, {"_id": 0})
    if not s:
        raise HTTPException(status_code=404, detail="Pengiriman tidak ditemukan pada cakupan Anda")
    return s


async def upload_evidence(principal, shipment_id, upload, latitude=None, longitude=None,
                          accuracy_m=None, captured_at=None):
    s = await _get_shipment_scoped(principal, shipment_id)
    if s["status"] not in ("DELIVERED", "CONFIRMED"):
        raise HTTPException(status_code=400,
                            detail="Bukti hanya dapat diunggah untuk pengiriman berstatus DELIVERED atau CONFIRMED")
    if upload.content_type not in ALLOWED_TYPES:
        raise HTTPException(status_code=400, detail="Tipe berkas harus JPG, PNG, WEBP, atau PDF")
    content = await upload.read()
    if len(content) == 0:
        raise HTTPException(status_code=400, detail="Berkas kosong")
    if len(content) > MAX_BYTES:
        raise HTTPException(status_code=413, detail="Ukuran berkas maksimum 10 MB")

    geo = _build_geo(latitude, longitude, accuracy_m, captured_at, content)

    digest = hashlib.sha256(content).hexdigest()
    pid = await next_public_id("DOC")
    ext = os.path.splitext(upload.filename or "")[1][:12]
    stored_name = f"{pid}{ext}"
    (EVIDENCE_DIR / stored_name).write_bytes(content)

    doc = {
        "public_id": pid, "type": "EVIDENCE", "classification": "INTERNAL",
        "linked_entity": "shipment", "linked_id": shipment_id, "region_code": s["region_code"],
        "filename": upload.filename, "content_type": upload.content_type, "size": len(content),
        "sha256": digest, "storage_ref": str(EVIDENCE_DIR / stored_name), "stored_name": stored_name,
        "geo": geo,
        "uploaded_by": principal["email"], "uploaded_at": NOW(), "is_demo": False,
    }
    await db.documents.insert_one(dict(doc))
    doc.pop("_id", None)
    doc.pop("storage_ref", None)
    return redact_geo(doc, principal)


async def list_evidence(principal, shipment_id):
    await _get_shipment_scoped(principal, shipment_id)
    rows = await db.documents.find(
        {"linked_entity": "shipment", "linked_id": shipment_id},
        {"_id": 0, "storage_ref": 0}).sort("uploaded_at", -1).to_list(200)
    items = [redact_geo(r, principal) for r in rows]
    return {"items": items, "count": len(items),
            "geo_visible": GEO_PERM in (principal.get("permissions") or [])}


def _fmt_lines(lines):
    """Compact human summary of shipment lines ('Selimut 1.000 · Terpal 300')."""
    parts = []
    for l in (lines or [])[:4]:
        qty = l.get("qty") or l.get("qty_delivered") or 0
        parts.append(f"{l.get('item_name') or l.get('item_sku')} {int(qty):,}".replace(",", "."))
    return " · ".join(parts)


def _parse_day(raw, field, end_of_day=False):
    """Accept YYYY-MM-DD or a full ISO timestamp. Returns a comparable UTC ISO
    string (evidence geo.captured_at is stored as UTC ISO, so lexicographic
    comparison is exact). Same contract as the notification history filters."""
    if raw is None or str(raw).strip() == "":
        return None
    s = str(raw).strip()
    try:
        if len(s) == 10:
            datetime.strptime(s, "%Y-%m-%d")
            return f"{s}T23:59:59.999999+00:00" if end_of_day else f"{s}T00:00:00+00:00"
        dt = datetime.fromisoformat(s.replace("Z", "+00:00"))
        if dt.tzinfo is None:
            dt = dt.replace(tzinfo=timezone.utc)
        return dt.astimezone(timezone.utc).isoformat()
    except ValueError:
        raise HTTPException(
            status_code=400,
            detail=f"Format {field} tidak valid: '{raw}'. Gunakan YYYY-MM-DD atau ISO-8601.")


async def evidence_points(principal, status=None, date_from=None, date_to=None):
    """BL-06 — geotagged handover evidence for the Peta Resiliensi Nasional.

    Read-only projection of `documents` (type EVIDENCE, geo.present=True) joined
    with the parent shipment, geo-scoped like every other map layer. Coordinates
    are only emitted to principals holding `evidence.geo.view`; everyone else
    receives an empty point list plus a redaction counter so the UI can explain
    why the layer is empty instead of silently hiding data.

    Optional filters (narrowing only, never widening scope):
      * `status`    — DELIVERED | CONFIRMED | ALL (comma list, case-insensitive)
      * `date_from` / `date_to` — capture-time window over `geo.captured_at`
        (YYYY-MM-DD or ISO; `date_to` is inclusive to end-of-day).
    """
    geo_visible = GEO_PERM in (principal.get("permissions") or [])
    wanted = None
    if status:
        raw = status if isinstance(status, list) else str(status).split(",")
        wanted = [s.strip().upper() for s in raw if s.strip()]
        allowed = {"DELIVERED", "CONFIRMED", "ALL"}
        bad = [s for s in wanted if s not in allowed]
        if bad:
            raise HTTPException(status_code=400,
                                detail=f"Status pengiriman tidak dikenal: {bad[0]}. Pilihan: DELIVERED, CONFIRMED")
        if "ALL" in wanted:
            wanted = None

    frm = _parse_day(date_from, "date_from")
    to = _parse_day(date_to, "date_to", end_of_day=True)
    if frm and to and frm > to:
        raise HTTPException(status_code=400, detail="date_from tidak boleh melebihi date_to")

    filters = {"status": wanted, "date_from": frm, "date_to": to}

    q = {"linked_entity": "shipment", "geo.present": True}
    q.update(geo_predicate(principal))
    rows = await db.documents.find(q, {"_id": 0, "storage_ref": 0}).sort("uploaded_at", -1).to_list(500)

    if not rows:
        return {"items": [], "count": 0, "geo_visible": geo_visible, "redacted_count": 0,
                "status_counts": {"DELIVERED": 0, "CONFIRMED": 0},
                "scope_label": principal.get("geo_scope_label"), "status_filter": wanted,
                "filters": filters, "total_in_scope": 0,
                "date_bounds": {"earliest": None, "latest": None}}

    ship_ids = sorted({r.get("linked_id") for r in rows if r.get("linked_id")})
    sq = {"public_id": {"$in": list(ship_ids)}}
    sq.update(geo_predicate(principal))
    ships = await db.shipments.find(sq, {"_id": 0}).to_list(500)
    smap = {s["public_id"]: s for s in ships}

    regions = await db.regions.find({}, {"_id": 0, "code": 1, "name": 1}).to_list(200)
    rmap = {r["code"]: r["name"] for r in regions}

    items, counts = [], {"DELIVERED": 0, "CONFIRMED": 0}
    captured_all, total_in_scope = [], 0
    for r in rows:
        s = smap.get(r.get("linked_id"))
        if not s:
            continue  # parent shipment out of scope / removed
        st = s.get("status")
        geo = r.get("geo") or {}
        captured = geo.get("captured_at")
        total_in_scope += 1
        if captured:
            captured_all.append(captured)
        if wanted and st not in wanted:
            continue
        # capture-time window (documents without a capture stamp are excluded
        # as soon as a window is requested — they cannot be placed in time)
        if frm or to:
            if not captured:
                continue
            if frm and captured < frm:
                continue
            if to and captured > to:
                continue
        counts[st] = counts.get(st, 0) + 1
        digest = r.get("sha256") or ""
        item = {
            "id": r["public_id"], "shipment_id": s["public_id"], "shipment_status": st,
            "region_code": r.get("region_code"), "region_name": rmap.get(r.get("region_code"), "—"),
            "from_warehouse": s.get("from_warehouse_name"), "dest_region": s.get("dest_region"),
            "dest_region_name": rmap.get(s.get("dest_region"), "—"),
            "items_summary": _fmt_lines(s.get("lines")),
            "received_by": s.get("received_by"), "pod_note": s.get("pod_note"),
            "delivered_at": s.get("delivered_at"), "confirmed_at": s.get("confirmed_at"),
            "filename": r.get("filename"), "content_type": r.get("content_type"),
            "size": r.get("size"), "sha256": digest, "sha256_short": digest[:12],
            "uploaded_by": r.get("uploaded_by"), "uploaded_at": r.get("uploaded_at"),
            "geo_source": geo.get("source"), "captured_at": captured,
            "accuracy_m": geo.get("accuracy_m"), "is_demo": bool(r.get("is_demo")),
        }
        if geo_visible:
            item["lat"] = geo.get("latitude")
            item["lng"] = geo.get("longitude")
        else:
            item["redacted"] = True
        items.append(item)

    bounds = {"earliest": min(captured_all) if captured_all else None,
              "latest": max(captured_all) if captured_all else None}

    if not geo_visible:
        return {"items": [], "count": 0, "geo_visible": False, "redacted_count": len(items),
                "status_counts": counts, "scope_label": principal.get("geo_scope_label"),
                "status_filter": wanted, "filters": filters,
                "total_in_scope": total_in_scope, "date_bounds": bounds}

    return {"items": items, "count": len(items), "geo_visible": True, "redacted_count": 0,
            "status_counts": counts, "scope_label": principal.get("geo_scope_label"),
            "status_filter": wanted, "filters": filters,
            "total_in_scope": total_in_scope, "date_bounds": bounds}


async def get_document(principal, doc_id):
    q = {"public_id": doc_id}
    q.update(geo_predicate(principal))
    d = await db.documents.find_one(q, {"_id": 0})
    if not d:
        raise HTTPException(status_code=404, detail="Dokumen tidak ditemukan pada cakupan Anda")
    if not os.path.exists(d.get("storage_ref", "")):
        raise HTTPException(status_code=404, detail="Berkas fisik tidak ditemukan")
    return d
