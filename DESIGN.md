# Diseño de FutbolBO

Reglas de diseño del tema de **El Líder de los Deportes**. Los valores viven en `theme.json`; este archivo explica qué son y por qué. Si cambias uno, cambia el otro.

Para verlos todos juntos en el sitio local, abre la página **Guía de estilo** (`/guia-de-estilo/`). Solo existe en local y se genera con bloques copiados de notas reales.

## Principios

- **Pensado para teléfonos con datos móviles.** Poco peso, nada de jQuery y nada que salte mientras carga la página.
- **El sitio publica una nota por día, aproximadamente.** La portada tiene pocas secciones para no mostrar noticias viejas.
- **El rojo es la marca:** cabecera, etiquetas y botones. El texto de lectura siempre va en negro sobre blanco.

## Color — paleta A "Rojo Líder"

Tomada del logo (escudo rojo con "LD" blanco sobre un cuadrado rojo).

| Slug | Nombre | Hex | Uso |
|---|---|---|---|
| `primary` | Rojo logo | `#D20200` | Cabecera, botones, etiquetas de categoría, enlaces |
| `accent` | Rojo sombra | `#980800` | Estados hover y activo |
| `contrast` | Negro | `#181818` | Texto y pie de página |
| `muted` | Gris texto | `#5F5F5F` | Fechas, autores, pies de foto |
| `line` | Línea | `#ECE6E4` | Bordes y divisores |
| `surface` | Superficie | `#F6F3F2` | Cajas y secciones suaves |
| `base` | Blanco | `#FFFFFF` | Fondo |

Reglas:

- **La cabecera usa exactamente `#D20200`**, el mismo rojo del fondo del logo, para que el cuadrado del logo desaparezca. Si cambia el logo, revisa este color.
- **El rojo sobre negro (3.3:1) solo sirve para rellenos e insignias,** nunca para texto pequeño.
- **No nombres un color `border`.** WordPress usa la clase `has-border-color` en cualquier bloque con color de borde, y ese bloque heredaría el color como color de texto.
- **Colores funcionales,** para resultados en la v1.2; no dependen de la paleta:

  | Uso | Color | Contraste del texto blanco |
  |---|---|---|
  | EN VIVO | `primary` | 5.6:1 |
  | Victoria | `#1E7F45` | 5.0:1 |
  | Empate | `#6B7079` | 5.0:1 |
  | Derrota | `#7A1712` | 10.7:1 |

  La derrota es más oscura que el rojo del logo para no confundirse con una etiqueta.

### Contrastes comprobados (WCAG)

| Combinación | Contraste | Nivel |
|---|---|---|
| Blanco sobre `primary` (cabecera, botones, etiqueta) | 5.6:1 | AA |
| `primary` sobre blanco (etiquetas, enlaces) | 5.6:1 | AA |
| `contrast` sobre blanco (texto) | 17.8:1 | AAA |
| `muted` sobre blanco (fechas) | 6.4:1 | AA |
| Blanco sobre `contrast` (pie, sección oscura) | 17.8:1 | AAA |

## Tipografía — opción B

Alojadas en `assets/fonts/` (SIL OFL 1.1), solo con el subconjunto latino. En total pesan 49 KB por página, más 28 KB de cursiva en las notas que la usan.

| Rol | Fuente | Pesos | Dónde |
|---|---|---|---|
| `heading` | Oswald | 500–700 (se usa 600) | Titulares h1–h6, menú, nombre del sitio |
| `body` | Source Sans 3 | 400–700, con cursiva | Texto, etiquetas, botones, fechas |
| `mono` | Monoespaciada del sistema | — | Bloques de código (no descarga archivos) |

- **Oswald no tiene cursiva.** No uses cursiva en titulares.
- **Etiquetas:** Source Sans 3 700, en mayúsculas, con espaciado de 0.08em.
- **Menú:** Oswald 500, en mayúsculas, con espaciado de 0.03em.
- **No uses fuentes que solo tienen mayúsculas (Bebas Neue, Anton) para titulares.** Los titulares suelen tener 15 palabras y en mayúsculas se leen lento.

