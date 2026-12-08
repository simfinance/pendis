import { useMode } from "@/context/ModeContext";
import { AlertTriangle } from "lucide-react";

export function ModeBanner() {
  const { mode, meta, declaredBy } = useMode();
  if (mode === "NORMAL") return null;
  return (
    <div
      className={`flex items-center gap-3 px-6 py-2.5 border-b text-sm font-medium ${meta.banner}`}
      data-testid="mode-banner"
    >
      <AlertTriangle size={16} className="shrink-0" />
      <span className="font-[Outfit] font-semibold tracking-wide">{meta.label} aktif</span>
      <span className="opacity-80">— prioritas alur kerja & peringatan disesuaikan dengan mode operasi.</span>
      <span className="ml-auto text-xs opacity-70">Dideklarasikan oleh: {declaredBy}</span>
    </div>
  );
}
