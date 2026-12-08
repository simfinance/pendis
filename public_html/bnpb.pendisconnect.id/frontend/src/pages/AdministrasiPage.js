import { useEffect, useState } from "react";
import { http } from "@/lib/api";
import { PageHeader } from "@/components/PageHeader";
import { CLUSTER_LABELS } from "@/lib/labels";
import { Loader2 } from "lucide-react";

export default function AdministrasiPage() {
  const [users, setUsers] = useState(null);

  useEffect(() => {
    http.get("/admin/users").then(({ data }) => setUsers(data.items || [])).catch(() => setUsers([]));
  }, []);

  return (
    <div className="p-6 lg:p-8 max-w-[1600px]" data-testid="page-administrasi">
      <PageHeader overline="Tata Kelola" title="Administrasi"
        subtitle="Manajemen pengguna, organisasi, peran (RBAC), cakupan organisasi & geografis. Manajemen master data penuh dijadwalkan pada fase berikutnya." />

      {users === null ? <div className="flex items-center text-slate-400 py-10"><Loader2 className="animate-spin mr-2" /> Memuat…</div> : (
        <div className="bg-white rounded-lg border border-slate-200 overflow-x-auto">
          <table className="w-full text-sm min-w-[640px] md:min-w-0">
            <thead><tr className="bg-slate-50 border-b border-slate-200">
              {["Nama", "Email", "Kluster", "Organisasi", "Cakupan Wilayah", "Status"].map((h) => <th key={h} className="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">{h}</th>)}
            </tr></thead>
            <tbody>{users.map((u, i) => (
              <tr key={i} className="border-b border-slate-100 last:border-0 hover:bg-slate-50" data-testid={`user-row-${i}`}>
                <td className="px-4 py-3 font-medium">{u.name}</td>
                <td className="px-4 py-3 font-mono text-xs text-slate-500">{u.email}</td>
                <td className="px-4 py-3"><span className="px-2 py-0.5 rounded bg-[#1E3E62] text-white text-xs font-semibold">{u.cluster}</span> <span className="text-xs text-slate-500 ml-1">{CLUSTER_LABELS[u.cluster]}</span></td>
                <td className="px-4 py-3 text-slate-600">{u.org_name}</td>
                <td className="px-4 py-3 text-slate-600">{u.geo_scope_label}</td>
                <td className="px-4 py-3">{u.is_superadmin ? <span className="text-xs font-semibold text-[#A6821A]">SUPERADMIN</span> : <span className="text-xs text-emerald-600">{u.status}</span>}</td>
              </tr>
            ))}</tbody>
          </table>
        </div>
      )}
    </div>
  );
}
