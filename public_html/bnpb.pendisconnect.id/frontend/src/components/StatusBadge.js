const MAP = {
  // demand
  DRAFT: "bg-slate-100 text-slate-600", SUBMITTED: "bg-sky-100 text-sky-700",
  VERIFIED: "bg-indigo-100 text-indigo-700", ALLOCATED: "bg-violet-100 text-violet-700",
  APPROVED: "bg-emerald-100 text-emerald-700", IN_DISTRIBUTION: "bg-amber-100 text-amber-700",
  DELIVERED: "bg-teal-100 text-teal-700", CONFIRMED: "bg-green-100 text-green-700",
  CLOSED: "bg-slate-200 text-slate-700", REJECTED: "bg-red-100 text-red-700",
  // shipment / allocation
  PROPOSED: "bg-sky-100 text-sky-700", PLANNED: "bg-sky-100 text-sky-700",
  IN_TRANSIT: "bg-amber-100 text-amber-700",
  // priority
  CRITICAL: "bg-red-100 text-red-700", HIGH: "bg-orange-100 text-orange-700",
  NORMAL: "bg-slate-100 text-slate-600",
  READY: "bg-emerald-100 text-emerald-700", LIMITED: "bg-amber-100 text-amber-700",
  DOWN: "bg-red-100 text-red-700",
  // AI recommendation lifecycle
  PENDING: "bg-amber-100 text-amber-700", VALIDATED: "bg-emerald-100 text-emerald-700",
  EXPIRED: "bg-slate-200 text-slate-600",
};

export function StatusBadge({ value, testid }) {
  return (
    <span data-testid={testid} className={`px-2 py-0.5 rounded text-xs font-semibold whitespace-nowrap ${MAP[value] || "bg-slate-100 text-slate-600"}`}>
      {value}
    </span>
  );
}
