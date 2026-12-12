#!/bin/bash
# Habilita .htaccess para hotel-belensate en Apache
set -euo pipefail

ROOT="$(cd "$(dirname "$0")" && pwd)"
CONF_SRC="$ROOT/apache-hotel-belensate.conf"
CONF_DST="/etc/apache2/conf-available/hotel-belensate.conf"

if [[ "${EUID}" -ne 0 ]]; then
  echo "Ejecuta: sudo $0"
  exit 1
fi

cp "$CONF_SRC" "$CONF_DST"
a2enconf hotel-belensate
a2enmod rewrite
systemctl reload apache2

echo "Listo. Prueba: http://localhost/hotel-belensate/bienvenido/autentificar"
