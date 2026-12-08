import { useCallback, useEffect, useMemo, useState } from "react";
import { http, formatApiErrorDetail } from "@/lib/api";
import { PageHeader } from "@/components/PageHeader";
import { useRegions } from "@/context/RegionContext";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import {
  BellRing, CheckCheck, ChevronLeft, ChevronRight, Loader2, MapPin,
  RotateCcw, Search,
} from "lucide-react";
import { toast } from "sonner";

const SEV_CHIP = {
  CRITICAL: "bg-red-100 text-red-700 border-red-200",
  WARNING: "bg-amber-100 text-amber-700 border-amber-200",
  INFO: "bg-sky-100 text-sky-700 border-sky-200",
};
const SEVERITIES = ["CRITICAL", "WARNING", "INFO"];
const PAGE_SIZES = [10, 20, 50];

const EMPTY = {
  q: "", severity: "", status: "", read: "", date_from: "", date_to: "",
};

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

export default function NotifikasiPage() {
  const { regionName } = useRegions();
  const [filters, setFilters] = useState(EMPTY);
  const [applied, setApplied] = useState(EMPTY);
  const [page, setPage] = useState(1);
  const [pageSize, setPageSize] = useState(20);
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [busy, setBusy] = useState(false);

  const load = useCallback(async () => {
    setLoading(true);
    const params = { page, page_size: pageSize };
    Object.entries(applied).forEach(([k, v]) => {
      if (v !== "" && v !== null && v !== undefined) params[k] = v;
    });
    try {
      const { data: d } = await http.get("/notifications/history", { params });
      setData(d);
    } catch (e) {
      toast.error(formatApiErrorDetail(e.response?.data?.detail) || "Gagal memuat riwayat notifikasi");
      setData((prev) => prev || { items: [], total: 0, total_pages: 1, page: 1, severity_counts: {} });
    } finally {
      setLoading(false);
    }
  }, [applied, page, pageSize]);

  useEffect(() => { load(); }, [load]);

  const apply = () => { setPage(1); setApplied(filters); };
  const reset = () => { setFilters(EMPTY); setApplied(EMPTY); setPage(1); };

  const setSeverity = (sev) => {
    const next = { ...filters, severity: filters.severity === sev ? "" : sev };
    setFilters(next);
    setApplied(next);
    setPage(1);
  };

  const markRead = async (n) => {
    if (n.is_read) return;
    try {
      await http.post(`/notifications/${n.public_id}/read`);
      setData((prev) => prev && {
        ...prev,
        items: prev.items.map((i) => (i.public_id === n.public_id ? { ...i, is_read: true } : i)),
        unread_count: Math.max(0, (prev.unread_count || 0) - 1),
      });
      toast.success(`${n.public_id} ditandai terbaca`);
    } catch (e) {
      toast.error(formatApiErrorDetail(e.response?.data?.detail) || "Gagal menandai terbaca");
    }
  };

  const markAll = async () => {
    setBusy(true);
    try {
      const { data: res } = await http.post("/notifications/read-all",
        applied.severity ? { severity: applied.severity } : {});
      toast.success(res.marked > 0
        ? `${res.marked} notifikasi ditandai terbaca${applied.severity ? ` (${applied.severity})` : ""}`
        : "Tidak ada notifikasi belum terbaca");
      await load();
    } catch (e) {
      toast.error(formatApiErrorDetail(e.response?.data?.detail) || "Gagal menandai semua terbaca");
    } finally {
      setBusy(false);
    }
  };

  const counts = data?.severity_counts || {};
  const activeFilterCount = useMemo(
    () => Object.values(applied).filter((v) => v !== "").length, [applied]);

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-notifikasi">
      <PageHeader
        overline="Intelijen & Resiliensi"
        title="Riwayat Notifikasi"
        subtitle="Seluruh notifikasi peringatan pada cakupan wilayah & kluster Anda. Cari berdasarkan kata kunci, saring menurut tingkat, status, rentang tanggal, lalu tandai terbaca. Cakupan ditegakkan di server."
      />

      {/* mark-all action — stacks below the header on mobile so it can never clip */}
      <div className="-mt-2 mb-6 flex sm:justify-end">
        <Button onClick={markAll} disabled={busy || (data?.unread_count || 0) === 0}
          className="w-full sm:w-auto bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" data-testid="mark-all-read-btn">
          {busy ? <Loader2 size={15} className="animate-spin mr-2" /> : <CheckCheck size={15} className="mr-2" />}
          Tandai semua terbaca
        </Button>
      </div>

      {/* summary */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div className="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#1E3E62] p-4" data-testid="summary-total">
          <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Riwayat</div>
          <div className="mt-2 font-[Outfit] text-3xl font-bold text-slate-900">{data?.total ?? "—"}</div>
        </div>
        <div className="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#A6821A] p-4" data-testid="summary-unread">
          <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Belum Terbaca</div>
          <div className="mt-2 font-[Outfit] text-3xl font-bold text-[#A6821A]">{data?.unread_count ?? "—"}</div>
        </div>
        <div className="bg-white rounded-lg border border-slate-200 border-l-4 border-l-red-500 p-4" data-testid="summary-critical">
          <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Critical (Belum Terbaca)</div>
          <div className="mt-2 font-[Outfit] text-3xl font-bold text-slate-900">
            {counts.CRITICAL?.unread ?? 0}<span className="text-base text-slate-400 font-semibold"> / {counts.CRITICAL?.total ?? 0}</span>
          </div>
        </div>
        <div className="bg-white rounded-lg border border-slate-200 border-l-4 border-l-amber-500 p-4" data-testid="summary-warning">
          <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Warning / Info</div>
          <div className="mt-2 font-[Outfit] text-3xl font-bold text-slate-900">
            {(counts.WARNING?.total ?? 0) + (counts.INFO?.total ?? 0)}
          </div>
        </div>
      </div>

      {/* filters */}
      <div className="bg-white rounded-lg border border-slate-200 p-4 mb-6" data-testid="history-filters">
        <div className="flex flex-wrap items-end gap-3">
          <div className="flex-1 min-w-[240px]">
            <label htmlFor="q" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">
              Cari (judul, pesan, kode aturan, ID, wilayah)
            </label>
            <div className="relative">
              <Search size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
              <Input id="q" value={filters.q} className="pl-9"
                placeholder="mis. stok, STOCK_SHORTAGE, NOTIF-2026-001"
                onChange={(e) => setFilters({ ...filters, q: e.target.value })}
                onKeyDown={(e) => { if (e.key === "Enter") apply(); }}
                data-testid="history-search-input" />
            </div>
          </div>
          <div>
            <label htmlFor="date_from" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Dari tanggal</label>
            <Input id="date_from" type="date" value={filters.date_from} className="w-[160px]"
              onChange={(e) => setFilters({ ...filters, date_from: e.target.value })}
              data-testid="history-date-from" />
          </div>
          <div>
            <label htmlFor="date_to" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Sampai tanggal</label>
            <Input id="date_to" type="date" value={filters.date_to} className="w-[160px]"
              onChange={(e) => setFilters({ ...filters, date_to: e.target.value })}
              data-testid="history-date-to" />
          </div>
          <div>
            <label htmlFor="read" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Status baca</label>
            <select id="read" value={filters.read}
              onChange={(e) => setFilters({ ...filters, read: e.target.value })}
              className="h-10 rounded-md border border-slate-200 bg-white px-3 text-sm w-[150px]"
              data-testid="history-read-select">
              <option value="">Semua</option>
              <option value="unread">Belum terbaca</option>
              <option value="read">Sudah terbaca</option>
            </select>
          </div>
          <div>
            <label htmlFor="status" className="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Kondisi</label>
            <select id="status" value={filters.status}
              onChange={(e) => setFilters({ ...filters, status: e.target.value })}
              className="h-10 rounded-md border border-slate-200 bg-white px-3 text-sm w-[150px]"
              data-testid="history-status-select">
              <option value="">Semua</option>
              <option value="OPEN">Masih berlaku</option>
              <option value="RESOLVED">Selesai</option>
            </select>
          </div>
          <Button onClick={apply} className="bg-[#1E3E62] hover:bg-[#0B192C] text-white h-10" data-testid="history-apply-btn">
            Terapkan
          </Button>
          <Button variant="outline" onClick={reset} className="h-10" data-testid="history-reset-btn">
            <RotateCcw size={14} className="mr-2" /> Reset
          </Button>
        </div>

        {/* severity chips */}
        <div className="mt-4 flex flex-wrap items-center gap-2">
          <span className="text-[11px] font-semibold uppercase tracking-wide text-slate-500 mr-1">Tingkat:</span>
          <button onClick={() => setSeverity("")}
            className={`px-2.5 py-1 rounded-full text-[11px] font-semibold border ${filters.severity === "" ? "bg-[#1E3E62] text-white border-[#1E3E62]" : "bg-white text-slate-600 border-slate-200 hover:border-slate-300"}`}
            data-testid="severity-chip-all">
            SEMUA
          </button>
          {SEVERITIES.map((s) => (
            <button key={s} onClick={() => setSeverity(s)}
              className={`px-2.5 py-1 rounded-full text-[11px] font-semibold border ${filters.severity === s ? "ring-2 ring-offset-1 ring-[#D4AF37] " + SEV_CHIP[s] : SEV_CHIP[s] + " opacity-80 hover:opacity-100"}`}
              data-testid={`severity-chip-${s.toLowerCase()}`}>
              {s} {counts[s]?.total ?? 0}
            </button>
          ))}
          {activeFilterCount > 0 && (
            <span className="ml-auto text-[11px] text-slate-500" data-testid="active-filter-count">
              {activeFilterCount} filter aktif
            </span>
          )}
        </div>
      </div>

      {/* table */}
      <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto" data-testid="history-table">
        <table className="w-full text-sm min-w-[860px] md:min-w-0">
          <thead>
            <tr className="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wide text-slate-500">
              <th className="px-4 py-3 text-left font-semibold">Tingkat</th>
              <th className="px-4 py-3 text-left font-semibold">Notifikasi</th>
              <th className="px-4 py-3 text-left font-semibold">Wilayah</th>
              <th className="px-4 py-3 text-left font-semibold">Waktu</th>
              <th className="px-4 py-3 text-left font-semibold">Kondisi</th>
              <th className="px-4 py-3 text-left font-semibold">Baca</th>
              <th className="px-4 py-3 text-right font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody>
            {loading && (
              <tr><td colSpan={7} className="px-4 py-10 text-center text-slate-400">
                <Loader2 size={16} className="animate-spin inline mr-2" /> Memuat riwayat…
              </td></tr>
            )}
            {!loading && (data?.items || []).length === 0 && (
              <tr><td colSpan={7} className="px-4 py-12 text-center text-slate-400" data-testid="history-empty">
                <BellRing size={18} className="inline mr-2" />
                Tidak ada notifikasi yang cocok dengan filter Anda
              </td></tr>
            )}
            {!loading && (data?.items || []).map((n) => (
              <tr key={n.public_id}
                className={`border-b border-slate-100 last:border-0 ${n.is_read ? "" : "bg-amber-50/40"}`}
                data-testid={`history-row-${n.public_id}`}>
                <td className="px-4 py-3">
                  <span className={`px-2 py-0.5 rounded text-[10px] font-bold border ${SEV_CHIP[n.severity] || "bg-slate-100 text-slate-600 border-slate-200"}`}>
                    {n.severity}
                  </span>
                </td>
                <td className="px-4 py-3">
                  <div className="font-semibold text-slate-800 flex items-center gap-2">
                    {!n.is_read && <span className="w-1.5 h-1.5 rounded-full bg-[#A6821A]" title="Belum terbaca" />}
                    {n.title}
                  </div>
                  <div className="text-xs text-slate-600 mt-0.5">{n.message}</div>
                  <div className="text-[10px] font-mono text-slate-400 mt-0.5">
                    {n.rule_code || "—"} · {n.public_id}
                  </div>
                </td>
                <td className="px-4 py-3 text-xs text-slate-600">
                  <span className="inline-flex items-center gap-1"><MapPin size={11} /> {n.region_name || regionName(n.region_code)}</span>
                </td>
                <td className="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">{fmt(n.created_at)}</td>
                <td className="px-4 py-3">
                  <span className={`px-2 py-0.5 rounded text-[10px] font-semibold ${n.status === "OPEN" ? "bg-slate-100 text-slate-700" : "bg-emerald-100 text-emerald-700"}`}>
                    {n.status === "OPEN" ? "BERLAKU" : "SELESAI"}
                  </span>
                </td>
                <td className="px-4 py-3">
                  {n.is_read
                    ? <span className="text-[11px] text-emerald-600 font-semibold" data-testid={`read-flag-${n.public_id}`}>TERBACA</span>
                    : <span className="text-[11px] text-[#A6821A] font-semibold" data-testid={`unread-flag-${n.public_id}`}>BARU</span>}
                </td>
                <td className="px-4 py-3 text-right">
                  {!n.is_read && (
                    <Button size="sm" variant="outline" className="h-7"
                      onClick={() => markRead(n)} data-testid={`mark-read-btn-${n.public_id}`}>
                      Tandai terbaca
                    </Button>
                  )}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {/* pagination */}
      <div className="mt-4 flex flex-wrap items-center justify-between gap-3" data-testid="history-pagination">
        <div className="text-xs text-slate-500" data-testid="pagination-info">
          Halaman {data?.page ?? 1} dari {data?.total_pages ?? 1} · {data?.total ?? 0} notifikasi
        </div>
        <div className="flex flex-wrap items-center gap-2">
          <select value={pageSize} aria-label="Jumlah baris per halaman"
            onChange={(e) => { setPageSize(Number(e.target.value)); setPage(1); }}
            className="h-9 rounded-md border border-slate-200 bg-white px-2 text-xs"
            data-testid="page-size-select">
            {PAGE_SIZES.map((s) => <option key={s} value={s}>{s} / halaman</option>)}
          </select>
          <Button variant="outline" size="sm" disabled={!data?.has_prev}
            onClick={() => setPage((p) => Math.max(1, p - 1))} data-testid="page-prev-btn">
            <ChevronLeft size={14} className="mr-1" /> Sebelumnya
          </Button>
          <Button variant="outline" size="sm" disabled={!data?.has_next}
            onClick={() => setPage((p) => p + 1)} data-testid="page-next-btn">
            Berikutnya <ChevronRight size={14} className="ml-1" />
          </Button>
        </div>
      </div>
    </div>
  );
}
