import { useEffect, useState } from "react";
import { http } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";
import { PageHeader } from "@/components/PageHeader";
import { StatusBadge } from "@/components/StatusBadge";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from "@/components/ui/dialog";
import { toast } from "sonner";
import { useRegions } from "@/context/RegionContext";
import { Loader2, Plus, CheckCircle2, GitBranch, Sparkles } from "lucide-react";

export default function AlokasiPage() {
  const { regionName } = useRegions();
  const { user } = useAuth();
  const canCreate = user?.permissions?.includes("allocation.write");
  const canApprove = user?.permissions?.includes("allocation.approve");
  const [rows, setRows] = useState(null);
  const [verifiedDemands, setVerifiedDemands] = useState([]);
  const [warehouses, setWarehouses] = useState([]);
  const [open, setOpen] = useState(false);
  const [busy, setBusy] = useState(false);
  const [form, setForm] = useState({ demand_id: "", source_warehouse_id: "", lines: [] });
  const [ai, setAi] = useState(null);
  const [aiBusy, setAiBusy] = useState(false);

  const load = async () => {
    const [a, d, w] = await Promise.all([
      http.get("/allocation").then((r) => r.data.items),
      canCreate ? http.get("/demand").then((r) => r.data.items) : Promise.resolve([]),
      canCreate ? http.get("/resources/warehouses").then((r) => r.data.items).catch(() => []) : Promise.resolve([]),
    ]);
    setRows(a);
    setVerifiedDemands((d || []).filter((x) => x.status === "VERIFIED"));
    setWarehouses(w || []);
  };
  useEffect(() => { load(); /* eslint-disable-next-line */ }, []);

  const pickDemand = (id) => {
    setAi(null);
    const d = verifiedDemands.find((x) => x.public_id === id);
    setForm({ demand_id: id, source_warehouse_id: warehouses[0]?.public_id || "",
      lines: d ? d.lines.map((l) => ({ item_sku: l.item_sku, item_name: l.item_name, qty: l.qty_requested })) : [] });
  };

  const suggestAI = async () => {
    if (!form.demand_id) return;
    setAiBusy(true);
    try {
      const { data } = await http.post("/ai/allocation-suggestion", { demand_id: form.demand_id });
      setAi(data);
      setForm((f) => ({ ...f, source_warehouse_id: data.best.warehouse_id }));
      toast.success(`Saran AI: ${data.best.warehouse_name} (keyakinan ${data.confidence}%)`);
    } catch (e) { toast.error(e.response?.data?.detail || "Saran AI gagal"); }
    finally { setAiBusy(false); }
  };
  const openCreate = () => {
    setOpen(true);
    if (verifiedDemands[0]) pickDemand(verifiedDemands[0].public_id);
    else setForm({ demand_id: "", source_warehouse_id: "", lines: [] });
  };
  const setLine = (i, v) => setForm((f) => ({ ...f, lines: f.lines.map((l, x) => x === i ? { ...l, qty: v } : l) }));

  const submit = async () => {
    if (!form.demand_id || !form.source_warehouse_id) { toast.error("Pilih kebutuhan & gudang sumber"); return; }
    setBusy(true);
    try {
      await http.post("/allocation", { demand_id: form.demand_id, source_warehouse_id: form.source_warehouse_id,
        recommendation_id: ai?.recommendation_id || undefined,
        lines: form.lines.map((l) => ({ item_sku: l.item_sku, item_name: l.item_name, qty: parseInt(l.qty, 10) || 0 })) });
      toast.success("Rencana alokasi dibuat"); setOpen(false); await load();
    } catch (e) { toast.error(e.response?.data?.detail || "Gagal"); }
    finally { setBusy(false); }
  };

  const approve = async (id) => {
    try { await http.post(`/allocation/${id}/approve`); toast.success("Alokasi disetujui — stok dicadangkan"); await load(); }
    catch (e) { toast.error(e.response?.data?.detail || "Gagal menyetujui"); }
  };

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-alokasi">
      <PageHeader overline="Rantai Respons" title="Alokasi"
        subtitle="Perencanaan alokasi terhadap kebutuhan terverifikasi & ketersediaan stok. Persetujuan adalah keputusan berwenang manusia (mencadangkan stok)."
        right={canCreate && (
          <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" onClick={openCreate} data-testid="create-allocation-btn">
            <Plus size={16} className="mr-1" /> Buat Alokasi
          </Button>
        )} />

      {rows === null ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat…</div> : (
        <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
          <table className="w-full text-sm min-w-[640px] md:min-w-0">
            <thead><tr className="bg-slate-50 border-b border-slate-200">
              {["No.", "Kebutuhan", "Gudang Sumber", "Baris", "Tingkat", "Status", "Disetujui Oleh", "Aksi"].map((h) => (
                <th key={h} className="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>))}
            </tr></thead>
            <tbody>
              {rows.map((a) => (
                <tr key={a.public_id} className="border-b border-slate-100 last:border-0 hover:bg-slate-50" data-testid={`allocation-row-${a.public_id}`}>
                  <td className="px-4 py-3 font-mono text-xs">{a.public_id}</td>
                  <td className="px-4 py-3 font-mono text-xs">{a.demand_id}</td>
                  <td className="px-4 py-3">{a.source_warehouse_name}</td>
                  <td className="px-4 py-3 text-xs">{a.lines.map((l) => `${l.item_name}×${l.qty}`).join(", ")}</td>
                  <td className="px-4 py-3"><span className="text-xs font-semibold">{a.decision_level}</span></td>
                  <td className="px-4 py-3">
                    <StatusBadge value={a.status} testid={`allocation-status-${a.public_id}`} />
                    {a.ai_recommendation_id && (
                      <div className="mt-1 flex items-center gap-1 text-[10px] font-semibold text-orange-700" data-testid={`allocation-ai-link-${a.public_id}`}>
                        <Sparkles size={11} /> {a.ai_recommendation_id}
                      </div>
                    )}
                  </td>
                  <td className="px-4 py-3 text-xs text-slate-500">{a.approved_by || "—"}</td>
                  <td className="px-4 py-3">
                    {canApprove && a.status === "PROPOSED" && (
                      <Button size="sm" className="h-7 px-2 bg-emerald-600 hover:bg-emerald-700 text-white" data-testid={`approve-allocation-btn-${a.public_id}`} onClick={() => approve(a.public_id)}>
                        <CheckCircle2 size={13} className="mr-1" /> Setujui
                      </Button>
                    )}
                  </td>
                </tr>
              ))}
              {rows.length === 0 && <tr><td colSpan={8} className="px-4 py-8 text-center text-slate-400">Belum ada alokasi pada cakupan Anda</td></tr>}
            </tbody>
          </table>
        </div>
      )}

      <Dialog open={open} onOpenChange={setOpen}>
        <DialogContent className="bg-white max-w-lg" data-testid="allocation-dialog">
          <DialogHeader><DialogTitle className="flex items-center gap-2"><GitBranch size={18} /> Buat Rencana Alokasi</DialogTitle></DialogHeader>
          {verifiedDemands.length === 0 ? (
            <div className="text-sm text-slate-500 py-4">Tidak ada kebutuhan berstatus VERIFIED untuk dialokasikan. Verifikasi kebutuhan terlebih dahulu.</div>
          ) : (
            <div className="space-y-3">
              <div>
                <label className="text-xs font-semibold text-slate-500">Kebutuhan (VERIFIED)</label>
                <select className="w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white" value={form.demand_id} onChange={(e) => pickDemand(e.target.value)} data-testid="allocation-demand-select">
                  {verifiedDemands.map((d) => <option key={d.public_id} value={d.public_id}>{d.public_id} · {d.region_name || regionName(d.region_code)} · {d.priority}</option>)}
                </select>
              </div>
              <div>
                <div className="flex items-center justify-between">
                  <label className="text-xs font-semibold text-slate-500">Gudang Sumber</label>
                  <Button type="button" size="sm" variant="outline" className="h-7 px-2 text-[#1E3E62] border-[#1E3E62]/30"
                    disabled={aiBusy || !form.demand_id} onClick={suggestAI} data-testid="ai-suggest-btn">
                    {aiBusy ? <Loader2 size={13} className="animate-spin mr-1" /> : <Sparkles size={13} className="mr-1" />} Saran AI
                  </Button>
                </div>
                <select className="w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white" value={form.source_warehouse_id} onChange={(e) => setForm({ ...form, source_warehouse_id: e.target.value })} data-testid="allocation-warehouse-select">
                  {warehouses.map((w) => <option key={w.public_id} value={w.public_id}>{w.name}</option>)}
                </select>
                {ai && (
                  <div className="mt-2 rounded-md border border-[#FDBA74] bg-orange-50 p-3 text-xs text-orange-800" data-testid="ai-suggestion-banner">
                    <div className="flex items-center gap-1.5 font-semibold mb-1"><Sparkles size={13} /> Rekomendasi AI {ai.recommendation_id} · keyakinan {ai.confidence}%</div>
                    <div>{ai.rationale}</div>
                    <div className="mt-1 text-[11px] text-orange-600">Rekomendasi berstatus <b>MENUNGGU VALIDASI</b> — wajib divalidasi pejabat berwenang di menu Intelijen Logistik sebelum alokasi ini dapat disetujui.</div>
                  </div>
                )}
              </div>
              <div>
                <label className="text-xs font-semibold text-slate-500">Baris Alokasi</label>
                <div className="space-y-2 mt-1">
                  {form.lines.map((l, i) => (
                    <div key={i} className="flex gap-2 items-center" data-testid={`alloc-line-${i}`}>
                      <span className="flex-1 text-sm">{l.item_name}</span>
                      <Input type="number" className="w-24" value={l.qty} onChange={(e) => setLine(i, e.target.value)} data-testid={`alloc-qty-${i}`} />
                    </div>
                  ))}
                </div>
              </div>
            </div>
          )}
          <DialogFooter>
            <Button variant="outline" onClick={() => setOpen(false)}>Batal</Button>
            <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" disabled={busy || verifiedDemands.length === 0} onClick={submit} data-testid="allocation-submit">
              {busy && <Loader2 size={14} className="animate-spin mr-2" />} Buat
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}
