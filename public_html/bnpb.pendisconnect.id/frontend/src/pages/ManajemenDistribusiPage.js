/**
 * BL-09 — Manajemen Distribusi (Distribution Management).
 *
 * Controlled movement of one commodity from a SOURCE WAREHOUSE to a DESTINATION
 * REGION through an explicit six-state lifecycle:
 *
 *   DRAFT -> APPROVED -> DISPATCHED -> IN_TRANSIT -> DELIVERED -> VERIFIED
 *
 * This is a SEPARATE page from /distribusi on purpose. That page drives the
 * pre-existing Rantai Respons shipment flow (PLANNED -> IN_TRANSIT -> DELIVERED
 * -> CONFIRMED), whose literal status values are consumed by LOCKED modules
 * (BL-06 evidence gating, NLRI scoring, dashboard KPIs). BL-09 is additive and
 * does not touch it.
 *
 * Authority separation is surfaced in the UI: a stage button only appears when
 * the signed-in user actually holds the permission that stage demands, so an
 * officer is never offered an action the server will reject.
 */
import { useCallback, useEffect, useMemo, useState } from "react";
import { http, formatApiErrorDetail, downloadExport } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";
import { PageHeader } from "@/components/PageHeader";
import { useRegions } from "@/context/RegionContext";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import {
  Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter,
} from "@/components/ui/dialog";
import {
  AlertTriangle, ArrowRight, Check, CheckCircle2, Clock, Eye, Info, Loader2,
  FileSpreadsheet, FileText, MapPin, Package, Plus, RotateCcw, Search,
  Send, ShieldCheck, Truck, Warehouse,
} from "lucide-react";
import { toast } from "sonner";

const STATUSES = ["DRAFT", "APPROVED", "DISPATCHED", "IN_TRANSIT", "DELIVERED", "VERIFIED"];
const PRIORITIES = ["CRITICAL", "HIGH", "NORMAL", "LOW"];

const STATUS_LABEL = {
  DRAFT: "Draf",
  APPROVED: "Disetujui",
  DISPATCHED: "Dikirim dari Gudang",
  IN_TRANSIT: "Dalam Perjalanan",
  DELIVERED: "Tiba di Tujuan",
  VERIFIED: "Terverifikasi",
};
const STATUS_CHIP = {
  DRAFT: "bg-slate-100 text-slate-700 border-slate-200",
  APPROVED: "bg-emerald-100 text-emerald-700 border-emerald-200",
  DISPATCHED: "bg-sky-100 text-sky-700 border-sky-200",
  IN_TRANSIT: "bg-amber-100 text-amber-700 border-amber-200",
  DELIVERED: "bg-teal-100 text-teal-700 border-teal-200",
  VERIFIED: "bg-green-100 text-green-800 border-green-200",
};
const PRIORITY_LABEL = { CRITICAL: "Kritis", HIGH: "Tinggi", NORMAL: "Normal", LOW: "Rendah" };
const PRIORITY_CHIP = {
  CRITICAL: "bg-red-100 text-red-700 border-red-200",
  HIGH: "bg-orange-100 text-orange-700 border-orange-200",
  NORMAL: "bg-slate-100 text-slate-600 border-slate-200",
  LOW: "bg-sky-50 text-sky-700 border-sky-100",
};
const PERM_LABEL = {
  "distribution.approve": "distribution.approve",
  "distribution.write": "distribution.write",
  "distribution.deliver": "distribution.deliver",
};

const EMPTY = { q: "", status: "", region: "", sku: "", priority: "", date_from: "", date_to: "" };

function fmt(ts) {
  if (!ts) return "—";
  try {
    return new Date(ts).toLocaleString("id-ID", {
      day: "2-digit", month: "short", year: "numeric", hour: "2-digit", minute: "2-digit",
    });
  } catch {
    return ts;
  }
}

function Chip({ kind, value, testid }) {
  const map = kind === "priority" ? PRIORITY_CHIP : STATUS_CHIP;
  const label = kind === "priority" ? (PRIORITY_LABEL[value] || value) : (STATUS_LABEL[value] || value);
  return (
    <span
      data-testid={testid}
      className={`inline-block px-2 py-0.5 rounded text-[10px] font-bold border whitespace-nowrap ${map[value] || "bg-slate-100 text-slate-600 border-slate-200"}`}
    >
      {label}
    </span>
  );
}

function Field({ label, children, mono }) {
  return (
    <div>
      <div className="text-[10px] font-semibold uppercase tracking-wide text-slate-400">{label}</div>
      <div className={`text-xs text-slate-700 mt-0.5 ${mono ? "font-mono" : ""}`}>{children ?? "—"}</div>
    </div>
  );
}

