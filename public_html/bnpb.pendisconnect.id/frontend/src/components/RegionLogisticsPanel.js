import React, { useCallback, useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import { http } from "@/lib/api";
import { Button } from "@/components/ui/button";
import {
  Dialog, DialogContent, DialogHeader, DialogTitle,
} from "@/components/ui/dialog";
import {
  AlertTriangle, Boxes, ClipboardList, Cpu, FileCheck2, Info, Loader2, Lock,
  MapPin, Package, Route as RouteIcon, ShieldAlert, Truck, Warehouse,
} from "lucide-react";

/**
 * RegionLogisticsPanel — the dashboard drilldown.
 *
 * A commander clicks a disaster row and immediately gets the logistics
 * condition of the region it hit: readiness verdict (with its full arithmetic
 * shown, never a black box), the prioritised next steps, and every operational
 * block — warehouses, stock vs standard, open demands, allocations, shipments,
 * BL-09 distribution orders, open alerts, equipment, proof-of-delivery count.
 *
 * Blocks the user is not entitled to see are rendered as an explicit LOCKED
 * card naming the missing permission: an operator must be able to tell
 * "zero" apart from "not allowed".
 */

const TONE = {
  GOOD: { chip: "bg-emerald-100 text-emerald-700 border-emerald-200", bar: "#10B981" },
  WARN: { chip: "bg-amber-100 text-amber-700 border-amber-200", bar: "#F59E0B" },
  CRITICAL: { chip: "bg-red-100 text-red-700 border-red-200", bar: "#EF4444" },
  MUTED: { chip: "bg-slate-100 text-slate-600 border-slate-200", bar: "#94A3B8" },
};

const SEV_DOT = {
  CRITICAL: "bg-red-500",
  WARNING: "bg-amber-500",
  INFO: "bg-slate-400",
};

const SECTION_LABEL = {
  warehouses: "Kondisi Gudang",
  stock: "Ketersediaan Stok",
  demands: "Kebutuhan Terbuka",
  allocations: "Alokasi",
  shipments: "Pengiriman",
  distribution_orders: "Perintah Distribusi",
  alerts: "Peringatan Terbuka",
  equipment: "Peralatan",
};

function Card({ icon: I, title, right, children, testid }) {
  return (
    <div className="rounded-lg border border-slate-200 bg-white p-4" data-testid={testid}>
      <div className="mb-2.5 flex items-center justify-between gap-2">
        <span className="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500">
          {I ? <I size={13} /> : null} {title}
        </span>
        {right}
      </div>
      {children}
    </div>
  );
}

function Locked({ section, permission }) {
  return (
    <Card icon={Lock} title={SECTION_LABEL[section] || section}
      testid={`drill-locked-${section}`}>
      <p className="text-xs text-slate-500">
        Di luar hak akses Anda. Dibutuhkan izin{" "}
        <span className="font-mono text-[11px] text-slate-700">{permission}</span>.
      </p>
    </Card>
  );
}

function Stat({ label, value, tone = "text-slate-900", suffix = "" }) {
  return (
    <div>
      <div className="text-[10px] font-semibold uppercase tracking-wide text-slate-400">{label}</div>
      <div className={`font-[Outfit] text-xl font-bold ${tone}`}>
        {value}<span className="text-xs font-semibold text-slate-400">{suffix}</span>
      </div>
    </div>
  );
}

function Rows({ rows, empty, render, testid }) {
  if (!rows || rows.length === 0) {
    return <p className="text-xs text-slate-400">{empty}</p>;
  }
  return (
    <ul className="divide-y divide-slate-100" data-testid={testid}>
      {rows.map((r, i) => <li key={i} className="py-1.5 text-xs text-slate-700">{render(r)}</li>)}
    </ul>
  );
}

export function RegionLogisticsPanel({ open, onOpenChange, eventId, regionCode }) {
  const navigate = useNavigate();
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  const load = useCallback(async () => {
    if (!open || (!eventId && !regionCode)) return;
    setLoading(true);
    setError("");
    setData(null);
    try {
      const path = eventId
        ? `/events/${eventId}/logistics`
        : `/regions/${regionCode}/logistics`;
      const res = await http.get(path);
      setData(res.data);
    } catch (err) {
      setError(err?.response?.data?.detail
        || "Gagal memuat kondisi logistik wilayah ini.");
    } finally {
      setLoading(false);
    }
  }, [open, eventId, regionCode]);

  useEffect(() => { load(); }, [load]);

  const s = data?.sections || {};
  const cond = data?.condition;
  const tone = TONE[cond?.tone] || TONE.MUTED;

  const goto = (path) => { onOpenChange(false); navigate(path); };

  return (
    <Dialog open={open} onOpenChange={onOpenChange}>
      <DialogContent
        className="max-w-[1100px] w-[96vw] max-h-[92vh] overflow-y-auto"
        data-testid="drilldown-panel">
        <DialogHeader>
          <DialogTitle className="font-[Outfit] text-lg">
            Kondisi Logistik Wilayah Terdampak
          </DialogTitle>
        </DialogHeader>

        {loading && (
          <div className="flex items-center gap-2 py-10 text-sm text-slate-500" data-testid="drill-loading">
            <Loader2 className="animate-spin" size={16} /> Memuat kondisi logistik wilayah…
          </div>
        )}

        {!loading && error && (
          <div className="rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700"
            data-testid="drill-error">
            {error}
          </div>
        )}

        {!loading && data && (
          <div className="space-y-5">
            {/* ---- identity + verdict ---- */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4">
              <div className="lg:col-span-2 rounded-lg border border-slate-200 bg-slate-50/70 p-4">
                {data.event ? (
                  <>
                    <div className="flex flex-wrap items-center gap-2">
                      <span className="font-[Outfit] text-base font-bold text-slate-900"
                        data-testid="drill-event-name">{data.event.name}</span>
                      <span className={`rounded border px-2 py-0.5 text-[10px] font-bold ${
                        data.event.severity === "CRITICAL"
                          ? "border-red-200 bg-red-100 text-red-700"
                          : "border-orange-200 bg-orange-100 text-orange-700"}`}>
                        {data.event.severity}
                      </span>
                      <span className="rounded border border-slate-200 bg-white px-2 py-0.5 text-[10px] font-semibold text-slate-600">
                        {data.event.status}
                      </span>
                    </div>
                    <div className="mt-1 text-xs text-slate-500">
                      {data.event.type} · <span className="font-mono">{data.event.public_id}</span>
                    </div>
                  </>
                ) : (
                  <div className="font-[Outfit] text-base font-bold text-slate-900">
                    Tinjauan Wilayah
                  </div>
                )}
                <div className="mt-3 flex flex-wrap items-center gap-4 text-xs text-slate-600">
                  <span className="flex items-center gap-1.5" data-testid="drill-region-label">
                    <MapPin size={13} className="text-slate-400" />
                    <b>{data.region.name}</b>
                    <span className="font-mono text-[10px] text-slate-400">Kode {data.region.code}</span>
                  </span>
                  {data.region.readiness != null && (
                    <span>Kesiapan wilayah <b>{data.region.readiness}%</b></span>
                  )}
                  <span>Bukti serah terima: <b>{s.evidence?.count ?? 0}</b> dokumen</span>
                </div>
              </div>

              <div className="rounded-lg border border-slate-200 bg-white p-4">
                <div className="text-[10px] font-semibold uppercase tracking-wide text-slate-400">
                  Kondisi Logistik
                </div>
                <div className="mt-1 flex items-end gap-3">
                  <span className="font-[Outfit] text-4xl font-bold text-slate-900"
                    data-testid="drill-condition-score">
                    {cond?.score ?? "–"}
                  </span>
                  <span className={`mb-1.5 rounded border px-2 py-0.5 text-[11px] font-bold ${tone.chip}`}
                    data-testid="drill-condition-label">
                    {cond?.label}
                  </span>
                </div>
                {/* the arithmetic is shown on purpose: leadership must be able to
                    challenge the number, not just trust it */}
                <div className="mt-2.5 space-y-1.5">
                  {(cond?.components || []).map((c) => (
                    <div key={c.key} data-testid={`drill-component-${c.key}`}>
                      <div className="flex justify-between text-[10px] text-slate-500">
                        <span>{c.label} <span className="text-slate-400">· bobot {c.weight}%</span></span>
                        <b className="text-slate-700">{c.value}%</b>
                      </div>
                      <div className="mt-0.5 h-1.5 w-full rounded bg-slate-100">
                        <div className="h-1.5 rounded" style={{ width: `${c.value}%`, background: tone.bar }} />
                      </div>
                    </div>
                  ))}
                  {cond?.critical_alert_penalty ? (
                    <div className="text-[10px] font-semibold text-red-600">
                      −{cond.critical_alert_penalty} poin dari peringatan CRITICAL terbuka
                    </div>
                  ) : null}
                </div>
                <p className="mt-2 text-[10px] leading-snug text-slate-400">{cond?.note}</p>
              </div>
            </div>

            {/* ---- prioritised actions ---- */}
            <div className="rounded-lg border border-slate-200 bg-white p-4" data-testid="drill-actions">
              <div className="mb-2 flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                <ShieldAlert size={13} /> Langkah Prioritas
              </div>
              <ul className="space-y-1.5">
                {(data.actions || []).map((a, i) => (
                  <li key={i} className="flex items-start gap-2 text-xs text-slate-700">
                    <span className={`mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full ${SEV_DOT[a.severity] || SEV_DOT.INFO}`} />
                    <span>{a.text}</span>
                  </li>
                ))}
              </ul>
            </div>

            {/* ---- operational blocks ---- */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
              {/* stock */}
              {s.stock === null ? <Locked section="stock" permission="inventory.view" /> : (
                <Card icon={Boxes} title="Ketersediaan Stok vs Standar" testid="drill-stock">
                  <div className="mb-2.5 grid grid-cols-3 gap-3">
                    <Stat label="Pemenuhan" value={s.stock.coverage_pct} suffix="%"
                      tone={s.stock.coverage_pct < 50 ? "text-red-600" : "text-slate-900"} />
                    <Stat label="Komoditas" value={s.stock.count} />
                    <Stat label="Di bawah 40%" value={s.stock.critical_count}
                      tone={s.stock.critical_count ? "text-red-600" : "text-slate-900"} />
                  </div>
                  <Rows rows={s.stock.critical_items} empty="Tidak ada komoditas kritis."
                    testid="drill-stock-critical"
                    render={(r) => (
                      <div className="flex items-center justify-between gap-2">
                        <span className="truncate">{r.item_name}
                          <span className="ml-1 text-[10px] text-slate-400">{r.warehouse_name}</span>
                        </span>
                        <span className="shrink-0 font-semibold text-red-600">
                          {r.fulfillment_pct}% · kurang {r.shortage}
                        </span>
                      </div>
                    )} />
                </Card>
              )}

              {/* warehouses */}
              {s.warehouses === null ? <Locked section="warehouses" permission="warehouse.view" /> : (
                <Card icon={Warehouse} title="Kondisi Gudang" testid="drill-warehouses">
                  <div className="mb-2.5 grid grid-cols-3 gap-3">
                    <Stat label="Jumlah" value={s.warehouses.count} />
                    <Stat label="Rata-rata kesiapan" value={s.warehouses.avg_readiness} suffix="%"
                      tone={s.warehouses.avg_readiness < 75 ? "text-amber-600" : "text-slate-900"} />
                    <Stat label="Di bawah 75%" value={s.warehouses.below_standard} />
                  </div>
                  <Rows rows={s.warehouses.items} empty="Tidak ada gudang di wilayah ini."
                    render={(r) => (
                      <div className="flex items-center justify-between gap-2">
                        <span className="truncate">{r.name}</span>
                        <span className={`shrink-0 font-semibold ${r.readiness < 75 ? "text-amber-600" : "text-emerald-600"}`}>
                          {r.readiness}% · {r.status}
                        </span>
                      </div>
                    )} />
                </Card>
              )}

              {/* distribution orders (BL-09) */}
              {s.distribution_orders === null
                ? <Locked section="distribution_orders" permission="distribution.view" />
                : (
                  <Card icon={RouteIcon} title="Perintah Distribusi (BL-09)"
                    testid="drill-distributions"
                    right={
                      <Button variant="outline" size="sm" className="h-7 text-[11px]"
                        onClick={() => goto("/manajemen-distribusi")}
                        data-testid="drill-open-distribution">
                        Buka modul
                      </Button>
                    }>
                    <div className="mb-2.5 grid grid-cols-3 gap-3">
                      <Stat label="Di wilayah ini" value={s.distribution_orders.total} />
                      <Stat label="Lewat SLA" value={s.distribution_orders.delayed}
                        tone={s.distribution_orders.delayed ? "text-red-600" : "text-slate-900"} />
                      <Stat label="Prioritas kritis" value={s.distribution_orders.critical} />
                    </div>
                    <Rows rows={s.distribution_orders.items} empty="Tidak ada perintah distribusi."
                      render={(r) => (
                        <div className="flex items-center justify-between gap-2">
                          <span className="truncate">
                            <span className="font-mono text-[11px]">{r.distribution_id}</span>
                            <span className="ml-1.5 text-slate-500">{r.commodity}</span>
                          </span>
                          <span className={`shrink-0 font-semibold ${r.is_delayed ? "text-red-600" : "text-slate-600"}`}>
                            {r.status_label}{r.is_delayed ? ` · lewat ${r.delay_hours} jam` : ""}
                          </span>
                        </div>
                      )} />
                  </Card>
                )}

              {/* alerts */}
              {s.alerts === null ? <Locked section="alerts" permission="intelligence.view" /> : (
                <Card icon={AlertTriangle} title="Peringatan Terbuka" testid="drill-alerts">
                  <div className="mb-2.5 grid grid-cols-2 gap-3">
                    <Stat label="Terbuka" value={s.alerts.open_count} />
                    <Stat label="CRITICAL" value={s.alerts.critical_open}
                      tone={s.alerts.critical_open ? "text-red-600" : "text-slate-900"} />
                  </div>
                  <Rows rows={s.alerts.items} empty="Tidak ada peringatan terbuka."
                    render={(r) => (
                      <div className="flex items-start gap-2">
                        <span className={`mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full ${SEV_DOT[r.severity] || SEV_DOT.INFO}`} />
                        <span className="truncate">{r.message}</span>
                      </div>
                    )} />
                </Card>
              )}

              {/* demands */}
              {s.demands === null ? <Locked section="demands" permission="demand.view" /> : (
                <Card icon={ClipboardList} title="Kebutuhan Wilayah" testid="drill-demands"
                  right={
                    <Button variant="outline" size="sm" className="h-7 text-[11px]"
                      onClick={() => goto("/kebutuhan")} data-testid="drill-open-demand">
                      Buka modul
                    </Button>
                  }>
                  <div className="mb-2.5 grid grid-cols-2 gap-3">
                    <Stat label="Belum tuntas" value={s.demands.open_count}
                      tone={s.demands.open_count ? "text-amber-600" : "text-slate-900"} />
                    <Stat label="Total" value={s.demands.total} />
                  </div>
                  <Rows rows={s.demands.items} empty="Tidak ada kebutuhan terbuka."
                    render={(r) => (
                      <div className="flex items-center justify-between gap-2">
                        <span className="truncate">
                          <span className="font-mono text-[11px]">{r.demand_id}</span>
                          <span className="ml-1.5 text-slate-500">{r.lines_label}</span>
                        </span>
                        <span className="shrink-0 font-semibold text-slate-600">{r.status}</span>
                      </div>
                    )} />
                </Card>
              )}

              {/* shipments + allocations + equipment (compact) */}
              <div className="space-y-4">
                {s.shipments === null ? <Locked section="shipments" permission="distribution.view" /> : (
                  <Card icon={Truck} title="Pengiriman" testid="drill-shipments">
                    <div className="grid grid-cols-3 gap-3">
                      <Stat label="Aktif" value={s.shipments.active_count} />
                      <Stat label="Tiba" value={s.shipments.delivered} />
                      <Stat label="Total" value={s.shipments.total} />
                    </div>
                  </Card>
                )}
                {s.allocations === null ? <Locked section="allocations" permission="allocation.view" /> : (
                  <Card icon={Package} title="Alokasi" testid="drill-allocations">
                    <div className="grid grid-cols-2 gap-3">
                      <Stat label="Menunggu persetujuan" value={s.allocations.pending_approval}
                        tone={s.allocations.pending_approval ? "text-amber-600" : "text-slate-900"} />
                      <Stat label="Total" value={s.allocations.total} />
                    </div>
                  </Card>
                )}
                {s.equipment === null ? <Locked section="equipment" permission="equipment.view" /> : (
                  <Card icon={Cpu} title="Peralatan" testid="drill-equipment">
                    <div className="grid grid-cols-3 gap-3">
                      <Stat label="Total" value={s.equipment.total} />
                      <Stat label="Siap" value={s.equipment.ready} tone="text-emerald-600" />
                      <Stat label="Belum siap" value={s.equipment.not_ready}
                        tone={s.equipment.not_ready ? "text-amber-600" : "text-slate-900"} />
                    </div>
                  </Card>
                )}
              </div>
            </div>

            {/* ---- footer links ---- */}
            <div className="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-3">
              <span className="flex items-center gap-1.5 text-[11px] text-slate-400">
                <Info size={12} /> Semua angka berasal dari modul operasional yang sama dan
                mengikuti cakupan wilayah serta hak akses Anda. Data DEMO.
              </span>
              <div className="flex flex-wrap gap-2">
                <Button variant="outline" size="sm" className="h-8 text-xs"
                  onClick={() => goto("/peta")} data-testid="drill-open-map">
                  <MapPin size={13} className="mr-1.5" /> Lihat di Peta
                </Button>
                <Button variant="outline" size="sm" className="h-8 text-xs"
                  onClick={() => goto("/inventaris")} data-testid="drill-open-inventory">
                  <FileCheck2 size={13} className="mr-1.5" /> Inventaris
                </Button>
              </div>
            </div>
          </div>
        )}
      </DialogContent>
    </Dialog>
  );
}

export default RegionLogisticsPanel;
