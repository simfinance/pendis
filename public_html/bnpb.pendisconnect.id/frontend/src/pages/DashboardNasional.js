import { useEffect, useState } from "react";
import { http } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";
import { PageHeader } from "@/components/PageHeader";
import { RegionText } from "@/context/RegionContext";
import { RegionLogisticsPanel } from "@/components/RegionLogisticsPanel";
import { DemoBadge } from "@/components/DemoBadge";
import { CLUSTER_LABELS, DECISION_LABELS } from "@/lib/labels";
import {
  RadialBarChart, RadialBar, PolarAngleAxis, ResponsiveContainer,
  BarChart, Bar, XAxis, YAxis, Tooltip, Cell,
} from "recharts";
import {
  Siren, PackageX, Boxes, Truck, Warehouse as WH, Route as RouteIcon,
  AlertTriangle, ShieldCheck, ArrowRight, Loader2, ChevronRight, MapPin,
} from "lucide-react";

const KPI_DEFS = [
  { key: "active_disasters_count", label: "Bencana Aktif", icon: Siren, accent: "#EF4444", suffix: "" },
  { key: "critical_shortages_count", label: "Kekurangan Kritis", icon: PackageX, accent: "#F59E0B", suffix: "" },
  { key: "inventory_availability_pct", label: "Ketersediaan Inventaris", icon: Boxes, accent: "#10B981", suffix: "%" },
  { key: "equipment_readiness_pct", label: "Kesiapan Peralatan", icon: Truck, accent: "#3B82F6", suffix: "%" },
  { key: "warehouse_readiness_pct", label: "Kesiapan Gudang", icon: WH, accent: "#6366F1", suffix: "%" },
  { key: "active_distributions", label: "Distribusi Aktif", icon: RouteIcon, accent: "#0EA5E9", suffix: "" },
  { key: "critical_risks_count", label: "Risiko Kritis", icon: AlertTriangle, accent: "#F97316", suffix: "" },
  { key: "nlri_score", label: "Indeks Resiliensi (NLRI)", icon: ShieldCheck, accent: "#C9A227", suffix: "/100" },
];

function KpiCard({ def, value }) {
  const I = def.icon;
  return (
    <div className="bg-white rounded-lg border border-slate-200 p-4 flex flex-col" data-testid={`kpi-${def.key}`}
      style={{ borderLeft: `4px solid ${def.accent}` }}>
      <div className="flex items-center justify-between">
        <span className="text-[11px] font-semibold tracking-wide uppercase text-slate-500">{def.label}</span>
        <I size={16} style={{ color: def.accent }} />
      </div>
      <div className="mt-3 font-[Outfit] text-3xl font-bold text-slate-900">
        {value}<span className="text-base text-slate-400 font-semibold">{def.suffix}</span>
      </div>
    </div>
  );
}

function SectionTitle({ tone, title, sub }) {
  const tones = {
    know: "text-slate-900 border-slate-300",
    decide: "text-[#C2410C] border-[#FDBA74]",
    do: "text-[#1E3E62] border-[#2D547F]",
  };
  return (
    <div className={`border-l-4 pl-3 mb-4 ${tones[tone]}`}>
      <h2 className="font-[Outfit] text-lg font-bold">{title}</h2>
      <p className="text-xs text-slate-500">{sub}</p>
    </div>
  );
}

