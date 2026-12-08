export function DemoBadge({ className = "" }) {
  return (
    <span
      className={`inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-amber-100 text-amber-800 border border-amber-300 ${className}`}
      data-testid="demo-data-badge"
    >
      DEMO DATA
    </span>
  );
}
