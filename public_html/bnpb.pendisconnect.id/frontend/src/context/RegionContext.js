import React, { createContext, useContext, useEffect, useMemo, useState } from "react";
import { http } from "@/lib/api";

/**
 * RegionContext — one place that knows how to turn a BPS region code ("32")
 * into the province name an operator recognises ("Jawa Barat").
 *
 * Backend payloads are annotated with `region_name` server-side, but pages
 * that only hold a code (filters, dropdowns, older projections) resolve it
 * here so NO screen ever prints a bare numeric code again.
 */
const RegionContext = createContext({
  regions: [],
  loading: true,
  regionName: (c) => c,
  regionLabel: (c) => c,
});

export function RegionProvider({ children }) {
  const [regions, setRegions] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    let alive = true;
    (async () => {
      try {
        const { data } = await http.get("/regions");
        if (alive) setRegions(data.items || []);
      } catch {
        if (alive) setRegions([]);
      } finally {
        if (alive) setLoading(false);
      }
    })();
    return () => { alive = false; };
  }, []);

  const value = useMemo(() => {
    const byCode = {};
    regions.forEach((r) => { byCode[r.code] = r; });
    const regionName = (code, fallback) => {
      if (!code) return fallback ?? "—";
      return byCode[code]?.name || fallback || String(code);
    };
    const regionLabel = (code) => {
      if (!code) return "—";
      const name = byCode[code]?.name;
      return name ? `${name} (${code})` : String(code);
    };
    return { regions, loading, byCode, regionName, regionLabel };
  }, [regions, loading]);

  return <RegionContext.Provider value={value}>{children}</RegionContext.Provider>;
}

export function useRegions() {
  return useContext(RegionContext);
}

/**
 * RegionText — standard way to print a region in a table cell:
 * province name on top, the code kept as a small muted reference below
 * (so operational codes are still traceable, just no longer the headline).
 */
export function RegionText({ code, name, showCode = true, className = "" }) {
  const { regionName } = useRegions();
  const label = name || regionName(code, null);
  if (!code && !name) return <span className="text-slate-400">—</span>;
  return (
    <span className={`inline-flex flex-col leading-tight ${className}`}>
      <span className="font-medium text-slate-800">{label || code}</span>
      {showCode && code ? (
        <span className="text-[10px] font-mono text-slate-400">Kode {code}</span>
      ) : null}
    </span>
  );
}
