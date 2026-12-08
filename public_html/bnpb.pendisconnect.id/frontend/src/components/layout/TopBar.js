import { useState } from "react";
import { BrandLogo } from "@/components/BrandLogo";
import { NotificationBell } from "@/components/NotificationBell";
import { useAuth } from "@/context/AuthContext";
import { useMode, MODE_META } from "@/context/ModeContext";
import { CLUSTER_LABELS } from "@/lib/labels";
import { ChevronDown, LogOut, MapPin, Menu, User } from "lucide-react";
import {
  DropdownMenu, DropdownMenuTrigger, DropdownMenuContent,
  DropdownMenuItem, DropdownMenuLabel, DropdownMenuSeparator,
} from "@/components/ui/dropdown-menu";
import { toast } from "sonner";

const MODES = ["NORMAL", "ALERT", "DISASTER", "RECOVERY"];

export function TopBar({ onMenuClick }) {
  const { user, logout } = useAuth();
  const { mode, changeMode, canManageMode, meta } = useMode();
  const [busy, setBusy] = useState(false);

  const onModeChange = async (m) => {
    if (!canManageMode || m === mode) return;
    setBusy(true);
    try {
      await changeMode(m);
      toast.success(`Mode operasi diubah ke ${MODE_META[m].label}`);
    } catch (e) {
      toast.error(e.response?.data?.detail || "Gagal mengubah mode");
    } finally {
      setBusy(false);
    }
  };

  return (
    <header className="h-16 bg-[#0B192C] text-white border-b border-slate-800 flex items-center px-4 gap-4 shrink-0" data-testid="top-bar">
      <button
        onClick={onMenuClick}
        className="md:hidden p-2 -ml-1 rounded-md hover:bg-[#1E3E62] shrink-0"
        aria-label="Buka menu navigasi"
        data-testid="mobile-menu-toggle"
      >
        <Menu size={20} />
      </button>
      <BrandLogo size={40} showText />
      <div className="hidden lg:block h-8 w-px bg-slate-700 mx-1" />
      <div className="hidden lg:flex flex-col leading-tight">
        <span className="text-xs font-semibold tracking-wide text-slate-200">RESILIENCE WARLOG SYSTEM</span>
        <span className="text-[10px] uppercase tracking-widest text-slate-400">BNPB · Program 2026–2030</span>
      </div>

      {/* Operational mode selector */}
      <div className="ml-auto flex items-center gap-3">
        <NotificationBell />
        <DropdownMenu>
          <DropdownMenuTrigger asChild disabled={!canManageMode || busy}>
            <button
              className={`flex items-center gap-2 px-3 py-1.5 rounded-md border text-xs font-semibold ${meta.chip} ${canManageMode ? "cursor-pointer hover:opacity-90" : "cursor-default opacity-90"}`}
              data-testid="mode-selector-trigger"
            >
              <span className={`w-2 h-2 rounded-full ${meta.dot}`} />
              {meta.label}
              {canManageMode && <ChevronDown size={14} />}
            </button>
          </DropdownMenuTrigger>
          <DropdownMenuContent align="end" className="bg-white">
            <DropdownMenuLabel>Mode Operasi Nasional</DropdownMenuLabel>
            <DropdownMenuSeparator />
            {MODES.map((m) => (
              <DropdownMenuItem key={m} onClick={() => onModeChange(m)}
                className="cursor-pointer" data-testid={`mode-option-${m.toLowerCase()}`}>
                <span className={`w-2 h-2 rounded-full mr-2 ${MODE_META[m].dot}`} />
                {MODE_META[m].label}{m === mode && " ✓"}
              </DropdownMenuItem>
            ))}
          </DropdownMenuContent>
        </DropdownMenu>

        <div className="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-[#1E3E62] border border-slate-700 text-xs" data-testid="scope-indicator">
          <MapPin size={13} className="text-[#D4AF37]" />
          <span className="text-slate-100">Cakupan: {user?.geo_scope_label}</span>
        </div>

        <DropdownMenu>
          <DropdownMenuTrigger asChild>
            <button className="flex items-center gap-2 px-2 py-1.5 rounded-md hover:bg-[#1E3E62]" data-testid="user-menu-trigger">
              <div className="w-8 h-8 rounded-full bg-[#D4AF37] flex items-center justify-center text-[#0A1F44]">
                <User size={16} />
              </div>
              <div className="hidden md:flex flex-col items-start leading-tight">
                <span className="text-xs font-semibold">{user?.name}</span>
                <span className="text-[10px] text-slate-300">
                  {user?.cluster} · {CLUSTER_LABELS[user?.cluster] || ""}
                </span>
              </div>
              <ChevronDown size={14} className="text-slate-300" />
            </button>
          </DropdownMenuTrigger>
          <DropdownMenuContent align="end" className="bg-white w-64">
            <DropdownMenuLabel>
              <div className="flex flex-col">
                <span className="font-semibold">{user?.name}</span>
                <span className="text-xs text-slate-500 font-normal">{user?.email}</span>
                <span className="text-xs text-slate-500 font-normal mt-1">
                  Kluster {user?.cluster} · Tingkat {user?.decision_level} · {user?.org_name}
                </span>
              </div>
            </DropdownMenuLabel>
            <DropdownMenuSeparator />
            <DropdownMenuItem onClick={logout} className="cursor-pointer text-red-600" data-testid="logout-btn">
              <LogOut size={15} className="mr-2" /> Keluar
            </DropdownMenuItem>
          </DropdownMenuContent>
        </DropdownMenu>
      </div>
    </header>
  );
}
