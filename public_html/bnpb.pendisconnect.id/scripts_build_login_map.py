"""Generate the decorative 'Nusantara logistics network' SVG used on the WARLOG login page.

Input : /tmp/indonesia.geojson (34 provinces, public domain admin boundaries)
Output: /app/frontend/public/brand/indonesia-network.svg

The map is rendered as a dot-matrix land mask (equirectangular) with glowing gold
logistics corridors between the national logistics hubs. Purely decorative.
"""
import json
import math

SRC = "/tmp/indonesia.geojson"
OUT = "/app/frontend/public/brand/indonesia-network.svg"

# --- projection window (Indonesia bounds, slightly padded) ---
LON0, LON1 = 94.6, 141.4
LAT0, LAT1 = -11.4, 6.3
W = 1240.0
H = W * (LAT1 - LAT0) / (LON1 - LON0)  # equirectangular


def px(lon, lat):
    x = (lon - LON0) / (LON1 - LON0) * W
    y = (LAT1 - lat) / (LAT1 - LAT0) * H
    return x, y


def load_rings():
    data = json.load(open(SRC))
    rings = []  # (outer_ring, bbox)
    for ft in data["features"]:
        g = ft["geometry"]
        polys = g["coordinates"] if g["type"] == "MultiPolygon" else [g["coordinates"]]
        for poly in polys:
            for ring in poly:  # treat every ring as land (holes are negligible here)
                if len(ring) < 4:
                    continue
                xs = [p[0] for p in ring]
                ys = [p[1] for p in ring]
                rings.append((ring, (min(xs), min(ys), max(xs), max(ys))))
    return rings


def point_in_ring(x, y, ring):
    inside = False
    n = len(ring)
    j = n - 1
    for i in range(n):
        xi, yi = ring[i][0], ring[i][1]
        xj, yj = ring[j][0], ring[j][1]
        if (yi > y) != (yj > y):
            xint = (xj - xi) * (y - yi) / (yj - yi) + xi
            if x < xint:
                inside = not inside
        j = i
    return inside


def build_dots(rings, step=0.17):
    dots = []
    # bucket rings by lon for a cheap spatial index
    lon = LON0
    while lon <= LON1:
        lat = LAT0
        cand = [r for r in rings if r[1][0] - step <= lon <= r[1][2] + step]
        while lat <= LAT1:
            for ring, bb in cand:
                if bb[1] - step <= lat <= bb[3] + step and point_in_ring(lon, lat, ring):
                    dots.append((lon, lat))
                    break
            lat += step
        lon += step
    return dots


# --- national logistics hubs (decorative subset) ---
HUBS = {
    "aceh": (95.32, 5.55), "medan": (98.67, 3.59), "pekanbaru": (101.45, 0.51),
    "padang": (100.35, -0.95), "palembang": (104.75, -2.99), "jakarta": (106.85, -6.21),
    "semarang": (110.42, -6.99), "surabaya": (112.75, -7.25), "denpasar": (115.22, -8.65),
    "mataram": (116.12, -8.58), "kupang": (123.58, -10.18), "pontianak": (109.33, -0.02),
    "banjarmasin": (114.59, -3.32), "balikpapan": (116.83, -1.24), "palu": (119.87, -0.90),
    "makassar": (119.43, -5.15), "manado": (124.84, 1.47), "ambon": (128.19, -3.65),
    "ternate": (127.38, 0.79), "sorong": (131.26, -0.88), "jayapura": (140.72, -2.53),
    "merauke": (140.40, -8.49),
}

CORRIDORS = [
    ("aceh", "medan"), ("medan", "pekanbaru"), ("pekanbaru", "padang"),
    ("padang", "palembang"), ("palembang", "jakarta"), ("jakarta", "semarang"),
    ("semarang", "surabaya"), ("surabaya", "denpasar"), ("denpasar", "mataram"),
    ("mataram", "kupang"), ("jakarta", "pontianak"), ("pontianak", "balikpapan"),
    ("surabaya", "banjarmasin"), ("banjarmasin", "balikpapan"), ("balikpapan", "palu"),
    ("palu", "makassar"), ("makassar", "manado"), ("manado", "ternate"),
    ("makassar", "ambon"), ("ambon", "sorong"), ("sorong", "jayapura"),
    ("jayapura", "merauke"), ("makassar", "kupang"), ("jakarta", "makassar"),
    ("medan", "jakarta"),
]