/** Visual six-state lifecycle with per-stage actor + timestamp. */
function Lifecycle({ order }) {
  const current = STATUSES.indexOf(order.status);
  return (
    <div className="rounded-md border border-slate-200 bg-slate-50/60 p-3" data-testid="dm-detail-stepper">
      <div className="text-[10px] font-semibold uppercase tracking-wide text-slate-400 mb-2.5">
        Siklus Distribusi
      </div>
      <ol className="space-y-0">
        {STATUSES.map((s, idx) => {
          const done = idx < current;
          const isNow = idx === current;
          const stage = order.stages?.[s];
          const actor = s === "DRAFT" ? order.created_by : stage?.by;
          const at = s === "DRAFT" ? order.created_at : stage?.at;
          return (
            <li key={s} className="flex gap-3" data-testid={`dm-stage-${s}`}>
              <div className="flex flex-col items-center">
                <span
                  className={`mt-0.5 h-5 w-5 shrink-0 rounded-full border-2 flex items-center justify-center text-[9px] font-bold ${
                    isNow
                      ? "border-[#D4AF37] bg-[#D4AF37] text-[#0B192C]"
                      : done
                      ? "border-emerald-500 bg-emerald-500 text-white"
                      : "border-slate-300 bg-white text-slate-400"
                  }`}
                >
                  {done ? <Check size={11} /> : idx + 1}
                </span>
                {idx < STATUSES.length - 1 && (
                  <span className={`w-0.5 flex-1 min-h-[18px] ${done ? "bg-emerald-400" : "bg-slate-200"}`} />
                )}
              </div>
              <div className="pb-3 min-w-0">
                <div className={`text-xs font-semibold ${isNow ? "text-[#0B192C]" : done ? "text-slate-700" : "text-slate-400"}`}>
                  {STATUS_LABEL[s]}
                  {isNow && <span className="ml-2 text-[10px] font-bold text-[#8a6d1f]">POSISI SAAT INI</span>}
                </div>
                <div className="text-[11px] text-slate-500 truncate">
                  {actor ? `${actor} · ${fmt(at)}` : "belum dijalankan"}
                </div>
              </div>
            </li>
          );
        })}
      </ol>
    </div>
  );
}

