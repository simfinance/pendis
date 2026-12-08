import { useEffect, useState } from "react";
import { http } from "@/lib/api";
import { PageHeader } from "@/components/PageHeader";
import { Loader2, Info } from "lucide-react";

// Generic scoped resource table page for Phase-1 module views.
export default function ResourcePage({ overline, title, subtitle, resource, columns, phaseNote }) {
  const [rows, setRows] = useState(null);

  useEffect(() => {
    if (!resource) { setRows([]); return; }
    http.get(`/resources/${resource}`).then(({ data }) => setRows(data.items || [])).catch(() => setRows([]));
  }, [resource]);

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid={`page-${resource || title}`}>
      <PageHeader overline={overline} title={title} subtitle={subtitle} />

      {phaseNote && (
        <div className="flex items-start gap-2 mb-6 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
          <Info size={16} className="mt-0.5 shrink-0" />
          <span>{phaseNote}</span>
        </div>
      )}

      {resource && (
        rows === null ? (
          <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat data…</div>
        ) : (
          <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
            <table className="w-full text-sm min-w-[640px] md:min-w-0">
              <thead>
                <tr className="bg-slate-50 border-b border-slate-200">
                  {columns.map((c) => (
                    <th key={c.key} className="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{c.label}</th>
                  ))}
                </tr>
              </thead>
              <tbody>
                {rows.length === 0 ? (
                  <tr><td colSpan={columns.length} className="px-4 py-8 text-center text-slate-400">Tidak ada data pada cakupan Anda</td></tr>
                ) : rows.map((r, i) => (
                  <tr key={i} className="border-b border-slate-100 last:border-0 hover:bg-slate-50" data-testid={`row-${resource}-${i}`}>
                    {columns.map((c) => (
                      <td key={c.key} className="px-4 py-3 text-slate-700">{c.render ? c.render(r) : r[c.key]}</td>
                    ))}
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )
      )}
    </div>
  );
}
