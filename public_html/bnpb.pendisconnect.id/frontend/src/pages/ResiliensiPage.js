import { useEffect, useState } from "react";
import { http } from "@/lib/api";
import { PageHeader } from "@/components/PageHeader";
import { DemoBadge } from "@/components/DemoBadge";
import { Loader2, Activity } from "lucide-react";

export default function ResiliensiPage() {
  const [data, setData] = useState(null);

  useEffect(() => {
    http.get("/resilience/nlri").then(({ data }) => setData(data)).catch(() => setData({ index: 0, dimensions: [], inputs: {} }));
  }, []);

  const color = (s) => (s >= 75 ? "#10B981" : s >= 65 ? "#FF6500" : "#EF4444");

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-resiliensi">
      <PageHeader overline="Intelijen & Resiliensi" title="Resiliensi (NLRI)"
        subtitle="Indeks Resiliensi Logistik Nasional dihitung LANGSUNG dari stok, kesiapan gudang, kondisi peralatan, dan performa distribusi. Setiap skor dapat ditelusuri ke data sumber (explainable)." />

      {data === null ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Menghitung…</div> : (
        <>
          <div className="bg-white rounded-lg border border-slate-200 p-6 mb-6 flex items-center gap-6 flex-wrap">
            <div className="text-center">
              <div className="font-[Outfit] text-5xl font-bold text-[#A6821A]" data-testid="nlri-index">{data.index}</div>
              <div className="text-xs text-slate-400 mt-1">Indeks Nasional / 100</div>
            </div>
            <div className="flex-1 min-w-[240px] text-sm text-slate-500">
              <div className="flex items-center gap-2 text-emerald-600 font-semibold text-xs mb-1"><Activity size={14} /> DIHITUNG LANGSUNG (LIVE) <DemoBadge className="ml-1" /></div>
              Berdasarkan: {data.inputs?.warehouses ?? 0} gudang · {data.inputs?.balances ?? 0} saldo stok · {data.inputs?.equipment ?? 0} peralatan · {data.inputs?.shipments ?? 0} pengiriman · {data.inputs?.demands ?? 0} kebutuhan.
            </div>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            {data.dimensions.map((d) => (
              <div key={d.dimension} className="bg-white rounded-lg border border-slate-200 p-4" data-testid={`nlri-dim-${d.dimension.replace(/\s/g, "-").toLowerCase()}`}>
                <div className="flex items-center justify-between mb-2">
                  <span className="text-sm font-medium text-slate-700">{d.dimension}</span>
                  <span className="font-[Outfit] font-bold" style={{ color: color(d.score) }}>{d.score}</span>
                </div>
                <div className="h-2 rounded-full bg-slate-100 overflow-hidden">
                  <div className="h-full rounded-full" style={{ width: `${d.score}%`, background: color(d.score) }} />
                </div>
              </div>
            ))}
          </div>
        </>
      )}
    </div>
  );
}
