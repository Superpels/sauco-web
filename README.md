# sauco-web.com

Código de [sauco-web.com](https://sauco-web.com), la web personal de Antxon Saúco, desarrollador WordPress senior y CRO engineer.

Es un tema de bloques y un plugin escritos a mano: sin constructores, sin jQuery y sin librerías de JavaScript en el navegador. *Saúco* es un apellido y también una planta: en modo claro la web tiene flores y, en oscuro, bayas.

![Portada: «Código WordPress hecho a mano, medido y pensado para vender», junto a una umbela de saúco](plugins/sauco-bloques/redes/portada-es.png)

## Límites

Si un efecto rompe un límite, se quita el efecto. GitHub Actions monta un WordPress desde cero en cada cambio y comprueba todos menos el INP, que se mide a mano.

| Medida | Máximo |
|---|---|
| LCP en móvil | 1,5 s |
| INP | 100 ms |
| CLS | 0,05 |
| JavaScript en la primera carga | 30 KB comprimido |
| Peso de la página | 150 KB comprimido, sin capturas |
| Accesibilidad | WCAG 2.2 AA y 0 errores en axe |
| HTML | 0 errores en el validador del W3C |

## Por dónde empezar a leer

- [`plugins/sauco-bloques/bloques/umbela`](plugins/sauco-bloques/bloques/umbela): la planta de la portada. Un SVG en 3D que sale dibujado del servidor y cobra vida después de cargar.
- [`plugins/sauco-bloques/compartido/pagina.js`](plugins/sauco-bloques/compartido/pagina.js): el bucle que anima todo y se para fuera de pantalla, con «reducir movimiento» o con el botón de la página.
- [`plugins/sauco-bloques/cv.php`](plugins/sauco-bloques/cv.php): un contador de descargas sin JavaScript, cookies ni datos personales.
- [`mu-plugins/sauco-idiomas.php`](mu-plugins/sauco-idiomas.php): español e inglés con Multisite, sin plugin de idiomas.
- [`herramientas/comprobar.mjs`](herramientas/comprobar.mjs): las pruebas que vigilan los límites.
- [`docs/decisiones.md`](docs/decisiones.md): por qué está hecho así.

## Arrancar

Necesitas WordPress 7.0, PHP 8.3 y una red Multisite por subdirectorios. No hay compilación: los bloques son PHP y módulos nativos.

```bash
ln -s "$PWD/themes/sauco" /ruta/a/wp-content/themes/sauco
ln -s "$PWD/plugins/sauco-bloques" /ruta/a/wp-content/plugins/sauco-bloques
ln -s "$PWD"/mu-plugins/*.php /ruta/a/wp-content/mu-plugins/

cd /ruta/a
/ruta/al/repositorio/herramientas/montar-idioma.sh https://tu-web es
/ruta/al/repositorio/herramientas/montar-idioma.sh https://tu-web en
```

`montar-idioma.sh` es para una instalación nueva: borra la entrada y la página de ejemplo de WordPress.

## Comprobar

```bash
composer install && composer lint         # Estándares de WordPress
npm install
npm run comprobar -- https://tu-web       # Accesibilidad, peso, anchos y sin JavaScript
npm run html -- https://tu-web            # Validador del W3C (necesita Java)
npm run lighthouse -- --collect.url=https://tu-web/
```

## Licencia

El código se distribuye con licencia [GPL-2.0-or-later](LICENSE). La fotografía, el nombre y el logotipo no están incluidos en ella. Las fuentes Funnel Display y Funnel Sans tienen licencia SIL Open Font License 1.1.