| Tamaño | Valor | Uso |
|---|---|---|
| `small` | 15 px | Fechas, etiquetas, pies de foto |
| `medium` | 18–19 px | Texto de las notas |
| `large` | 20–24 px | h3, bajadas, citas |
| `x-large` | 24–32 px | h2 |
| `xx-large` | 30–44 px | h1, título de la nota |

## Medidas y espaciado

- **Ancho del texto:** `contentSize` de 680 px, unos 75 caracteres por línea. **Ancho amplio:** `wideSize` de 1200 px, para fotos destacadas y la portada.
- **Escala de espaciado:** `10` 0.5rem · `20` 0.75rem · `30` 1rem · `40` 1.5rem · `50` 2.5rem · `60` 4rem.
- **Dentro de las notas:** 1.25rem entre párrafos y 2.5rem antes de cada subtítulo.
- **Radios:** 6 px para imágenes, botones y código; 8 px para tarjetas y superficies; 4 px para la etiqueta.

## Imágenes

- **Las fotos destacadas y de tarjetas se recortan a 16:9.** Las fotos del sitio vienen en muchas proporciones.
- **Sube imágenes de al menos 1200 px de ancho.** Así se ven nítidas como nota principal y aparecen en Google Discover.
- **Toda imagen lleva texto alternativo.**

## Estilos de bloque

| Estilo | Bloque | Archivo | Uso |
|---|---|---|---|
| Tarjeta | Grupo, Columna | `styles/sections/tarjeta.json` | Fondo blanco con borde fino |
| Superficie | Grupo, Columna | `styles/sections/superficie.json` | Fondo gris cálido ("Lo último", suscripción) |
| Sección oscura | Grupo | `styles/sections/seccion-oscura.json` | Fondo negro; títulos, enlaces, etiquetas y fechas en blanco |
| Etiqueta | Términos de la entrada | `functions.php` + `main.css` | Píldora roja con texto blanco |

**El color de las etiquetas va en `theme.json`, no en `main.css`.** Si va en el CSS, los estilos de sección no pueden cambiarlo.

## Contenido de las notas

- **Listas:** viñetas en rojo logo.
- **Enlaces:** subrayado fino y separado de las letras.
- **Citas:** borde rojo a la izquierda, texto en cursiva y autor en gris.
- **Código:** fondo de superficie, y el texto se ajusta para que nunca ensanche la página en un teléfono.
- **Insertados que WordPress no puede mostrar** se convierten en un enlace "Ver en YouTube / Ver el video en Facebook…" (filtro `render_block_core/embed` en `functions.php`). Los videos de Facebook no se pueden insertar en WordPress desde 2020.

## Páginas y plantillas

| Página | Plantilla | Qué muestra |
|---|---|---|
| Portada | `front-page.html` | Carrusel con las 5 notas más recientes, 3 secundarias y la columna "Lo último" (notas 9 a 14). Debajo, las secciones Fútbol Nacional, Selección y Fútbol Mundial con 4 notas cada una, y Multideportivo con 3. |
| Portada, página 2 en adelante | `home.html` | "Todas las noticias" en grilla |
| Sección | `category.html` | La primera nota en grande (foto a la izquierda y texto a la derecha) y debajo una grilla de 3 columnas |
| Tema (etiqueta) | `tag.html` | Lo mismo que la sección, con el antetítulo "Tema" |
| Nota | `single.html` | Categoría principal, título, autor y fecha, foto 16:9, texto, temas, botones para compartir (WhatsApp, Facebook y X) y 4 notas de la misma sección |
| Autor y fechas | `archive.html` | Título con prefijo ("Autor: …") y grilla |
| Búsqueda | `search.html` | Buscador y resultados |
| Error 404 | `404.html` | Mensaje, buscador y las 4 últimas notas |
| Página | `page.html` | Título y contenido |

Reglas:

