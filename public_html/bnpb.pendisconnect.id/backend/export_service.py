"""Report export — turns the two operational work queues into files a
commander can take into a meeting: CSV (for further analysis in Excel) and
PDF (print-ready briefing sheet with the BNPB header).

Design rules
------------
- NO NEW DATA PATH. Both reports are rendered from the SAME service calls the
  screens use (`distribution_service.list_distributions`,
  `mismatch_service.list_mismatches`), so geographic scope, permissions and
  every filter behave identically to the UI. A report can never show a row the
  caller cannot already see on screen, and an unknown filter value still 400s
  through the service's own validation.
- The report always PRINTS ITS OWN PROVENANCE: who exported it, when, the
  caller's scope label, and which filters were active — an unlabelled extract
  is how wrong numbers end up in a briefing.
- Region codes are always accompanied by the province name (same rule as the
  screens).
- DEMO data is labelled as DEMO on the document itself.
- CSV uses `;` as the delimiter and is written with a UTF-8 BOM, because the
  target audience opens these in Excel with an Indonesian locale where `,` is
  the decimal separator.
"""
import csv
import io
from datetime import datetime, timezone

from reportlab.lib import colors
from reportlab.lib.enums import TA_RIGHT
from reportlab.lib.pagesizes import A4, landscape
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import mm
from reportlab.platypus import (Paragraph, SimpleDocTemplate, Spacer, Table,
                                TableStyle)

import distribution_service
import mismatch_service
import region_service

FORMATS = ("csv", "pdf")

NAVY = colors.HexColor("#0B192C")
NAVY_SOFT = colors.HexColor("#1E3E62")
GOLD = colors.HexColor("#A6821A")
GREY = colors.HexColor("#64748B")
LINE = colors.HexColor("#CBD5E1")
ZEBRA = colors.HexColor("#F8FAFC")
RED = colors.HexColor("#B91C1C")

MONTHS = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun",
          "Jul", "Agu", "Sep", "Okt", "Nov", "Des"]


# --------------------------------------------------------------- helpers
def _dt(iso, with_time=True):
    if not iso:
        return "—"
    raw = str(iso)
    try:
        d = datetime.fromisoformat(raw.replace("Z", "+00:00"))
    except ValueError:
        return raw
    out = f"{d.day} {MONTHS[d.month - 1]} {d.year}"
    return f"{out} {d.hour:02d}.{d.minute:02d}" if with_time else out


def _stamp():
    now = datetime.now(timezone.utc)
    return now, f"{now.strftime('%Y%m%d-%H%M')}"


def _region(code, name, rmap=None):
    """Always name + code, never a bare code."""
    if not code:
        return name or "—"
    label = name or (rmap or {}).get(code)
    return f"{label} ({code})" if label else str(code)


def _filter_line(pairs):
    active = [f"{k}: {v}" for k, v in pairs if v not in (None, "", [], {})]
    return " · ".join(active) if active else "tanpa filter (seluruh cakupan)"


def _csv_bytes(headers, rows):
    buf = io.StringIO()
    w = csv.writer(buf, delimiter=";", quoting=csv.QUOTE_MINIMAL,
                   lineterminator="\r\n")
    w.writerow(headers)
    for r in rows:
        w.writerow(["" if c is None else str(c) for c in r])
    # BOM so Excel (ID locale) detects UTF-8 and the `;` delimiter
    return ("\ufeff" + buf.getvalue()).encode("utf-8")


def _styles():
    ss = getSampleStyleSheet()
    return {
        "kop": ParagraphStyle("kop", parent=ss["Normal"], fontName="Helvetica-Bold",
                              fontSize=11, textColor=NAVY, leading=13),
        "kop_sub": ParagraphStyle("kop_sub", parent=ss["Normal"], fontName="Helvetica",
                                  fontSize=7.5, textColor=GREY, leading=10),
        "title": ParagraphStyle("title", parent=ss["Normal"], fontName="Helvetica-Bold",
                                fontSize=15, textColor=NAVY, leading=18, spaceBefore=6),
        "sub": ParagraphStyle("sub", parent=ss["Normal"], fontName="Helvetica",
                              fontSize=8.5, textColor=GREY, leading=12),
        "meta": ParagraphStyle("meta", parent=ss["Normal"], fontName="Helvetica",
                               fontSize=7.5, textColor=GREY, leading=10.5),
        "demo": ParagraphStyle("demo", parent=ss["Normal"], fontName="Helvetica-Bold",
                               fontSize=7.5, textColor=GOLD, leading=10, alignment=TA_RIGHT),
        "cell": ParagraphStyle("cell", parent=ss["Normal"], fontName="Helvetica",
                               fontSize=7, leading=9),
        "cell_b": ParagraphStyle("cell_b", parent=ss["Normal"], fontName="Helvetica-Bold",
                                 fontSize=7, leading=9),
        "head": ParagraphStyle("head", parent=ss["Normal"], fontName="Helvetica-Bold",
                               fontSize=7, leading=9, textColor=colors.white),
    }