export default function ManajemenDistribusiPage() {
  const { regionLabel } = useRegions();
  const { user } = useAuth();
  const perms = user?.permissions || [];
  const canWrite = perms.includes("distribution.write");
  const holds = useCallback((p) => !p || perms.includes(p), [perms]);

  const [filters, setFilters] = useState(EMPTY);
  const [applied, setApplied] = useState(EMPTY);
  const [exporting, setExporting] = useState("");
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [filterError, setFilterError] = useState("");
  const [busy, setBusy] = useState(false);

  // detail
  const [detail, setDetail] = useState(null);
  const [detailLoading, setDetailLoading] = useState(false);

  // advance (transition) dialog
  const [advDlg, setAdvDlg] = useState(null);        // {order, target}
  const [advNote, setAdvNote] = useState("");
  const [advError, setAdvError] = useState("");

  // create dialog
  const [createOpen, setCreateOpen] = useState(false);
  const [form, setForm] = useState({
    region_code: "", source_warehouse_id: "", item_sku: "",
    qty: "", priority: "NORMAL", pic_email: "", dest_note: "", note: "",
  });
  const [createError, setCreateError] = useState("");

  const load = useCallback(async () => {
    setLoading(true);
    const params = {};
    Object.entries(applied).forEach(([k, v]) => { if (v !== "") params[k] = v; });
    try {
      const { data: d } = await http.get("/distributions", { params });
      setData(d);
      setFilterError("");
    } catch (e) {
      const msg = formatApiErrorDetail(e.response?.data?.detail) || "Gagal memuat daftar distribusi";
      setFilterError(msg);
      toast.error(msg);
    } finally {
      setLoading(false);
    }
  }, [applied]);

  useEffect(() => { load(); }, [load]);

  const apply = () => {
    if (filters.date_from && filters.date_to && filters.date_from > filters.date_to) {
      setFilterError("Tanggal mulai tidak boleh melewati tanggal akhir.");
      return;
    }
    setFilterError("");
    setApplied(filters);
  };
  const reset = () => { setFilters(EMPTY); setApplied(EMPTY); setFilterError(""); };
  const setPriority = (p) => {
    const next = { ...filters, priority: filters.priority === p ? "" : p };
    setFilters(next);
    setApplied(next);
  };

  const summary = data?.summary || {};
  const catalogue = data?.catalogue || {};
  const regions = catalogue.regions || [];
  const warehouses = catalogue.warehouses || [];
  const skuItems = catalogue.items || [];
  const items = data?.items || [];
  const activeFilterCount = useMemo(
    () => Object.values(applied).filter((v) => v !== "").length, [applied]);

  // ---------------------------------------------------------------- detail
  const openDetail = async (order) => {
    setDetail({ ...order, history: [], audit: [], audit_visible: false, allowed_next: [] });
    setDetailLoading(true);
    try {
      const { data: d } = await http.get(`/distributions/${order.distribution_id}`);
      setDetail(d);
    } catch (e) {
      toast.error(formatApiErrorDetail(e.response?.data?.detail) || "Gagal memuat detail distribusi");
      setDetail(null);
    } finally {
      setDetailLoading(false);
    }
  };

  // ------------------------------------------------------------- transition
  const openAdvance = (order, target) => {
    setAdvDlg({ order, target });
    setAdvNote("");
    setAdvError("");
  };

  const submitAdvance = async () => {
    const { order, target } = advDlg;
    setBusy(true);
    setAdvError("");
    try {
      const { data: d } = await http.post(`/distributions/${order.distribution_id}/transition`,
        { to_status: target, note: advNote.trim() || null });
      toast.success(`${order.distribution_id} → ${STATUS_LABEL[target]}`);
      setAdvDlg(null);
      if (detail?.distribution_id === order.distribution_id) setDetail(d);
      await load();
    } catch (e) {
      setAdvError(formatApiErrorDetail(e.response?.data?.detail) || "Perpindahan status gagal");
    } finally {
      setBusy(false);
    }
  };

  // ----------------------------------------------------------------- create
  const openCreate = () => {
    setForm({
      region_code: regions[0]?.code || "",
      source_warehouse_id: warehouses[0]?.public_id || "",
      item_sku: skuItems[0]?.sku || "",
      qty: "", priority: "NORMAL", pic_email: "", dest_note: "", note: "",
    });
    setCreateError("");
    setCreateOpen(true);
  };

  // The "Buat Distribusi" button renders as soon as the permission is known,
  // which can be BEFORE the list (and therefore the catalogue) has loaded. In
  // that window the defaults above resolve to "" while the <select> still paints
  // its first <option>, so the form would look filled but submit empty. Backfill
  // once the catalogue lands. Deps are primitives and the updater returns the
  // SAME object when nothing changes, so this cannot loop.
  const firstRegion = regions[0]?.code || "";
  const firstWarehouse = warehouses[0]?.public_id || "";
  const firstSku = skuItems[0]?.sku || "";
  useEffect(() => {
    if (!createOpen) return;
    setForm((f) => {
      if (f.region_code && f.source_warehouse_id && f.item_sku) return f;
      return {
        ...f,
        region_code: f.region_code || firstRegion,
        source_warehouse_id: f.source_warehouse_id || firstWarehouse,
        item_sku: f.item_sku || firstSku,
      };
    });
  }, [createOpen, firstRegion, firstWarehouse, firstSku]);

  const submitCreate = async () => {
    if (!form.region_code) { setCreateError("Wilayah tujuan wajib dipilih."); return; }
    if (!form.source_warehouse_id) { setCreateError("Gudang sumber wajib dipilih."); return; }
    if (!form.item_sku) { setCreateError("Komoditas/SKU wajib dipilih."); return; }
    if (!(Number(form.qty) > 0)) {
      setCreateError("Jumlah harus berupa angka lebih besar dari 0.");
      return;
    }
    setBusy(true);
    setCreateError("");
    try {
      const body = {
        region_code: form.region_code,
        source_warehouse_id: form.source_warehouse_id,
        item_sku: form.item_sku,
        qty: Number(form.qty),
        priority: form.priority,
      };
      if (form.pic_email.trim()) body.pic_email = form.pic_email.trim();
      if (form.dest_note.trim()) body.dest_note = form.dest_note.trim();
      if (form.note.trim()) body.note = form.note.trim();
      const { data: d } = await http.post("/distributions", body);
      toast.success(`${d.distribution_id} dibuat sebagai Draf — menunggu persetujuan`);
      setCreateOpen(false);
      await load();
      setDetail(d);
    } catch (e) {
      setCreateError(formatApiErrorDetail(e.response?.data?.detail) || "Pembuatan distribusi gagal");
    } finally {
      setBusy(false);
    }
  };

  const CARDS = [
    { key: "total", testid: "dm-summary-total", label: "Total Distribusi", value: summary.total,
      accent: "border-l-[#1E3E62]", tone: "text-slate-900",
      hint: `${summary.active ?? 0} masih berjalan` },
    { key: "draft", testid: "dm-summary-draft", label: "Draf", value: summary.draft,
      accent: "border-l-slate-400", tone: "text-slate-900", hint: "menunggu persetujuan" },
    { key: "approved", testid: "dm-summary-approved", label: "Disetujui", value: summary.approved,
      accent: "border-l-emerald-500", tone: "text-emerald-700", hint: "siap dikirim dari gudang" },
    { key: "in_transit", testid: "dm-summary-transit", label: "Dalam Perjalanan", value: summary.in_transit,
      accent: "border-l-amber-500", tone: "text-amber-700", hint: "konvoi bergerak" },
    { key: "delivered", testid: "dm-summary-delivered", label: "Tiba di Tujuan", value: summary.delivered,
      accent: "border-l-teal-500", tone: "text-teal-700", hint: "menunggu verifikasi" },
    { key: "critical", testid: "dm-summary-critical", label: "Kritis / Terlambat",
      value: summary.critical_or_delayed, accent: "border-l-red-500", tone: "text-red-700",
      hint: `${summary.critical ?? 0} kritis · ${summary.delayed ?? 0} lewat SLA` },
  ];

  // export mirrors exactly what is on screen: the same applied filters are sent
  // to the server, which re-renders them through the same scoped service.
  const runExport = async (format) => {
    setExporting(format);
    try {
      const out = await downloadExport("/exports/distributions",
        { ...applied, format }, `WARLOG-Distribusi.${format}`);
      toast.success(`Laporan diunduh: ${out.filename}`);
    } catch (err) {
      toast.error(err.message || "Gagal mengunduh laporan.");
    } finally {
      setExporting("");
    }
  };

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-manajemen-distribusi">
      <PageHeader
        overline="Rantai Respons"
        title="Manajemen Distribusi"
        subtitle="Kendali perintah distribusi logistik dari gudang sumber menuju wilayah tujuan. Setiap perintah menempuh siklus Draf → Disetujui → Dikirim → Dalam Perjalanan → Tiba → Terverifikasi, dengan pemisahan kewenangan dan jejak audit pada setiap perpindahan status."
      />

      {/* actions — stacked below the header so they can never clip on mobile
          (PageHeader is shared by every page and must NOT be modified) */}
      <div className="-mt-2 mb-6 flex flex-col sm:flex-row sm:justify-end gap-2">
        <Button variant="outline" className="h-10 w-full sm:w-auto" onClick={load} data-testid="dm-refresh-btn">
          <RotateCcw size={14} className="mr-2" /> Muat ulang
        </Button>
        <Button variant="outline" className="h-10 w-full sm:w-auto" disabled={!!exporting}
          onClick={() => runExport("csv")} data-testid="dm-export-csv-btn">
          {exporting === "csv"
            ? <Loader2 size={14} className="mr-2 animate-spin" />
            : <FileSpreadsheet size={14} className="mr-2" />} Ekspor CSV
        </Button>
        <Button variant="outline" className="h-10 w-full sm:w-auto" disabled={!!exporting}
          onClick={() => runExport("pdf")} data-testid="dm-export-pdf-btn">
          {exporting === "pdf"
            ? <Loader2 size={14} className="mr-2 animate-spin" />
            : <FileText size={14} className="mr-2" />} Ekspor PDF
        </Button>
        {canWrite && (
          <Button className="bg-[#1E3E62] hover:bg-[#0B192C] text-white h-10 w-full sm:w-auto"
            onClick={openCreate} data-testid="dm-create-btn">
            <Plus size={14} className="mr-2" /> Buat Distribusi
          </Button>
        )}
      </div>

      {/* monitoring summary */}
      <div className="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6" data-testid="dm-summary">
        {CARDS.map((c) => (
          <div key={c.key}
            className={`bg-white rounded-lg border border-slate-200 border-l-4 ${c.accent} p-4`}
            data-testid={c.testid}>
            <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">{c.label}</div>
            <div className={`mt-2 font-[Outfit] text-3xl font-bold ${c.tone}`}>{c.value ?? "—"}</div>
            <div className="text-[11px] text-slate-500 mt-1">{c.hint}</div>
          </div>
        ))}
      </div>

      {/* search & filters */}
      <div className="bg-white rounded-lg border border-slate-200 p-4 mb-6" data-testid="dm-filters">
        <div className="flex flex-wrap items-end gap-3">
          <div className="flex-1 min-w-[240px]">
            <label htmlFor="dm-q" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">
              Cari (nomor, tujuan, gudang, komoditas, PIC)
            </label>
            <div className="relative">
              <Search size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
              <Input id="dm-q" value={filters.q} className="pl-9"
                placeholder="mis. DST-DEMO-001, Mataram, Family Kit"
                onChange={(e) => setFilters({ ...filters, q: e.target.value })}
                onKeyDown={(e) => { if (e.key === "Enter") apply(); }}
                data-testid="dm-search-input" />
            </div>
          </div>
          <div>
            <label htmlFor="dm-status" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Status</label>
            <select id="dm-status" value={filters.status}
              onChange={(e) => setFilters({ ...filters, status: e.target.value })}
              className="h-10 rounded-md border border-slate-200 bg-white px-3 text-sm w-[190px]"
              data-testid="dm-status-select">
              <option value="">Semua status</option>
              {STATUSES.map((s) => <option key={s} value={s}>{STATUS_LABEL[s]}</option>)}
            </select>
          </div>
          <div>
            <label htmlFor="dm-region" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Wilayah tujuan</label>
            <select id="dm-region" value={filters.region}
              onChange={(e) => setFilters({ ...filters, region: e.target.value })}
              className="h-10 rounded-md border border-slate-200 bg-white px-3 text-sm w-[190px]"
              data-testid="dm-region-select">
              <option value="">Semua wilayah</option>
              {regions.map((r) => <option key={r.code} value={r.code}>{r.name}</option>)}
            </select>
          </div>
          <div>
            <label htmlFor="dm-sku" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Komoditas / SKU</label>
            <select id="dm-sku" value={filters.sku}
              onChange={(e) => setFilters({ ...filters, sku: e.target.value })}
              className="h-10 rounded-md border border-slate-200 bg-white px-3 text-sm w-[190px]"
              data-testid="dm-sku-select">
              <option value="">Semua komoditas</option>
              {skuItems.map((i) => <option key={i.sku} value={i.sku}>{i.sku} · {i.name}</option>)}
            </select>
          </div>
          <div>
            <label htmlFor="dm-date-from" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Dibuat dari</label>
            <Input id="dm-date-from" type="date" value={filters.date_from} className="h-10 w-[160px]"
              onChange={(e) => setFilters({ ...filters, date_from: e.target.value })}
              data-testid="dm-date-from" />
          </div>
          <div>
            <label htmlFor="dm-date-to" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Sampai</label>
            <Input id="dm-date-to" type="date" value={filters.date_to} className="h-10 w-[160px]"
              onChange={(e) => setFilters({ ...filters, date_to: e.target.value })}
              data-testid="dm-date-to" />
          </div>
          <Button onClick={apply} className="bg-[#1E3E62] hover:bg-[#0B192C] text-white h-10" data-testid="dm-apply-btn">
            Terapkan
          </Button>
          <Button variant="outline" onClick={reset} className="h-10" data-testid="dm-reset-btn">
            <RotateCcw size={14} className="mr-2" /> Reset
          </Button>
        </div>

        <div className="mt-4 flex flex-wrap items-center gap-2">
          <span className="text-[11px] font-semibold uppercase tracking-wide text-slate-500 mr-1">Prioritas:</span>
          <button onClick={() => setPriority("")}
            className={`px-2.5 py-1 rounded-full text-[11px] font-semibold border ${filters.priority === "" ? "bg-[#1E3E62] text-white border-[#1E3E62]" : "bg-white text-slate-600 border-slate-200 hover:border-slate-300"}`}
            data-testid="dm-pri-chip-all">
            SEMUA {summary.total ?? 0}
          </button>
          {PRIORITIES.map((p) => (
            <button key={p} onClick={() => setPriority(p)}
              className={`px-2.5 py-1 rounded-full text-[11px] font-semibold border ${filters.priority === p ? "ring-2 ring-offset-1 ring-[#D4AF37] " + PRIORITY_CHIP[p] : PRIORITY_CHIP[p] + " opacity-80 hover:opacity-100"}`}
              data-testid={`dm-pri-chip-${p.toLowerCase()}`}>
              {PRIORITY_LABEL[p]} {summary.by_priority?.[p] ?? 0}
            </button>
          ))}
          <span className="ml-auto text-[11px] text-slate-500" data-testid="dm-result-label">
            Menampilkan {data?.count ?? 0} dari {data?.total ?? 0} perintah distribusi
            {activeFilterCount > 0 ? ` · ${activeFilterCount} filter aktif` : ""}
          </span>
        </div>

        {filterError && (
          <div className="mt-3 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700"
            role="alert" data-testid="dm-filter-error">
            {filterError}
          </div>
        )}
        {!canWrite && (
          <div className="mt-3 rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800"
            data-testid="dm-readonly-note">
            <Info size={13} className="inline mr-1.5 -mt-0.5" />
            Anda tidak memiliki izin <b>distribution.write</b>, sehingga tidak dapat membuat perintah
            distribusi baru. Aksi status tetap muncul sesuai kewenangan yang Anda miliki.
          </div>
        )}
      </div>

      {/* queue */}
      <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto" data-testid="dm-table">
        <table className="w-full text-sm min-w-[1100px] md:min-w-0">
          <thead>
            <tr className="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wide text-slate-500">
              <th className="px-4 py-3 text-left font-semibold">Nomor / Prioritas</th>
              <th className="px-4 py-3 text-left font-semibold">Wilayah Tujuan</th>
              <th className="px-4 py-3 text-left font-semibold">Gudang Sumber</th>
              <th className="px-4 py-3 text-left font-semibold">Komoditas</th>
              <th className="px-4 py-3 text-right font-semibold">Jumlah</th>
              <th className="px-4 py-3 text-left font-semibold">Dibuat</th>
              <th className="px-4 py-3 text-left font-semibold">Status</th>
              <th className="px-4 py-3 text-right font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody>
            {loading && (
              <tr><td colSpan={8} className="px-4 py-10 text-center text-slate-400" data-testid="dm-loading">
                <Loader2 size={16} className="animate-spin inline mr-2" /> Memuat perintah distribusi…
              </td></tr>
            )}
            {!loading && items.length === 0 && (
              <tr><td colSpan={8} className="px-4 py-12 text-center text-slate-400" data-testid="dm-empty">
                <Truck size={18} className="inline mr-2" />
                Tidak ada perintah distribusi yang cocok dengan filter Anda
              </td></tr>
            )}
            {!loading && items.map((o) => (
              <tr key={o.distribution_id}
                className={`border-b border-slate-100 last:border-0 ${o.is_delayed ? "bg-red-50/40" : ""}`}
                data-testid={`dm-row-${o.distribution_id}`}>
                <td className="px-4 py-3">
                  <div className="font-mono text-xs font-semibold text-slate-800">{o.distribution_id}</div>
                  <div className="mt-1"><Chip kind="priority" value={o.priority} testid={`dm-pri-${o.distribution_id}`} /></div>
                </td>
                <td className="px-4 py-3 text-xs">
                  <div className="font-semibold text-slate-800 flex items-center gap-1">
                    <MapPin size={11} className="shrink-0" /> {o.destination?.region_name}
                  </div>
                  <div className="text-slate-500 max-w-[210px]">{o.destination?.note || "—"}</div>
                </td>
                <td className="px-4 py-3 text-xs">
                  <div className="text-slate-700 flex items-center gap-1">
                    <Warehouse size={11} className="shrink-0" /> {o.source?.warehouse_name}
                  </div>
                  <div className="font-mono text-[10px] text-slate-400">{o.source?.warehouse_id}</div>
                </td>
                <td className="px-4 py-3 text-xs">
                  <div className="font-mono text-slate-700">{o.commodity?.item_sku}</div>
                  <div className="text-slate-500">{o.commodity?.item_name}</div>
                </td>
                <td className="px-4 py-3 text-right text-xs whitespace-nowrap">
                  <span className="font-semibold text-slate-800">{(o.qty ?? 0).toLocaleString("id-ID")}</span>
                  <span className="text-slate-400"> {o.commodity?.uom}</span>
                </td>
                <td className="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">
                  {fmt(o.created_at)}
                  {o.is_delayed && (
                    <div className="text-[10px] font-semibold text-red-700 flex items-center gap-1"
                      data-testid={`dm-delay-${o.distribution_id}`}>
                      <AlertTriangle size={10} /> lewat SLA {o.delay_hours} jam
                    </div>
                  )}
                </td>
                <td className="px-4 py-3">
                  <Chip kind="status" value={o.status} testid={`dm-status-${o.distribution_id}`} />
                  {o.next_status && (
                    <div className="text-[10px] text-slate-500 mt-1">
                      berikutnya: {STATUS_LABEL[o.next_status]}
                    </div>
                  )}
                </td>
                <td className="px-4 py-3 text-right whitespace-nowrap">
                  <div className="inline-flex flex-wrap lg:flex-nowrap justify-end gap-1.5">
                    <Button size="sm" variant="outline" className="h-7"
                      onClick={() => openDetail(o)} data-testid={`dm-detail-btn-${o.distribution_id}`}>
                      <Eye size={12} className="mr-1" /> Detail
                    </Button>
                    {o.next_status && holds(o.next_status_perm) && (
                      <Button size="sm" variant="outline"
                        className="h-7 border-[#1E3E62] text-[#1E3E62]"
                        onClick={() => openAdvance(o, o.next_status)}
                        data-testid={`dm-advance-btn-${o.distribution_id}`}>
                        <ArrowRight size={12} className="mr-1" /> {STATUS_LABEL[o.next_status]}
                      </Button>
                    )}
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {/* ------------------------------------------------------ detail dialog */}
      <Dialog open={!!detail} onOpenChange={(o) => { if (!o) setDetail(null); }}>
        <DialogContent className="max-w-3xl max-h-[90vh] overflow-y-auto" data-testid="dm-detail-dialog">
          {detail && (
            <>
              <DialogHeader>
                <DialogTitle className="font-[Outfit] flex flex-wrap items-center gap-2">
                  <span className="font-mono text-base">{detail.distribution_id}</span>
                  <Chip kind="status" value={detail.status} testid="dm-detail-status" />
                  <Chip kind="priority" value={detail.priority} testid="dm-detail-priority" />
                  {detail.is_delayed && (
                    <span className="px-2 py-0.5 rounded text-[10px] font-bold border bg-red-100 text-red-700 border-red-200"
                      data-testid="dm-detail-delay">
                      TERLAMBAT {detail.delay_hours} JAM
                    </span>
                  )}
                </DialogTitle>
              </DialogHeader>

              {detailLoading && (
                <div className="py-6 text-center text-slate-400 text-sm" data-testid="dm-detail-loading">
                  <Loader2 size={15} className="animate-spin inline mr-2" /> Memuat detail…
                </div>
              )}

              <div className="grid md:grid-cols-2 gap-4">
                <div className="rounded-md border border-slate-200 p-3 space-y-2.5" data-testid="dm-detail-source">
                  <div className="text-[10px] font-bold uppercase tracking-wide text-slate-500 flex items-center gap-1.5">
                    <Warehouse size={12} /> Gudang Sumber
                  </div>
                  <Field label="Nama gudang">{detail.source?.warehouse_name}</Field>
                  <Field label="Kode gudang" mono>{detail.source?.warehouse_id}</Field>
                  <Field label="Wilayah gudang">{regionLabel(detail.source?.region_code)}</Field>
                  {detail.source_stock && (
                    <Field label="Stok tersedia saat ini">
                      {(detail.source_stock.qty_available ?? 0).toLocaleString("id-ID")} {detail.commodity?.uom}
                      {detail.source_stock.sufficient
                        ? <span className="ml-1.5 text-emerald-700 font-semibold">cukup</span>
                        : <span className="ml-1.5 text-amber-700 font-semibold">di bawah permintaan</span>}
                    </Field>
                  )}
                </div>

                <div className="rounded-md border border-slate-200 p-3 space-y-2.5" data-testid="dm-detail-destination">
                  <div className="text-[10px] font-bold uppercase tracking-wide text-slate-500 flex items-center gap-1.5">
                    <MapPin size={12} /> Tujuan
                  </div>
                  <Field label="Wilayah tujuan">
                    {detail.destination?.region_name} ({detail.destination?.region_code})
                  </Field>
                  <Field label="Titik tujuan">{detail.destination?.note}</Field>
                  <Field label={`Batas waktu (SLA ${detail.sla_hours ?? "—"} jam)`}>{fmt(detail.due_at)}</Field>
                </div>

                <div className="rounded-md border border-slate-200 p-3 space-y-2.5" data-testid="dm-detail-commodity">
                  <div className="text-[10px] font-bold uppercase tracking-wide text-slate-500 flex items-center gap-1.5">
                    <Package size={12} /> Komoditas
                  </div>
                  <Field label="SKU" mono>{detail.commodity?.item_sku}</Field>
                  <Field label="Nama komoditas">{detail.commodity?.item_name}</Field>
                  <Field label="Jumlah">
                    <span className="font-semibold text-slate-900">
                      {(detail.qty ?? 0).toLocaleString("id-ID")} {detail.commodity?.uom}
                    </span>
                  </Field>
                  <Field label="Prioritas">{PRIORITY_LABEL[detail.priority] || detail.priority}</Field>
                </div>

                <div className="rounded-md border border-slate-200 p-3 space-y-2.5" data-testid="dm-detail-pic">
                  <div className="text-[10px] font-bold uppercase tracking-wide text-slate-500 flex items-center gap-1.5">
                    <ShieldCheck size={12} /> PIC / Operator
                  </div>
                  <Field label="PIC lapangan">{detail.pic?.email}</Field>
                  <Field label="Nama PIC">{detail.pic?.name}</Field>
                  <Field label="Dibuat oleh">{detail.created_by}</Field>
                  <div data-testid="dm-detail-timestamps">
                    <Field label="Waktu pembuatan">{fmt(detail.created_at)}</Field>
                    <div className="mt-2"><Field label="Pembaruan terakhir">{fmt(detail.updated_at)}</Field></div>
                  </div>
                </div>
              </div>

              {detail.note && (
                <div className="rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700"
                  data-testid="dm-detail-note">
                  <span className="font-semibold">Catatan: </span>{detail.note}
                </div>
              )}

              <Lifecycle order={detail} />

              {/* history */}
              <div className="rounded-md border border-slate-200 p-3" data-testid="dm-detail-history">
                <div className="text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-2">
                  Riwayat Perpindahan Status ({detail.history_count ?? 0})
                </div>
                <div className="space-y-2">
                  {(detail.history || []).map((h, n) => (
                    <div key={n} className="flex flex-wrap items-center gap-2 text-xs border-b border-slate-100 last:border-0 pb-2 last:pb-0"
                      data-testid={`dm-history-entry-${n}`}>
                      <Chip kind="status" value={h.from || "DRAFT"} />
                      <ArrowRight size={11} className="text-slate-400" />
                      <Chip kind="status" value={h.to} />
                      <span className="text-slate-700 font-medium">{h.by}</span>
                      <span className="text-slate-400">{fmt(h.at)}</span>
                      {h.note && <span className="text-slate-500 italic w-full">“{h.note}”</span>}
                    </div>
                  ))}
                  {(detail.history || []).length === 0 && (
                    <div className="text-xs text-slate-400">Belum ada riwayat.</div>
                  )}
                </div>
              </div>

              {/* audit trail */}
              <div className="rounded-md border border-slate-200 p-3" data-testid="dm-detail-audit">
                <div className="text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-2">
                  Jejak Audit
                </div>
                {detail.audit_visible ? (
                  (detail.audit || []).length === 0 ? (
                    <div className="text-xs text-slate-400" data-testid="dm-audit-empty">
                      Belum ada entri audit untuk perintah ini.
                    </div>
                  ) : (
                    <div className="max-h-56 overflow-y-auto space-y-1.5">
                      {(detail.audit || []).map((a, n) => (
                        <div key={a.seq ?? n} className="text-[11px] flex flex-wrap gap-2 border-b border-slate-100 last:border-0 pb-1.5"
                          data-testid={`dm-audit-row-${n}`}>
                          <span className="font-mono text-slate-400">#{a.seq}</span>
                          <span className="font-semibold text-slate-700">{a.action}</span>
                          <span className="text-slate-600">{a.actor_email}</span>
                          <span className="text-slate-400">{fmt(a.at)}</span>
                          {a.extra?.from_status && (
                            <span className="text-slate-500">
                              {a.extra.from_status} → {a.extra.to_status}
                            </span>
                          )}
                        </div>
                      ))}
                    </div>
                  )
                ) : (
                  <div className="rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800"
                    data-testid="dm-audit-locked">
                    Jejak audit terkunci — memerlukan izin <b>audit.view</b>. Perpindahan status tetap
                    tercatat di server.
                  </div>
                )}
              </div>

              <DialogFooter className="gap-2">
                {(detail.allowed_next || []).map((n) => (
                  n.permitted ? (
                    <Button key={n.status} className="bg-[#1E3E62] hover:bg-[#0B192C] text-white"
                      onClick={() => openAdvance(detail, n.status)}
                      data-testid="dm-detail-advance-btn">
                      <ArrowRight size={14} className="mr-1.5" /> {n.label}
                    </Button>
                  ) : (
                    <span key={n.status}
                      className="text-[11px] text-slate-500 self-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1.5"
                      data-testid="dm-detail-perm-note">
                      Tahap berikutnya <b>{n.label}</b> memerlukan izin <b>{PERM_LABEL[n.perm] || n.perm}</b>
                    </span>
                  )
                ))}
                {detail.is_final && (
                  <span className="text-[11px] text-emerald-700 self-center flex items-center gap-1.5"
                    data-testid="dm-detail-final-note">
                    <CheckCircle2 size={13} /> Distribusi selesai dan terverifikasi.
                  </span>
                )}
                <Button variant="outline" onClick={() => setDetail(null)} data-testid="dm-detail-close">
                  Tutup
                </Button>
              </DialogFooter>
            </>
          )}
        </DialogContent>
      </Dialog>

      {/* --------------------------------------------------- advance dialog */}
      <Dialog open={!!advDlg} onOpenChange={(o) => { if (!o) setAdvDlg(null); }}>
        <DialogContent data-testid="dm-advance-dialog">
          {advDlg && (
            <>
              <DialogHeader>
                <DialogTitle className="font-[Outfit]">
                  Ubah status ke {STATUS_LABEL[advDlg.target]}
                </DialogTitle>
              </DialogHeader>
              <div className="space-y-3">
                <div className="rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700"
                  data-testid="dm-advance-target">
                  <div className="font-mono font-semibold">{advDlg.order.distribution_id}</div>
                  <div className="mt-1 flex items-center gap-2">
                    <Chip kind="status" value={advDlg.order.status} />
                    <ArrowRight size={11} className="text-slate-400" />
                    <Chip kind="status" value={advDlg.target} />
                  </div>
                  <div className="mt-1.5 text-slate-500">
                    {advDlg.order.commodity?.item_name} · {(advDlg.order.qty ?? 0).toLocaleString("id-ID")}{" "}
                    {advDlg.order.commodity?.uom} → {advDlg.order.destination?.region_name}
                  </div>
                </div>
                <div>
                  <label htmlFor="dm-adv-note" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">
                    Catatan (opsional)
                  </label>
                  <Input id="dm-adv-note" value={advNote}
                    placeholder="mis. surat jalan diterbitkan, konvoi 2 truk"
                    onChange={(e) => setAdvNote(e.target.value)} data-testid="dm-advance-note" />
                  <p className="text-[11px] text-slate-500 mt-1.5">
                    Perpindahan status ini dicatat beserta nama pelaksana dan waktunya di jejak audit.
                  </p>
                </div>
                {advError && (
                  <div className="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700"
                    role="alert" data-testid="dm-advance-error">
                    {advError}
                  </div>
                )}
              </div>
              <DialogFooter>
                <Button variant="outline" onClick={() => setAdvDlg(null)} disabled={busy}>Batal</Button>
                <Button className="bg-[#1E3E62] hover:bg-[#0B192C] text-white"
                  onClick={submitAdvance} disabled={busy} data-testid="dm-advance-submit">
                  {busy ? <Loader2 size={14} className="animate-spin mr-2" /> : <Send size={14} className="mr-2" />}
                  Konfirmasi
                </Button>
              </DialogFooter>
            </>
          )}
        </DialogContent>
      </Dialog>

      {/* ---------------------------------------------------- create dialog */}
      <Dialog open={createOpen} onOpenChange={setCreateOpen}>
        <DialogContent className="max-w-xl max-h-[90vh] overflow-y-auto" data-testid="dm-create-dialog">
          <DialogHeader>
            <DialogTitle className="font-[Outfit]">Buat Perintah Distribusi</DialogTitle>
          </DialogHeader>
          <div className="space-y-3">
            <div className="grid sm:grid-cols-2 gap-3">
              <div>
                <label htmlFor="dm-c-region" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Wilayah tujuan</label>
                <select id="dm-c-region" value={form.region_code}
                  onChange={(e) => setForm({ ...form, region_code: e.target.value })}
                  className="h-10 w-full rounded-md border border-slate-200 bg-white px-3 text-sm"
                  data-testid="dm-create-region">
                  <option value="">— pilih wilayah —</option>
                  {regions.map((r) => <option key={r.code} value={r.code}>{r.name} ({r.code})</option>)}
                </select>
              </div>
              <div>
                <label htmlFor="dm-c-wh" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Gudang sumber</label>
                <select id="dm-c-wh" value={form.source_warehouse_id}
                  onChange={(e) => setForm({ ...form, source_warehouse_id: e.target.value })}
                  className="h-10 w-full rounded-md border border-slate-200 bg-white px-3 text-sm"
                  data-testid="dm-create-warehouse">
                  <option value="">— pilih gudang —</option>
                  {warehouses.map((w) => <option key={w.public_id} value={w.public_id}>{w.name}</option>)}
                </select>
              </div>
              <div>
                <label htmlFor="dm-c-sku" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Komoditas / SKU</label>
                <select id="dm-c-sku" value={form.item_sku}
                  onChange={(e) => setForm({ ...form, item_sku: e.target.value })}
                  className="h-10 w-full rounded-md border border-slate-200 bg-white px-3 text-sm"
                  data-testid="dm-create-sku">
                  <option value="">— pilih komoditas —</option>
                  {skuItems.map((i) => <option key={i.sku} value={i.sku}>{i.sku} · {i.name} ({i.uom})</option>)}
                </select>
              </div>
              <div>
                <label htmlFor="dm-c-qty" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Jumlah</label>
                <Input id="dm-c-qty" type="number" min="1" value={form.qty} className="h-10"
                  placeholder="mis. 500"
                  onChange={(e) => setForm({ ...form, qty: e.target.value })}
                  data-testid="dm-create-qty" />
              </div>
              <div>
                <label htmlFor="dm-c-pri" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Prioritas</label>
                <select id="dm-c-pri" value={form.priority}
                  onChange={(e) => setForm({ ...form, priority: e.target.value })}
                  className="h-10 w-full rounded-md border border-slate-200 bg-white px-3 text-sm"
                  data-testid="dm-create-priority">
                  {PRIORITIES.map((p) => (
                    <option key={p} value={p}>
                      {PRIORITY_LABEL[p]} ({catalogue.sla_hours?.[p] ?? "—"} jam)
                    </option>
                  ))}
                </select>
              </div>
              <div>
                <label htmlFor="dm-c-pic" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">PIC / operator (opsional)</label>
                <Input id="dm-c-pic" value={form.pic_email} className="h-10"
                  placeholder={user?.email || "email PIC"}
                  onChange={(e) => setForm({ ...form, pic_email: e.target.value })}
                  data-testid="dm-create-pic" />
              </div>
            </div>
            <div>
              <label htmlFor="dm-c-dest" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Titik tujuan (opsional)</label>
              <Input id="dm-c-dest" value={form.dest_note} className="h-10"
                placeholder="mis. Posko pengungsian Sembalun"
                onChange={(e) => setForm({ ...form, dest_note: e.target.value })}
                data-testid="dm-create-dest-note" />
            </div>
            <div>
              <label htmlFor="dm-c-note" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Catatan (opsional)</label>
              <Input id="dm-c-note" value={form.note} className="h-10"
                placeholder="mis. permintaan darurat BPBD"
                onChange={(e) => setForm({ ...form, note: e.target.value })}
                data-testid="dm-create-note" />
            </div>
            <div className="rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-[11px] text-slate-600 flex gap-2">
              <Clock size={13} className="mt-0.5 shrink-0" />
              <span>
                Perintah dibuat sebagai <b>Draf</b> dan belum bergerak. Persetujuan adalah
                kewenangan terpisah (<b>distribution.approve</b>), sehingga pembuat draf tidak
                dapat menyetujui perintahnya sendiri.
              </span>
            </div>
            {createError && (
              <div className="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700"
                role="alert" data-testid="dm-create-error">
                {createError}
              </div>
            )}
          </div>
          <DialogFooter>
            <Button variant="outline" onClick={() => setCreateOpen(false)} disabled={busy}>Batal</Button>
            <Button className="bg-[#1E3E62] hover:bg-[#0B192C] text-white"
              onClick={submitCreate} disabled={busy} data-testid="dm-create-submit">
              {busy ? <Loader2 size={14} className="animate-spin mr-2" /> : <Plus size={14} className="mr-2" />}
              Simpan Draf
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}
