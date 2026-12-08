import { useCallback, useEffect, useRef, useState } from "react";
import { http, API } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";
import { Bell, MapPin, Radio, WifiOff, CheckCheck, History, Loader2 } from "lucide-react";
import { useNavigate } from "react-router-dom";
import { useRegions } from "@/context/RegionContext";
import {
  DropdownMenu, DropdownMenuTrigger, DropdownMenuContent,
  DropdownMenuLabel, DropdownMenuSeparator,
} from "@/components/ui/dropdown-menu";
import { toast } from "sonner";

const POLL_MS = 30000;
const SEVERITIES = ["CRITICAL", "WARNING", "INFO"];
const SEV_CHIP = {
  CRITICAL: "bg-red-100 text-red-700 border-red-200",
  WARNING: "bg-amber-100 text-amber-700 border-amber-200",
  INFO: "bg-sky-100 text-sky-700 border-sky-200",
};

export function NotificationBell() {
  const { regionName } = useRegions();
  const { user } = useAuth();
  const canReceive = user?.permissions?.includes("notification.view");
  const [items, setItems] = useState([]);
  const [unread, setUnread] = useState(0);
  const [counts, setCounts] = useState({});
  const [severity, setSeverity] = useState("");
  const [busy, setBusy] = useState(false);
  const [live, setLive] = useState(false);
  const esRef = useRef(null);
  const sevRef = useRef("");

  const load = useCallback(async (sev) => {
    const applied = sev === undefined ? sevRef.current : sev;
    try {
      const { data } = await http.get("/notifications",
        applied ? { params: { severity: applied } } : undefined);
      setItems(data.items || []);
      setUnread(data.unread_count || 0);
      setCounts(data.severity_counts || {});
    } catch { /* fallback keeps last known state */ }
  }, []);

  const pickSeverity = async (sev) => {
    const next = severity === sev ? "" : sev;
    setSeverity(next);
    sevRef.current = next;
    await load(next);
  };

  const markAll = async () => {
    setBusy(true);
    try {
      const { data } = await http.post("/notifications/read-all",
        severity ? { severity } : {});
      toast.success(data.marked > 0
        ? `${data.marked} notifikasi ditandai terbaca`
        : "Tidak ada notifikasi belum terbaca");
      await load();
    } catch (e) {
      toast.error(e.response?.data?.detail || "Gagal menandai semua terbaca");
    } finally {
      setBusy(false);
    }
  };

  useEffect(() => {
    if (!canReceive) return;
    load();
    const poll = setInterval(load, POLL_MS); // graceful fallback channel
    let es;
    try {
      es = new EventSource(`${API}/notifications/stream`, { withCredentials: true });
      esRef.current = es;
      es.addEventListener("ready", () => setLive(true));
      es.addEventListener("notification", (e) => {
        const n = JSON.parse(e.data);
        setItems((prev) => (prev.some((p) => p.public_id === n.public_id) ? prev : [n, ...prev]));
        setUnread((c) => c + 1);
        toast.error(`${n.title} — ${n.message}`, { duration: 8000 });
      });
      es.onerror = () => { setLive(false); };
    } catch { setLive(false); }
    return () => { clearInterval(poll); if (es) es.close(); };
  }, [canReceive]);

  const navigate = useNavigate();
  const open = async (n) => {
    if (!n.is_read) {
      try {
        await http.post(`/notifications/${n.public_id}/read`);
        setItems((prev) => prev.map((p) => (p.public_id === n.public_id ? { ...p, is_read: true } : p)));
        setUnread((c) => Math.max(0, c - 1));
      } catch { /* noop */ }
    }
    navigate(n.reference?.route || "/intelijen");
  };

  if (!canReceive) return null;

  return (
    <DropdownMenu>
      <DropdownMenuTrigger asChild>
        <button className="relative p-2 rounded-md hover:bg-[#1E3E62]" aria-label="Peringatan kritis"
          data-testid="notification-bell">
          <Bell size={18} />
          {unread > 0 && (
            <span className="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#EF4444] text-[10px] font-bold flex items-center justify-center"
              data-testid="notification-unread-count">{unread > 99 ? "99+" : unread}</span>
          )}
        </button>
      </DropdownMenuTrigger>
      <DropdownMenuContent align="end" className="bg-white w-[340px] max-h-[70vh] overflow-y-auto"
        data-testid="notification-panel">
        <DropdownMenuLabel className="flex items-center justify-between">
          <span>Peringatan</span>
          <span className={`flex items-center gap-1 text-[10px] font-semibold ${live ? "text-emerald-600" : "text-amber-600"}`}
            data-testid="notification-realtime-indicator">
            {live ? <Radio size={11} /> : <WifiOff size={11} />}
            {live ? "REAL-TIME" : "MODE CADANGAN (30s)"}
          </span>
        </DropdownMenuLabel>

        {/* BL-05 — severity filter + mark all as read */}
        <div className="px-2 pb-2 space-y-2" data-testid="notification-preferences">
          <div className="flex flex-wrap items-center gap-1.5">
            <button onClick={() => pickSeverity("")}
              className={`px-2 py-0.5 rounded-full text-[10px] font-semibold border ${severity === "" ? "bg-[#1E3E62] text-white border-[#1E3E62]" : "bg-white text-slate-600 border-slate-200"}`}
              data-testid="bell-severity-all">SEMUA</button>
            {SEVERITIES.map((s) => (
              <button key={s} onClick={() => pickSeverity(s)}
                className={`px-2 py-0.5 rounded-full text-[10px] font-semibold border ${severity === s ? "ring-2 ring-[#D4AF37] " + SEV_CHIP[s] : SEV_CHIP[s]}`}
                data-testid={`bell-severity-${s.toLowerCase()}`}>
                {s.slice(0, 4)} {counts[s]?.total ?? 0}
              </button>
            ))}
          </div>
          <div className="flex items-center gap-2">
            <button onClick={markAll} disabled={busy || unread === 0}
              className="flex-1 inline-flex items-center justify-center gap-1.5 h-7 rounded-md bg-[#D4AF37] hover:bg-[#C49B22] disabled:opacity-50 disabled:cursor-not-allowed text-[#0A1F44] text-[11px] font-bold"
              data-testid="bell-mark-all-read">
              {busy ? <Loader2 size={12} className="animate-spin" /> : <CheckCheck size={12} />}
              Tandai semua terbaca
            </button>
            <button onClick={() => navigate("/notifikasi")}
              className="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md border border-slate-200 text-[11px] font-semibold text-slate-600 hover:bg-slate-50"
              data-testid="bell-history-link">
              <History size={12} /> Riwayat
            </button>
          </div>
        </div>
        <DropdownMenuSeparator />
        {items.length === 0 ? (
          <div className="px-3 py-6 text-center text-xs text-slate-400" data-testid="notification-empty">
            {severity
              ? `Tidak ada peringatan ${severity} pada cakupan Anda`
              : "Tidak ada peringatan pada cakupan Anda"}
          </div>
        ) : items.slice(0, 12).map((n) => (
          <button key={n.public_id} onClick={() => open(n)}
            className={`w-full text-left px-3 py-2.5 border-b border-slate-100 last:border-0 hover:bg-slate-50 ${n.is_read ? "opacity-60" : ""}`}
            data-testid={`notification-item-${n.public_id}`}>
            <div className="flex items-center gap-2">
              <span className={`px-1.5 py-0.5 rounded text-[10px] font-bold border ${SEV_CHIP[n.severity] || "bg-slate-100 text-slate-600 border-slate-200"}`}>{n.severity}</span>
              <span className="text-xs font-semibold text-slate-800">{n.title}</span>
              {!n.is_read && <span className="ml-auto w-1.5 h-1.5 rounded-full bg-[#A6821A]" />}
            </div>
            <div className="mt-1 text-xs text-slate-600 leading-snug">{n.message}</div>
            <div className="mt-1 flex items-center gap-2 text-[10px] text-slate-400">
              <MapPin size={10} /> {n.region_name || regionName(n.region_code)}
              <span>· {new Date(n.created_at).toLocaleString("id-ID")}</span>
              {n.status === "RESOLVED" && <span className="text-emerald-600 font-semibold">· SELESAI</span>}
            </div>
            <div className="text-[10px] text-slate-400 font-mono">{n.rule_code} · {n.public_id}</div>
          </button>
        ))}
      </DropdownMenuContent>
    </DropdownMenu>
  );
}