def _pdf_bytes(title, subtitle, meta_lines, summary_pairs, headers, rows,
               col_widths, is_demo=True, emphasise=None):
    """One landscape A4 briefing sheet: kop → title → provenance → summary →
    table. `emphasise` = set of row indexes drawn in red (delayed / critical)."""
    st = _styles()
    buf = io.BytesIO()
    doc = SimpleDocTemplate(
        buf, pagesize=landscape(A4),
        leftMargin=12 * mm, rightMargin=12 * mm,
        topMargin=11 * mm, bottomMargin=13 * mm,
        title=title, author="Resiliensi WARLOG System — BNPB")

    flow = []
    kop = Table([[
        Paragraph("BADAN NASIONAL PENANGGULANGAN BENCANA<br/>"
                  "<font size=8 color='#A6821A'>RESILIENSI WARLOG SYSTEM — WARUNG LOGISTIK BNPB</font>", st["kop"]),
        Paragraph("DATA DEMO" if is_demo else "", st["demo"]),
    ]], colWidths=[210 * mm, 50 * mm])
    kop.setStyle(TableStyle([
        ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
        ("LINEBELOW", (0, 0), (-1, 0), 1.1, GOLD),
        ("BOTTOMPADDING", (0, 0), (-1, 0), 5),
        ("LEFTPADDING", (0, 0), (-1, -1), 0),
        ("RIGHTPADDING", (0, 0), (-1, -1), 0),
    ]))
    flow += [kop, Spacer(1, 6), Paragraph(title, st["title"]),
             Paragraph(subtitle, st["sub"]), Spacer(1, 5)]
    for line in meta_lines:
        flow.append(Paragraph(line, st["meta"]))

    if summary_pairs:
        flow.append(Spacer(1, 7))
        cells = [[Paragraph(f"<font color='#64748B' size=6.5>{k.upper()}</font><br/>"
                            f"<font size=11 color='#0B192C'><b>{v}</b></font>", st["cell"])
                  for k, v in summary_pairs]]
        w = (261 * mm) / max(len(summary_pairs), 1)
        tbl = Table(cells, colWidths=[w] * len(summary_pairs))
        tbl.setStyle(TableStyle([
            ("BOX", (0, 0), (-1, -1), 0.5, LINE),
            ("INNERGRID", (0, 0), (-1, -1), 0.5, LINE),
            ("BACKGROUND", (0, 0), (-1, -1), ZEBRA),
            ("TOPPADDING", (0, 0), (-1, -1), 5),
            ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
            ("LEFTPADDING", (0, 0), (-1, -1), 6),
        ]))
        flow.append(tbl)

    flow.append(Spacer(1, 9))
    data = [[Paragraph(h, st["head"]) for h in headers]]
    for r in rows:
        data.append([Paragraph("" if c is None else str(c), st["cell"]) for c in r])

    body = TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), NAVY_SOFT),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("GRID", (0, 0), (-1, -1), 0.4, LINE),
        ("TOPPADDING", (0, 0), (-1, -1), 3.5),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 3.5),
        ("LEFTPADDING", (0, 0), (-1, -1), 4),
        ("RIGHTPADDING", (0, 0), (-1, -1), 4),
        ("REPEATROWS", (0, 0), (-1, 0)),
    ])
    for i in range(1, len(data)):
        if i % 2 == 0:
            body.add("BACKGROUND", (0, i), (-1, i), ZEBRA)
    for idx in (emphasise or set()):
        body.add("TEXTCOLOR", (0, idx + 1), (-1, idx + 1), RED)
    table = Table(data, colWidths=col_widths, repeatRows=1)
    table.setStyle(body)
    flow.append(table)

    if not rows:
        flow += [Spacer(1, 8),
                 Paragraph("Tidak ada baris yang memenuhi filter ini.", st["sub"])]

    def _footer(canvas, _doc):
        canvas.saveState()
        canvas.setFont("Helvetica", 6.8)
        canvas.setFillColor(GREY)
        canvas.drawString(12 * mm, 7.5 * mm,
                          "Resiliensi WARLOG System — BNPB Republik Indonesia · "
                          "dokumen dibuat otomatis oleh sistem")
        canvas.drawRightString(landscape(A4)[0] - 12 * mm, 7.5 * mm,
                               f"Halaman {canvas.getPageNumber()}")
        canvas.setStrokeColor(LINE)
        canvas.line(12 * mm, 10 * mm, landscape(A4)[0] - 12 * mm, 10 * mm)
        canvas.restoreState()

    doc.build(flow, onFirstPage=_footer, onLaterPages=_footer)
    return buf.getvalue()


