// Official BNPB logo. Sourced from the asset provided by BNPB (stakeholder, Sep 2026).
// Assets:
//   /brand/bnpb-emblem.png -> official seal only (transparent). Safe on dark navy surfaces.
//   /brand/bnpb-logo.png   -> official seal + "BNPB" wordmark. Use on LIGHT surfaces only
//                             (the blue wordmark loses contrast on dark navy).
// GOVERNANCE: the official logo must never be redesigned, distorted, recolored or
// have effects applied. Only proportional scaling and clear-space are allowed.
const ASSET_BASE = process.env.PUBLIC_URL || "";

export const BNPB_EMBLEM_SRC = `${ASSET_BASE}/brand/bnpb-emblem.png`;
export const BNPB_FULL_LOGO_SRC = `${ASSET_BASE}/brand/bnpb-logo.png`;

/**
 * @param size      rendered height in px (aspect ratio preserved)
 * @param showText  render the WARLOG lockup text next to the emblem
 * @param variant   "emblem" (default) | "full" (seal + BNPB wordmark, light surfaces)
 * @param tone      "dark" (default, placed on navy) | "light" (placed on white)
 */
export function BrandLogo({
  size = 40,
  showText = false,
  variant = "emblem",
  tone = "dark",
  className = "",
}) {
  const full = variant === "full";
  const src = full ? BNPB_FULL_LOGO_SRC : BNPB_EMBLEM_SRC;
  const onDark = tone === "dark";

  return (
    <div className={`flex items-center gap-3 ${className}`} data-testid="brand-logo">
      <img
        src={src}
        alt="Logo Badan Nasional Penanggulangan Bencana (BNPB)"
        width={full ? Math.round(size * 0.79) : size}
        height={size}
        style={{ height: size, width: "auto" }}
        className="shrink-0 select-none object-contain"
        draggable={false}
        data-testid="brand-logo-img"
      />
      {showText && (
        <div className="leading-tight hidden sm:block">
          <div
            className={`font-[Outfit] font-bold text-sm tracking-wide ${
              onDark ? "text-white" : "text-[#0B192C]"
            }`}
          >
            WARLOG
          </div>
          <div
            className={`text-[10px] uppercase tracking-widest ${
              onDark ? "text-slate-300" : "text-slate-500"
            }`}
          >
            Warung Logistik BNPB
          </div>
        </div>
      )}
    </div>
  );
}
