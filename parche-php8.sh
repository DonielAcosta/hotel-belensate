#!/bin/bash
# Aplica compatibilidad PHP 8 al core CodeIgniter 1.7 (sin cambiar la versión de PHP).
# Copia el core ya parcheado desde proteoerp-mat y prepara datasis.php.
# Uso: ./parche-php8.sh

set -euo pipefail

ROOT="$(cd "$(dirname "$0")" && pwd)"
SRC="${PROTEO_SRC:-/var/www/html/hotel-belensate}"
BACKUP="$ROOT/system/_backup_php4_ctors_$(date +%Y%m%d%H%M%S)"

if [[ ! -d "$SRC/system/libraries" ]]; then
  echo "No encontré el origen del parche: $SRC"
  echo "Define PROTEO_SRC=/ruta/a/proteoerp-mat"
  exit 1
fi

mkdir -p "$BACKUP/libraries" "$BACKUP/codeigniter" "$BACKUP/database"

echo "==> Backup en $BACKUP"
LIBS=(Calendar Cart Config Controller Email Encrypt Exceptions Form_validation Ftp Hooks Image_lib Input Language Loader Log Model Output Pagination Profiler Router Session Sha1 Table Trackback Typography Unit_test Upload URI User_agent Validation Xmlrpc Xmlrpcs Zip)
for f in "${LIBS[@]}"; do
  [[ -f "$ROOT/system/libraries/$f.php" ]] && cp -a "$ROOT/system/libraries/$f.php" "$BACKUP/libraries/"
  cp -a "$SRC/system/libraries/$f.php" "$ROOT/system/libraries/$f.php"
done

cp -a "$ROOT/system/codeigniter/Base5.php" "$BACKUP/codeigniter/"
cp -a "$SRC/system/codeigniter/Base5.php" "$ROOT/system/codeigniter/Base5.php"

for f in DB.php DB_active_rec.php DB_cache.php DB_driver.php DB_forge.php DB_result.php DB_utility.php; do
  if [[ -f "$ROOT/system/database/$f" ]]; then
    cp -a "$ROOT/system/database/$f" "$BACKUP/database/"
  fi
  if [[ -f "$SRC/system/database/$f" ]]; then
    cp -a "$SRC/system/database/$f" "$ROOT/system/database/$f"
  fi
done

# mysqli: desactivar excepciones en PHP 8
MYSQLI="$ROOT/system/database/drivers/mysqli/mysqli_driver.php"
if [[ -f "$MYSQLI" ]] && ! grep -q 'MYSQLI_REPORT_OFF' "$MYSQLI"; then
  cp -a "$MYSQLI" "$BACKUP/database/"
  ROOT="$ROOT" MYSQLI="$MYSQLI" python3 - <<'PY'
import os
from pathlib import Path
p = Path(os.environ["MYSQLI"])
t = p.read_text()
old = "\tfunction db_connect()\n\t{\n\t\tif ($this->port != '')"
new = (
    "\tfunction db_connect()\n\t{\n"
    "\t\t// PHP 8+: mysqli throws by default; CI 1.7 expects false on failure\n"
    "\t\tif (function_exists('mysqli_report'))\n"
    "\t\t{\n"
    "\t\t\tmysqli_report(MYSQLI_REPORT_OFF);\n"
    "\t\t}\n\n"
    "\t\tif ($this->port != '')"
)
if old not in t:
    raise SystemExit("No se pudo parchear mysqli_driver.php")
p.write_text(t.replace(old, new, 1))
print("    mysqli_report(MYSQLI_REPORT_OFF) aplicado")
PY
fi

if [[ ! -f "$ROOT/system/application/config/datasis.php" ]]; then
  cp "$ROOT/system/application/config/datasis-sample.php" "$ROOT/system/application/config/datasis.php"
  echo "==> Creado datasis.php desde sample"
fi

echo
echo "Listo. Core compatible con PHP 8."
echo "Revisa system/application/config/database.php (usuario/clave/BD)."
echo "Luego abre: http://localhost/hotel-belensate/"
