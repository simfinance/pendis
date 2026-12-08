import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { http } from "@/lib/api";
import { PageHeader } from "@/components/PageHeader";
import { Button } from "@/components/ui/button";
import { toast } from "sonner";
import { Loader2, Plug, RefreshCw, Database, CheckCircle2, AlertCircle, AlertTriangle } from "lucide-react";

export default function IntegrasiPage() {
  const [integrations, setIntegrations] = useState(null);
  const [data, setData] = useState([]);
  const [recon, setRecon] = useState(null);
  const [mismatch, setMismatch] = useState(null);
  const [busy, setBusy] = useState(false);

  const load = async () => {
    const [ints, ext, mm] = await Promise.all([
      http.get("/integrations").then((r) => r.data.items).catch(() => []),
      http.get("/integrations/inalogpal/data").then((r) => r.data.items).catch(() => []),
      http.get("/sku/mismatches").then((r) => r.data).catch(() => null),
    ]);
    setIntegrations(ints);
    setData(ext);
    setMismatch(mm);
  };
  useEffect(() => { load(); }, []);

  const sync = async () => {
    setBusy(true);
    try {
      const { data: res } = await http.post("/integrations/inalogpal/sync");
      setRecon(res.reconciliation);
      toast.success(`Sinkronisasi selesai — ${res.job.records} rekaman (read-only)`);
      await load();
    } catch (e) { toast.error(e.response?.data?.detail || "Sinkronisasi gagal"); }
    finally { setBusy(false); }
  };

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-integrasi">
      <PageHeader overline="Tata Kelola" title="Integrasi Sistem"
        subtitle="Integrasi read-only dengan sistem eksternal BNPB mengikuti pola ASSESS → INTEGRATE → MODERNIZE → CONSOLIDATE → SCALE. WARLOG tidak pernah menimpa data master sistem sumber." />

      <div className="flex items-start gap-2 mb-6 rounded-md border border-[#FDBA74] bg-orange-50 px-4 py-3 text-sm text-orange-800" data-testid="integrasi-mocked-banner">
        <AlertCircle size={16} className="mt-0.5 shrink-0" />
        <span><b>Data Tersimulasi (MOCKED):</b> Tidak ada API InaLOGPAL langsung pada lingkungan ini. Data cermin bersifat sintetis, ter-provenance, ditandai DEMO. Sinkronisasi hanya <i>read-only</i>.</span>
      </div>

      {integrations === null ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat…</div> : (
        <div className="space-y-6">
          {integrations.map((it) => (
            <div key={it.code} className="bg-white rounded-lg border border-slate-200 overflow-hidden" data-testid={`integration-${it.code}`}>
              <div className="flex items-center justify-between px-5 py-4 border-b border-slate-200 bg-slate-50">
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-md bg-[#1E3E62] text-white flex items-center justify-center"><Plug size={18} /></div>
                  <div>
                    <div className="font-semibold text-slate-800">{it.name}</div>
                    <div className="text-xs text-slate-500">{it.owner} · {it.direction} · {it.mode}</div>
                  </div>
                </div>
                <div className="flex items-center gap-3">
                  <span className="px-2 py-1 rounded text-xs font-semibold bg-indigo-100 text-indigo-700" data-testid={`integration-status-${it.code}`}>{it.status}</span>
                  <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" disabled={busy} onClick={sync} data-testid="sync-inalogpal-btn">
                    {busy ? <Loader2 size={15} className="animate-spin mr-1.5" /> : <RefreshCw size={15} className="mr-1.5" />} Sinkronkan (Read-Only)
                  </Button>
                </div>
              </div>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4 p-5 text-sm">
                <div>
                  <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Domain Data</div>
                  <ul className="text-slate-600 space-y-0.5">{(it.data_domains || []).map((d) => <li key={d}>· {d}</li>)}</ul>
                </div>
                <div>
                  <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Kualitas Data</div>
                  <div className="text-slate-600">Kelengkapan {it.quality?.completeness_pct}% · Kesegaran {it.quality?.freshness}</div>
                  <div className="text-xs text-slate-500 mt-1">{it.quality?.notes}</div>
                </div>
                <div>
                  <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Sinkronisasi Terakhir</div>
                  {it.last_job ? (
                    <div className="text-slate-600">
                      <div className="font-mono text-xs">{it.last_job.public_id}</div>
                      <div className="text-xs">{it.last_job.records} rekaman · {new Date(it.last_job.finished_at).toLocaleString("id-ID")}</div>
                      <div className="text-xs text-slate-500">oleh {it.last_job.triggered_by}</div>
                    </div>
                  ) : <div className="text-slate-400 text-xs">Belum pernah disinkronkan</div>}
                </div>
              </div>
              <div className="px-5 pb-5 -mt-1">
                <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Catatan Asesmen</div>
                <div className="text-xs text-slate-600">{it.assessment}</div>
              </div>
            </div>
          ))}

          {recon && (
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4" data-testid="reconciliation-panel">
              <div className="bg-white rounded-lg border border-emerald-200 p-4">
                <div className="flex items-center gap-2 text-sm font-semibold text-emerald-700 mb-2"><CheckCircle2 size={15} /> Cocok dengan Master WARLOG ({recon.matched.length})</div>
                <ul className="text-xs text-slate-600 space-y-1">{recon.matched.map((m) => <li key={m.ext_sku}><span className="font-mono">{m.ext_sku}</span> → {m.warlog_sku} · {m.name}</li>)}</ul>
              </div>
              <div className="bg-white rounded-lg border border-amber-200 p-4">
                <div className="flex items-center gap-2 text-sm font-semibold text-amber-700 mb-2"><AlertCircle size={15} /> Perlu Pemetaan ({recon.unmatched.length})</div>
                <ul className="text-xs text-slate-600 space-y-1">{recon.unmatched.map((m) => <li key={m.ext_sku}><span className="font-mono">{m.ext_sku}</span> · {m.name} <span className="text-slate-400">({m.category})</span></li>)}</ul>
              </div>
              <div className="bg-white rounded-lg border border-red-200 p-4" data-testid="recon-mismatch-panel">
                <div className="flex items-center gap-2 text-sm font-semibold text-red-700 mb-2"><AlertTriangle size={15} /> Ketidaksesuaian Komoditas ({mismatch?.open_count ?? 0} terbuka)</div>
                <ul className="text-xs text-slate-600 space-y-1">
                  {(mismatch?.items || []).slice(0, 6).map((m) => (
                    <li key={m.key} data-testid={`recon-mismatch-${m.key}`}>
                      <span className="font-mono">{m.ext_sku}</span> · <b>{m.type}</b> <span className="text-slate-400">({m.severity})</span>
                    </li>
                  ))}
                  {!(mismatch?.items || []).length && <li className="text-emerald-600">Katalog selaras — tidak ada ketidaksesuaian.</li>}
                </ul>
                <Link to="/pemetaan-sku" className="inline-block mt-3 text-xs font-semibold text-[#1E3E62] underline" data-testid="recon-goto-sku">
                  Buka Pemetaan SKU untuk menyelesaikan →
                </Link>
              </div>
            </div>
          )}

          <div>
            <div className="flex items-center gap-2 text-sm font-semibold text-slate-600 mb-2"><Database size={15} /> Cermin Data Eksternal (Read-Only, Provenance: InaLOGPAL)</div>
            <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
              <table className="w-full text-sm min-w-[640px] md:min-w-0">
                <thead><tr className="bg-slate-50 border-b border-slate-200">
                  {["SKU Eksternal", "Nama", "Kategori", "UOM", "Pemetaan WARLOG", "Sumber"].map((h) => <th key={h} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
                </tr></thead>
                <tbody>
                  {data.map((d, i) => (
                    <tr key={i} className="border-b border-slate-100 last:border-0" data-testid={`external-row-${i}`}>
                      <td className="px-4 py-2.5 font-mono text-xs">{d.ext_sku}</td>
                      <td className="px-4 py-2.5">{d.name}</td>
                      <td className="px-4 py-2.5 text-slate-600">{d.category}</td>
                      <td className="px-4 py-2.5 text-slate-600">{d.uom}</td>
                      <td className="px-4 py-2.5">{d.warlog_sku ? <span className="font-mono text-xs text-emerald-700">{d.warlog_sku}</span> : <span className="text-xs text-amber-600">belum dipetakan</span>}</td>
                      <td className="px-4 py-2.5"><span className="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-500">{d.source} · MOCKED</span></td>
                    </tr>
                  ))}
                  {data.length === 0 && <tr><td colSpan={6} className="px-4 py-6 text-center text-slate-400">Belum ada data tersinkron — klik “Sinkronkan (Read-Only)”</td></tr>}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
