import { DemoBadge } from "@/components/DemoBadge";

export function PageHeader({ overline, title, subtitle, right }) {
  return (
    <div className="flex items-start justify-between gap-4 mb-6">
      <div>
        {overline && (
          <div className="text-[11px] font-semibold tracking-[0.25em] uppercase text-slate-400 mb-1.5">
            {overline}
          </div>
        )}
        <h1 className="font-[Outfit] text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 flex items-center">
          {title} <DemoBadge className="ml-3" />
        </h1>
        {subtitle && <p className="text-sm text-slate-500 mt-1.5 max-w-3xl">{subtitle}</p>}
      </div>
      {right}
    </div>
  );
}
