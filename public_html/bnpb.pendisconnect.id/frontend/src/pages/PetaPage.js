import { useEffect, useRef, useState } from "react";
import L from "leaflet";
import "leaflet/dist/leaflet.css";
import { http, API, formatApiErrorDetail } from "@/lib/api";
import { PageHeader } from "@/components/PageHeader";
import { Loader2, Camera, MapPin, Lock, X, Crosshair, FileCheck2, CalendarRange } from "lucide-react";

const EVIDENCE_COLOR = "#7C3AED";

const LAYER_DEFS = [
  { key: "choropleth", label: "Kesiapan Provinsi", color: "#10B981" },
  { key: "warehouses", label: "Gudang", color: "#3B82F6" },
  { key: "events", label: "Kejadian Bencana", color: "#FF6500" },
  { key: "routes", label: "Rute Distribusi", color: "#1E3E62" },
  { key: "evidence", label: "Bukti Geotag", color: EVIDENCE_COLOR },
];

const sevColor = (s) => ({ CRITICAL: "#DC2626", HIGH: "#F97316", WARNING: "#F59E0B" }[s] || "#FF6500");
const readyColor = (r) => (r >= 80 ? "#10B981" : r >= 65 ? "#F59E0B" : "#EF4444");

const fmtTime = (iso) => {
  if (!iso) return "—";
  try {
    return new Date(iso).toLocaleString("id-ID", { dateStyle: "medium", timeStyle: "short" });
  } catch {
    return iso;
  }
};

const fmtDay = (iso) => {
  if (!iso) return "—";
  try {
    return new Date(iso).toLocaleDateString("id-ID", { day: "numeric", month: "short", year: "numeric" });
  } catch {
    return iso;
  }
};

/** Diamond pin — visually distinct from the circular warehouse/event markers. */
const evidenceIcon = (it, isSelected) => {
  const solid = it.shipment_status === "CONFIRMED";
  const size = isSelected ? 24 : 18;
  return L.divIcon({
    className: "warlog-evidence-pin",
    html: `<div data-testid="evidence-marker-${it.id}" title="${it.id} · ${it.shipment_id}"
      style="width:${size}px;height:${size}px;transform:rotate(45deg);border-radius:4px;
      border:2px solid ${isSelected ? "#111827" : "#ffffff"};
      background:${solid ? EVIDENCE_COLOR : "#EDE9FE"};
      box-shadow:0 0 0 ${isSelected ? 4 : 1}px rgba(124,58,237,.45);"></div>`,
    iconSize: [size, size],
    iconAnchor: [size / 2, size / 2],
  });
};

const EMPTY_EVIDENCE = {
  items: [], count: 0, geo_visible: true, redacted_count: 0, status_counts: {},
  total_in_scope: 0, date_bounds: { earliest: null, latest: null },
};

const todayStr = () => new Date().toISOString().slice(0, 10);
const daysAgoStr = (n) => new Date(Date.now() - n * 86400000).toISOString().slice(0, 10);

