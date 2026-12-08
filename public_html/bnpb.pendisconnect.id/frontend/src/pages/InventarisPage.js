import { useEffect, useState } from "react";
import { http } from "@/lib/api";
import { PageHeader } from "@/components/PageHeader";
import { useRegions } from "@/context/RegionContext";
import { Loader2 } from "lucide-react";

export default function InventarisPage() {
  const { regionName } = useRegions();
  const [rows, setRows] = useState(null);

  useEffect(() => {
    http.get("/stock/balances").then(({ data }) => setRows(data.items || [])).catch(() => setRows([]));
  }, []);

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-inventaris">
      <PageHeader overline="Sumber Daya Logistik" title="Inventaris"
        subtitle="Ketersediaan stok langsung di seluruh gudang pada cakupan Anda, terhadap standar logistik nasional." />
      {rows === null ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat…</div> : (
        <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
          <table className="w-full text-sm min-w-[640px] md:min-w-0">
            <thead><tr className="bg-slate-50 border-b border-slate-200">
              {["Gudang", "Komoditas", "Tersedia", "Dicadangkan", "Standar", "Pemenuhan"].map((h) => (
                <th key={h} className="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>))}
            </tr></thead>
            <tbody>
              {rows.map((b, i) => (
                <tr key={i} className="border-b border-slate-100 last:border-0 hover:bg-slate-50" data-testid={`inv-row-${i}`}>
                  <td className="px-4 py-3"><div className="font-medium">{b.warehouse_name}</div><div className="text-xs text-slate-400">{b.region_name || regionName(b.region_code)} · Kode {b.region_code}</div></td>
                  <td className="px-4 py-3">{b.item_name} <span className="text-xs text-slate-400">/ {b.uom}</span></td>
                  <td className="px-4 py-3 font-mono">{b.qty_available}</td>
                  <td className="px-4 py-3 font-mono text-amber-600">{b.qty_reserved}</td>
                  <td className="px-4 py-3 font-mono text-slate-500">{b.standard}</td>
                  <td className="px-4 py-3 w-48">
                    <div className="flex items-center gap-2">
                      <div className="flex-1 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div className="h-full rounded-full" style={{ width: `${b.fulfillment_pct}%`, background: b.fulfillment_pct >= 75 ? "#10B981" : b.fulfillment_pct >= 40 ? "#FF6500" : "#EF4444" }} />
                      </div>
                      <span className="text-xs text-slate-500 w-9">{b.fulfillment_pct}%</span>
                    </div>
                  </td>
                </tr>
              ))}
              {rows.length === 0 && <tr><td colSpan={6} className="px-4 py-8 text-center text-slate-400">Tidak ada data pada cakupan Anda</td></tr>}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
}