def arc_path(a, b, bow=0.22):
    """Quadratic arc bowing away from the equator-ish centre for an 'air corridor' feel."""
    x1, y1 = px(*HUBS[a])
    x2, y2 = px(*HUBS[b])
    mx, my = (x1 + x2) / 2.0, (y1 + y2) / 2.0
    dx, dy = x2 - x1, y2 - y1
    dist = math.hypot(dx, dy)
    # perpendicular offset, always upwards on screen
    nx, ny = -dy / dist, dx / dist
    if ny > 0:
        nx, ny = -nx, -ny
    cx, cy = mx + nx * dist * bow, my + ny * dist * bow
    return f"M{x1:.1f},{y1:.1f} Q{cx:.1f},{cy:.1f} {x2:.1f},{y2:.1f}"


def main():
    rings = load_rings()
    dots = build_dots(rings)
    print("land dots:", len(dots))

    parts = []
    parts.append(
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W:.0f} {H:.0f}" '
        f'width="{W:.0f}" height="{H:.0f}" role="presentation">'
    )
    parts.append(
        "<defs>"
        '<filter id="glow" x="-60%" y="-60%" width="220%" height="220%">'
        '<feGaussianBlur stdDeviation="3.2" result="b"/>'
        '<feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>'
        "</filter>"
        '<filter id="softGlow" x="-80%" y="-80%" width="260%" height="260%">'
        '<feGaussianBlur stdDeviation="6" result="b"/>'
        '<feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>'
        "</filter>"
        '<radialGradient id="hubGlow">'
        '<stop offset="0%" stop-color="#F5D98A" stop-opacity="0.95"/>'
        '<stop offset="45%" stop-color="#D4AF37" stop-opacity="0.45"/>'
        '<stop offset="100%" stop-color="#D4AF37" stop-opacity="0"/>'
        "</radialGradient>"
        "</defs>"
    )

    # land dot-matrix
    parts.append('<g fill="#8FB4E0" fill-opacity="0.30">')
    for lon, lat in dots:
        x, y = px(lon, lat)
        parts.append(f'<circle cx="{x:.1f}" cy="{y:.1f}" r="1.15"/>')
    parts.append("</g>")

    # logistics corridors
    parts.append(
        '<g fill="none" stroke="#D4AF37" stroke-opacity="0.42" stroke-width="1.1" '
        'stroke-linecap="round" filter="url(#glow)">'
    )
    for a, b in CORRIDORS:
        parts.append(f'<path d="{arc_path(a, b)}"/>')
    parts.append("</g>")

    # hub halos + cores
    parts.append('<g>')
    for name, (lon, lat) in HUBS.items():
        x, y = px(lon, lat)
        big = name in ("jakarta", "makassar", "medan", "surabaya", "jayapura")
        parts.append(f'<circle cx="{x:.1f}" cy="{y:.1f}" r="{14 if big else 9}" fill="url(#hubGlow)"/>')
    for name, (lon, lat) in HUBS.items():
        x, y = px(lon, lat)
        big = name in ("jakarta", "makassar", "medan", "surabaya", "jayapura")
        parts.append(
            f'<circle cx="{x:.1f}" cy="{y:.1f}" r="{2.4 if big else 1.7}" '
            f'fill="#FBE7A8" fill-opacity="0.95" filter="url(#softGlow)"/>'
        )
    parts.append("</g>")
    parts.append("</svg>")

    svg = "".join(parts)
    with open(OUT, "w") as f:
        f.write(svg)
    print("wrote", OUT, len(svg), "bytes")


if __name__ == "__main__":
    main()