export default function PetaPage() {
  const mapRef = useRef(null);
  const containerRef = useRef(null);
  const layersRef = useRef({});
  const [features, setFeatures] = useState(null);
  const [geojson, setGeojson] = useState(null);
  const [evidence, setEvidence] = useState(EMPTY_EVIDENCE);
  const [selected, setSelected] = useState(null);
  const [active, setActive] = useState({ choropleth: true, warehouses: true, events: true, routes: true, evidence: true });
  const [dateFrom, setDateFrom] = useState("");
  const [dateTo, setDateTo] = useState("");
  const [appliedRange, setAppliedRange] = useState({ from: "", to: "" });
  const [evLoading, setEvLoading] = useState(false);
  const [evError, setEvError] = useState("");

  const loadEvidence = (from, to) => {
    setEvLoading(true);
    setEvError("");
    const params = {};
    if (from) params.date_from = from;
    if (to) params.date_to = to;
    return http.get("/map/evidence-points", { params })
      .then((r) => {
        setEvidence(r.data);
        setAppliedRange({ from: from || "", to: to || "" });
        setSelected((cur) => (cur && (r.data.items || []).some((p) => p.id === cur.id) ? cur : null));
      })
      .catch((err) => {
        setEvError(formatApiErrorDetail(err?.response?.data?.detail) || "Gagal memuat titik bukti.");
      })
      .finally(() => setEvLoading(false));
  };

  const applyRange = () => {
    if (dateFrom && dateTo && dateFrom > dateTo) {
      setEvError("Tanggal awal tidak boleh melebihi tanggal akhir.");
      return;
    }
    loadEvidence(dateFrom, dateTo);
  };

  const applyPreset = (days) => {
    const from = days == null ? "" : daysAgoStr(days);
    const to = days == null ? "" : todayStr();
    setDateFrom(from);
    setDateTo(to);
    loadEvidence(from, to);
  };

  const resetRange = () => {
    setDateFrom("");
    setDateTo("");
    loadEvidence("", "");
  };

  useEffect(() => {
    Promise.all([
      http.get("/map/features").then((r) => r.data).catch(() => ({ warehouses: [], events: [], routes: [], region_readiness: [] })),
      http.get("/map/regions-geojson").then((r) => r.data).catch(() => ({ type: "FeatureCollection", features: [] })),
      http.get("/map/evidence-points").then((r) => r.data).catch(() => ({ ...EMPTY_EVIDENCE, geo_visible: false })),
    ]).then(([f, g, e]) => { setFeatures(f); setGeojson(g); setEvidence(e); });
  }, []);

  useEffect(() => {
    if (!features || mapRef.current || !containerRef.current) return;
    const map = L.map(containerRef.current, { zoomControl: true, attributionControl: true }).setView([-2.5, 118], 5);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { maxZoom: 18, subdomains: "abc", attribution: "© OpenStreetMap" }).addTo(map);
    mapRef.current = map;
    renderLayers();
    // eslint-disable-next-line
  }, [features]);

  useEffect(() => { if (mapRef.current) renderLayers(); /* eslint-disable-next-line */ }, [active, features, geojson, evidence, selected]);

  // the detail panel narrows the map container — Leaflet needs a resize nudge
  useEffect(() => {
    if (!mapRef.current) return;
    const t = setTimeout(() => mapRef.current && mapRef.current.invalidateSize(), 260);
    return () => clearTimeout(t);
  }, [selected]);

  const selectPoint = (it) => {
    setSelected(it);
    const mp = mapRef.current;
    if (mp && it.lat != null && it.lng != null) {
      mp.setView([it.lat, it.lng], Math.max(mp.getZoom(), 8), { animate: true });
    }
  };

  const renderLayers = () => {
    const map = mapRef.current;
    if (!map || !features) return;
    Object.values(layersRef.current).forEach((lg) => map.removeLayer(lg));
    layersRef.current = {};

    if (active.choropleth && geojson) {
      const layer = L.geoJSON(geojson, {
        style: (f) => ({
          fillColor: readyColor(f.properties.readiness), fillOpacity: 0.55,
          color: "#ffffff", weight: 1.2,
        }),
        onEachFeature: (f, lyr) => lyr.bindPopup(`<b>${f.properties.name}</b><br/>Kesiapan Regional: <b>${f.properties.readiness}%</b>`),
      });
      layer.addTo(map); layersRef.current.choropleth = layer;
    }
    if (active.routes) {
      const g = L.layerGroup();
      (features.routes || []).forEach((rt) => {
        L.polyline([[rt.from.lat, rt.from.lng], [rt.to.lat, rt.to.lng]], {
          color: rt.status === "IN_TRANSIT" ? "#FF6500" : "#1E3E62", weight: 3, opacity: 0.85,
          dashArray: rt.status === "PLANNED" ? "6 6" : null,
        }).bindPopup(`<b>${rt.id}</b><br/>${rt.from.name} → ${rt.to.name}<br/>Status: ${rt.status}`).addTo(g);
      });
      g.addTo(map); layersRef.current.routes = g;
    }
    if (active.warehouses) {
      const g = L.layerGroup();
      (features.warehouses || []).forEach((w) => {
        L.circleMarker([w.lat, w.lng], { radius: 7, color: "#fff", weight: 2, fillColor: "#3B82F6", fillOpacity: 1 })
          .bindPopup(`<b>${w.name}</b><br/>${w.type} · Kesiapan ${w.readiness}%<br/>Total stok: ${w.total_stock}`).addTo(g);
      });
      g.addTo(map); layersRef.current.warehouses = g;
    }
    if (active.events) {
      const g = L.layerGroup();
      (features.events || []).forEach((e) => {
        L.circleMarker([e.lat, e.lng], { radius: 9, color: "#fff", weight: 2, fillColor: sevColor(e.severity), fillOpacity: 0.95 })
          .bindPopup(`<b>${e.name}</b><br/>${e.type} · ${e.severity}<br/>Status: ${e.status}`).addTo(g);
      });
      g.addTo(map); layersRef.current.events = g;
    }
    if (active.evidence) {
      const g = L.layerGroup();
      (evidence.items || []).forEach((it) => {
        if (it.lat == null || it.lng == null) return;
        const m = L.marker([it.lat, it.lng], {
          icon: evidenceIcon(it, selected?.id === it.id),
          zIndexOffset: 1000,
          keyboard: false,
        });
        m.on("click", () => selectPoint(it));
        m.bindTooltip(`<b>${it.id}</b> · Bukti serah terima<br/>${it.shipment_id} — ${it.region_name}`, { direction: "top" });
        m.addTo(g);
      });
      g.addTo(map); layersRef.current.evidence = g;
    }
  };

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-peta">
      <PageHeader overline="Pusat Komando" title="Peta Resiliensi Nasional"
        subtitle={`Choropleth kesiapan provinsi (batas wilayah nyata) + gudang, kejadian, rute distribusi & titik bukti serah terima bergeotag${features?.scope_label ? ` — cakupan: ${features.scope_label}` : ""}. GeoJSON siap migrasi ke PostGIS.`} />

      <div className="flex flex-wrap gap-2 mb-4">
        {LAYER_DEFS.map((l) => (
          <button key={l.key} onClick={() => setActive((a) => ({ ...a, [l.key]: !a[l.key] }))} data-testid={`layer-toggle-${l.key}`}
            className={`inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs border transition-colors ${active[l.key] ? "bg-[#1E3E62] text-white border-[#1E3E62]" : "bg-white text-slate-500 border-slate-300"}`}>
            <span className={`w-2.5 h-2.5 ${l.key === "evidence" ? "rotate-45 rounded-[2px]" : "rounded-full"}`} style={{ background: l.color }} /> {l.label}
            {l.key === "evidence" && (
              <span className="ml-0.5 px-1.5 rounded-full bg-white/20 text-[10px] font-semibold" data-testid="evidence-count">
                {evidence.geo_visible ? evidence.count : evidence.redacted_count}
              </span>
            )}
          </button>
        ))}
      </div>

      {active.evidence && (
        <div className="mb-3 rounded-lg border border-slate-200 bg-white px-3 py-2.5" data-testid="evidence-filter-bar">
          <div className="flex flex-wrap items-end gap-x-3 gap-y-2">
            <span className="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 pb-1.5">
              <CalendarRange size={14} className="text-[#7C3AED]" /> Waktu Pengambilan Bukti
            </span>
            <label className="flex flex-col gap-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
              Dari
              <input type="date" value={dateFrom} max={dateTo || undefined} onChange={(e) => setDateFrom(e.target.value)}
                data-testid="evidence-date-from"
                className="rounded-md border border-slate-300 px-2 py-1.5 text-xs text-slate-700 focus:border-[#7C3AED] focus:outline-none" />
            </label>
            <label className="flex flex-col gap-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
              Sampai
              <input type="date" value={dateTo} min={dateFrom || undefined} onChange={(e) => setDateTo(e.target.value)}
                data-testid="evidence-date-to"
                className="rounded-md border border-slate-300 px-2 py-1.5 text-xs text-slate-700 focus:border-[#7C3AED] focus:outline-none" />
            </label>
            <button type="button" onClick={applyRange} disabled={evLoading} data-testid="evidence-date-apply"
              className="rounded-md bg-[#1E3E62] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#16304d] disabled:opacity-50">
              Terapkan
            </button>
            <button type="button" onClick={resetRange} disabled={evLoading} data-testid="evidence-date-reset"
              className="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 disabled:opacity-50">
              Reset
            </button>
            <span className="hidden sm:block w-px h-6 bg-slate-200 mx-1" />
            <div className="flex flex-wrap gap-1.5">
              {[{ label: "7 hari", days: 7, id: "7d" }, { label: "30 hari", days: 30, id: "30d" }, { label: "Semua", days: null, id: "all" }].map((p) => (
                <button key={p.id} type="button" onClick={() => applyPreset(p.days)} disabled={evLoading}
                  data-testid={`evidence-preset-${p.id}`}
                  className="rounded-full border border-slate-300 px-2.5 py-1 text-[11px] font-semibold text-slate-600 hover:border-[#7C3AED] hover:text-[#7C3AED] disabled:opacity-50">
                  {p.label}
                </button>
              ))}
            </div>
            {evLoading && <span className="flex items-center gap-1 text-[11px] text-slate-400" data-testid="evidence-loading"><Loader2 size={12} className="animate-spin" /> Memuat…</span>}
          </div>

          <div className="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px]">
            <span className="text-slate-500" data-testid="evidence-range-label">
              Menampilkan <b className="text-slate-700">{evidence.geo_visible ? evidence.count : evidence.redacted_count}</b> dari{" "}
              <b className="text-slate-700">{evidence.total_in_scope ?? 0}</b> titik bukti
              {appliedRange.from || appliedRange.to
                ? ` · ${appliedRange.from ? fmtDay(appliedRange.from) : "awal data"} – ${appliedRange.to ? fmtDay(appliedRange.to) : "sekarang"}`
                : " · seluruh periode"}
            </span>
            {evidence.date_bounds?.earliest && (
              <span className="text-slate-400" data-testid="evidence-date-bounds">
                Data tersedia: {fmtDay(evidence.date_bounds.earliest)} – {fmtDay(evidence.date_bounds.latest)}
              </span>
            )}
          </div>

          {evError && (
            <div className="mt-2 rounded-md bg-red-50 border border-red-200 px-2.5 py-1.5 text-[11px] text-red-700" data-testid="evidence-date-error">
              {evError}
            </div>
          )}
          {!evError && !evLoading && evidence.geo_visible && evidence.count === 0 && (evidence.total_in_scope || 0) > 0 && (
            <div className="mt-2 rounded-md bg-slate-50 border border-slate-200 px-2.5 py-1.5 text-[11px] text-slate-600" data-testid="evidence-empty-range">
              Tidak ada bukti geotag pada periode ini. Perluas rentang tanggal atau tekan Reset.
            </div>
          )}
        </div>
      )}

      {!evidence.geo_visible && evidence.redacted_count > 0 && (
        <div className="mb-3 flex items-start gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800" data-testid="evidence-locked-note">
          <Lock size={14} className="mt-0.5 shrink-0" />
          <span><b>{evidence.redacted_count} titik bukti geotag disembunyikan.</b> Koordinat bukti digital hanya dapat dilihat oleh pengguna dengan izin <code>evidence.geo.view</code>.</span>
        </div>
      )}

      {!features ? (
        <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat peta…</div>
      ) : (
        <div className={`grid gap-4 ${selected ? "lg:grid-cols-[minmax(0,1fr)_340px]" : "grid-cols-1"}`}>
          <div ref={containerRef} className="rounded-lg border border-slate-200 overflow-hidden z-0 min-w-0" style={{ height: 560 }} data-testid="leaflet-map" />
          {selected && (
            <aside className="rounded-lg border border-violet-200 bg-white overflow-hidden" data-testid="evidence-detail-panel">
              <div className="flex items-center justify-between gap-2 px-4 py-3 bg-violet-50 border-b border-violet-200">
                <div className="flex items-center gap-2 min-w-0">
                  <Camera size={16} className="text-[#7C3AED] shrink-0" />
                  <div className="min-w-0">
                    <div className="text-[10px] uppercase tracking-wider text-violet-500 font-semibold">Bukti Serah Terima</div>
                    <div className="text-sm font-bold text-slate-800 truncate" data-testid="evidence-detail-id">{selected.id}</div>
                  </div>
                </div>
                <button onClick={() => setSelected(null)} data-testid="evidence-detail-close"
                  className="p-1 rounded hover:bg-violet-100 text-violet-600" aria-label="Tutup detail bukti">
                  <X size={16} />
                </button>
              </div>

              <div className="p-4 space-y-3 text-xs max-h-[480px] overflow-y-auto">
                <div className="flex flex-wrap items-center gap-2">
                  <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${selected.shipment_status === "CONFIRMED" ? "bg-violet-100 text-violet-700" : "bg-slate-100 text-slate-600"}`}
                    data-testid="evidence-detail-status">{selected.shipment_status}</span>
                  {selected.is_demo && <span className="px-2 py-0.5 rounded-full bg-orange-100 text-orange-700 text-[10px] font-bold">DEMO</span>}
                  <span className="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-semibold">{selected.geo_source}</span>
                </div>

                <Row label="Pengiriman" value={selected.shipment_id} testid="evidence-detail-shipment" />
                <Row label="Wilayah" value={`${selected.region_name} (${selected.region_code})`} testid="evidence-detail-region" />
                <Row label="Asal" value={selected.from_warehouse || "—"} />
                <Row label="Muatan" value={selected.items_summary || "—"} testid="evidence-detail-items" />
                <Row label="Diterima oleh" value={selected.received_by || "Belum ada POD"} testid="evidence-detail-received-by" />
                {selected.pod_note && <Row label="Catatan POD" value={selected.pod_note} />}

                <div className="pt-2 border-t border-slate-100 space-y-3">
                  <Row icon={<Crosshair size={12} />} label="Koordinat"
                    value={`${Number(selected.lat).toFixed(5)}, ${Number(selected.lng).toFixed(5)}`}
                    testid="evidence-detail-coords" mono />
                  <Row label="Akurasi" value={selected.accuracy_m != null ? `±${selected.accuracy_m} m` : "Tidak tercatat"} testid="evidence-detail-accuracy" />
                  <Row icon={<MapPin size={12} />} label="Waktu pengambilan" value={fmtTime(selected.captured_at)} testid="evidence-detail-captured" />
                </div>

                <div className="pt-2 border-t border-slate-100 space-y-3">
                  <Row label="Berkas" value={selected.filename || "—"} />
                  <Row icon={<FileCheck2 size={12} />} label="SHA-256" value={`${selected.sha256_short}…`} testid="evidence-detail-hash" mono />
                  <Row label="Diunggah oleh" value={`${selected.uploaded_by} · ${fmtTime(selected.uploaded_at)}`} />
                </div>

                <a href={`${API}/documents/${selected.id}/download`} target="_blank" rel="noreferrer"
                  data-testid="evidence-detail-download"
                  className="mt-1 inline-flex w-full items-center justify-center gap-1.5 rounded-md bg-[#1E3E62] px-3 py-2 text-xs font-semibold text-white hover:bg-[#16304d]">
                  Unduh Bukti Digital
                </a>
              </div>
            </aside>
          )}
        </div>
      )}

      {active.evidence && evidence.geo_visible && evidence.count > 0 && (
        <section className="mt-4 rounded-lg border border-slate-200 bg-white overflow-hidden" data-testid="evidence-list">
          <header className="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 border-b border-slate-100 bg-slate-50">
            <h3 className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-600">
              <Camera size={14} className="text-[#7C3AED]" /> Titik Bukti Geotag
              <span className="px-1.5 rounded-full bg-violet-100 text-violet-700 text-[10px]">{evidence.count}</span>
            </h3>
            <span className="text-[11px] text-slate-400">
              CONFIRMED {evidence.status_counts?.CONFIRMED || 0} · DELIVERED {evidence.status_counts?.DELIVERED || 0}
            </span>
          </header>
          <ul className="divide-y divide-slate-100 max-h-64 overflow-y-auto">
            {evidence.items.map((it) => (
              <li key={it.id}>
                <button type="button" onClick={() => selectPoint(it)} data-testid={`evidence-row-${it.id}`}
                  className={`w-full text-left px-4 py-2.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs hover:bg-violet-50 transition-colors ${selected?.id === it.id ? "bg-violet-50" : ""}`}>
                  <span className={`w-2.5 h-2.5 rotate-45 rounded-[2px] shrink-0 ${it.shipment_status === "CONFIRMED" ? "bg-[#7C3AED]" : "bg-violet-200 ring-1 ring-violet-400"}`} />
                  <span className="font-mono font-semibold text-slate-700">{it.id}</span>
                  <span className="text-slate-400">·</span>
                  <span className="text-slate-600">{it.shipment_id}</span>
                  <span className="text-slate-400">·</span>
                  <span className="text-slate-600">{it.region_name}</span>
                  <span className="ml-auto text-[10px] font-semibold text-slate-500">{it.shipment_status}</span>
                </button>
              </li>
            ))}
          </ul>
        </section>
      )}

      <div className="mt-4 flex flex-wrap gap-5 text-xs text-slate-500 items-center">
        <span className="font-semibold text-slate-600">Kesiapan Provinsi:</span>
        <span className="flex items-center gap-1.5"><span className="w-3 h-3 rounded" style={{ background: "#10B981" }} /> ≥80% Baik</span>
        <span className="flex items-center gap-1.5"><span className="w-3 h-3 rounded" style={{ background: "#F59E0B" }} /> 65–79% Sedang</span>
        <span className="flex items-center gap-1.5"><span className="w-3 h-3 rounded" style={{ background: "#EF4444" }} /> &lt;65% Perlu Perhatian</span>
        <span className="flex items-center gap-1.5 ml-4"><span className="w-3 h-3 rounded-full bg-[#3B82F6]" /> Gudang</span>
        <span className="flex items-center gap-1.5"><span className="w-3 h-3 rounded-full bg-[#DC2626]" /> Kejadian</span>
        <span className="flex items-center gap-1.5" data-testid="evidence-legend">
          <span className="w-3 h-3 rotate-45 rounded-[2px]" style={{ background: EVIDENCE_COLOR }} /> Bukti geotag (CONFIRMED)
        </span>
        <span className="flex items-center gap-1.5">
          <span className="w-3 h-3 rotate-45 rounded-[2px] border-2 border-white" style={{ background: "#EDE9FE", boxShadow: "0 0 0 1px rgba(124,58,237,.5)" }} /> Bukti geotag (DELIVERED)
        </span>
      </div>
    </div>
  );
}

function Row({ label, value, testid, mono, icon }) {
  return (
    <div className="flex items-start justify-between gap-3">
      <span className="flex items-center gap-1 text-slate-400 shrink-0">{icon}{label}</span>
      <span className={`text-right font-semibold text-slate-700 break-words min-w-0 ${mono ? "font-mono text-[11px]" : ""}`}
        {...(testid ? { "data-testid": testid } : {})}>{value}</span>
    </div>
  );
}
