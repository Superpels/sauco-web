#!/bin/sh
# Monta desde cero un WordPress con la web en los dos idiomas, para las pruebas automáticas.
# Necesita WP-CLI y una base de datos vacía. Para servirlo: herramientas/servir-pruebas.php.
#
# Uso: herramientas/entorno-pruebas.sh carpeta http://127.0.0.1:8080
# Base de datos: DB_NAME, DB_USER, DB_PASSWORD y DB_HOST.
set -eu

CARPETA="${1:?Falta la carpeta}"
URL="${2:?Falta la dirección}"
RAIZ="$(cd "$(dirname "$0")/.." && pwd)"
mkdir -p "$CARPETA"
cd "$CARPETA"
# «command» evita que la función se llame a sí misma.
wp() { command "${WP:-wp}" "$@"; }

wp core download --skip-content
wp config create --dbname="${DB_NAME:-wordpress}" --dbuser="${DB_USER:-root}" --dbpass="${DB_PASSWORD:-}" --dbhost="${DB_HOST:-127.0.0.1}"

mkdir -p wp-content/themes wp-content/plugins wp-content/mu-plugins
ln -s "$RAIZ/themes/sauco" wp-content/themes/sauco
ln -s "$RAIZ/plugins/sauco-bloques" wp-content/plugins/sauco-bloques
ln -s "$RAIZ"/mu-plugins/*.php wp-content/mu-plugins/

wp core multisite-install --url="$URL" --title='Saúco' --admin_user=pruebas --admin_email=pruebas@example.com --skip-email
"$RAIZ/herramientas/montar-idioma.sh" "$URL" es
"$RAIZ/herramientas/montar-idioma.sh" "$URL" en

# Al final, para que el registro solo recoja avisos de la web y no de WP-CLI.
wp config set WP_DEBUG true --raw
wp config set WP_DEBUG_DISPLAY false --raw
wp config set WP_DEBUG_LOG true --raw
