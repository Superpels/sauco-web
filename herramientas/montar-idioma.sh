#!/bin/sh
# Monta el sitio en español o en inglés dentro de una red Multisite por subdirectorios.
# Espera el tema y los plugins ya colocados en wp-content. En una red nueva: primero «es» y luego «en».
#
# Uso: herramientas/montar-idioma.sh https://sauco-web.com es|en
# Con otro ejecutable de WP-CLI: WP="ruta/a/wp" herramientas/montar-idioma.sh …
set -eu

URL="${1:?Falta la dirección del sitio en español}"
IDIOMA="${2:?Falta el idioma: es o en}"
AQUI="$(cd "$(dirname "$0")" && pwd)"
# «command» evita que la función se llame a sí misma.
wp() { command "${WP:-wp}" "$@"; }

case "$IDIOMA" in
	es)
		SITIO="$URL"
		PAGINA=Portada
		wp theme enable sauco --network
		wp language core install es_ES
		;;
	en)
		SITIO="$URL/en/"
		PAGINA=Home
		wp site create --slug=en --title='Antxon Saúco'
		;;
	*)
		echo "Idioma desconocido: $IDIOMA" >&2
		exit 1
		;;
esac
aqui() { wp "$@" --url="$SITIO"; }

aqui theme activate sauco
aqui plugin activate sauco-bloques

# En WordPress, el inglés es la ausencia de idioma.
[ "$IDIOMA" = es ] && aqui option update WPLANG es_ES || aqui option update WPLANG ''
aqui option update blogdescription 'Senior WordPress Developer & CRO Engineer'
aqui option update timezone_string 'Europe/Madrid'
aqui option update default_comment_status closed
aqui option update default_ping_status closed

# WordPress estrena cada sitio con una entrada y una página de ejemplo.
aqui post delete 1 2 --force

PORTADA="$(aqui post create --post_type=page --post_status=publish --post_title="$PAGINA" --post_content='<!-- wp:pattern {"slug":"sauco/portada"} /-->' --porcelain)"
aqui option update show_on_front page
aqui option update page_on_front "$PORTADA"

aqui eval-file "$AQUI/cargar-proyectos.php"
aqui rewrite structure '/%postname%/'
