/**
 * BL-08 — Mismatch Management.
 *
 * The operator queue on top of the BL-04 commodity-mismatch detection engine:
 * list + search/filters, a detail projection (source vs target, the concrete
 * difference, affected locations, timestamps), the
 * OPEN -> UNDER_REVIEW -> RESOLVED lifecycle with mandatory justification, and
 * the workflow/audit trail. BL-04's own page (/pemetaan-sku) is signed off and
 * is NOT modified by this module.
 */
import { useCallback, useEffect, useMemo, useState } from "react";
import { http, formatApiErrorDetail, downloadExport } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";
import { PageHeader } from "@/components/PageHeader";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import {
  Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter,
} from "@/components/ui/dialog";
import {
  AlertTriangle, ArrowRight, CheckCircle2, Clock, Eye, FileSpreadsheet, FileText,
  GitCompare, Info, Loader2, MapPin, RotateCcw, Search, ShieldCheck, Undo2,
} from "lucide-react";
import { toast } from "sonner";

const SEVERITIES = ["CRITICAL", "WARNING", "INFO"];
const SEV_CHIP = {
  CRITICAL: "bg-red-100 text-red-700 border-red-200",
  WARNING: "bg-amber-100 text-amber-700 border-amber-200",
  INFO: "bg-sky-100 text-sky-700 border-sky-200",
};
const STATUS_CHIP = {
  OPEN: "bg-slate-100 text-slate-700 border-slate-200",
  UNDER_REVIEW: "bg-indigo-100 text-indigo-700 border-indigo-200",
  RESOLVED: "bg-emerald-100 text-emerald-700 border-emerald-200",
};
const STATUS_LABEL = {
  OPEN: "Terbuka",
  UNDER_REVIEW: "Sedang Ditinjau",
  RESOLVED: "Selesai",
};
const TYPE_LABEL = {
  MISSING_MASTER: "SKU master tidak ada",
  CATEGORY_MISMATCH: "Kategori berbeda",
  UOM_MISMATCH: "Satuan berbeda",
  NAME_DIVERGENCE: "Nomenklatur berbeda",
};
const RESOLUTION_HINT = {
  REMAP: "Petakan ulang ke SKU master WARLOG yang sah.",
  UOM_CONVERSION: "Tetapkan faktor konversi satuan; hanya untuk ketidaksesuaian UOM.",
  ACCEPT: "Terima perbedaan dengan justifikasi; tidak berlaku untuk SKU master yang hilang.",
  IGNORE: "Tandai tidak relevan secara operasional, dengan justifikasi.",
};
const EMPTY = { q: "", severity: "", status: "", type: "", region: "" };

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
  const map = kind === "severity" ? SEV_CHIP : STATUS_CHIP;
  const label = kind === "severity" ? value : (STATUS_LABEL[value] || value);
  return (
    <span className={`inline-block px-2 py-0.5 rounded text-[10px] font-bold border whitespace-nowrap ${map[value] || "bg-slate-100 text-slate-600 border-slate-200"}`}
      data-testid={testid}>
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

export default function KetidaksesuaianPage() {
  const { user } = useAuth();
  const canManage = !!user?.permissions?.includes("sku.map.manage");

  const [filters, setFilters] = useState(EMPTY);
  const [applied, setApplied] = useState(EMPTY);
  const [exporting, setExporting] = useState("");
  const [data, setData] = useState(null);
  const [catalogSkus, setCatalogSkus] = useState([]);
  const [loading, setLoading] = useState(true);
  const [filterError, setFilterError] = useState("");
  const [busy, setBusy] = useState(false);

  // detail + action dialogs
  const [detail, setDetail] = useState(null);
  const [detailLoading, setDetailLoading] = useState(false);
  const [reviewDlg, setReviewDlg] = useState(null);      // {item, action}
  const [reviewNote, setReviewNote] = useState("");
  const [resolveDlg, setResolveDlg] = useState(null);    // item
  const [resolution, setResolution] = useState("REMAP");
  const [targetSku, setTargetSku] = useState("");
  const [uomFactor, setUomFactor] = useState("1");
  const [note, setNote] = useState("");
  const [actionError, setActionError] = useState("");

  const load = useCallback(async () => {
    setLoading(true);
    const params = {};
    Object.entries(applied).forEach(([k, v]) => { if (v !== "") params[k] = v; });
    try {
      const { data: d } = await http.get("/mismatches", { params });
      setData(d);
      setFilterError("");
    } catch (e) {
      const msg = formatApiErrorDetail(e.response?.data?.detail) || "Gagal memuat daftar ketidaksesuaian";
      setFilterError(msg);
      toast.error(msg);
    } finally {
      setLoading(false);
    }
  }, [applied]);

  useEffect(() => { load(); }, [load]);

  useEffect(() => {
    http.get("/sku/catalog")
      .then((r) => setCatalogSkus(r.data.items || []))
      .catch(() => setCatalogSkus([]));
  }, []);

  const apply = () => { setApplied(filters); };
  const reset = () => { setFilters(EMPTY); setApplied(EMPTY); setFilterError(""); };
  const setSeverity = (sev) => {
    const next = { ...filters, severity: filters.severity === sev ? "" : sev };
    setFilters(next);
    setApplied(next);
  };

  const summary = data?.summary || {};
  const byStatus = summary.by_status || {};
  const bySev = summary.by_severity || {};
  const regions = data?.catalogue?.regions || [];
  const types = data?.catalogue?.types || Object.keys(TYPE_LABEL);
  const activeFilterCount = useMemo(
    () => Object.values(applied).filter((v) => v !== "").length, [applied]);

  // ---------------------------------------------------------------- detail
  const openDetail = async (item) => {
    setDetail({ ...item, history: [], audit: [], audit_visible: false });
    setDetailLoading(true);
    try {
      const { data: d } = await http.get(`/mismatches/${item.key}`);
      setDetail(d);
    } catch (e) {
      toast.error(formatApiErrorDetail(e.response?.data?.detail) || "Gagal memuat detail");
      setDetail(null);
    } finally {
      setDetailLoading(false);
    }
  };

  // ---------------------------------------------------------- review action
  const openReview = (item, action) => {
    setReviewDlg({ item, action });
    setReviewNote("");
    setActionError("");
  };

  const submitReview = async () => {
    const { item, action } = reviewDlg;
    setBusy(true);
    setActionError("");
    try {
      const { data: d } = await http.post(`/mismatches/${item.key}/review`,
        { action, note: reviewNote.trim() || null });
      toast.success(action === "START"
        ? `${item.key} ditandai Sedang Ditinjau`
        : `${item.key} dilepas kembali ke antrean`);
      setReviewDlg(null);
      if (detail?.key === item.key) setDetail(d);
      await load();
    } catch (e) {
      setActionError(formatApiErrorDetail(e.response?.data?.detail) || "Aksi peninjauan gagal");
    } finally {
      setBusy(false);
    }
  };

  // --------------------------------------------------------- resolve action
  const openResolve = (item) => {
    setResolveDlg(item);
    setResolution(item.type === "MISSING_MASTER" ? "REMAP"
      : item.type === "UOM_MISMATCH" ? "UOM_CONVERSION" : "ACCEPT");
    setTargetSku("");
    setUomFactor("1");
    setNote("");
    setActionError("");
  };

  const resolutionOptions = useMemo(() => {
    if (!resolveDlg) return [];
    return ["REMAP", "UOM_CONVERSION", "ACCEPT", "IGNORE"].filter((o) => {
      if (o === "UOM_CONVERSION" && resolveDlg.type !== "UOM_MISMATCH") return false;
      if (o === "ACCEPT" && resolveDlg.type === "MISSING_MASTER") return false;
      return true;
    });
  }, [resolveDlg]);

  const submitResolve = async () => {
    if (!note.trim()) {
      setActionError("Justifikasi penyelesaian wajib diisi — keputusan ini tercatat di jejak audit.");
      return;
    }
    if (resolution === "REMAP" && !targetSku) {
      setActionError("Pilih SKU WARLOG tujuan untuk penyelesaian REMAP.");
      return;
    }
    if (resolution === "UOM_CONVERSION" && !(Number(uomFactor) > 0)) {
      setActionError("Faktor konversi harus berupa angka lebih besar dari 0.");
      return;
    }
    setBusy(true);
    setActionError("");
    try {
      const body = { resolution, note: note.trim() };
      if (resolution === "REMAP") body.warlog_sku = targetSku;
      if (resolution === "UOM_CONVERSION") body.uom_factor = Number(uomFactor);
      const { data: out } = await http.post(`/mismatches/${resolveDlg.key}/resolve`, body);
      toast.success(out.mismatch
        ? `${resolveDlg.key} selesai (${out.resolution.label})`
        : `${resolveDlg.key} selesai — ketidaksesuaian tidak terdeteksi lagi`);
      setResolveDlg(null);
      setDetail(out.mismatch || null);
      await load();
    } catch (e) {
      setActionError(formatApiErrorDetail(e.response?.data?.detail) || "Penyelesaian gagal");
    } finally {
      setBusy(false);
    }
  };

  const items = data?.items || [];

  const runExport = async (format) => {
    setExporting(format);
    try {
      const out = await downloadExport("/exports/mismatches",
        { ...applied, format }, `WARLOG-Ketidaksesuaian.${format}`);
      toast.success(`Laporan diunduh: ${out.filename}`);
    } catch (err) {
      toast.error(err.message || "Gagal mengunduh laporan.");
    } finally {
      setExporting("");
    }
  };

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-ketidaksesuaian">
      <PageHeader
        overline="Tata Kelola"
        title="Ketidaksesuaian Komoditas"
        subtitle="Antrean kerja ketidaksesuaian komoditas antara sumber InaLOGPAL dan master WARLOG. Cari, saring, tinjau, lalu selesaikan dengan justifikasi — setiap perpindahan status dicatat beserta pelaksana dan waktunya."
      />

      {/* refresh action — stacks below the header so it can never clip on mobile
          (PageHeader is shared by every page and must NOT be modified) */}
      <div className="-mt-2 mb-6 flex flex-col sm:flex-row sm:justify-end gap-2">
        <Button variant="outline" className="h-10 w-full sm:w-auto" onClick={load} data-testid="mm-refresh-btn">
          <RotateCcw size={14} className="mr-2" /> Muat ulang
        </Button>
        <Button variant="outline" className="h-10 w-full sm:w-auto" disabled={!!exporting}
          onClick={() => runExport("csv")} data-testid="mm-export-csv-btn">
          {exporting === "csv"
            ? <Loader2 size={14} className="mr-2 animate-spin" />
            : <FileSpreadsheet size={14} className="mr-2" />} Ekspor CSV
        </Button>
        <Button variant="outline" className="h-10 w-full sm:w-auto" disabled={!!exporting}
          onClick={() => runExport("pdf")} data-testid="mm-export-pdf-btn">
          {exporting === "pdf"
            ? <Loader2 size={14} className="mr-2 animate-spin" />
            : <FileText size={14} className="mr-2" />} Ekspor PDF
        </Button>
      </div>

      {/* summary */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div className="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#1E3E62] p-4" data-testid="mm-summary-total">
          <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Terdeteksi</div>
          <div className="mt-2 font-[Outfit] text-3xl font-bold text-slate-900">{summary.total ?? "—"}</div>
          <div className="text-[11px] text-slate-500 mt-1">
            {summary.outstanding ?? 0} perlu tindakan
          </div>
        </div>
        <div className="bg-white rounded-lg border border-slate-200 border-l-4 border-l-slate-400 p-4" data-testid="mm-summary-open">
          <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Terbuka</div>
          <div className="mt-2 font-[Outfit] text-3xl font-bold text-slate-900">{byStatus.OPEN ?? 0}</div>
          <div className="text-[11px] text-slate-500 mt-1">
            {summary.open_by_severity?.CRITICAL ?? 0} kritis belum selesai
          </div>
        </div>
        <div className="bg-white rounded-lg border border-slate-200 border-l-4 border-l-indigo-500 p-4" data-testid="mm-summary-review">
          <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sedang Ditinjau</div>
          <div className="mt-2 font-[Outfit] text-3xl font-bold text-indigo-700">{byStatus.UNDER_REVIEW ?? 0}</div>
          <div className="text-[11px] text-slate-500 mt-1">sudah diklaim peninjau</div>
        </div>
        <div className="bg-white rounded-lg border border-slate-200 border-l-4 border-l-emerald-500 p-4" data-testid="mm-summary-resolved">
          <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Selesai</div>
          <div className="mt-2 font-[Outfit] text-3xl font-bold text-emerald-700">{byStatus.RESOLVED ?? 0}</div>
          <div className="text-[11px] text-slate-500 mt-1">dengan justifikasi tercatat</div>
        </div>
      </div>

      {/* filters */}
      <div className="bg-white rounded-lg border border-slate-200 p-4 mb-6" data-testid="mm-filters">
        <div className="flex flex-wrap items-end gap-3">
          <div className="flex-1 min-w-[240px]">
            <label htmlFor="mm-q" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">
              Cari (SKU, komoditas, kategori, pesan, wilayah)
            </label>
            <div className="relative">
              <Search size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
              <Input id="mm-q" value={filters.q} className="pl-9"
                placeholder="mis. INA-HYG-KIT, selimut, UOM_MISMATCH"
                onChange={(e) => setFilters({ ...filters, q: e.target.value })}
                onKeyDown={(e) => { if (e.key === "Enter") apply(); }}
                data-testid="mm-search-input" />
            </div>
          </div>
          <div>
            <label htmlFor="mm-status" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Status</label>
            <select id="mm-status" value={filters.status}
              onChange={(e) => setFilters({ ...filters, status: e.target.value })}
              className="h-10 rounded-md border border-slate-200 bg-white px-3 text-sm w-[170px]"
              data-testid="mm-status-select">
              <option value="">Semua status</option>
              <option value="OPEN">Terbuka</option>
              <option value="UNDER_REVIEW">Sedang Ditinjau</option>
              <option value="RESOLVED">Selesai</option>
            </select>
          </div>
          <div>
            <label htmlFor="mm-type" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Jenis</label>
            <select id="mm-type" value={filters.type}
              onChange={(e) => setFilters({ ...filters, type: e.target.value })}
              className="h-10 rounded-md border border-slate-200 bg-white px-3 text-sm w-[190px]"
              data-testid="mm-type-select">
              <option value="">Semua jenis</option>
              {types.map((t) => <option key={t} value={t}>{TYPE_LABEL[t] || t}</option>)}
            </select>
          </div>
          <div>
            <label htmlFor="mm-region" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Wilayah terdampak</label>
            <select id="mm-region" value={filters.region}
              onChange={(e) => setFilters({ ...filters, region: e.target.value })}
              className="h-10 rounded-md border border-slate-200 bg-white px-3 text-sm w-[200px]"
              data-testid="mm-region-select">
              <option value="">Semua wilayah</option>
              {regions.map((r) => (
                <option key={r.code} value={r.code}>{r.name} ({r.count})</option>
              ))}
              <option value="NONE">Belum terhubung inventaris ({data?.catalogue?.unmapped_count ?? 0})</option>
            </select>
          </div>
          <Button onClick={apply} className="bg-[#1E3E62] hover:bg-[#0B192C] text-white h-10" data-testid="mm-apply-btn">
            Terapkan
          </Button>
          <Button variant="outline" onClick={reset} className="h-10" data-testid="mm-reset-btn">
            <RotateCcw size={14} className="mr-2" /> Reset
          </Button>
        </div>

        <div className="mt-4 flex flex-wrap items-center gap-2">
          <span className="text-[11px] font-semibold uppercase tracking-wide text-slate-500 mr-1">Tingkat:</span>
          <button onClick={() => setSeverity("")}
            className={`px-2.5 py-1 rounded-full text-[11px] font-semibold border ${filters.severity === "" ? "bg-[#1E3E62] text-white border-[#1E3E62]" : "bg-white text-slate-600 border-slate-200 hover:border-slate-300"}`}
            data-testid="mm-sev-chip-all">
            SEMUA {summary.total ?? 0}
          </button>
          {SEVERITIES.map((s) => (
            <button key={s} onClick={() => setSeverity(s)}
              className={`px-2.5 py-1 rounded-full text-[11px] font-semibold border ${filters.severity === s ? "ring-2 ring-offset-1 ring-[#D4AF37] " + SEV_CHIP[s] : SEV_CHIP[s] + " opacity-80 hover:opacity-100"}`}
              data-testid={`mm-sev-chip-${s.toLowerCase()}`}>
              {s} {bySev[s] ?? 0}
            </button>
          ))}
          <span className="ml-auto text-[11px] text-slate-500" data-testid="mm-result-label">
            Menampilkan {data?.count ?? 0} dari {data?.total ?? 0} ketidaksesuaian
            {activeFilterCount > 0 ? ` · ${activeFilterCount} filter aktif` : ""}
          </span>
        </div>

        {filterError && (
          <div className="mt-3 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700"
            role="alert" data-testid="mm-filter-error">
            {filterError}
          </div>
        )}
        {!canManage && (
          <div className="mt-3 rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800"
            data-testid="mm-readonly-note">
            <Info size={13} className="inline mr-1.5 -mt-0.5" />
            Anda memiliki akses baca saja. Peninjauan dan penyelesaian memerlukan izin <b>sku.map.manage</b>.
          </div>
        )}
      </div>

      {/* queue */}
      <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto" data-testid="mm-table">
        <table className="w-full text-sm min-w-[1040px] md:min-w-0">
          <thead>
            <tr className="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wide text-slate-500">
              <th className="px-4 py-3 text-left font-semibold">Tingkat</th>
              <th className="px-4 py-3 text-left font-semibold">Ketidaksesuaian</th>
              <th className="px-4 py-3 text-left font-semibold">Komoditas</th>
              <th className="px-4 py-3 text-left font-semibold">Perbedaan</th>
              <th className="px-4 py-3 text-left font-semibold">Wilayah</th>
              <th className="px-4 py-3 text-left font-semibold">Terdeteksi</th>
              <th className="px-4 py-3 text-left font-semibold">Status</th>
              <th className="px-4 py-3 text-right font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody>
            {loading && (
              <tr><td colSpan={8} className="px-4 py-10 text-center text-slate-400" data-testid="mm-loading">
                <Loader2 size={16} className="animate-spin inline mr-2" /> Memuat antrean ketidaksesuaian…
              </td></tr>
            )}
            {!loading && items.length === 0 && (
              <tr><td colSpan={8} className="px-4 py-12 text-center text-slate-400" data-testid="mm-empty">
                <GitCompare size={18} className="inline mr-2" />
                Tidak ada ketidaksesuaian yang cocok dengan filter Anda
              </td></tr>
            )}
            {!loading && items.map((m) => (
              <tr key={m.key}
                className={`border-b border-slate-100 last:border-0 ${m.status === "RESOLVED" ? "" : m.severity === "CRITICAL" ? "bg-red-50/40" : ""}`}
                data-testid={`mm-row-${m.key}`}>
                <td className="px-4 py-3"><Chip kind="severity" value={m.severity} testid={`mm-sev-${m.key}`} /></td>
                <td className="px-4 py-3">
                  <div className="font-semibold text-slate-800">{TYPE_LABEL[m.type] || m.type}</div>
                  <div className="text-xs text-slate-600 mt-0.5 max-w-[320px]">{m.message}</div>
                  <div className="text-[10px] font-mono text-slate-400 mt-0.5">{m.key}</div>
                </td>
                <td className="px-4 py-3 text-xs">
                  <div className="font-mono text-slate-700">{m.commodity?.ext_sku}</div>
                  <div className="text-slate-400 flex items-center gap-1">
                    <ArrowRight size={10} /> <span className="font-mono">{m.commodity?.warlog_sku || "—"}</span>
                  </div>
                  <div className="text-slate-500 mt-0.5">{m.commodity?.ext_name}</div>
                </td>
                <td className="px-4 py-3 text-xs">
                  <div className="font-semibold text-slate-600">{m.difference?.field}</div>
                  <div className="text-slate-700">
                    <span className="font-mono">{String(m.difference?.source_value ?? "—")}</span>
                    <span className="text-slate-400"> vs </span>
                    <span className="font-mono">{String(m.difference?.target_value ?? "—")}</span>
                  </div>
                </td>
                <td className="px-4 py-3 text-xs text-slate-600 max-w-[180px]">
                  <span className="inline-flex items-start gap-1">
                    <MapPin size={11} className="mt-0.5 shrink-0" /> {m.location?.scope_label}
                  </span>
                </td>
                <td className="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">
                  {fmt(m.detected_at)}
                  {m.reopened_count > 0 && (
                    <div className="text-[10px] text-amber-700">dibuka kembali {m.reopened_count}x</div>
                  )}
                </td>
                <td className="px-4 py-3">
                  <Chip kind="status" value={m.status} testid={`mm-status-${m.key}`} />
                  {m.status === "UNDER_REVIEW" && m.review && (
                    <div className="text-[10px] text-slate-500 mt-1" data-testid={`mm-reviewer-${m.key}`}>
                      {m.review.by}<br />{fmt(m.review.at)}
                    </div>
                  )}
                  {m.status === "RESOLVED" && m.resolution && (
                    <div className="text-[10px] text-slate-500 mt-1" data-testid={`mm-resolver-${m.key}`}>
                      {m.resolution.by}<br />{fmt(m.resolution.at)}
                    </div>
                  )}
                </td>
                <td className="px-4 py-3 text-right whitespace-nowrap">
                  <div className="inline-flex flex-wrap lg:flex-nowrap justify-end gap-1.5">
                    <Button size="sm" variant="outline" className="h-7"
                      onClick={() => openDetail(m)} data-testid={`mm-detail-btn-${m.key}`}>
                      <Eye size={12} className="mr-1" /> Detail
                    </Button>
                    {canManage && m.status === "OPEN" && (
                      <Button size="sm" variant="outline" className="h-7 border-indigo-200 text-indigo-700"
                        onClick={() => openReview(m, "START")} data-testid={`mm-review-btn-${m.key}`}>
                        Tinjau
                      </Button>
                    )}
                    {canManage && m.status === "UNDER_REVIEW" && (
                      <Button size="sm" variant="outline" className="h-7"
                        onClick={() => openReview(m, "RELEASE")} data-testid={`mm-release-btn-${m.key}`}>
                        <Undo2 size={12} className="mr-1" /> Lepas
                      </Button>
                    )}
                    {canManage && m.status !== "RESOLVED" && (
                      <Button size="sm" className="h-7 bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]"
                        onClick={() => openResolve(m)} data-testid={`mm-resolve-btn-${m.key}`}>
                        Selesaikan
                      </Button>
                    )}
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <div className="mt-3 text-[11px] text-slate-400">
        Deteksi dijalankan oleh mesin rekonsiliasi komoditas (BL-04) atas seluruh tautan efektif InaLOGPAL ↔ WARLOG.
        Sumber eksternal bersifat baca-saja; penyelesaian hanya mengubah pemetaan milik WARLOG dan selalu terekam di Audit Trail.
      </div>

      {/* ---------------------------------------------------------- detail */}
      <Dialog open={!!detail} onOpenChange={(v) => !v && setDetail(null)}>
        <DialogContent className="bg-white max-w-3xl max-h-[88vh] overflow-y-auto" data-testid="mm-detail-dialog">
          <DialogHeader>
            <DialogTitle className="flex flex-wrap items-center gap-2">
              <GitCompare size={18} />
              <span>Detail Ketidaksesuaian</span>
              {detail && <Chip kind="severity" value={detail.severity} testid="mm-detail-severity" />}
              {detail && <Chip kind="status" value={detail.status} testid="mm-detail-status" />}
            </DialogTitle>
          </DialogHeader>
          {detail && (
            <div className="space-y-4">
              <div className={`rounded-md border p-3 text-xs ${SEV_CHIP[detail.severity]}`}>
                <div className="font-bold">{TYPE_LABEL[detail.type] || detail.type}</div>
                <div className="mt-1" data-testid="mm-detail-message">{detail.message}</div>
                <div className="mt-1 font-mono text-[11px]" data-testid="mm-detail-key">{detail.key}</div>
              </div>

              {/* source vs target */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div className="rounded-md border border-slate-200 p-3 space-y-2" data-testid="mm-detail-source">
                  <div className="text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    Sumber · {detail.source?.system}
                  </div>
                  <Field label="SKU" mono>{detail.source?.sku}</Field>
                  <Field label="Nama">{detail.source?.name}</Field>
                  <Field label="Kategori">{detail.source?.category}</Field>
                  <Field label="Satuan">{detail.source?.uom}</Field>
                </div>
                <div className="rounded-md border border-slate-200 p-3 space-y-2" data-testid="mm-detail-target">
                  <div className="text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    Target · {detail.target?.system}
                  </div>
                  <Field label="SKU" mono>{detail.target?.sku}</Field>
                  <Field label="Nama">
                    {detail.target?.exists ? detail.target?.name
                      : <span className="text-red-600 font-semibold">tidak ada di master</span>}
                  </Field>
                  <Field label="Kategori">{detail.target?.category}</Field>
                  <Field label="Satuan">{detail.target?.uom}</Field>
                </div>
              </div>

              {/* difference */}
              <div className="rounded-md border border-slate-200 bg-slate-50 p-3" data-testid="mm-detail-difference">
                <div className="text-[11px] font-bold uppercase tracking-wide text-slate-500 mb-1.5">Perbedaan</div>
                <div className="text-xs text-slate-700">
                  <b>{detail.difference?.field}</b>:{" "}
                  <span className="font-mono">{String(detail.difference?.source_value ?? "—")}</span>
                  <span className="text-slate-400"> → </span>
                  <span className="font-mono">{String(detail.difference?.target_value ?? "—")}</span>
                  {detail.difference?.similarity != null && (
                    <span className="text-slate-500"> · kemiripan nama {Math.round(detail.difference.similarity * 100)}%</span>
                  )}
                </div>
                <div className="text-[11px] text-slate-500 mt-1">
                  Tautan: {detail.link_via || "—"}{detail.mapping_id ? ` · ${detail.mapping_id}` : ""}
                  {detail.uom_factor ? ` · faktor ${detail.uom_factor}` : ""}
                </div>
              </div>

              {/* location + timestamps */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div className="rounded-md border border-slate-200 p-3" data-testid="mm-detail-location">
                  <div className="text-[11px] font-bold uppercase tracking-wide text-slate-500 mb-1.5">Wilayah & Lokasi Terdampak</div>
                  <div className="text-xs text-slate-700">{detail.location?.scope_label}</div>
                  {(detail.location?.regions || []).length > 0 && (
                    <div className="mt-2 flex flex-wrap gap-1.5">
                      {detail.location.regions.map((r) => (
                        <span key={r.code} className="px-2 py-0.5 rounded-full border border-slate-200 bg-slate-50 text-[10px] text-slate-600">
                          {r.name} ({r.code}) · {r.qty_on_hand}
                        </span>
                      ))}
                    </div>
                  )}
                  <div className="text-[11px] text-slate-500 mt-2">
                    {detail.location?.warehouse_count ?? 0} gudang · total on-hand {detail.location?.total_on_hand ?? 0}
                  </div>
                </div>
                <div className="rounded-md border border-slate-200 p-3 space-y-2" data-testid="mm-detail-timestamps">
                  <div className="text-[11px] font-bold uppercase tracking-wide text-slate-500">Waktu</div>
                  <Field label="Terdeteksi pertama">{fmt(detail.detected_at)}</Field>
                  <Field label="Terakhir terpantau">{fmt(detail.last_seen_at)}</Field>
                  <Field label="Dibuka kembali">{detail.reopened_count ?? 0} kali</Field>
                </div>
              </div>

              {/* review / resolution */}
              {detail.review && (
                <div className="rounded-md border border-indigo-200 bg-indigo-50 p-3" data-testid="mm-detail-review">
                  <div className="text-[11px] font-bold uppercase tracking-wide text-indigo-700 mb-1">
                    <Clock size={12} className="inline mr-1 -mt-0.5" /> Sedang ditinjau
                  </div>
                  <div className="text-xs text-slate-700">
                    Peninjau <b>{detail.review.by}</b> · {fmt(detail.review.at)}
                  </div>
                  {detail.review.note && <div className="text-xs text-slate-600 mt-1 italic">“{detail.review.note}”</div>}
                </div>
              )}
              {detail.resolution && (
                <div className="rounded-md border border-emerald-200 bg-emerald-50 p-3" data-testid="mm-detail-resolution">
                  <div className="text-[11px] font-bold uppercase tracking-wide text-emerald-700 mb-1">
                    <CheckCircle2 size={12} className="inline mr-1 -mt-0.5" /> Penyelesaian · v{detail.resolution.version ?? 1}
                  </div>
                  <div className="text-xs text-slate-700">{detail.resolution.label || detail.resolution.type}</div>
                  <div className="text-xs text-slate-700 mt-1">
                    Penyelesai <b>{detail.resolution.by}</b> · {fmt(detail.resolution.at)}
                  </div>
                  {detail.resolution.note && (
                    <div className="text-xs text-slate-600 mt-1 italic" data-testid="mm-detail-justification">
                      “{detail.resolution.note}”
                    </div>
                  )}
                </div>
              )}

              {/* workflow history */}
              <div className="rounded-md border border-slate-200 p-3" data-testid="mm-detail-history">
                <div className="text-[11px] font-bold uppercase tracking-wide text-slate-500 mb-2">
                  Riwayat Alur Kerja ({detail.history_count ?? 0})
                </div>
                {detailLoading && (
                  <div className="text-xs text-slate-400"><Loader2 size={13} className="animate-spin inline mr-1.5" /> Memuat riwayat…</div>
                )}
                <ol className="space-y-2">
                  {(detail.history || []).map((h, i) => (
                    <li key={i} className="rounded-md border border-slate-100 bg-slate-50 p-2.5 text-xs"
                      data-testid={`mm-history-entry-${i}`}>
                      <div className="font-semibold text-slate-700">
                        {(h.from ? STATUS_LABEL[h.from] || h.from : "Baru")}
                        <span className="text-slate-400"> → </span>
                        {STATUS_LABEL[h.to] || h.to}
                        {h.reason && <span className="ml-2 font-mono text-[10px] text-slate-400">{h.reason}</span>}
                      </div>
                      <div className="text-slate-500 mt-0.5">{h.by} · {fmt(h.at)}</div>
                      {h.note && <div className="text-slate-600 mt-1 italic">“{h.note}”</div>}
                    </li>
                  ))}
                </ol>
              </div>

              {/* audit trail */}
              <div className="rounded-md border border-slate-200 p-3" data-testid="mm-detail-audit">
                <div className="text-[11px] font-bold uppercase tracking-wide text-slate-500 mb-2">
                  <ShieldCheck size={12} className="inline mr-1 -mt-0.5" /> Jejak Audit
                </div>
                {detail.audit_visible ? (
                  (detail.audit || []).length === 0
                    ? <div className="text-xs text-slate-400" data-testid="mm-audit-empty">Belum ada entri audit untuk ketidaksesuaian ini.</div>
                    : <ol className="space-y-1.5">
                      {detail.audit.map((a, i) => (
                        <li key={a.seq ?? i} className="text-xs text-slate-600 flex flex-wrap gap-x-2"
                          data-testid={`mm-audit-row-${i}`}>
                          <span className="font-mono text-slate-700">#{a.seq}</span>
                          <span className="font-semibold">{a.action}</span>
                          <span>{a.actor_email}</span>
                          <span className="text-slate-400">{fmt(a.at)}</span>
                        </li>
                      ))}
                    </ol>
                ) : (
                  <div className="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded px-2.5 py-2"
                    data-testid="mm-audit-locked">
                    Jejak audit terkunci — memerlukan izin <b>audit.view</b>. Perpindahan status tetap tercatat di server.
                  </div>
                )}
              </div>
            </div>
          )}
          <DialogFooter className="flex-wrap gap-2">
            {canManage && detail?.status === "OPEN" && (
              <Button variant="outline" className="border-indigo-200 text-indigo-700"
                onClick={() => openReview(detail, "START")} data-testid="mm-detail-review-btn">
                Mulai Tinjau
              </Button>
            )}
            {canManage && detail?.status === "UNDER_REVIEW" && (
              <Button variant="outline" onClick={() => openReview(detail, "RELEASE")}
                data-testid="mm-detail-release-btn">
                <Undo2 size={13} className="mr-1.5" /> Lepas Peninjauan
              </Button>
            )}
            {canManage && detail && detail.status !== "RESOLVED" && (
              <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]"
                onClick={() => openResolve(detail)} data-testid="mm-detail-resolve-btn">
                Selesaikan
              </Button>
            )}
            <Button variant="outline" onClick={() => setDetail(null)} data-testid="mm-detail-close">Tutup</Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>

      {/* ---------------------------------------------------------- review */}
      <Dialog open={!!reviewDlg} onOpenChange={(v) => !v && setReviewDlg(null)}>
        <DialogContent className="bg-white max-w-md" data-testid="mm-review-dialog">
          <DialogHeader>
            <DialogTitle className="flex items-center gap-2">
              <Clock size={18} />
              {reviewDlg?.action === "RELEASE" ? "Lepas Peninjauan" : "Mulai Peninjauan"}
            </DialogTitle>
          </DialogHeader>
          {reviewDlg && (
            <div className="space-y-3">
              <div className="rounded-md border border-slate-200 bg-slate-50 p-3 text-xs">
                <div className="font-mono font-semibold text-slate-700">{reviewDlg.item.key}</div>
                <div className="mt-1 text-slate-600">{reviewDlg.item.message}</div>
              </div>
              <div className="text-xs text-slate-600">
                {reviewDlg.action === "RELEASE"
                  ? "Status kembali menjadi Terbuka agar petugas lain dapat menanganinya."
                  : "Status menjadi Sedang Ditinjau dan tercatat atas nama Anda beserta waktunya."}
              </div>
              <div>
                <label htmlFor="mm-review-note" className="text-xs font-semibold text-slate-500">
                  Catatan peninjauan (opsional, tercatat di audit)
                </label>
                <textarea id="mm-review-note" value={reviewNote}
                  onChange={(e) => setReviewNote(e.target.value)}
                  placeholder="mis. koordinasi dengan operator gudang"
                  className="mt-1 w-full rounded-md border border-slate-200 px-3 py-2 text-sm min-h-[60px] bg-white text-slate-800"
                  data-testid="mm-review-note" />
              </div>
              {actionError && (
                <div className="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700"
                  role="alert" data-testid="mm-review-error">{actionError}</div>
              )}
            </div>
          )}
          <DialogFooter>
            <Button variant="outline" onClick={() => setReviewDlg(null)}>Batal</Button>
            <Button className="bg-[#1E3E62] hover:bg-[#0B192C] text-white" disabled={busy}
              onClick={submitReview} data-testid="mm-review-submit">
              {busy && <Loader2 size={14} className="animate-spin mr-2" />}
              {reviewDlg?.action === "RELEASE" ? "Lepas" : "Mulai Tinjau"}
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>

      {/* --------------------------------------------------------- resolve */}
      <Dialog open={!!resolveDlg} onOpenChange={(v) => !v && setResolveDlg(null)}>
        <DialogContent className="bg-white max-w-lg max-h-[88vh] overflow-y-auto" data-testid="mm-resolve-dialog">
          <DialogHeader>
            <DialogTitle className="flex items-center gap-2">
              <AlertTriangle size={18} className="text-[#A6821A]" /> Selesaikan Ketidaksesuaian
            </DialogTitle>
          </DialogHeader>
          {resolveDlg && (
            <div className="space-y-3">
              <div className={`rounded-md border p-3 text-xs ${SEV_CHIP[resolveDlg.severity]}`}>
                <div className="font-bold">{resolveDlg.severity} · {TYPE_LABEL[resolveDlg.type] || resolveDlg.type}</div>
                <div className="mt-1">{resolveDlg.message}</div>
                <div className="mt-1 font-mono text-[11px]">
                  {resolveDlg.commodity?.ext_sku} → {resolveDlg.commodity?.warlog_sku || "—"}
                </div>
              </div>
              <div>
                <label htmlFor="mm-resolve-type" className="text-xs font-semibold text-slate-500">Jenis penyelesaian</label>
                <select id="mm-resolve-type" value={resolution}
                  onChange={(e) => { setResolution(e.target.value); setActionError(""); }}
                  className="mt-1 w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white text-slate-800"
                  data-testid="mm-resolve-type">
                  {resolutionOptions.map((o) => (
                    <option key={o} value={o}>{data?.catalogue?.resolution_labels?.[o] || o}</option>
                  ))}
                </select>
                <div className="text-[11px] text-slate-500 mt-1">{RESOLUTION_HINT[resolution]}</div>
              </div>
              {resolution === "REMAP" && (
                <div>
                  <label htmlFor="mm-resolve-target" className="text-xs font-semibold text-slate-500">SKU WARLOG tujuan</label>
                  <select id="mm-resolve-target" value={targetSku}
                    onChange={(e) => { setTargetSku(e.target.value); setActionError(""); }}
                    className="mt-1 w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white text-slate-800"
                    data-testid="mm-resolve-target">
                    <option value="">— pilih SKU master —</option>
                    {catalogSkus.map((i) => (
                      <option key={i.sku} value={i.sku}>{i.sku} · {i.name} ({i.uom})</option>
                    ))}
                  </select>
                </div>
              )}
              {resolution === "UOM_CONVERSION" && (
                <div>
                  <label htmlFor="mm-resolve-factor" className="text-xs font-semibold text-slate-500">
                    Faktor konversi ({resolveDlg.source?.uom} → {resolveDlg.target?.uom})
                  </label>
                  <input id="mm-resolve-factor" type="number" step="0.01" min="0.01" value={uomFactor}
                    onChange={(e) => { setUomFactor(e.target.value); setActionError(""); }}
                    className="mt-1 w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white text-slate-800"
                    data-testid="mm-resolve-factor" />
                </div>
              )}
              <div>
                <label htmlFor="mm-resolve-note" className="text-xs font-semibold text-slate-500">
                  Justifikasi (wajib, tercatat di audit)
                </label>
                <textarea id="mm-resolve-note" value={note}
                  onChange={(e) => { setNote(e.target.value); setActionError(""); }}
                  placeholder="Dasar keputusan penyelesaian…"
                  className="mt-1 w-full rounded-md border border-slate-200 px-3 py-2 text-sm min-h-[70px] bg-white text-slate-800"
                  data-testid="mm-resolve-note" />
              </div>
              {actionError && (
                <div className="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700"
                  role="alert" data-testid="mm-resolve-error">{actionError}</div>
              )}
            </div>
          )}
          <DialogFooter>
            <Button variant="outline" onClick={() => setResolveDlg(null)}>Batal</Button>
            <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" disabled={busy}
              onClick={submitResolve} data-testid="mm-resolve-submit">
              {busy && <Loader2 size={14} className="animate-spin mr-2" />} Selesaikan
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}
