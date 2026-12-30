#!/bin/sh
# Pasa el validador del W3C a las dos portadas y a la página de error.
# Se ignoran sus avisos de CSS: no conoce light-dark(), container-type ni mask abreviado.
#
# Uso: npm run html -- https://sauco-web.local
# Necesita Java. Con otro ejecutable del validador: VNU="ruta/a/vnu" npm run html -- …
set -eu

URL="${1:-https://sauco-web.local}"
AQUI="$(cd "$(dirname "$0")/.." && pwd)"
TEMPORAL="$(mktemp -d)"
trap 'rm -rf "$TEMPORAL"' EXIT

curl -fsk "$URL/" -o "$TEMPORAL/es.html"
curl -fsk "$URL/en/" -o "$TEMPORAL/en.html"
curl -sk "$URL/no-existe/" -o "$TEMPORAL/404.html"

if [ -n "${VNU:-}" ]; then
	set -- "$VNU"
else
	set -- java -jar "$AQUI/node_modules/vnu-jar/build/dist/vnu.jar"
fi
"$@" --errors-only --filterpattern 'CSS: .*' "$TEMPORAL"/*.html
echo 'HTML sin errores.'
