import { useCallback, useEffect, useState } from "react";
import { http } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";
import { PageHeader } from "@/components/PageHeader";
import { Button } from "@/components/ui/button";
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from "@/components/ui/dialog";
import { toast } from "sonner";
import {
  Loader2, Link2, CheckCircle2, XCircle, Boxes, Warehouse, AlertCircle,
  AlertTriangle, Pencil, History, ShieldCheck, Info, Scale, Ban,
} from "lucide-react";

const STATUS_STYLE = {
  SUGGESTED: "bg-amber-100 text-amber-700",
  CONFIRMED: "bg-emerald-100 text-emerald-700",
  REJECTED: "bg-slate-200 text-slate-500",
};

const SEV_STYLE = {
  CRITICAL: "bg-red-100 text-red-700 border-red-200",
  WARNING: "bg-amber-100 text-amber-700 border-amber-200",
  INFO: "bg-sky-100 text-sky-700 border-sky-200",
};

const TYPE_LABEL = {
  MISSING_MASTER: "SKU master tidak ada",
  CATEGORY_MISMATCH: "Kategori tidak sesuai",
  UOM_MISMATCH: "Satuan (UOM) tidak sesuai",
  NAME_DIVERGENCE: "Nomenklatur berbeda",
};

const RESOLUTION_OPTIONS = [
  { value: "REMAP", label: "Petakan ulang ke SKU lain", icon: Link2, hint: "Ganti SKU WARLOG tujuan — pemetaan diperbarui & tercatat versi baru." },
  { value: "UOM_CONVERSION", label: "Tetapkan faktor konversi UOM", icon: Scale, hint: "Hanya untuk UOM_MISMATCH. Simpan faktor konversi satuan eksternal → WARLOG." },
  { value: "ACCEPT", label: "Terima perbedaan (justifikasi)", icon: ShieldCheck, hint: "Perbedaan dibenarkan secara operasional dan didokumentasikan." },
  { value: "IGNORE", label: "Abaikan (tidak relevan)", icon: Ban, hint: "Item eksternal tidak relevan bagi WARLOG." },
];

function SummaryCard({ label, value, tone, testid, icon: Icon }) {
  return (
    <div className={`rounded-lg border bg-white px-4 py-3 border-l-4 ${tone}`} data-testid={testid}>
      <div className="flex items-center justify-between">
        <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">{label}</div>
        {Icon && <Icon size={15} className="text-slate-400" />}
      </div>
      <div className="text-2xl font-bold text-[#0B192C] mt-1">{value}</div>
    </div>
  );
}

function WarningList({ warnings, testid }) {
  if (!warnings?.length) {
    return (
      <div className="flex items-center gap-2 rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-emerald-700" data-testid={`${testid}-ok`}>
        <CheckCircle2 size={14} /> Validasi lolos — kategori & satuan selaras.
      </div>
    );
  }
  return (
    <div className="space-y-1.5" data-testid={testid}>
      {warnings.map((w) => (
        <div key={w.code} className={`flex items-start gap-2 rounded-md border px-3 py-2 text-xs ${SEV_STYLE[w.severity]}`} data-testid={`${testid}-${w.code}`}>
          {w.severity === "INFO" ? <Info size={14} className="mt-0.5 shrink-0" /> : <AlertTriangle size={14} className="mt-0.5 shrink-0" />}
          <span><b>{TYPE_LABEL[w.code] || w.code}</b> — {w.message}</span>
        </div>
      ))}
    </div>
  );
}