function MiniTable({ columns, rows, empty, testid, onRowClick, rowTestId }) {
  return (
    <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto" data-testid={testid}>
      <table className="w-full text-sm min-w-[640px] md:min-w-0">
        <thead>
          <tr className="bg-slate-50 border-b border-slate-200">
            {columns.map((c) => (
              <th key={c.key} className="text-left px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{c.label}</th>
            ))}
          </tr>
        </thead>
        <tbody>
          {rows.length === 0 ? (
            <tr><td colSpan={columns.length} className="px-4 py-6 text-center text-slate-400 text-sm">{empty}</td></tr>
          ) : rows.map((r, i) => (
            <tr key={i}
              data-testid={rowTestId ? `${rowTestId}-${i}` : undefined}
              onClick={onRowClick ? () => onRowClick(r) : undefined}
              onKeyDown={onRowClick ? (e) => { if (e.key === "Enter") onRowClick(r); } : undefined}
              tabIndex={onRowClick ? 0 : undefined}
              role={onRowClick ? "button" : undefined}
              title={onRowClick ? "Klik untuk melihat kondisi logistik wilayah terdampak" : undefined}
              className={`border-b border-slate-100 last:border-0 hover:bg-slate-50 ${
                onRowClick ? "cursor-pointer focus:bg-slate-50 focus:outline-none" : ""}`}>
              {columns.map((c) => (
                <td key={c.key} className="px-4 py-2.5 text-slate-700">{c.render ? c.render(r) : r[c.key]}</td>
              ))}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

const SEV = { CRITICAL: "bg-red-100 text-red-700", HIGH: "bg-orange-100 text-orange-700", WARNING: "bg-amber-100 text-amber-700", INFO: "bg-slate-100 text-slate-600" };
function Sev({ v }) { return <span className={`px-2 py-0.5 rounded text-xs font-semibold ${SEV[v] || SEV.INFO}`}>{v}</span>; }

export default function DashboardNasional() {
  const { user } = useAuth();
  const [data, setData] = useState(null);
  // drilldown: a disaster row (or any row carrying a region) opens the
  // logistics condition of the affected region
  const [drill, setDrill] = useState(null);   // {eventId} | {regionCode}
  const openEvent = (r) => r?.public_id && setDrill({ eventId: r.public_id });
  const openRegion = (code) => code && setDrill({ regionCode: code });

  useEffect(() => {
    http.get("/dashboard/national").then(({ data }) => setData(data)).catch(() => {});
  }, []);

  if (!data) {
    return <div className="flex items-center justify-center h-full text-slate-400"><Loader2 className="animate-spin mr-2" /> Memuat gambaran nasional…</div>;
  }

  const nlri = data.kpis.nlri_score;
  const gauge = [{ name: "NLRI", value: nlri, fill: "#C9A227" }];
  const dims = (data.nlri_dimensions || []).map((d) => ({ name: d.dimension, score: d.score }));

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="dashboard-nasional">
      <PageHeader
        overline={`Kluster ${user?.cluster} · ${CLUSTER_LABELS[user?.cluster]} · Tingkat ${DECISION_LABELS[user?.decision_level]}`}
        title="Dashboard Nasional"
        subtitle={`Gambaran logistik & peralatan kebencanaan — cakupan: ${data.scope_label}. Menjawab: apa yang perlu saya ketahui, putuskan, dan lakukan.`}
      />

      {/* KNOW */}
      <SectionTitle tone="know" title="Apa yang perlu saya KETAHUI?" sub="Ringkasan indikator nasional & pengecualian" />
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        {KPI_DEFS.map((def) => <KpiCard key={def.key} def={def} value={data.kpis[def.key]} />)}
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-8">
        <div className="lg:col-span-2">
          <div className="mb-2 flex items-center justify-between">
            <span className="text-xs font-semibold text-slate-500">
              Bencana Aktif &amp; Wilayah Terdampak
            </span>
            <span className="flex items-center gap-1 text-[10px] font-semibold uppercase tracking-wide text-[#8a6d1f]">
              <MapPin size={11} /> klik baris untuk kondisi logistik
            </span>
          </div>
          <MiniTable testid="table-active-events" rowTestId="event-row" onRowClick={openEvent}
            columns={[
              { key: "name", label: "Kejadian", render: (r) => (
                <span className="flex flex-col leading-tight">
                  <span className="font-semibold text-slate-800">{r.name}</span>
                  <span className="font-mono text-[10px] text-slate-400">{r.public_id}</span>
                </span>
              ) },
              { key: "type", label: "Jenis" },
              { key: "region_code", label: "Wilayah Terdampak", render: (r) => <RegionText code={r.region_code} name={r.region_name} /> },
              { key: "severity", label: "Tingkat", render: (r) => <Sev v={r.severity} /> },
              { key: "go", label: "Kondisi Logistik", render: () => (
                <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#1E3E62]">
                  Lihat <ChevronRight size={13} />
                </span>
              ) },
            ]}
            rows={data.know.active_events} empty="Tidak ada bencana aktif pada cakupan Anda" />
        </div>
        <div>
          <div className="mb-2 text-xs font-semibold text-slate-500">Peringatan Terbuka</div>
          <MiniTable testid="table-open-alerts" rowTestId="alert-row"
            onRowClick={(r) => openRegion(r.region_code)}
            columns={[
              { key: "severity", label: "Tingkat", render: (r) => <Sev v={r.severity} /> },
              { key: "message", label: "Keterangan", render: (r) => (
                <span className="flex flex-col leading-tight">
                  <span className="text-slate-700">{r.message}</span>
                  <span className="text-[10px] text-slate-400">{r.region_name || r.region_code}</span>
                </span>
              ) },
            ]}
            rows={data.know.open_alerts} empty="Tidak ada peringatan terbuka" />
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-8">
        <div className="bg-white rounded-lg border border-slate-200 p-5">
          <div className="flex items-center justify-between mb-2">
            <span className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Indeks Resiliensi Logistik Nasional</span>
            <DemoBadge />
          </div>
          <div className="relative">
            <ResponsiveContainer width="100%" height={180}>
              <RadialBarChart innerRadius="72%" outerRadius="100%" data={gauge} startAngle={210} endAngle={-30}>
                <PolarAngleAxis type="number" domain={[0, 100]} tick={false} />
                <RadialBar background dataKey="value" cornerRadius={8} />
              </RadialBarChart>
            </ResponsiveContainer>
            <div className="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
              <span className="font-[Outfit] text-4xl font-bold text-slate-900">{nlri}</span>
              <span className="text-xs text-slate-400">dari 100</span>
            </div>
          </div>
        </div>
        <div className="lg:col-span-2 bg-white rounded-lg border border-slate-200 p-5">
          <div className="flex items-center justify-between mb-3">
            <span className="text-[11px] font-semibold uppercase tracking-wide text-slate-500">10 Dimensi NLRI</span>
            <DemoBadge />
          </div>
          <ResponsiveContainer width="100%" height={200}>
            <BarChart data={dims} layout="vertical" margin={{ left: 40, right: 16 }}>
              <XAxis type="number" domain={[0, 100]} hide />
              <YAxis type="category" dataKey="name" width={140} tick={{ fontSize: 10, fill: "#64748B" }} />
              <Tooltip cursor={{ fill: "#F1F5F9" }} />
              <Bar dataKey="score" radius={[0, 4, 4, 0]} barSize={12}>
                {dims.map((d, i) => <Cell key={i} fill={d.score >= 75 ? "#10B981" : d.score >= 65 ? "#FF6500" : "#EF4444"} />)}
              </Bar>
            </BarChart>
          </ResponsiveContainer>
        </div>
      </div>

      {/* DECIDE */}
      <SectionTitle tone="decide" title="Apa yang perlu saya PUTUSKAN?" sub="Kekurangan kritis & risiko yang menunggu keputusan berwenang" />
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
        <div>
          <div className="text-xs font-semibold text-slate-500 mb-2">Kekurangan Stok Kritis</div>
          <MiniTable testid="table-shortages" rowTestId="shortage-row"
            onRowClick={(r) => openRegion(r.region_code)}
            columns={[
              { key: "item", label: "Komoditas" },
              { key: "region_code", label: "Wilayah", render: (r) => <RegionText code={r.region_code} name={r.region_name} /> },
              { key: "qty_on_hand", label: "Tersedia" },
              { key: "standard", label: "Standar" },
              { key: "gap", label: "Pemenuhan", render: (r) => `${Math.round((r.qty_on_hand / r.standard) * 100)}%` },
            ]}
            rows={data.decide.critical_shortages} empty="Tidak ada kekurangan kritis pada cakupan Anda" />
        </div>
        <div>
          <div className="text-xs font-semibold text-slate-500 mb-2">Risiko Kritis Logistik</div>
          <MiniTable testid="table-risks"
            columns={[
              { key: "category", label: "Kategori" },
              { key: "note", label: "Keterangan" },
              { key: "score", label: "Skor", render: (r) => <Sev v={r.score >= 80 ? "CRITICAL" : "HIGH"} /> },
            ]}
            rows={data.decide.critical_risks} empty="Tidak ada risiko kritis pada cakupan Anda" />
        </div>
      </div>

      {/* DO */}
      <SectionTitle tone="do" title="Apa yang perlu saya LAKUKAN?" sub="Antrian tindakan: distribusi berjalan & gudang di bawah ambang" />
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div>
          <div className="text-xs font-semibold text-slate-500 mb-2">Distribusi Berjalan</div>
          <MiniTable testid="table-distributions" rowTestId="dist-row"
            onRowClick={(r) => openRegion(r.dest_region)}
            columns={[
              { key: "public_id", label: "No. Pengiriman" },
              { key: "from", label: "Asal Gudang" },
              { key: "dest_region", label: "Wilayah Tujuan", render: (r) => <RegionText code={r.dest_region} name={r.dest_region_name} /> },
              { key: "status", label: "Status", render: (r) => <span className="text-xs font-semibold">{r.status}</span> },
            ]}
            rows={data.do.distributions} empty="Tidak ada distribusi berjalan" />
        </div>
        <div>
          <div className="text-xs font-semibold text-slate-500 mb-2">Gudang Perlu Perhatian (&lt;75%)</div>
          <MiniTable testid="table-low-warehouses" rowTestId="low-wh-row"
            onRowClick={(r) => openRegion(r.region_code)}
            columns={[
              { key: "name", label: "Gudang" },
              { key: "region_code", label: "Wilayah", render: (r) => <RegionText code={r.region_code} name={r.region_name} /> },
              { key: "readiness", label: "Kesiapan", render: (r) => `${r.readiness}%` },
              { key: "status", label: "Status" },
            ]}
            rows={data.do.low_readiness_warehouses} empty="Semua gudang di atas ambang kesiapan" />
        </div>
      </div>

      <RegionLogisticsPanel
        open={!!drill}
        onOpenChange={(v) => { if (!v) setDrill(null); }}
        eventId={drill?.eventId}
        regionCode={drill?.regionCode}
      />

      <div className="mt-8 flex items-center gap-2 text-xs text-slate-400">
        <ArrowRight size={14} /> Hierarki informasi: Ringkasan → Detail → Analisis → Tindakan · Semua nilai adalah data DEMO.
      </div>
    </div>
  );
}
