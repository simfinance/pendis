import { useEffect, useState } from "react";
import { http } from "@/lib/api";
import { PageHeader } from "@/components/PageHeader";
import { Loader2 } from "lucide-react";

export default function AuditPage() {
  const [rows, setRows] = useState(null);

  useEffect(() => {
    http.get("/audit").then(({ data }) => setRows(data.items || [])).catch(() => setRows([]));
  }, []);

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-audit">
      <PageHeader overline="Tata Kelola" title="Audit Trail"
        subtitle="Jejak audit append-only untuk seluruh aksi berdampak. Rantai hash tamper-evident & ekspor WORM dijadwalkan pada Fase 6." />

      {rows === null ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat…</div> : (
        <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
          <table className="w-full text-sm min-w-[640px] md:min-w-0">
            <thead><tr className="bg-slate-50 border-b border-slate-200">
              {["#", "Waktu (UTC)", "Aktor", "Kluster", "Aksi", "Entitas"].map((h) => <th key={h} className="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
            </tr></thead>
            <tbody>{rows.map((r, i) => (
              <tr key={i} className="border-b border-slate-100 last:border-0 hover:bg-slate-50" data-testid={`audit-row-${i}`}>
                <td className="px-4 py-3 font-mono text-xs text-slate-400">{r.seq}</td>
                <td className="px-4 py-3 font-mono text-xs text-slate-500">{r.at}</td>
                <td className="px-4 py-3 text-slate-600">{r.actor_email}</td>
                <td className="px-4 py-3"><span className="text-xs font-semibold">{r.cluster}</span></td>
                <td className="px-4 py-3"><span className="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-mono">{r.action}</span></td>
                <td className="px-4 py-3 text-xs text-slate-500">{r.entity || "—"}</td>
              </tr>
            ))}{rows.length === 0 && <tr><td colSpan={6} className="px-4 py-8 text-center text-slate-400">Belum ada entri audit</td></tr>}</tbody>
          </table>
        </div>
      )}
    </div>
  );
}
