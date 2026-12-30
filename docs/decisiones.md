# Decisiones

Lo que no se deduce leyendo el código.

## Rendimiento

- **Todo el CSS va dentro del HTML.** Comprimido pesa menos de lo que cuesta ir a buscarlo. WordPress deja de incrustar a partir de 40 KB, así que el tema sube ese límite.
- **La física se pide tarde.** La de la umbela, después de `load`; la de las bayas, al acercarse al contacto. La página ya se ve completa antes.
- **Las flores crecen con CSS, no con JavaScript.** Así no desaparecen y vuelven a salir cuando arranca la física.
- **Solo se anima `transform`, `opacity` y `clip-path`.** El punto del diagrama de integraciones podría moverse con `stroke-dashoffset`, pero obligaría a repintar.
- **El margen es de bytes.** El JavaScript inicial roza los 30 KB. Lo próximo que se añada obliga a quitar o aplazar algo.

## Accesibilidad

- **Las flores solo responden al puntero.** Por eso la lista de webs existe también como texto, con los mismos enlaces.
- **Sin JavaScript se lee todo.** Los controles que no harían nada no se enseñan, y las capturas de los proyectos se ven una debajo de otra.
- **El menú de móvil es un `popover`.** El navegador se encarga del foco, de Escape y del clic fuera.
- **La cabecera vuelve al subir.** Nunca tapa el elemento que tiene el foco, y aparece si se llega a ella con el teclado.

## Bloques

- **No hay compilación.** Cada bloque es `block.json`, `render.php` y un módulo nativo. `autoRegister` lo lleva al editor.
- **La portada es un patrón que reúne otros,** uno por sección. WordPress los guarda en caché: tras cambiarlos, `wp eval 'wp_get_theme()->delete_pattern_cache();'`.
- **Los dibujos se generan** con `npm run dibujos`. La pose inicial de la planta sale en el HTML, así que nada se mueve de sitio al arrancar.
- **Una flor pulsada abre su web a los 0,9 segundos,** cuando han caído los pétalos. Safari bloquea las ventanas que tardan más de un segundo.

## Idiomas

- **Un solo juego de patrones,** con los textos en español. El inglés sale de los ficheros `.po` de `languages/`. Tras cambiarlos: `wp i18n make-php themes/sauco/languages` y lo mismo con `plugins/sauco-bloques/languages`.
- **Los `id` de las secciones no se traducen.** Los usan el CSS y los bloques.
- **Al convertir un sitio en Multisite,** `wp core multisite-convert` añade `/blog/` a las direcciones de los artículos. Hay que volver a poner la estructura anterior.

## Privacidad

- **Ninguna petición a terceros.** Las fuentes se sirven desde el tema.
- **La demostración de analítica no envía nada.** Los eventos se quedan en el navegador.
- **El contador del CV guarda un número por día.** Ni IP, ni navegador, ni cookies. `/cv/` se sirve con `no-store`: si una caché lo guardara, dejaría de contar.
