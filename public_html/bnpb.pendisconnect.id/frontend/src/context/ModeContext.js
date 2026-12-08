import { createContext, useContext, useEffect, useState, useCallback } from "react";
import { http } from "@/lib/api";
import { useAuth } from "@/context/AuthContext";

const ModeContext = createContext(null);

export const MODE_META = {
  NORMAL: { label: "Mode Normal", banner: "bg-slate-50 border-slate-300 text-slate-700", chip: "bg-slate-100 text-slate-700 border-slate-300", dot: "bg-slate-400" },
  ALERT: { label: "Mode Siaga (Alert)", banner: "bg-orange-100 border-orange-300 text-orange-800", chip: "bg-orange-50 text-orange-700 border-orange-300", dot: "bg-[#FF6500]" },
  DISASTER: { label: "Mode Tanggap Darurat", banner: "bg-[#0B192C] border-[#FF6500] text-white", chip: "bg-[#1E3E62] text-white border-[#FF6500]", dot: "bg-[#FF6500]" },
  RECOVERY: { label: "Mode Pemulihan", banner: "bg-blue-100 border-blue-300 text-blue-800", chip: "bg-blue-50 text-blue-700 border-blue-300", dot: "bg-blue-500" },
};

export function ModeProvider({ children }) {
  const { user } = useAuth();
  const [mode, setMode] = useState("NORMAL");
  const [declaredBy, setDeclaredBy] = useState("system");

  const load = useCallback(async () => {
    try {
      const { data } = await http.get("/mode");
      setMode(data.mode || "NORMAL");
      setDeclaredBy(data.declared_by || "system");
    } catch { /* noop */ }
  }, []);

  useEffect(() => {
    if (user) load();
  }, [user, load]);

  const changeMode = async (newMode) => {
    const { data } = await http.post("/mode", { mode: newMode, scope: "national" });
    setMode(data.mode);
    setDeclaredBy(data.declared_by);
    return data;
  };

  const canManageMode = !!user && Array.isArray(user.permissions) && user.permissions.includes("mode.manage");

  return (
    <ModeContext.Provider value={{ mode, declaredBy, changeMode, canManageMode, meta: MODE_META[mode] }}>
      {children}
    </ModeContext.Provider>
  );
}

export const useMode = () => useContext(ModeContext);
