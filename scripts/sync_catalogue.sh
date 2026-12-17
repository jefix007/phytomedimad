#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

python3 - "$PWD" <<'PY'
import re
import shutil
import sys
from pathlib import Path

root = Path(sys.argv[1])
manifest = root / "phytomedimad/inc/catalogue-produits.php"
source_dir = root / "images"
destination_dir = root / "phytomedimad/assets/images/catalogue"
content = manifest.read_text(encoding="utf-8")
filenames = sorted(set(re.findall(r"""['"]source_image['"]\s*=>\s*['"]([^'"]+)['"]""", content)))

if not filenames:
    raise SystemExit(f"Aucune image source trouvée dans {manifest}")

destination_dir.mkdir(parents=True, exist_ok=True)
for filename in filenames:
    if Path(filename).name != filename:
        raise SystemExit(f"Nom de fichier source invalide : {filename}")

    source = source_dir / filename
    if not source.is_file():
        raise SystemExit(f"Image source introuvable : {source}")

    shutil.copy2(source, destination_dir / filename)

print(f"{len(filenames)} images sources copiées.")
PY

docker compose exec -T wordpress wp --allow-root eval-file \
  /var/www/html/wp-content/themes/phytomedimad/inc/sync-catalogue.php
