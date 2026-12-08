import { useEffect, useState, Fragment } from "react";
import { http } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";
import { PageHeader } from "@/components/PageHeader";
import { StatusBadge } from "@/components/StatusBadge";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import {
  Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter,
} from "@/components/ui/dialog";
import { toast } from "sonner";
import { RegionText, useRegions } from "@/context/RegionContext";
import { Loader2, Plus, CheckCircle2, XCircle, Trash2, ChevronDown, ChevronRight } from "lucide-react";

export default function KebutuhanPage() {
  const { regions } = useRegions();
  const { user } = useAuth();
  const canCreate = user?.permissions?.includes("demand.write");
  const canVerify = user?.permissions?.includes("demand.verify");
  const [rows, setRows] = useState(null);
  const [items, setItems] = useState([]);
  const [events, setEvents] = useState([]);
  const [expanded, setExpanded] = useState({});
  const [open, setOpen] = useState(false);
  const [busy, setBusy] = useState(false);
  const [form, setForm] = useState({ region_code: "", priority: "HIGH", event_id: "", note: "", lines: [] });

  const load = async () => {
    const { data } = await http.get("/demand");
    setRows(data.items || []);
  };
  useEffect(() => {
    load();
    http.get("/items").then((r) => setItems(r.data.items || [])).catch(() => {});
    http.get("/resources/events").then((r) => setEvents(r.data.items || [])).catch(() => {});
  }, []);

  const defaultRegion = () => (user?.geo_scope?.[0] && user.geo_scope[0] !== "*" ? user.geo_scope[0] : "32");

  const openCreate = () => {
    setForm({ region_code: defaultRegion(), priority: "HIGH", event_id: "", note: "",
      lines: [{ item_sku: items[0]?.sku || "", qty: 100 }] });
    setOpen(true);
  };

  const addLine = () => setForm((f) => ({ ...f, lines: [...f.lines, { item_sku: items[0]?.sku || "", qty: 100 }] }));
  const rmLine = (i) => setForm((f) => ({ ...f, lines: f.lines.filter((_, x) => x !== i) }));
  const setLine = (i, k, v) => setForm((f) => ({ ...f, lines: f.lines.map((l, x) => x === i ? { ...l, [k]: v } : l) }));

  const submit = async () => {
    if (!form.region_code || form.lines.length === 0) { toast.error("Lengkapi wilayah & komoditas"); return; }
    setBusy(true);
    try {
      const lines = form.lines.map((l) => {
        const it = items.find((x) => x.sku === l.item_sku);
        return { item_sku: l.item_sku, item_name: it?.name || l.item_sku, qty_requested: parseInt(l.qty, 10) || 0 };
      });
      await http.post("/demand", { region_code: form.region_code, priority: form.priority,
        event_id: form.event_id || null, note: form.note, lines });
      toast.success("Kebutuhan diajukan");
      setOpen(false); await load();
    } catch (e) { toast.error(e.response?.data?.detail || "Gagal mengajukan"); }
    finally { setBusy(false); }
  };

  const act = async (id, action) => {
    try { await http.post(`/demand/${id}/${action}`); toast.success(`Kebutuhan di-${action}`); await load(); }
    catch (e) { toast.error(e.response?.data?.detail || "Gagal"); }
  };

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-kebutuhan">
      <PageHeader overline="Rantai Respons" title="Kebutuhan (Demand)"
        subtitle="Pengajuan & verifikasi kebutuhan logistik bencana. Alur: Pengajuan → Verifikasi → Alokasi → Persetujuan → Distribusi → Bukti Terima → Penutupan."
        right={canCreate && (
          <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" onClick={openCreate} data-testid="create-demand-btn">
            <Plus size={16} className="mr-1" /> Ajukan Kebutuhan
          </Button>
        )} />

      {rows === null ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat…</div> : (
        <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
          <table className="w-full text-sm min-w-[640px] md:min-w-0">
            <thead><tr className="bg-slate-50 border-b border-slate-200">
              {["", "No.", "Kejadian", "Wilayah", "Prioritas", "Status", "Aksi"].map((h, i) => (
                <th key={i} className="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>))}
            </tr></thead>
            <tbody>
              {rows.map((d) => (
                <Fragment key={d.public_id}>
                  <tr className="border-b border-slate-100 hover:bg-slate-50" data-testid={`demand-row-${d.public_id}`}>
                    <td className="px-4 py-3">
                      <button onClick={() => setExpanded((e) => ({ ...e, [d.public_id]: !e[d.public_id] }))} data-testid={`expand-${d.public_id}`}>
                        {expanded[d.public_id] ? <ChevronDown size={16} /> : <ChevronRight size={16} />}
                      </button>
                    </td>
                    <td className="px-4 py-3 font-mono text-xs">{d.public_id}</td>
                    <td className="px-4 py-3">{d.event_id || "—"}</td>
                    <td className="px-4 py-3"><RegionText code={d.region_code} name={d.region_name} /></td>
                    <td className="px-4 py-3"><StatusBadge value={d.priority} /></td>
                    <td className="px-4 py-3"><StatusBadge value={d.status} testid={`demand-status-${d.public_id}`} /></td>
                    <td className="px-4 py-3">
                      <div className="flex gap-1">
                        {canVerify && d.status === "SUBMITTED" && (
                          <>
                            <Button size="sm" variant="outline" className="h-7 px-2 text-emerald-700 border-emerald-200" data-testid={`verify-btn-${d.public_id}`} onClick={() => act(d.public_id, "verify")}>
                              <CheckCircle2 size={13} className="mr-1" /> Verifikasi
                            </Button>
                            <Button size="sm" variant="outline" className="h-7 px-2 text-red-700 border-red-200" data-testid={`reject-btn-${d.public_id}`} onClick={() => act(d.public_id, "reject")}>
                              <XCircle size={13} />
                            </Button>
                          </>
                        )}
                        {canVerify && d.status === "CONFIRMED" && (
                          <Button size="sm" variant="outline" className="h-7 px-2" data-testid={`close-btn-${d.public_id}`} onClick={() => act(d.public_id, "close")}>Tutup</Button>
                        )}
                      </div>
                    </td>
                  </tr>
                  {expanded[d.public_id] && (
                    <tr className="bg-slate-50/60"><td colSpan={7} className="px-6 py-3">
                      <div className="text-xs text-slate-500 mb-2">Catatan: {d.note || "—"}</div>
                      <table className="w-full text-xs mb-3">
                        <thead><tr className="text-slate-400"><th className="text-left py-1">Komoditas</th><th className="text-left">Diminta</th><th className="text-left">Dialokasi</th><th className="text-left">Terkirim</th></tr></thead>
                        <tbody>{d.lines.map((l, i) => (
                          <tr key={i}><td className="py-1">{l.item_name}</td><td>{l.qty_requested}</td><td>{l.qty_allocated}</td><td>{l.qty_delivered}</td></tr>
                        ))}</tbody>
                      </table>
                      <div className="flex flex-wrap gap-2">
                        {(d.history || []).map((h, i) => (
                          <span key={i} className="text-[11px] px-2 py-0.5 rounded bg-white border border-slate-200 text-slate-500">
                            {h.status} · {h.by} · {(h.at || "").slice(0, 16).replace("T", " ")}
                          </span>
                        ))}
                      </div>
                    </td></tr>
                  )}
                </Fragment>
              ))}
              {rows.length === 0 && <tr><td colSpan={7} className="px-4 py-8 text-center text-slate-400">Belum ada kebutuhan pada cakupan Anda</td></tr>}
            </tbody>
          </table>
        </div>
      )}

      <Dialog open={open} onOpenChange={setOpen}>
        <DialogContent className="bg-white max-w-lg" data-testid="demand-dialog">
          <DialogHeader><DialogTitle>Ajukan Kebutuhan Logistik</DialogTitle></DialogHeader>
          <div className="space-y-3">
            <div className="grid grid-cols-2 gap-3">
              <div>
                <label className="text-xs font-semibold text-slate-500">Wilayah tujuan</label>
                <select value={form.region_code}
                  onChange={(e) => setForm({ ...form, region_code: e.target.value })}
                  className="h-10 w-full rounded-md border border-slate-200 bg-white px-3 text-sm"
                  data-testid="demand-region-input">
                  <option value="">— pilih wilayah —</option>
                  {(regions || []).filter((r) => r.in_scope).map((r) => (
                    <option key={r.code} value={r.code}>{r.name} ({r.code})</option>
                  ))}
                </select>
              </div>
              <div>
                <label className="text-xs font-semibold text-slate-500">Prioritas</label>
                <select className="w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white" value={form.priority} onChange={(e) => setForm({ ...form, priority: e.target.value })} data-testid="demand-priority-select">
                  <option>CRITICAL</option><option>HIGH</option><option>NORMAL</option>
                </select>
              </div>
            </div>
            <div>
              <label className="text-xs font-semibold text-slate-500">Kejadian (opsional)</label>
              <select className="w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white" value={form.event_id} onChange={(e) => setForm({ ...form, event_id: e.target.value })} data-testid="demand-event-select">
                <option value="">— Tidak terkait —</option>
                {events.map((ev) => <option key={ev.public_id} value={ev.public_id}>{ev.name}</option>)}
              </select>
            </div>
            <div>
              <div className="flex items-center justify-between mb-1">
                <label className="text-xs font-semibold text-slate-500">Komoditas</label>
                <Button size="sm" variant="outline" className="h-7 px-2" onClick={addLine} data-testid="add-line-btn"><Plus size={13} /> Baris</Button>
              </div>
              <div className="space-y-2">
                {form.lines.map((l, i) => (
                  <div key={i} className="flex gap-2 items-center" data-testid={`demand-line-${i}`}>
                    <select className="flex-1 h-9 rounded-md border border-slate-200 px-2 text-sm bg-white" value={l.item_sku} onChange={(e) => setLine(i, "item_sku", e.target.value)} data-testid={`line-item-${i}`}>
                      {items.map((it) => <option key={it.sku} value={it.sku}>{it.name}</option>)}
                    </select>
                    <Input type="number" className="w-24" value={l.qty} onChange={(e) => setLine(i, "qty", e.target.value)} data-testid={`line-qty-${i}`} />
                    <button onClick={() => rmLine(i)} className="text-slate-400 hover:text-red-500"><Trash2 size={15} /></button>
                  </div>
                ))}
              </div>
            </div>
            <Input placeholder="Catatan (opsional)" value={form.note} onChange={(e) => setForm({ ...form, note: e.target.value })} data-testid="demand-note-input" />
          </div>
          <DialogFooter>
            <Button variant="outline" onClick={() => setOpen(false)}>Batal</Button>
            <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" disabled={busy} onClick={submit} data-testid="demand-submit">
              {busy && <Loader2 size={14} className="animate-spin mr-2" />} Ajukan
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}