def _package(fmt, slug, headers, rows, pdf_kwargs, stamp):
    if fmt == "csv":
        return {
            "content": _csv_bytes(headers, rows),
            "media_type": "text/csv; charset=utf-8",
            "filename": f"WARLOG-{slug}-{stamp}.csv",
        }
    return {
        "content": _pdf_bytes(headers=headers, rows=rows, **pdf_kwargs),
        "media_type": "application/pdf",
        "filename": f"WARLOG-{slug}-{stamp}.pdf",
    }


# ------------------------------------------------- BL-09 distribution report
async def distributions_report(principal, fmt, q=None, region=None, status=None,
                               sku=None, priority=None, date_from=None, date_to=None):
    data = await distribution_service.list_distributions(
        principal, q=q, region=region, status=status, sku=sku,
        priority=priority, date_from=date_from, date_to=date_to)
    items = data["items"]
    fs = data["filtered_summary"]
    rmap = await region_service.region_map()
    now, stamp = _stamp()

    headers = ["No. Perintah", "Prioritas", "Wilayah Tujuan", "Titik Tujuan",
               "Gudang Sumber", "Komoditas", "Jumlah", "Status", "SLA",
               "Dibuat", "PIC"]
    rows, late = [], set()
    for idx, p in enumerate(items):
        d, s, c = p["destination"], p["source"], p["commodity"]
        sla = (f"lewat {p['delay_hours']:.0f} jam" if p["is_delayed"]
               else f"{p['sla_hours']} jam")
        rows.append([
            p["distribution_id"], p["priority_label"],
            _region(d.get("region_code"), d.get("region_name"), rmap),
            d.get("note") or "—",
            f"{s.get('warehouse_name') or '—'}",
            f"{c.get('item_sku')} · {c.get('item_name')}",
            f"{p['qty']} {c.get('uom') or ''}".strip(),
            p["status_label"], sla,
            _dt(p["created_at"]),
            (p.get("pic") or {}).get("name") or (p.get("pic") or {}).get("email") or "—",
        ])
        if p["is_delayed"] or p["is_critical"]:
            late.add(idx)

    f = data["filters"]
    meta = [
        f"<b>Cakupan wilayah:</b> {principal.get('geo_scope_label')} &nbsp;·&nbsp; "
        f"<b>Diekspor oleh:</b> {principal.get('email')} ({principal.get('cluster')}) &nbsp;·&nbsp; "
        f"<b>Waktu ekspor:</b> {_dt(now.isoformat())} UTC",
        f"<b>Filter aktif:</b> " + _filter_line([
            ("kata kunci", f.get("q")),
            ("wilayah", _region(f.get("region"), None, rmap) if f.get("region") else None),
            ("status", ", ".join(f["status"]) if f.get("status") else None),
            ("komoditas", ", ".join(f["sku"]) if f.get("sku") else None),
            ("prioritas", ", ".join(f["priority"]) if f.get("priority") else None),
            ("dibuat dari", f.get("date_from")),
            ("sampai", f.get("date_to")),
        ]),
        f"<b>Baris ditampilkan:</b> {data['count']} dari {data['total']} perintah "
        f"distribusi dalam cakupan Anda.",
    ]
    summary = [
        ("Total", fs["total"]), ("Draf", fs["draft"]), ("Disetujui", fs["approved"]),
        ("Dikirim", fs["dispatched"]), ("Dalam perjalanan", fs["in_transit"]),
        ("Tiba", fs["delivered"]), ("Terverifikasi", fs["verified"]),
        ("Kritis", fs["critical"]), ("Lewat SLA", fs["delayed"]),
    ]
    pdf_kwargs = {
        "title": "Ringkasan Perintah Distribusi Logistik",
        "subtitle": "Kendali distribusi dari gudang sumber menuju wilayah tujuan — "
                    "siklus Draf → Disetujui → Dikirim → Dalam Perjalanan → Tiba → Terverifikasi.",
        "meta_lines": meta,
        "summary_pairs": summary,
        "col_widths": [22 * mm, 16 * mm, 30 * mm, 30 * mm, 33 * mm, 36 * mm,
                       17 * mm, 22 * mm, 18 * mm, 21 * mm, 16 * mm],
        "is_demo": bool(data.get("is_demo")),
        "emphasise": late,
    }
    out = _package(fmt, "Distribusi", headers, rows, pdf_kwargs, stamp)
    out.update({"rows": len(rows), "total": data["total"], "filters": f,
                "summary": fs})
    return out


