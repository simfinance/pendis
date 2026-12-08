import { useEffect, useState } from "react";
import { NavLink, useLocation } from "react-router-dom";
import { http } from "@/lib/api";
import { useMode } from "@/context/ModeContext";
import * as Icons from "lucide-react";

function Icon({ name, size = 17 }) {
  const C = Icons[name] || Icons.Circle;
  return <C size={size} />;
}

export function Sidebar({ mobileOpen = false, onNavigate }) {
  const { mode } = useMode();
  const [groups, setGroups] = useState([]);
  const location = useLocation();

  useEffect(() => {
    http.get(`/navigation?mode=${mode}`).then(({ data }) => setGroups(data.groups || [])).catch(() => {});
  }, [mode]);

  return (
    <aside
      className={`w-64 bg-white border-r border-slate-200 flex flex-col overflow-y-auto shrink-0 md:static md:translate-x-0 absolute inset-y-0 left-0 z-40 transition-transform duration-200 ${
        mobileOpen ? "translate-x-0" : "-translate-x-full"
      }`}
      data-testid="sidebar"
    >
      <nav className="py-4 px-3 space-y-5">
        {groups.map((g) => (
          <div key={g.group}>
            <div className="px-3 mb-1.5 text-[10px] font-semibold tracking-widest uppercase text-slate-400">
              {g.group}
            </div>
            <div className="space-y-0.5">
              {g.items.map((it) => {
                const active = location.pathname === it.route;
                return (
                  <NavLink
                    key={it.route}
                    to={it.route}
                    onClick={onNavigate}
                    data-testid={`nav-${it.route.replace("/", "")}`}
                    className={`flex items-center gap-3 px-3 py-2 rounded-md text-sm transition-colors ${
                      active
                        ? "bg-[#1E3E62] text-white font-semibold"
                        : "text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                    }`}
                  >
                    <Icon name={it.icon} />
                    <span className="flex-1">{it.label}</span>
                    {it.priority && (
                      <span className="w-1.5 h-1.5 rounded-full bg-[#A6821A]" title="Prioritas mode operasi" />
                    )}
                  </NavLink>
                );
              })}
            </div>
          </div>
        ))}
      </nav>
      <div className="mt-auto p-4 border-t border-slate-100 text-[10px] text-slate-400 leading-relaxed">
        WARLOG v1.0 · Fase 1 (Kerangka Platform)<br />Data ditandai DEMO
      </div>
    </aside>
  );
}
