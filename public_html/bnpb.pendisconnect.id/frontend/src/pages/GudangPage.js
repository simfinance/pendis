import { useEffect, useMemo, useState } from "react";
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
import { Loader2, ArrowDownToLine, ArrowUpFromLine, History } from "lucide-react";

export default function GudangPage() {
  const { user } = useAuth();
  const canWrite = user?.permissions?.includes("inventory.write");
  const [warehouses, setWarehouses] = useState([]);
  const [selected, setSelected] = useState(null);
  const [balances, setBalances] = useState([]);
  const [txns, setTxns] = useState([]);
  const [loading, setLoading] = useState(true);
  const [dialog, setDialog] = useState(null); // {type:'IN'|'OUT', row}
  const [qty, setQty] = useState("");
  const [note, setNote] = useState("");
  const [busy, setBusy] = useState(false);

  const loadWarehouses = async () => {
    const { data } = await http.get("/resources/warehouses");
    setWarehouses(data.items || []);
    setLoading(false);
    if (data.items?.length && !selected) setSelected(data.items[0].public_id);
  };
  useEffect(() => { loadWarehouses(); /* eslint-disable-next-line */ }, []);

  const loadDetail = async (wid) => {
    const [b, t] = await Promise.all([
      http.get(`/stock/balances?warehouse_id=${wid}`).then((r) => r.data.items),
      http.get(`/stock/transactions?warehouse_id=${wid}`).then((r) => r.data.items),
    ]);
    setBalances(b); setTxns(t);
  };
  useEffect(() => { if (selected) loadDetail(selected); }, [selected]);

  const currentWh = useMemo(() => warehouses.find((w) => w.public_id === selected), [warehouses, selected]);

  const submitTx = async () => {
    const n = parseInt(qty, 10);
    if (!n || n <= 0) { toast.error("Jumlah harus lebih dari 0"); return; }
    setBusy(true);
    try {
      const url = dialog.type === "IN" ? "/stock/in" : "/stock/out";
      await http.post(url, { warehouse_id: selected, item_sku: dialog.row.item_sku, qty: n, note });
      toast.success(`Stok ${dialog.type === "IN" ? "masuk" : "keluar"} tercatat: ${n} ${dialog.row.uom} ${dialog.row.item_name}`);
      setDialog(null); setQty(""); setNote("");
      await loadDetail(selected);
    } catch (e) {
      toast.error(e.response?.data?.detail || "Transaksi gagal");
    } finally { setBusy(false); }
  };

  if (loading) return <div className="flex items-center justify-center h-full text-slate-400"><Loader2 className="animate-spin mr-2" /> Memuat gudang…</div>;

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-gudang">
      <PageHeader overline="Sumber Daya Logistik" title="Gudang & Depo Nasional"
        subtitle="Registri gudang, saldo stok langsung, transaksi masuk/keluar dengan integritas atomik, dan riwayat pergerakan." />
      <div className="grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-5">
        {/* warehouse list */}
        <div className="space-y-2" data-testid="warehouse-list">
          {warehouses.map((w) => (
            <button key={w.public_id} onClick={() => setSelected(w.public_id)}
              data-testid={`warehouse-item-${w.public_id}`}
              className={`w-full text-left p-3 rounded-lg border transition-colors ${selected === w.public_id ? "border-[#1E3E62] bg-[#1E3E62] text-white" : "border-slate-200 bg-white hover:bg-slate-50"}`}>
              <div className="flex items-center justify-between">
                <span className="font-semibold text-sm">{w.name}</span>
                <StatusBadge value={w.status} />
              </div>
              <div className={`text-xs mt-1 ${selected === w.public_id ? "text-slate-200" : "text-slate-500"}`}>
                {w.public_id} · Kesiapan {w.readiness}%
              </div>
            </button>
          ))}
        </div>

        {/* detail */}
        <div className="space-y-6">
          <div>
            <div className="flex items-center justify-between mb-2">
              <h3 className="font-[Outfit] font-semibold text-slate-800">Saldo Stok — {currentWh?.name}</h3>
              {!canWrite && <span className="text-xs text-slate-400">Hanya baca (peran Anda)</span>}
            </div>
            <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
              <table className="w-full text-sm min-w-[640px] md:min-w-0">
                <thead><tr className="bg-slate-50 border-b border-slate-200">
                  {["Komoditas", "Tersedia", "Dicadangkan", "Standar", "Pemenuhan", canWrite ? "Aksi" : ""].filter(Boolean).map((h) => (
                    <th key={h} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>))}
                </tr></thead>
                <tbody>
                  {balances.map((b) => (
                    <tr key={b.item_sku} className="border-b border-slate-100 last:border-0" data-testid={`balance-row-${b.item_sku}`}>
                      <td className="px-4 py-2.5"><div className="font-medium">{b.item_name}</div><div className="text-xs text-slate-400">{b.uom}</div></td>
                      <td className="px-4 py-2.5 font-mono" data-testid={`balance-onhand-${b.item_sku}`}>{b.qty_available}</td>
                      <td className="px-4 py-2.5 font-mono text-amber-600">{b.qty_reserved}</td>
                      <td className="px-4 py-2.5 font-mono text-slate-500">{b.standard}</td>
                      <td className="px-4 py-2.5 w-40">
                        <div className="flex items-center gap-2">
                          <div className="flex-1 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                            <div className="h-full rounded-full" style={{ width: `${b.fulfillment_pct}%`, background: b.fulfillment_pct >= 75 ? "#10B981" : b.fulfillment_pct >= 40 ? "#FF6500" : "#EF4444" }} />
                          </div>
                          <span className="text-xs text-slate-500 w-9">{b.fulfillment_pct}%</span>
                        </div>
                      </td>
                      {canWrite && (
                        <td className="px-4 py-2.5">
                          <div className="flex gap-1">
                            <Button size="sm" variant="outline" className="h-7 px-2 text-emerald-700 border-emerald-200" data-testid={`stock-in-btn-${b.item_sku}`}
                              onClick={() => { setDialog({ type: "IN", row: b }); setQty(""); setNote(""); }}>
                              <ArrowDownToLine size={13} className="mr-1" /> Masuk
                            </Button>
                            <Button size="sm" variant="outline" className="h-7 px-2 text-red-700 border-red-200" data-testid={`stock-out-btn-${b.item_sku}`}
                              onClick={() => { setDialog({ type: "OUT", row: b }); setQty(""); setNote(""); }}>
                              <ArrowUpFromLine size={13} className="mr-1" /> Keluar
                            </Button>
                          </div>
                        </td>
                      )}
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>

          <div>
            <h3 className="font-[Outfit] font-semibold text-slate-800 mb-2 flex items-center gap-2"><History size={16} /> Riwayat Pergerakan Stok</h3>
            <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto max-h-80 overflow-y-auto" data-testid="txn-history">
              <table className="w-full text-sm min-w-[640px] md:min-w-0">
                <thead className="sticky top-0"><tr className="bg-slate-50 border-b border-slate-200">
                  {["Waktu", "Jenis", "Komoditas", "Jumlah", "Sisa", "Oleh"].map((h) => (
                    <th key={h} className="text-left px-4 py-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>))}
                </tr></thead>
                <tbody>
                  {txns.length === 0 ? <tr><td colSpan={6} className="px-4 py-6 text-center text-slate-400">Belum ada pergerakan</td></tr> :
                    txns.map((t) => (
                      <tr key={t.public_id} className="border-b border-slate-100 last:border-0">
                        <td className="px-4 py-2 font-mono text-xs text-slate-400">{(t.at || "").slice(0, 19).replace("T", " ")}</td>
                        <td className="px-4 py-2"><StatusBadge value={t.type === "IN" ? "APPROVED" : t.type === "OUT" ? "REJECTED" : "PROPOSED"} testid={`tx-type-${t.public_id}`} /><span className="ml-1 text-xs">{t.type}</span></td>
                        <td className="px-4 py-2">{t.item_name}</td>
                        <td className="px-4 py-2 font-mono">{t.qty}</td>
                        <td className="px-4 py-2 font-mono text-slate-500">{t.qty_after}</td>
                        <td className="px-4 py-2 text-xs text-slate-500">{t.actor_email}</td>
                      </tr>
                    ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <Dialog open={!!dialog} onOpenChange={(o) => !o && setDialog(null)}>
        <DialogContent className="bg-white" data-testid="stock-tx-dialog">
          <DialogHeader>
            <DialogTitle>{dialog?.type === "IN" ? "Stok Masuk" : "Stok Keluar"} — {dialog?.row?.item_name}</DialogTitle>
          </DialogHeader>
          <div className="space-y-3">
            <div className="text-sm text-slate-500">Gudang: <b>{currentWh?.name}</b> · Tersedia saat ini: <b>{dialog?.row?.qty_available} {dialog?.row?.uom}</b></div>
            <Input type="number" placeholder="Jumlah" value={qty} onChange={(e) => setQty(e.target.value)} data-testid="stock-qty-input" />
            <Input placeholder="Catatan (opsional)" value={note} onChange={(e) => setNote(e.target.value)} data-testid="stock-note-input" />
          </div>
          <DialogFooter>
            <Button variant="outline" onClick={() => setDialog(null)}>Batal</Button>
            <Button className="bg-[#D4AF37] hover:bg-[#C49B22] text-[#0A1F44]" disabled={busy} onClick={submitTx} data-testid="stock-tx-submit">
              {busy && <Loader2 size={14} className="animate-spin mr-2" />} Simpan
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}
