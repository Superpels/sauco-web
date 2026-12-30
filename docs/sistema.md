# Sistema de diseño

Los valores viven en `themes/sauco/theme.json`. Los roles y superficies, en `assets/css/roles.css`. Los estados, en `assets/css/estados.css`. Este documento explica cuándo usar cada cosa. El sistema es cerrado: no se añaden colores, tamaños ni espacios sin cambiar antes estos ficheros.

## Paleta

| Slug | Color | Uso |
|---|---|---|
| `papel` | `#fbfcf7` | Fondo claro, pétalos, texto sobre vino |
| `caja` | `#e9f0d8` | Cajas y capturas en claro |
| `hoja` | `#bcd48f` | Portada y analítica en claro |
| `tallo` | `#4f7a2c` | Dibujo de la planta en claro |
| `polen` | `#d9a400` | Centro de las flores |
| `tinta` | `#24112c` | Texto en claro |
| `ciruela` | `#5b4a62` | Texto secundario en claro |
| `vino` | `#a80f55` | Acento en claro, fondo de contacto |
| `rosa` | `#ff78ab` | Acento sobre fondos oscuros |
| `frambuesa` | `#d42a70` | Dibujo de la planta en oscuro |
| `noche` | `#2a1233` | integraciones, pie, cajas en oscuro |
| `hoja-noche` | `#231029` | Portada y analítica en oscuro |
| `fondo-noche` | `#150a1a` | Fondo oscuro y código |
| `marfil` | `#f8eef6` | Texto en oscuro |
| `lila` | `#cdb6d3` | Texto secundario en oscuro |
| `baya` | `#4b2262` | Bayas |
| `baya-honda` | `#36164a` | Bayas al fondo |
| `baya-viva` | `#5d2d7c` | Bayas en oscuro |
| `baya-clara` | `#a66fd2` | Bayas del logo |
| `brillo` | `#c9a6e6` | Reflejo de las bayas |

## Superficies y contraste

Cada sección usa una superficie, y la superficie decide texto, acento y foco. AA pide 4,5 en texto y 3 en foco y controles.

| Superficie | Dónde | Texto | Secundario | Acento | Foco |
|---|---|---|---|---|---|
| Papel | Fondo general, claro | `tinta` 17,09 | `ciruela` 7,83 | `vino` 7,11 | `vino` 7,11 |
| Caja | Cajas, claro | `tinta` 15,04 | `ciruela` 6,89 | `vino` 6,26 | `vino` 6,26 |
| Hoja | Portada y analítica, claro | `tinta` 10,87 | `tinta` 10,87 | `vino` 4,52 | `tinta` 10,87 |
| Noche | integraciones y pie; cajas en oscuro | `marfil` 15,05 | `lila` 9,11 | `rosa` 6,92 | `rosa` 6,92 |
| Vino | Contacto, en los dos modos | `papel` 7,11 | `papel` 7,11 | `hoja` 4,52 | `papel` 7,11 |
| Fondo noche | Fondo general, oscuro | `marfil` 17,02 | `lila` 10,30 | `rosa` 7,82 | `rosa` 7,82 |
| Hoja noche | Portada y analítica, oscuro | `marfil` 15,75 | `lila` 9,53 | `rosa` 7,24 | `rosa` 7,24 |

Dos pares van justos, con 4,52: `vino` sobre `hoja` y `hoja` sobre `vino`. Si se toca cualquiera de esos dos colores hay que volver a medir.

`tallo`, `polen`, `frambuesa` y las bayas son dibujo. No se usan en texto.

## Tipografía

Funnel Display 500 en títulos, con espaciado -0,025em (h3: -0,015em). Funnel Sans 400 y 500 en el resto. Los títulos llevan `text-wrap: balance`.

| Slug | Móvil (390) | Escritorio (1440) | Interlínea | Uso |
|---|---|---|---|---|
| `pequeno` | 16 px | 16 px | 1,45 | Notas, código y etiquetas. Es el mínimo |
| `base` | 18 px | 18 px | 1,55 | Texto corrido y botones |
| `intro` | 19 px | 21 px | 1,45 | Entradillas |
| `titulo-tres` | 22 px | 26 px | 1,15 | h3, nombre del logo, orígenes del diagrama |
| `destacado` | 28 px | 40 px | 1,1 | Principios, proyectos, email |
| `titulo-dos` | 36 px | 62 px | 1,02 | h2 de sección, «Salesforce» en escritorio |
| `titulo-uno` | 44 px | 76 px | 1 | h1 de la portada |
| `cifra` | 56 px | 84 px | 0,95 | Datos grandes |

## Espaciado

| Slug | Móvil | Escritorio |
|---|---|---|
| `minimo` | 4 px | 4 px |
| `muy-pequeno` | 8 px | 8 px |
| `pequeno` | 12 px | 12 px |
| `medio` | 16 px | 16 px |
| `grande` | 24 px | 24 px |
| `muy-grande` | 32 px | 32 px |
| `enorme` | 48 px | 48 px |
| `bloque` | 40 px | 72 px |
| `seccion` | 64 px | 80 px |
| `margen` | 20 px | 72 px |

`seccion` es el relleno vertical de cada sección, `margen` el lateral, `bloque` la separación entre grupos y entre columnas.

## Anchos

| Ancho | Valor | Uso |
|---|---|---|
| Texto | 640 px (`contentSize`) | Párrafos sueltos, unos 70 caracteres |
| Contenido | 1296 px (`wideSize`) | Todo lo demás, centrado. En el editor es la alineación ancha |
| Completo | 100 % | Solo los fondos de sección |

- Hasta 600 px: una columna. Se ocultan el tallo, las flores del margen, la barra de años y el texto de los botones de cabecera (queda el icono con `aria-label`).
- De 600 a 1080 px: las columnas se reparten solas (`auto-fit`, mínimo 460 px). El menú de anclas se abre con el botón «Menú», también por debajo de 600 px.
- Desde 1080 px: menú completo.
- Desde 1094 px, con la portada en dos columnas: mide como mínimo el alto de la pantalla.
- Por encima de 1440 px el contenido no crece. El tallo sigue pegado al contenido, a 36 px de su borde izquierdo.

## Estados

| Elemento | Reposo | Hover | Pulsado y táctil | Seleccionado |
|---|---|---|---|---|
| Botón lleno | fondo `--texto`, letra `--fondo` | fondo `--acento`, letra `--sobre-acento` | como hover, baja 1 px | |
| Botón de línea y controles | borde `--texto` | fondo `--texto`, letra `--fondo` | como hover, baja 1 px | `aria-pressed="true"`, como hover |
| Enlace | color heredado, subrayado de 1 px | `--acento`, 2 px | `--acento`, 3 px | |
| Enlace del menú | sin subrayado | `--acento`, subrayado de 2 px | 3 px | `aria-current="true"`, subrayado de 2 px |
| Fila de proyecto | `--texto` | `--acento`, se mueve 8 px | como seleccionado | `--acento`, se mueve 8 px, subrayado de 3 px |

- Foco: aro de 3 px, separado 3 px, color `--foco`, solo con `:focus-visible`. Es igual en móvil y escritorio.
- El hover va dentro de `@media (hover: hover)`. En táctil no debe quedarse pegado.
- Ningún estado depende solo del color: siempre cambia también el fondo, el subrayado o la posición.
- Botones y controles: 44 px de alto como mínimo. Enlaces sueltos: 24 px o más.
- Transiciones de 0,25 s, y ninguna con «reducir movimiento».
