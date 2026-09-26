#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

IMG_DIR="$PWD/phytomedimad/assets/images/produits"
mkdir -p "$IMG_DIR"

python3 - "$IMG_DIR" <<'PY'
import os
import struct
import sys
import zlib

img_dir = sys.argv[1]
products = [
  (23, 'huile-d-argan-bio'),
  (24, 'serum-anti-age-a-la-rose-musquee'),
  (25, 'nettoyant-doux-aux-aloe-vera'),
  (26, 'creme-reparatrice-au-calendula'),
  (27, 'huile-de-coco-vierge'),
  (28, 'baume-amincissant-a-la-cire-dabeille'),
  (29, 'beurre-corporel-a-la-mangue'),
  (30, 'exfoliant-aux-sels-marins'),
  (31, 'infusion-detox-aux-plantes'),
  (32, 'tisane-digestive-au-fenouil'),
  (33, 'complexe-minceur-a-la-garcinia'),
  (34, 'melange-anti-ballonnements'),
  (35, 'vitamine-c-bio'),
  (36, 'energie-douce-au-ginseng'),
  (37, 'complexe-mineraux-au-magnesium'),
  (38, 'boisson-adaptogene-au-maca'),
  (39, 'huile-essentielle-de-lavande'),
  (40, 'bougie-relaxante-au-santal'),
  (41, 'melange-de-tisanes-relaxantes'),
  (42, 'spray-de-sommeil-a-la-camomille'),
]
colors = [
    (183, 112, 84), (135, 161, 118), (133, 162, 203), (196, 146, 103),
    (160, 106, 142), (115, 160, 134), (189, 118, 76), (142, 143, 197),
    (149, 191, 157), (184, 135, 122), (120, 168, 188), (197, 170, 111),
    (128, 156, 120), (174, 124, 83), (145, 131, 190), (147, 174, 120),
    (175, 131, 164), (111, 166, 184), (186, 140, 94), (126, 168, 146),
]

for index, (_, slug) in enumerate(products):
    path = os.path.join(img_dir, f"{slug}.png")
    width, height = 1200, 900
    base = colors[index % len(colors)]

    raw = bytearray()
    for y in range(height):
        row = bytearray()
        for x in range(width):
            nx = x / width
            ny = y / height
            r = int(base[0] * (0.72 + nx * 0.38))
            g = int(base[1] * (0.74 + ny * 0.32))
            b = int(base[2] * (0.78 + (1.0 - nx) * 0.22))
            # add a soft circular highlight
            cx, cy = width * 0.5, height * 0.5
            dx = x - cx
            dy = y - cy
            d = (dx * dx + dy * dy) ** 0.5
            if d < min(width, height) * 0.35:
                r = min(255, r + 28)
                g = min(255, g + 24)
                b = min(255, b + 24)
            row.extend((r, g, b))
        raw.extend(b'\x00')
        raw.extend(row)

    def chunk(tag, data):
        return (
            struct.pack('!I', len(data))
            + tag
            + data
            + struct.pack('!I', zlib.crc32(tag + data) & 0xFFFFFFFF)
        )

    png = b'\x89PNG\r\n\x1a\n'
    png += chunk(b'IHDR', struct.pack('!IIBBBBB', width, height, 8, 2, 0, 0, 0))
    png += chunk(b'IDAT', zlib.compress(bytes(raw), 9))
    png += chunk(b'IEND', b'')

    with open(path, 'wb') as f:
        f.write(png)
PY

product_ids=(
  23 24 25 26 27 28 29 30 31 32 33 34 35 36 37 38 39 40 41 42
)
slugs=(
  "huile-d-argan-bio"
  "serum-anti-age-a-la-rose-musquee"
  "nettoyant-doux-aux-aloe-vera"
  "creme-reparatrice-au-calendula"
  "huile-de-coco-vierge"
  "baume-amincissant-a-la-cire-dabeille"
  "beurre-corporel-a-la-mangue"
  "exfoliant-aux-sels-marins"
  "infusion-detox-aux-plantes"
  "tisane-digestive-au-fenouil"
  "complexe-minceur-a-la-garcinia"
  "melange-anti-ballonnements"
  "vitamine-c-bio"
  "energie-douce-au-ginseng"
  "complexe-mineraux-au-magnesium"
  "boisson-adaptogene-au-maca"
  "huile-essentielle-de-lavande"
  "bougie-relaxante-au-santal"
  "melange-de-tisanes-relaxantes"
  "spray-de-sommeil-a-la-camomille"
)

for i in "${!product_ids[@]}"; do
  product_id="${product_ids[$i]}"
  slug="${slugs[$i]}"
  local_file="$IMG_DIR/${slug}.png"
  container_file="/var/www/html/wp-content/themes/phytomedimad/assets/images/produits/${slug}.png"

  echo "Import de l'image pour le produit $product_id ($slug)..."
  attachment_id=$(docker compose exec -T wordpress wp --allow-root media import "$container_file" --porcelain 2>/dev/null | tr -d '\r')

  if [[ -z "$attachment_id" || ! "$attachment_id" =~ ^[0-9]+$ ]]; then
    echo "Erreur: impossible d'importer l'image pour le produit $product_id" >&2
    continue
  fi

  docker compose exec -T wordpress wp --allow-root post meta set "$product_id" "_thumbnail_id" "$attachment_id" --quiet
  echo "Produit $product_id -> image ID $attachment_id"
done

echo "Images produits assignées avec succès."