- **La etiqueta de categoría es la categoría principal:** la misma que aparece en la URL, que Rank Math elige. Las tarjetas muestran solo esa (`inc/plantillas.php`). Si la nota solo está en "Uncategorized", no se muestra ninguna.
- **En la portada ninguna nota se repite.** Cada sección se salta las notas ya mostradas más arriba, incluso cuando una nota está en varias categorías.
- **Las secciones de la portada se eligieron por cuánto publican.** Para cambiarlas, edita la lista de `patterns/secciones-portada.php`.
- **El menú está escrito en `parts/header.html`, con enlaces relativos (`/category/…/`),** así que viaja con el tema y no hay que recrearlo en el sitio en vivo. El botón de menú se usa hasta los 1199 px: las 6 secciones y "Apóyanos" caben en una línea desde unos 1170 px, y se deja margen.
- **Las consultas buscan las categorías por slug (`futbolboCategoria`), no por ID.** Los ID cambian entre el sitio local y el sitio en vivo.
- **En teléfonos (menos de 600 px) las tarjetas son compactas:** foto chica a la izquierda y título a la derecha. Solo la nota principal y la primera de cada sección van en grande.
- **En las páginas de sección se ocultan las etiquetas de categoría de las tarjetas,** porque repetían o contradecían el título de la sección.
- **No hay bajada debajo del título.** Hoy los extractos de las notas son créditos de foto ("ARCHIVO", "LA VERDE FBF"). Se puede agregar cuando los extractos sean resúmenes de una oración.
- **No se muestran las descripciones de categoría.** Hoy son notas internas ("contenido secundario", "alto tráfico de búsqueda"); se pueden mostrar cuando se reescriban.
- **No hay comentarios.** En 8 meses el sitio recibió 12, todos sin aprobar.

## Rendimiento, SEO y accesibilidad

Medido con Lighthouse 12 (teléfono, 4G lenta simulada) el 18-12-2026, con compresión gzip como en producción.

| Página | Rendimiento | LCP | Peso | Accesibilidad | Buenas prácticas | SEO |
|---|---|---|---|---|---|---|
| Portada | 98 | 2.5 s | 382 KB | 100 | 100 | 92* |
| Nota | 98 | 2.3 s | 238 KB | 100 | 100 | 100 |
| Sección | 97 | 2.6 s | 287 KB | 100 | 100 | 100 |
| *Sitio en vivo hoy (Newsup), portada* | *64* | *11.0 s* | *4.6 MB* | *84* | *79* | *92* |

\* Le falta la meta descripción de la portada, que es un ajuste de Rank Math y no del tema.

Lo que hace el tema (`inc/rendimiento.php`):

- **La foto más grande carga primero.** La foto principal de la portada y la primera de cada sección llevan `fetchpriority="high"` y no son lazy. Son el LCP.
- **Cada foto declara su tamaño real en pantalla.** El atributo `sizes` dice 120 px en teléfono, 45vw en tableta y 390 px en escritorio, así un teléfono baja la miniatura y no la foto de 768 px. Las tarjetas fuera de la grilla principal (portada, relacionadas, 404) se cargan solo al acercarse a la pantalla.
- **Las dos fuentes principales se precargan.** La cursiva no.
- **Se quita el script de emojis de WordPress** (unos 6 KB por página).
- **Sin jQuery y sin código de terceros.** Solo cargan dos scripts pequeños de WordPress, para el menú y el buscador.

SEO:

- **Rank Math genera los datos para Google;** el tema no los duplica.
- **Las migas de la nota (`[futbolbo_migas]`) usan las de Rank Math cuando están activadas,** así el texto visible coincide con el BreadcrumbList. Si no están activadas, el tema muestra la misma ruta.
- **Cada página tiene un solo H1,** y los títulos siguen el orden h1 → h2 → h3.

Accesibilidad:

- **Anillo de foco visible al navegar con teclado:** rojo sobre fondo claro y blanco sobre la cabecera, el pie y las secciones oscuras.
- **Con "reducir movimiento" activado en el teléfono, no hay animaciones.**
- **Los enlaces que no dicen adónde llevan tienen texto para lectores de pantalla.** Por ejemplo, "Ver todo" lleva el nombre de la sección y los botones de compartir avisan "se abre en una pestaña nueva".
- **WordPress agrega el enlace "Saltar al contenido" y la etiqueta `lang="es"`.**

