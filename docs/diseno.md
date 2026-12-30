# Diseño

El saúco es el apellido de Antxon y una planta. En modo claro la web tiene flores; en oscuro, bayas. La umbela de la portada tiene una flor por cada web entregada, y su tallo recorre la página hasta el contacto.


## Reparto en bloques

Lo que es texto y columnas se hace con bloques del núcleo en patrones; solo se crea un bloque cuando hay lógica.

| Sección | Superficie | Cómo se construye | JavaScript |
|---|---|---|---|
| Cabecera | hoja | parte de plantilla, `sauco/tema`, `sauco/rayos-x` | sí, mínimo |
| `#inicio` | hoja | patrón y `sauco/umbela` | tras el primer pintado |
| `#sobre-mi` | papel | patrón | no |
| `#integraciones` | noche | patrón y `sauco/integraciones` | al acercarse |
| `#trayectoria` | papel | patrón y `sauco/proyectos` (lee el tipo `proyecto`) | al acercarse |
| `#stack` | papel | patrón | no |
| `#analitica` | hoja | patrón y `sauco/medicion` | al acercarse |
| `#como-trabajo` | papel | patrón y `sauco/movimiento` (botón de parar) | mínimo |
| `#contacto` | vino | patrón y `sauco/bayas` | al acercarse |
| Pie | noche | parte de plantilla | no |

Cada sección es un `<section>` con su `<h2>`, su `id` y `aria-labelledby`.

## Movimiento

**Umbela.** Un SVG de 64 flores en 3D proyectado a 2D. Las flores crecen al cargar, oscilan, se apartan del cursor con un muelle y sueltan los pétalos al pulsarlas. Al cambiar de modo la planta se da la vuelta y las flores pasan a bayas.
- La pose inicial se calcula al compilar y sale en el HTML del servidor, para que se vea sin JavaScript y no mueva nada al arrancar.
- Dibuja la flor una vez con `<symbol>` y repítela con `<use>`.
- El LCP tiene que ser el `h1`, no la planta. La animación empieza después.
- Para el bucle con `IntersectionObserver` y con la pestaña oculta. En móvil, sin física del cursor.
- El SVG es `role="img"` con descripción. Las flores solo responden al puntero, así que la lista de webs existe también como texto alcanzable con teclado, en un `<details>` bajo la planta.

**Cabecera.** Se va con la página al bajar y vuelve al subir como una barra de 68 px, con el fondo de la sección hoja al 85 % y desenfoque. Arriba del todo recupera su aspecto normal. Si recibe el foco con el teclado, aparece. Sin JavaScript se queda en su sitio. Por debajo de 1080 px el menú es un `popover` que abre un botón: se cierra al elegir sección, al mover la página, con Escape o al tocar fuera.

**Tallo.** CSS puro: `animation-timeline: view()` y una línea de tiempo con nombre en el contenedor. Sin soporte, el tallo se ve entero. En cada título brota una flor, o unas bayas en oscuro.

**Integraciones.** Tres botones, un diagrama y un ejemplo del envío. Al pulsar, un punto recorre la línea hasta Salesforce y sube el contador, anunciado con `aria-live="polite"`. Los datos son de ejemplo y se dice.

**Proyectos.** Una lista de botones con `aria-pressed`. La captura se abre con forma de flor mediante `clip-path`. Al pasar el puntero, al enfocar o al pulsar, cambia la captura.

**Medición.** Un registro real de lo que pasa en la página, que no sale del navegador. Con el permiso denegado, no registra y borra lo anterior. No usa cookies.

**Bayas.** 26 círculos con colisiones propias, solo cuando se ven. Decorativas: `aria-hidden="true"`.

**Rayos X.** Enseña el nombre del bloque de cada sección, fotogramas por segundo, elementos, contraste y eventos. Los datos se miden de verdad. «0 librerías externas» solo se muestra si sigue siendo cierto.

## Modo claro y oscuro

Sigue al sistema. El botón guarda la elección en `localStorage` y pone `data-tema` en `<html>`; un script mínimo en `<head>` la aplica antes de pintar. No se usa una cookie, porque rompería la caché de página.

Las formas cambian con `--flor` y `--fruto` de `roles.css`: `transform: scale(var(--flor))` y `scale(var(--fruto))`.

## Logo

En `themes/sauco/assets/logo`. Solo «Saúco». Flor en claro, bayas en oscuro. El favicon es siempre la flor, porque las bayas no se leen a 16 px. En la cabecera, el símbolo va en línea y el nombre es texto real. Si `simbolo-flor.svg` se repite en línea, cambia el `id` de su máscara.
