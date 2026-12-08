import { useEffect, useState } from "react";
import { http, API } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";
import { PageHeader } from "@/components/PageHeader";
import { StatusBadge } from "@/components/StatusBadge";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from "@/components/ui/dialog";
import { toast } from "sonner";
import { RegionText } from "@/context/RegionContext";
import { Loader2, Truck, PackageCheck, ClipboardCheck, Plus, Paperclip, UploadCloud, ShieldCheck, MapPin, MapPinOff } from "lucide-react";

export default function DistribusiPage() {
  const { user } = useAuth();
  const canManage = user?.permissions?.includes("distribution.write");
  const canDeliver = user?.permissions?.includes("distribution.deliver");
  const [rows, setRows] = useState(null);
  const [approvedAllocs, setApprovedAllocs] = useState([]);
  const [pod, setPod] = useState(null); // shipment for POD
  const [received, setReceived] = useState(""); const [note, setNote] = useState("");
  const [createOpen, setCreateOpen] = useState(false);
  const [allocId, setAllocId] = useState("");
  const [busy, setBusy] = useState(false);
  // evidence (D19)
  const [ev, setEv] = useState(null); // shipment for evidence dialog
  const [evList, setEvList] = useState([]);
  const [evLoading, setEvLoading] = useState(false);
  const [evBusy, setEvBusy] = useState(false);
  const [geoVisible, setGeoVisible] = useState(false);

  const load = async () => {
    const [s, a] = await Promise.all([
      http.get("/shipment").then((r) => r.data.items),
      canManage ? http.get("/allocation").then((r) => r.data.items).catch(() => []) : Promise.resolve([]),
    ]);
    setRows(s);
    const usedAlloc = new Set(s.filter((x) => x.allocation_id).map((x) => x.allocation_id));
    setApprovedAllocs((a || []).filter((x) => x.status === "APPROVED" && !usedAlloc.has(x.public_id)));
  };
  useEffect(() => { load(); }, []);

  const act = async (id, action) => {
    try { await http.post(`/shipment/${id}/${action}`); toast.success(`Pengiriman: ${action}`); await load(); }
    catch (e) { toast.error(e.response?.data?.detail || "Gagal"); }
  };
  const createShipment = async () => {
    if (!allocId) { toast.error("Pilih alokasi disetujui"); return; }
    setBusy(true);
    try { await http.post("/shipment", { allocation_id: allocId }); toast.success("Pengiriman dibuat"); setCreateOpen(false); await load(); }
    catch (e) { toast.error(e.response?.data?.detail || "Gagal"); }
    finally { setBusy(false); }
  };
  const submitPod = async () => {
    if (!received) { toast.error("Isi nama penerima"); return; }
    setBusy(true);
    try { await http.post(`/shipment/${pod.public_id}/pod`, { received_by: received, note }); toast.success("Bukti terima dikonfirmasi"); setPod(null); setReceived(""); setNote(""); await load(); }
    catch (e) { toast.error(e.response?.data?.detail || "Gagal"); }
    finally { setBusy(false); }
  };

  const openEvidence = async (s) => {
    setEv(s); setEvList([]); setEvLoading(true);
    try { const { data } = await http.get(`/shipment/${s.public_id}/evidence`); setEvList(data.items || []); setGeoVisible(!!data.geo_visible); }
    catch (e) { toast.error(e.response?.data?.detail || "Gagal memuat bukti"); }
    finally { setEvLoading(false); }
  };
  const getPosition = () => new Promise((resolve) => {
    if (!navigator.geolocation) { resolve(null); return; }
    navigator.geolocation.getCurrentPosition(
      (p) => resolve(p),
      () => resolve(null),
      { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 },
    );
  });

  const uploadEvidence = async (file) => {
    if (!file || !ev) return;
    setEvBusy(true);
    try {
      const pos = await getPosition();
      const fd = new FormData();
      fd.append("file", file);
      fd.append("captured_at", new Date().toISOString());
      if (pos) {
        fd.append("latitude", pos.coords.latitude);
        fd.append("longitude", pos.coords.longitude);
        if (pos.coords.accuracy != null) fd.append("accuracy_m", Math.round(pos.coords.accuracy));
      }
      await http.post(`/shipment/${ev.public_id}/evidence`, fd, { headers: { "Content-Type": "multipart/form-data" } });
      toast.success(pos ? "Bukti digital terunggah — ter-hash & bergeotag" : "Bukti digital terunggah & ter-hash (lokasi perangkat tidak tersedia)");
      const { data } = await http.get(`/shipment/${ev.public_id}/evidence`);
      setEvList(data.items || []);
      setGeoVisible(!!data.geo_visible);
    } catch (e) { toast.error(e.response?.data?.detail || "Unggah gagal"); }
    finally { setEvBusy(false); }
  };

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-distribusi">
      <PageHeader overline="Rantai Respons" title="Distribusi"
        subtitle="Pengiriman, pelacakan status, dan bukti terima (POD). Alur: PLANNED → IN_TRANSIT → DELIVERED → CONFIRMED."
        right={canManage && approvedAllocs.length > 0 && (
          <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" onClick={() => { setAllocId(approvedAllocs[0].public_id); setCreateOpen(true); }} data-testid="create-shipment-btn">
            <Plus size={16} className="mr-1" /> Buat Pengiriman
          </Button>
        )} />

      {rows === null ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat…</div> : (
        <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
          <table className="w-full text-sm min-w-[640px] md:min-w-0">
            <thead><tr className="bg-slate-50 border-b border-slate-200">
              {["No.", "Asal Gudang", "Tujuan", "Muatan", "Status", "Penerima", "Aksi"].map((h) => (
                <th key={h} className="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>))}
            </tr></thead>
            <tbody>
              {rows.map((s) => (
                <tr key={s.public_id} className="border-b border-slate-100 last:border-0 hover:bg-slate-50" data-testid={`shipment-row-${s.public_id}`}>
                  <td className="px-4 py-3 font-mono text-xs">{s.public_id}</td>
                  <td className="px-4 py-3">{s.from_warehouse_name}</td>
                  <td className="px-4 py-3"><RegionText code={s.dest_region} name={s.dest_region_name} /></td>
                  <td className="px-4 py-3 text-xs">{s.lines.map((l) => `${l.item_name}×${l.qty}`).join(", ")}</td>
                  <td className="px-4 py-3"><StatusBadge value={s.status} testid={`shipment-status-${s.public_id}`} /></td>
                  <td className="px-4 py-3 text-xs text-slate-500">{s.received_by || "—"}</td>
                  <td className="px-4 py-3">
                    <div className="flex gap-1">
                      {canManage && s.status === "PLANNED" && (
                        <Button size="sm" variant="outline" className="h-7 px-2" data-testid={`dispatch-btn-${s.public_id}`} onClick={() => act(s.public_id, "dispatch")}>
                          <Truck size={13} className="mr-1" /> Berangkatkan
                        </Button>
                      )}
                      {canManage && s.status === "IN_TRANSIT" && (
                        <Button size="sm" variant="outline" className="h-7 px-2" data-testid={`deliver-btn-${s.public_id}`} onClick={() => act(s.public_id, "deliver")}>
                          <PackageCheck size={13} className="mr-1" /> Tiba
                        </Button>
                      )}
                      {canDeliver && s.status === "DELIVERED" && (
                        <Button size="sm" className="h-7 px-2 bg-emerald-600 hover:bg-emerald-700 text-white" data-testid={`pod-btn-${s.public_id}`} onClick={() => { setPod(s); setReceived(""); setNote(""); }}>
                          <ClipboardCheck size={13} className="mr-1" /> Bukti Terima
                        </Button>
                      )}
                      {(s.status === "DELIVERED" || s.status === "CONFIRMED") && (
                        <Button size="sm" variant="outline" className="h-7 px-2 text-[#1E3E62] border-[#1E3E62]/30" data-testid={`evidence-btn-${s.public_id}`} onClick={() => openEvidence(s)}>
                          <Paperclip size={13} className="mr-1" /> Bukti Digital
                        </Button>
                      )}
                    </div>
                  </td>
                </tr>
              ))}
              {rows.length === 0 && <tr><td colSpan={7} className="px-4 py-8 text-center text-slate-400">Belum ada pengiriman pada cakupan Anda</td></tr>}
            </tbody>
          </table>
        </div>
      )}

      {/* Create shipment */}
      <Dialog open={createOpen} onOpenChange={setCreateOpen}>
        <DialogContent className="bg-white" data-testid="create-shipment-dialog">
          <DialogHeader><DialogTitle>Buat Pengiriman dari Alokasi</DialogTitle></DialogHeader>
          <div>
            <label className="text-xs font-semibold text-slate-500">Alokasi Disetujui</label>
            <select className="w-full h-10 rounded-md border border-slate-200 px-3 text-sm bg-white" value={allocId} onChange={(e) => setAllocId(e.target.value)} data-testid="shipment-alloc-select">
              {approvedAllocs.map((a) => <option key={a.public_id} value={a.public_id}>{a.public_id} · {a.source_warehouse_name}</option>)}
            </select>
          </div>
          <DialogFooter>
            <Button variant="outline" onClick={() => setCreateOpen(false)}>Batal</Button>
            <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" disabled={busy} onClick={createShipment} data-testid="shipment-submit">
              {busy && <Loader2 size={14} className="animate-spin mr-2" />} Buat
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>

      {/* POD */}
      <Dialog open={!!pod} onOpenChange={(o) => !o && setPod(null)}>
        <DialogContent className="bg-white" data-testid="pod-dialog">
          <DialogHeader><DialogTitle className="flex items-center gap-2"><ClipboardCheck size={18} /> Bukti Terima — {pod?.public_id}</DialogTitle></DialogHeader>
          <div className="space-y-3">
            <Input placeholder="Nama penerima" value={received} onChange={(e) => setReceived(e.target.value)} data-testid="pod-received-input" />
            <Input placeholder="Catatan (opsional)" value={note} onChange={(e) => setNote(e.target.value)} data-testid="pod-note-input" />
          </div>
          <DialogFooter>
            <Button variant="outline" onClick={() => setPod(null)}>Batal</Button>
            <Button className="bg-emerald-600 hover:bg-emerald-700 text-white" disabled={busy} onClick={submitPod} data-testid="pod-submit">
              {busy && <Loader2 size={14} className="animate-spin mr-2" />} Konfirmasi
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
      {/* Evidence (D19) */}
      <Dialog open={!!ev} onOpenChange={(o) => !o && setEv(null)}>
        <DialogContent className="bg-white max-w-lg" data-testid="evidence-dialog">
          <DialogHeader><DialogTitle className="flex items-center gap-2"><ShieldCheck size={18} /> Bukti Digital — {ev?.public_id}</DialogTitle></DialogHeader>
          <div className="space-y-3">
            <div className="text-xs text-slate-500">Arsip bukti (foto/PDF) untuk pengiriman ini. Setiap berkas disimpan dengan hash SHA-256 untuk keutuhan (tamper-evident). Maks 10MB — JPG, PNG, WEBP, atau PDF.</div>
            {canDeliver && (
              <label className="flex items-center justify-center gap-2 rounded-md border-2 border-dashed border-slate-300 px-4 py-6 cursor-pointer hover:border-[#1E3E62] text-sm text-slate-600" data-testid="evidence-dropzone">
                {evBusy ? <Loader2 size={16} className="animate-spin" /> : <UploadCloud size={16} />}
                {evBusy ? "Mengunggah…" : "Pilih berkas untuk diunggah"}
                <input type="file" className="hidden" accept="image/jpeg,image/png,image/webp,application/pdf" disabled={evBusy}
                  data-testid="evidence-file-input"
                  onChange={(e) => { const f = e.target.files?.[0]; e.target.value = ""; uploadEvidence(f); }} />
              </label>
            )}
            <div className="rounded-md border border-slate-200 overflow-hidden" data-testid="evidence-list">
              {evLoading ? <div className="flex items-center text-slate-400 p-4 text-sm"><Loader2 className="animate-spin mr-2" size={15} /> Memuat…</div> : (
                <table className="w-full text-sm min-w-[640px] md:min-w-0">
                  <thead><tr className="bg-slate-50 border-b border-slate-200">
                    {["Dokumen", "Berkas", "Hash (SHA-256)", "Geotag", ""].map((h) => <th key={h} className="text-left px-3 py-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
                  </tr></thead>
                  <tbody>
                    {evList.map((d) => (
                      <tr key={d.public_id} className="border-b border-slate-100 last:border-0" data-testid={`evidence-row-${d.public_id}`}>
                        <td className="px-3 py-2 font-mono text-xs">{d.public_id}</td>
                        <td className="px-3 py-2 text-xs text-slate-600">{d.filename}<span className="block text-[10px] text-slate-400">{Math.round((d.size || 0) / 1024)} KB · {d.uploaded_by}</span></td>
                        <td className="px-3 py-2 font-mono text-[10px] text-slate-500" title={d.sha256}>{d.sha256?.slice(0, 16)}…</td>
                        <td className="px-3 py-2" data-testid={`evidence-geo-${d.public_id}`}>
                          {!d.geo?.present ? (
                            <span className="inline-flex items-center gap-1 text-[10px] text-slate-400"><MapPinOff size={11} /> Tanpa lokasi</span>
                          ) : d.geo?.redacted || !geoVisible ? (
                            <span className="inline-flex items-center gap-1 text-[10px] text-amber-600 font-semibold" title="Koordinat disembunyikan (butuh izin evidence.geo.view)"><MapPin size={11} /> Terkunci</span>
                          ) : (
                            <span className="inline-flex flex-col text-[10px] text-emerald-700 font-mono leading-tight" title={`Sumber ${d.geo.source} · ${d.geo.captured_at}`}>
                              <span className="inline-flex items-center gap-1"><MapPin size={11} /> {Number(d.geo.latitude).toFixed(5)}, {Number(d.geo.longitude).toFixed(5)}</span>
                              <span className="text-slate-400">{d.geo.accuracy_m != null ? `±${d.geo.accuracy_m}m · ` : ""}{d.geo.source}</span>
                            </span>
                          )}
                        </td>
                        <td className="px-3 py-2"><a href={`${API}/documents/${d.public_id}/download`} target="_blank" rel="noreferrer" className="text-[#1E3E62] text-xs font-semibold underline" data-testid={`evidence-download-${d.public_id}`}>Unduh</a></td>
                      </tr>
                    ))}
                    {evList.length === 0 && <tr><td colSpan={5} className="px-3 py-5 text-center text-slate-400 text-sm">Belum ada bukti digital terlampir</td></tr>}
                  </tbody>
                </table>
              )}
            </div>
          </div>
          <DialogFooter>
            <Button variant="outline" onClick={() => setEv(null)}>Tutup</Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}