## Carrusel de la portada (versión 1.1)

- **Las 5 notas más recientes** (`patterns/portada-principal.php`, consulta 11, clase `carrusel`).
- **Una fila con desplazamiento horizontal y anclajes (scroll-snap):** se puede deslizar aunque no cargue el JavaScript. `assets/js/carrusel.js` agrega las flechas, los puntos y las flechas del teclado.
- **No gira solo.** Los carruseles automáticos son difíciles de leer y de usar con lector de pantalla.
- **Solo la primera foto carga primero** (`fetchpriority="high"`). Las otras 4 cargan cuando el lector desliza.
- **Botones de 44 px de alto,** y los puntos de 32 px de ancho, para que los 5 quepan en un teléfono de 360 px.

## Espacios publicitarios (versión 1.1)

Cada espacio es una parte de plantilla que empieza vacía. Se llena en **Apariencia → Editor → Patrones → Partes de plantilla** con una imagen del patrocinador y su enlace, o con el código de Google en un bloque HTML personalizado. La lógica está en `inc/anuncios.php`.

| Espacio | Parte de plantilla | Dónde | Computadora | Teléfono |
|---|---|---|---|---|
| A | `anuncio-cabecera` | Debajo del menú, en todas las páginas | 728 × 90 | 320 × 100 |
| B | `anuncio-entre-secciones` | Portada, entre Selección y Fútbol Mundial | 970 × 250 | 300 × 250 |
| D | `anuncio-lo-ultimo` | Portada, debajo de "Lo último" | 300 × 250 | 300 × 250 |
| E | `anuncio-nota` | Notas de 5 párrafos o más, después del 3.º | 300 × 250 | 300 × 250 |

Reglas:

- **Un espacio vacío no se muestra:** ni etiqueta ni hueco.
- **Uno lleno lleva la etiqueta "Publicidad" y reserva su alto** (90 o 100 px para A y 250 px para el resto), así la página no salta.
- **Las imágenes de los espacios cargan en diferido y con prioridad baja:** nunca le quitan la prioridad a la foto principal.
- **Banner por pantalla:** con los estilos de imagen "Solo computadora" y "Solo teléfono", A y B pueden tener un banner para cada pantalla. La imagen oculta no se descarga.
- **E lo agrega el tema solo, nadie lo inserta a mano.** No aparece en notas de 4 párrafos o menos, que hoy son 1 de cada 4.
- **Los archivos se piden al doble del tamaño** (por ejemplo 1456 × 180 para A) y pesan como máximo 150 KB, o 200 KB para B.
- **Nada de apuestas ni casinos:** la AJ no permite esa publicidad en Bolivia.
- **Los enlaces de los patrocinadores llevan etiquetas de campaña,** por ejemplo `?utm_source=liderdelosdeportes&utm_medium=banner&utm_campaign=cabecera`.
- **"Presentado por" (C) y los auspiciadores del pie (G) se dejaron fuera** de esta versión.

## Apóyanos (versión 1.1)

- **Página** `/apoyanos/`, creada con el diseño "Página: Apóyanos" (`patterns/pagina-apoyanos.php`). WordPress lo ofrece al crear una página nueva.
  - Los textos de por qué apoyar y de en qué usamos tu aporte son los del sitio y vienen escritos. El titular, el banco y la aclaración son campos con una ayuda que solo se ve en el editor: nada inventado llega al sitio.
  - **Debajo del QR (imagen con la clase `qr-apoyanos`) el tema agrega el botón "Descargar QR".** En el teléfono no se puede escanear la propia pantalla: se guarda la imagen y se sube desde la galería en la app del banco.
  - **El titular se muestra completo** para que quien dona lo compare con el que le muestra su banco antes de pagar.
- **El botón "Apóyanos" del menú y el banner "Apoya al Líder" (F) aparecen solo cuando la página está publicada.** El banner va al final de cada nota, después de los botones para compartir.