# ------------------------------------------------- BL-08 mismatch report
async def mismatches_report(principal, fmt, q=None, severity=None, status=None,
                            type_=None, region=None):
    data = await mismatch_service.list_mismatches(
        q=q, severity=severity, status=status, region=region, type_=type_)
    items = data["items"]
    sm = data["summary"]
    rmap = await region_service.region_map()
    now, stamp = _stamp()

    headers = ["Kunci Temuan", "Tingkat", "Jenis", "Status", "Komoditas Sumber",
               "Komoditas WARLOG", "Perbedaan", "Wilayah Terdampak",
               "Terdeteksi", "Penelaah / Penyelesai", "Justifikasi"]
    rows, crit = [], set()
    for idx, i in enumerate(items):
        src, tgt = i["source"], i["target"]
        review = i.get("review") or {}
        res = i.get("resolution") or {}
        actor = res.get("by") or review.get("by") or "—"
        if res.get("by") and review.get("by") and res["by"] != review["by"]:
            actor = f"telaah {review['by']} / selesai {res['by']}"
        regions = ", ".join(
            _region(c, None, rmap) for c in (i.get("region_codes") or [])
        ) or "belum terhubung inventaris"
        # `difference` is a structured dict on the API; a report must print prose
        diff = i.get("difference")
        if isinstance(diff, dict):
            text = diff.get("message")
            if not text:
                text = (f"{diff.get('field')}: {diff.get('source_value')} → "
                        f"{diff.get('target_value')}")
            diff = text
        diff = diff or i.get("message") or "—"
        rows.append([
            i["key"], i["severity"], i["type"], i["status_label"],
            f"{src.get('sku')} · {src.get('name') or '—'}",
            (f"{tgt.get('sku')} · {tgt.get('name')}" if tgt.get("exists")
             else f"{tgt.get('sku') or '—'} (tidak ada di master)"),
            diff,
            regions, _dt(i.get("detected_at")), actor,
            res.get("note") or review.get("note") or "—",
        ])
        if i["severity"] == "CRITICAL" and i["status"] != "RESOLVED":
            crit.add(idx)

    f = data["filters"]
    meta = [
        f"<b>Sumber rekonsiliasi:</b> InaLOGPAL (cerminan baca-saja, DEMO) vs master data WARLOG &nbsp;·&nbsp; "
        f"<b>Diekspor oleh:</b> {principal.get('email')} ({principal.get('cluster')}) &nbsp;·&nbsp; "
        f"<b>Waktu ekspor:</b> {_dt(now.isoformat())} UTC",
        "<b>Filter aktif:</b> " + _filter_line([
            ("kata kunci", f.get("q")),
            ("tingkat", ", ".join(f["severity"]) if f.get("severity") else None),
            ("status", ", ".join(f["status"]) if f.get("status") else None),
            ("jenis", ", ".join(f["type"]) if f.get("type") else None),
            ("wilayah", _region(f.get("region"), None, rmap) if f.get("region") else None),
        ]),
        f"<b>Baris ditampilkan:</b> {data['count']} dari {data['total']} temuan · "
        f"belum selesai: {sm['outstanding']}.",
    ]
    summary = [
        ("Total temuan", sm["total"]),
        ("Terbuka", sm["by_status"].get("OPEN", 0)),
        ("Sedang ditinjau", sm["by_status"].get("UNDER_REVIEW", 0)),
        ("Selesai", sm["by_status"].get("RESOLVED", 0)),
        ("CRITICAL", sm["by_severity"].get("CRITICAL", 0)),
        ("WARNING", sm["by_severity"].get("WARNING", 0)),
        ("INFO", sm["by_severity"].get("INFO", 0)),
    ]
    pdf_kwargs = {
        "title": "Ringkasan Ketidaksesuaian Komoditas",
        "subtitle": "Hasil rekonsiliasi data komoditas antar sistem beserta status "
                    "penanganannya — setiap penyelesaian wajib disertai justifikasi.",
        "meta_lines": meta,
        "summary_pairs": summary,
        "col_widths": [30 * mm, 15 * mm, 25 * mm, 20 * mm, 32 * mm, 32 * mm,
                       32 * mm, 24 * mm, 21 * mm, 15 * mm, 15 * mm],
        "is_demo": bool(data.get("is_demo")),
        "emphasise": crit,
    }
    out = _package(fmt, "Ketidaksesuaian", headers, rows, pdf_kwargs, stamp)
    out.update({"rows": len(rows), "total": data["total"], "filters": f,
                "summary": sm})
    return out