export default function PemetaanSkuPage() {
  const { user } = useAuth();
  const canManage = user?.permissions?.includes("sku.map.manage");
  const [catalog, setCatalog] = useState([]);
  const [unmatched, setUnmatched] = useState([]);
  const [mappings, setMappings] = useState([]);
  const [counts, setCounts] = useState({});
  const [mismatches, setMismatches] = useState([]);
  const [mmSev, setMmSev] = useState({});
  const [showResolved, setShowResolved] = useState(false);
  const [loading, setLoading] = useState(true);
  const [busy, setBusy] = useState(false);

  // dialogs
  const [dlg, setDlg] = useState(null);          // map new external item
  const [editDlg, setEditDlg] = useState(null);  // edit existing mapping
  const [histDlg, setHistDlg] = useState(null);  // mapping history
  const [resDlg, setResDlg] = useState(null);    // resolve mismatch
  const [warlogSku, setWarlogSku] = useState("");
  const [note, setNote] = useState("");
  const [warnings, setWarnings] = useState(null);
  const [resolution, setResolution] = useState("REMAP");
  const [uomFactor, setUomFactor] = useState("1");

  const load = useCallback(async (resolved = showResolved) => {
    const [cat, un, mp, mm] = await Promise.all([
      http.get("/sku/catalog").then((r) => r.data.items).catch(() => []),
      http.get("/sku/unmatched").then((r) => r.data.items).catch(() => []),
      http.get("/sku/mappings").then((r) => r.data).catch(() => ({ items: [], by_status: {} })),
      http.get("/sku/mismatches", { params: { include_resolved: resolved } })
        .then((r) => r.data).catch(() => ({ items: [], by_severity: {} })),
    ]);
    setCatalog(cat); setUnmatched(un);
    setMappings(mp.items || []); setCounts(mp.by_status || {});
    setMismatches(mm.items || []); setMmSev(mm.by_severity || {});
    setLoading(false);
  }, [showResolved]);
  useEffect(() => { load(); }, [load]);

  // live pre-flight validation
  const runValidate = async (extSku, sku) => {
    setWarnings(null);
    if (!extSku || !sku) return;
    try {
      const r = await http.post("/sku/validate", { ext_sku: extSku, warlog_sku: sku });
      setWarnings(r.data.warnings || []);
    } catch { setWarnings(null); }
  };

  const openMap = (ext) => { setDlg(ext); setWarlogSku(""); setNote(""); setWarnings(null); };
  const openEdit = (m) => { setEditDlg(m); setWarlogSku(""); setNote(""); setWarnings(null); };
  const openResolve = (mm) => {
    setResDlg(mm);
    setResolution(mm.type === "UOM_MISMATCH" ? "UOM_CONVERSION" : mm.type === "MISSING_MASTER" ? "REMAP" : "ACCEPT");
    setWarlogSku(""); setNote(""); setUomFactor("1");
  };

  const submitMap = async (confirm) => {
    if (!warlogSku) { toast.error("Pilih SKU WARLOG tujuan"); return; }
    setBusy(true);
    try {
      await http.post("/sku/mappings", { ext_sku: dlg.ext_sku, warlog_sku: warlogSku, note: note || null, confirm });
      toast.success(confirm ? `Pemetaan ${dlg.ext_sku} → ${warlogSku} dikonfirmasi` : `Usulan pemetaan ${dlg.ext_sku} → ${warlogSku} disimpan`);
      setDlg(null); await load();
    } catch (e) { toast.error(e.response?.data?.detail || "Gagal menyimpan pemetaan"); }
    finally { setBusy(false); }
  };

  const submitEdit = async () => {
    if (!warlogSku) { toast.error("Pilih SKU WARLOG tujuan yang baru"); return; }
    setBusy(true);
    try {
      const r = await http.put(`/sku/mappings/${editDlg.public_id}`, { warlog_sku: warlogSku, note: note || null });
      toast.success(`Pemetaan diubah: ${r.data.previous_warlog_sku} → ${r.data.warlog_sku} (versi ${r.data.version})`);
      setEditDlg(null); await load();
    } catch (e) { toast.error(e.response?.data?.detail || "Gagal mengubah pemetaan"); }
    finally { setBusy(false); }
  };

  const submitResolve = async () => {
    if (!note.trim()) { toast.error("Catatan justifikasi wajib diisi"); return; }
    if (resolution === "REMAP" && !warlogSku) { toast.error("Pilih SKU WARLOG tujuan untuk pemetaan ulang"); return; }
    setBusy(true);
    try {
      const body = { resolution, note };
      if (resolution === "REMAP") body.warlog_sku = warlogSku;
      if (resolution === "UOM_CONVERSION") body.uom_factor = Number(uomFactor);
      const r = await http.post(`/sku/mismatches/${encodeURIComponent(resDlg.key)}/resolve`, body);
      toast.success(`Ketidaksesuaian diselesaikan — ${r.data.resolution.label}. Sisa terbuka: ${r.data.open_count}`);
      setResDlg(null); await load();
    } catch (e) { toast.error(e.response?.data?.detail || "Gagal menyelesaikan ketidaksesuaian"); }
    finally { setBusy(false); }
  };

  const act = async (id, action) => {
    setBusy(true);
    try {
      await http.post(`/sku/mappings/${id}/${action}`, { note: null });
      toast.success(`Pemetaan ${action === "confirm" ? "dikonfirmasi" : "ditolak"}`);
      await load();
    } catch (e) { toast.error(e.response?.data?.detail || "Aksi gagal"); }
    finally { setBusy(false); }
  };

  const openMismatches = mismatches.filter((m) => !m.resolved);
  const skuSelect = (value, onPick, testid) => (
    <select className="mt-1 w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white text-slate-800"
      value={value} onChange={(e) => onPick(e.target.value)} data-testid={testid}>
      <option value="">— Pilih SKU —</option>
      {catalog.map((c) => <option key={c.sku} value={c.sku}>{`${c.sku} — ${c.name} (${c.category} · ${c.uom})`}</option>)}
    </select>
  );

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-pemetaan-sku">
      <PageHeader overline="Tata Kelola" title="Pemetaan SKU & Rekonsiliasi Komoditas"
        subtitle="Selaraskan katalog referensi eksternal (InaLOGPAL, read-only) dengan SKU master WARLOG: pemetaan dapat diubah, ketidaksesuaian komoditas terdeteksi otomatis dan wajib diselesaikan dengan justifikasi. Data sumber tidak pernah ditimpa; setiap perubahan tercatat di Audit Trail." />

      {loading ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat…</div> : (
        <div className="space-y-8">
          {/* summary */}
          <div className="grid grid-cols-2 lg:grid-cols-4 gap-3" data-testid="sku-summary">
            <SummaryCard label="Perlu Pemetaan" value={unmatched.length} tone="border-l-amber-500" testid="summary-unmatched" icon={AlertCircle} />
            <SummaryCard label="Ketidaksesuaian Terbuka" value={openMismatches.length} tone="border-l-red-500" testid="summary-mismatch-open" icon={AlertTriangle} />
            <SummaryCard label="Pemetaan Terkonfirmasi" value={counts.CONFIRMED || 0} tone="border-l-emerald-500" testid="summary-confirmed" icon={CheckCircle2} />
            <SummaryCard label="SKU Master WARLOG" value={catalog.length} tone="border-l-[#1E3E62]" testid="summary-catalog" icon={Boxes} />
          </div>

          {/* MISMATCH — BL-04 core */}
          <section>
            <div className="flex items-center justify-between mb-2 flex-wrap gap-2">
              <div className="flex items-center gap-2 text-sm font-semibold text-slate-600">
                <AlertTriangle size={15} className="text-red-600" /> Ketidaksesuaian Komoditas ({openMismatches.length} terbuka)
              </div>
              <div className="flex items-center gap-2 flex-wrap">
                <span className="px-2 py-0.5 rounded text-[11px] font-semibold bg-red-100 text-red-700" data-testid="mismatch-count-critical">{mmSev.CRITICAL || 0} CRITICAL</span>
                <span className="px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-700" data-testid="mismatch-count-warning">{mmSev.WARNING || 0} WARNING</span>
                <span className="px-2 py-0.5 rounded text-[11px] font-semibold bg-sky-100 text-sky-700" data-testid="mismatch-count-info">{mmSev.INFO || 0} INFO</span>
                <Button size="sm" variant="outline" className="h-7 text-slate-600"
                  onClick={() => { const v = !showResolved; setShowResolved(v); load(v); }}
                  data-testid="mismatch-toggle-resolved">
                  {showResolved ? "Sembunyikan yang selesai" : "Tampilkan yang selesai"}
                </Button>
              </div>
            </div>
            <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto" data-testid="mismatch-panel">
              <table className="w-full text-sm min-w-[880px] md:min-w-0">
                <thead><tr className="bg-slate-50 border-b border-slate-200">
                  {["Tingkat", "Jenis", "Item Eksternal", "→ SKU WARLOG", "Keterangan", "Status", ""].map((h) => <th key={h} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
                </tr></thead>
                <tbody>
                  {mismatches.map((m) => (
                    <tr key={m.key} className={`border-b border-slate-100 last:border-0 ${m.resolved ? "bg-slate-50/60" : "hover:bg-slate-50"}`} data-testid={`mismatch-row-${m.key}`}>
                      <td className="px-4 py-2.5"><span className={`px-2 py-0.5 rounded border text-[10px] font-bold ${SEV_STYLE[m.severity]}`} data-testid={`mismatch-sev-${m.key}`}>{m.severity}</span></td>
                      <td className="px-4 py-2.5 text-xs font-semibold text-slate-700" data-testid={`mismatch-type-${m.key}`}>{TYPE_LABEL[m.type] || m.type}<div className="font-mono text-[10px] text-slate-400">{m.type}</div></td>
                      <td className="px-4 py-2.5"><div className="font-mono text-xs">{m.ext_sku}</div><div className="text-[11px] text-slate-400">{m.ext_name} · {m.ext_category} · {m.ext_uom}</div></td>
                      <td className="px-4 py-2.5">
                        <div className={`font-mono text-xs ${m.warlog_name ? "text-emerald-700" : "text-red-600"}`}>{m.warlog_sku}</div>
                        <div className="text-[11px] text-slate-400">{m.warlog_name ? `${m.warlog_name} · ${m.warlog_category} · ${m.warlog_uom}` : "tidak ada di master"}</div>
                      </td>
                      <td className="px-4 py-2.5 text-xs text-slate-600 max-w-[280px]">{m.message}
                        <div className="text-[10px] text-slate-400 mt-0.5">tautan: {m.link_via === "MAPPING" ? `pemetaan ${m.mapping_id}` : "pointer sumber"}{m.uom_factor ? ` · faktor ${m.uom_factor}` : ""}</div>
                      </td>
                      <td className="px-4 py-2.5">
                        {m.resolved ? (
                          <div data-testid={`mismatch-resolved-${m.key}`}>
                            <span className="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-700">SELESAI</span>
                            <div className="text-[10px] text-slate-500 mt-1">{m.resolution?.label} · v{m.resolution?.version}</div>
                            <div className="text-[10px] text-slate-400">{m.resolution?.by}</div>
                          </div>
                        ) : <span className="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-200 text-slate-600">TERBUKA</span>}
                      </td>
                      <td className="px-4 py-2.5 text-right">
                        {canManage && !m.resolved && (
                          <Button size="sm" className="h-7 bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" onClick={() => openResolve(m)} data-testid={`mismatch-resolve-btn-${m.key}`}>
                            Selesaikan
                          </Button>
                        )}
                      </td>
                    </tr>
                  ))}
                  {mismatches.length === 0 && <tr><td colSpan={7} className="px-4 py-6 text-center text-emerald-600">Tidak ada ketidaksesuaian komoditas — katalog selaras</td></tr>}
                </tbody>
              </table>
            </div>
          </section>

          {/* Unmatched → needs mapping */}
          <section>
            <div className="flex items-center gap-2 text-sm font-semibold text-slate-600 mb-2">
              <AlertCircle size={15} className="text-amber-600" /> Perlu Pemetaan ({unmatched.length})
            </div>
            <div className="bg-white rounded-lg border border-amber-200 overflow-x-auto" data-testid="unmatched-panel">
              <table className="w-full text-sm min-w-[640px] md:min-w-0">
                <thead><tr className="bg-amber-50 border-b border-amber-100">
                  {["SKU Eksternal", "Nama", "Kategori", "UOM", ""].map((h) => <th key={h} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
                </tr></thead>
                <tbody>
                  {unmatched.map((u) => (
                    <tr key={u.ext_sku} className="border-b border-slate-100 last:border-0" data-testid={`unmatched-row-${u.ext_sku}`}>
                      <td className="px-4 py-2.5 font-mono text-xs">{u.ext_sku}</td>
                      <td className="px-4 py-2.5">{u.name}</td>
                      <td className="px-4 py-2.5 text-slate-600">{u.category}</td>
                      <td className="px-4 py-2.5 text-slate-600">{u.uom}</td>
                      <td className="px-4 py-2.5 text-right">
                        {canManage && (
                          <Button size="sm" className="h-7 bg-[#1E3E62] hover:bg-[#16304d] text-white" onClick={() => openMap(u)} data-testid={`map-btn-${u.ext_sku}`}>
                            <Link2 size={13} className="mr-1" /> Petakan
                          </Button>
                        )}
                      </td>
                    </tr>
                  ))}
                  {unmatched.length === 0 && <tr><td colSpan={5} className="px-4 py-6 text-center text-slate-400">Semua item eksternal sudah dipetakan</td></tr>}
                </tbody>
              </table>
            </div>
          </section>

          {/* Existing mappings */}
          <section>
            <div className="flex items-center justify-between mb-2 flex-wrap gap-2">
              <div className="flex items-center gap-2 text-sm font-semibold text-slate-600"><Link2 size={15} /> Daftar Pemetaan</div>
              <div className="flex items-center gap-2 flex-wrap">
                <span className="px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-700" data-testid="map-count-suggested">{counts.SUGGESTED || 0} SUGGESTED</span>
                <span className="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-700" data-testid="map-count-confirmed">{counts.CONFIRMED || 0} CONFIRMED</span>
                <span className="px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-200 text-slate-500" data-testid="map-count-rejected">{counts.REJECTED || 0} REJECTED</span>
              </div>
            </div>
            <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto" data-testid="mappings-panel">
              <table className="w-full text-sm min-w-[900px] md:min-w-0">
                <thead><tr className="bg-slate-50 border-b border-slate-200">
                  {["ID", "SKU Eksternal", "→ SKU WARLOG", "Validasi", "Cakupan Inventaris", "Status", ""].map((h) => <th key={h} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
                </tr></thead>
                <tbody>
                  {mappings.map((m) => (
                    <tr key={m.public_id} className="border-b border-slate-100 last:border-0 hover:bg-slate-50" data-testid={`mapping-row-${m.public_id}`}>
                      <td className="px-4 py-2.5 font-mono text-xs">{m.public_id}
                        <div className="text-[10px] text-slate-400">v{m.version || 1}</div>
                      </td>
                      <td className="px-4 py-2.5"><div className="font-mono text-xs">{m.ext_sku}</div><div className="text-[11px] text-slate-400">{m.ext_name}</div></td>
                      <td className="px-4 py-2.5">
                        <div className="font-mono text-xs text-emerald-700">{m.warlog_sku}</div>
                        <div className="text-[11px] text-slate-400">{m.warlog_name} · {m.warlog_category}</div>
                        {m.previous_warlog_sku && <div className="text-[10px] text-slate-400" data-testid={`mapping-prev-${m.public_id}`}>sebelumnya: {m.previous_warlog_sku}</div>}
                      </td>
                      <td className="px-4 py-2.5">
                        {m.warnings?.length ? (
                          <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-100 text-amber-700" data-testid={`mapping-warn-${m.public_id}`}>
                            <AlertTriangle size={11} /> {m.warnings.length} catatan
                          </span>
                        ) : <span className="inline-flex items-center gap-1 text-[10px] text-emerald-600" data-testid={`mapping-warn-ok-${m.public_id}`}><CheckCircle2 size={11} /> selaras</span>}
                        {m.uom_factor ? <div className="text-[10px] text-slate-500 mt-0.5">faktor {m.uom_factor}</div> : null}
                      </td>
                      <td className="px-4 py-2.5 text-xs text-slate-600">
                        {m.inventory ? (
                          <span className="inline-flex items-center gap-2" data-testid={`mapping-inv-${m.public_id}`}>
                            <span className="inline-flex items-center gap-1"><Warehouse size={12} /> {m.inventory.warehouses} gudang</span>
                            <span className="inline-flex items-center gap-1"><Boxes size={12} /> {m.inventory.region_count} wilayah · {m.inventory.total_on_hand}</span>
                          </span>
                        ) : <span className="text-slate-300">—</span>}
                      </td>
                      <td className="px-4 py-2.5"><span className={`px-2 py-0.5 rounded text-[11px] font-semibold ${STATUS_STYLE[m.status] || "bg-slate-100"}`} data-testid={`mapping-status-${m.public_id}`}>{m.status}</span></td>
                      <td className="px-4 py-2.5 text-right">
                        <div className="inline-flex gap-1.5 flex-wrap justify-end">
                          <Button size="sm" variant="outline" className="h-7 text-slate-600" onClick={() => setHistDlg(m)} data-testid={`mapping-history-${m.public_id}`}><History size={13} className="mr-1" /> Riwayat</Button>
                          {canManage && m.status !== "REJECTED" && (
                            <Button size="sm" variant="outline" className="h-7 text-[#1E3E62] border-[#1E3E62]/30" onClick={() => openEdit(m)} data-testid={`mapping-edit-${m.public_id}`}><Pencil size={13} className="mr-1" /> Ubah</Button>
                          )}
                          {canManage && m.status === "SUGGESTED" && (
                            <>
                              <Button size="sm" className="h-7 bg-emerald-600 hover:bg-emerald-700 text-white" disabled={busy} onClick={() => act(m.public_id, "confirm")} data-testid={`mapping-confirm-${m.public_id}`}><CheckCircle2 size={13} className="mr-1" /> Konfirmasi</Button>
                              <Button size="sm" variant="outline" className="h-7 text-slate-600" disabled={busy} onClick={() => act(m.public_id, "reject")} data-testid={`mapping-reject-${m.public_id}`}><XCircle size={13} className="mr-1" /> Tolak</Button>
                            </>
                          )}
                        </div>
                      </td>
                    </tr>
                  ))}
                  {mappings.length === 0 && <tr><td colSpan={7} className="px-4 py-6 text-center text-slate-400">Belum ada pemetaan</td></tr>}
                </tbody>
              </table>
            </div>
          </section>

          {/* WARLOG SKU master + inventory relation */}
          <section>
            <div className="flex items-center gap-2 text-sm font-semibold text-slate-600 mb-2"><Boxes size={15} /> Master SKU WARLOG & Relasi Inventaris</div>
            <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto" data-testid="catalog-panel">
              <table className="w-full text-sm min-w-[880px] md:min-w-0">
                <thead><tr className="bg-slate-50 border-b border-slate-200">
                  {["SKU", "Nama", "Kategori", "UOM", "Gudang", "Wilayah", "Stok / Standar", "SKU Eksternal Tertaut", "Ketidaksesuaian"].map((h) => <th key={h} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
                </tr></thead>
                <tbody>
                  {catalog.map((c) => (
                    <tr key={c.sku} className="border-b border-slate-100 last:border-0" data-testid={`catalog-row-${c.sku}`}>
                      <td className="px-4 py-2.5 font-mono text-xs">{c.sku}</td>
                      <td className="px-4 py-2.5">{c.name}</td>
                      <td className="px-4 py-2.5 text-slate-600">{c.category}</td>
                      <td className="px-4 py-2.5 text-slate-600">{c.uom}</td>
                      <td className="px-4 py-2.5 font-mono">{c.inventory?.warehouses ?? 0}</td>
                      <td className="px-4 py-2.5 font-mono">{c.inventory?.region_count ?? 0}</td>
                      <td className="px-4 py-2.5 font-mono text-slate-500">{c.inventory?.total_on_hand ?? 0} / {c.inventory?.total_standard ?? 0}</td>
                      <td className="px-4 py-2.5">
                        {c.mapped_external?.length ? c.mapped_external.map((e) => <span key={e} className="inline-block font-mono text-[10px] px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 mr-1" data-testid={`catalog-mapped-${c.sku}`}>{e}</span>) : <span className="text-xs text-slate-300">—</span>}
                      </td>
                      <td className="px-4 py-2.5">
                        {c.open_mismatches ? <span className="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-100 text-amber-700" data-testid={`catalog-mismatch-${c.sku}`}>{c.open_mismatches}</span> : <span className="text-xs text-slate-300">0</span>}
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </section>
        </div>
      )}

      {/* map dialog */}
      <Dialog open={!!dlg} onOpenChange={(v) => !v && setDlg(null)}>
        <DialogContent className="bg-white max-w-md" data-testid="map-dialog">
          <DialogHeader><DialogTitle className="flex items-center gap-2"><Link2 size={18} /> Petakan SKU Eksternal</DialogTitle></DialogHeader>
          {dlg && (
            <div className="space-y-3">
              <div className="rounded-md border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600">
                <div className="font-mono font-semibold text-slate-700">{dlg.ext_sku}</div>
                <div className="mt-1">{dlg.name} · {dlg.category} · {dlg.uom}</div>
              </div>
              <div>
                <label className="text-xs font-semibold text-slate-500">SKU WARLOG tujuan</label>
                {skuSelect(warlogSku, (v) => { setWarlogSku(v); runValidate(dlg.ext_sku, v); }, "map-warlog-select")}
              </div>
              {warlogSku && warnings !== null && <WarningList warnings={warnings} testid="map-validation" />}
              <div>
                <label className="text-xs font-semibold text-slate-500">Catatan (opsional, dapat diaudit)</label>
                <textarea className="mt-1 w-full rounded-md border border-slate-200 px-3 py-2 text-sm min-h-[60px] bg-white text-slate-800" value={note} onChange={(e) => setNote(e.target.value)} placeholder="Dasar pemetaan…" data-testid="map-note-input" />
              </div>
            </div>
          )}
          <DialogFooter>
            <Button variant="outline" onClick={() => setDlg(null)}>Batal</Button>
            <Button variant="outline" className="text-slate-700" disabled={busy} onClick={() => submitMap(false)} data-testid="map-submit-suggest">Simpan Usulan</Button>
            <Button className="bg-emerald-600 hover:bg-emerald-700 text-white" disabled={busy} onClick={() => submitMap(true)} data-testid="map-submit-confirm">{busy && <Loader2 size={14} className="animate-spin mr-2" />} Konfirmasi</Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>

      {/* edit mapping dialog */}
      <Dialog open={!!editDlg} onOpenChange={(v) => !v && setEditDlg(null)}>
        <DialogContent className="bg-white max-w-md" data-testid="edit-dialog">
          <DialogHeader><DialogTitle className="flex items-center gap-2"><Pencil size={18} /> Ubah Pemetaan</DialogTitle></DialogHeader>
          {editDlg && (
            <div className="space-y-3">
              <div className="rounded-md border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600">
                <div className="font-mono font-semibold text-slate-700">{editDlg.public_id} · {editDlg.status} · v{editDlg.version || 1}</div>
                <div className="mt-1">{editDlg.ext_sku} ({editDlg.ext_category} · {editDlg.ext_uom}) → saat ini <b>{editDlg.warlog_sku}</b></div>
              </div>
              <div>
                <label className="text-xs font-semibold text-slate-500">SKU WARLOG tujuan baru</label>
                {skuSelect(warlogSku, (v) => { setWarlogSku(v); runValidate(editDlg.ext_sku, v); }, "edit-warlog-select")}
              </div>
              {warlogSku && warnings !== null && <WarningList warnings={warnings} testid="edit-validation" />}
              <div>
                <label className="text-xs font-semibold text-slate-500">Alasan perubahan (tercatat di audit)</label>
                <textarea className="mt-1 w-full rounded-md border border-slate-200 px-3 py-2 text-sm min-h-[60px] bg-white text-slate-800" value={note} onChange={(e) => setNote(e.target.value)} placeholder="Contoh: koreksi padanan komoditas…" data-testid="edit-note-input" />
              </div>
            </div>
          )}
          <DialogFooter>
            <Button variant="outline" onClick={() => setEditDlg(null)}>Batal</Button>
            <Button className="bg-[#1E3E62] hover:bg-[#16304d] text-white" disabled={busy} onClick={submitEdit} data-testid="edit-submit">{busy && <Loader2 size={14} className="animate-spin mr-2" />} Simpan Perubahan</Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>

      {/* resolve mismatch dialog */}
      <Dialog open={!!resDlg} onOpenChange={(v) => !v && setResDlg(null)}>
        <DialogContent className="bg-white max-w-lg" data-testid="resolve-dialog">
          <DialogHeader><DialogTitle className="flex items-center gap-2"><AlertTriangle size={18} className="text-[#FF6500]" /> Selesaikan Ketidaksesuaian</DialogTitle></DialogHeader>
          {resDlg && (
            <div className="space-y-3">
              <div className={`rounded-md border p-3 text-xs ${SEV_STYLE[resDlg.severity]}`}>
                <div className="font-bold">{resDlg.severity} · {TYPE_LABEL[resDlg.type] || resDlg.type}</div>
                <div className="mt-1">{resDlg.message}</div>
                <div className="mt-1 font-mono text-[11px]">{resDlg.ext_sku} → {resDlg.warlog_sku}</div>
              </div>
              <div>
                <label className="text-xs font-semibold text-slate-500">Jenis penyelesaian</label>
                <select className="mt-1 w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white text-slate-800"
                  value={resolution} onChange={(e) => setResolution(e.target.value)} data-testid="resolve-type-select">
                  {RESOLUTION_OPTIONS.filter((o) => !(o.value === "UOM_CONVERSION" && resDlg.type !== "UOM_MISMATCH"))
                    .filter((o) => !(o.value === "ACCEPT" && resDlg.type === "MISSING_MASTER"))
                    .map((o) => <option key={o.value} value={o.value}>{o.label}</option>)}
                </select>
                <div className="text-[11px] text-slate-500 mt-1">{RESOLUTION_OPTIONS.find((o) => o.value === resolution)?.hint}</div>
              </div>
              {resolution === "REMAP" && (
                <div>
                  <label className="text-xs font-semibold text-slate-500">SKU WARLOG tujuan</label>
                  {skuSelect(warlogSku, (v) => { setWarlogSku(v); runValidate(resDlg.ext_sku, v); }, "resolve-warlog-select")}
                  {warlogSku && warnings !== null && <div className="mt-2"><WarningList warnings={warnings} testid="resolve-validation" /></div>}
                </div>
              )}
              {resolution === "UOM_CONVERSION" && (
                <div>
                  <label className="text-xs font-semibold text-slate-500">Faktor konversi ({resDlg.ext_uom} → {resDlg.warlog_uom})</label>
                  <input type="number" step="0.01" min="0.01" className="mt-1 w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white text-slate-800"
                    value={uomFactor} onChange={(e) => setUomFactor(e.target.value)} data-testid="resolve-uom-factor" />
                </div>
              )}
              <div>
                <label className="text-xs font-semibold text-slate-500">Justifikasi (wajib, tercatat di audit)</label>
                <textarea className="mt-1 w-full rounded-md border border-slate-200 px-3 py-2 text-sm min-h-[60px] bg-white text-slate-800" value={note} onChange={(e) => setNote(e.target.value)} placeholder="Dasar keputusan penyelesaian…" data-testid="resolve-note-input" />
              </div>
            </div>
          )}
          <DialogFooter>
            <Button variant="outline" onClick={() => setResDlg(null)}>Batal</Button>
            <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" disabled={busy} onClick={submitResolve} data-testid="resolve-submit">{busy && <Loader2 size={14} className="animate-spin mr-2" />} Selesaikan</Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>

      {/* history dialog */}
      <Dialog open={!!histDlg} onOpenChange={(v) => !v && setHistDlg(null)}>
        <DialogContent className="bg-white max-w-lg" data-testid="history-dialog">
          <DialogHeader><DialogTitle className="flex items-center gap-2"><History size={18} /> Riwayat Perubahan Pemetaan</DialogTitle></DialogHeader>
          {histDlg && (
            <div className="space-y-2">
              <div className="rounded-md border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600">
                <div className="font-mono font-semibold text-slate-700">{histDlg.public_id} · v{histDlg.version || 1}</div>
                <div className="mt-1">{histDlg.ext_sku} → {histDlg.warlog_sku} · status {histDlg.status}</div>
              </div>
              <ol className="space-y-2">
                {(histDlg.history || []).map((h, i) => (
                  <li key={i} className="rounded-md border border-slate-200 p-2.5 text-xs" data-testid={`history-entry-${i}`}>
                    <div className="font-semibold text-slate-700">{h.status}</div>
                    {h.from_sku && <div className="text-slate-600">{h.from_sku} → {h.to_sku}</div>}
                    <div className="text-slate-500">{h.by} · {new Date(h.at).toLocaleString("id-ID")}</div>
                    {h.note && <div className="text-slate-600 mt-1 italic">“{h.note}”</div>}
                  </li>
                ))}
              </ol>
              <div className="text-[11px] text-slate-400">Jejak lengkap juga tersedia di Audit Trail (aksi sku.mapping.*, sku.mismatch.resolve).</div>
            </div>
          )}
          <DialogFooter><Button variant="outline" onClick={() => setHistDlg(null)}>Tutup</Button></DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}
