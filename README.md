# FutbolBO — tema de bloques

Tema de bloques para **El Líder de los Deportes** (liderdelosdeportes.com). Sin dependencias ni proceso de build.

## Estructura

```
futbolbo/
├── style.css               Cabecera del tema (nombre, versión, requisitos)
├── theme.json              Colores, tipografías, espaciados y estilos globales
├── functions.php           Carga de CSS, estilos de bloque, insertados que fallan
├── inc/plantillas.php      Categoría principal, consultas por sección, relacionadas,
│                           menú activo y shortcodes (compartir, migas, año)
├── inc/rendimiento.php     Prioridad y tamaño de las fotos, precarga de fuentes,
│                           sin script de emojis
├── inc/carrusel.php        Carrusel de la portada (con assets/js/carrusel.js)
├── inc/anuncios.php        Espacios publicitarios A, B, D y E
├── DESIGN.md               Reglas de diseño: qué hay en theme.json y por qué
├── assets/css/main.css     CSS que theme.json no cubre
├── assets/fonts/           Oswald y Source Sans 3 (con sus licencias)
├── parts/                  header.html (logo, menú, buscador), footer.html y
│                           anuncio-*.html (espacios publicitarios, vacíos)
├── templates/              front-page, home, single, category, tag, archive,
│                           search, page, 404, index
├── patterns/               portada-principal, secciones-portada, grilla-noticias,
│                           pagina-apoyanos
└── styles/sections/        Estilos de bloque: tarjeta, superficie, seccion-oscura
```

## Desarrollo local con WordPress Studio

El sitio local (`~/Studio/lider-de-los-deportes`) está configurado igual que producción:

| Ajuste | Valor |
|---|---|
| WordPress | 6.9 (misma versión que el sitio en vivo) |
| Zona horaria / idioma | `America/La_Paz` / `es_ES` |
| Enlaces permanentes | `/%category%/%postname%/`, con `/category/` y `/tag/` como base |
| Contenido | Importado del sitio en vivo (export del 18-12-2026) |
| Plugins | Rank Math SEO, Create Block Theme, WordPress Importer |

**Rank Math debe estar activo en local:** algunas notas toman la categoría de su URL de la "categoría principal" de Rank Math. Sin el plugin, esas URLs cambian.

```bash
studio status                 # URL local, versión de WordPress y PHP
studio start --skip-browser   # iniciar el sitio
studio wp theme activate futbolbo
```

## Flujo de trabajo

1. Edita los archivos del tema, o diseña en el Editor del sitio (Apariencia → Editor).
2. Si usaste el Editor: **Create Block Theme → "Save Changes to Theme"**, y después borra las personalizaciones guardadas en la base de datos. Si no lo haces, la copia de la base de datos tapa los archivos y los cambios en los `.html` "no funcionan".
3. Revisa el diff y haz commit.
4. Para publicar, genera el .zip del tema y súbelo en el sitio en vivo (Hostinger) en **Apariencia → Temas → Añadir nuevo → Subir tema**:

   ```bash
   git archive --format=zip --prefix=futbolbo/ -o ../futbolbo.zip HEAD
   ```

   Nunca subas la base de datos local al sitio en vivo: pisaría las notas publicadas después del export.

## Fuentes

Alojadas en el tema (`assets/fonts/`), sin llamadas a Google Fonts. Solo el subconjunto latino, que cubre el español (á é í ó ú ñ ü ¿ ¡).

| Uso | Fuente | Archivo | Peso |
|---|---|---|---|
| Titulares, menú, nombre del sitio | Oswald 500–700 | `oswald-latin-500-700.woff2` | 21 KB |
| Texto, etiquetas, botones | Source Sans 3 400–700 | `source-sans-3-latin-400-700.woff2` | 28 KB |
| Cursiva del texto | Source Sans 3 Italic 400–700 | `source-sans-3-latin-italic-400-700.woff2` | 28 KB, solo se descarga en notas con cursiva |

Ambas tienen licencia SIL Open Font License 1.1 (`OFL-Oswald.txt`, `OFL-SourceSans3.txt`), que permite incluirlas en el tema. Oswald no tiene cursiva.

## Reglas

- **No anidar ni renombrar categorías.** La categoría forma parte de la URL de cada nota; cualquier cambio necesita una redirección 301 en Rank Math.
- **Probar en WordPress 6.9**, la versión de producción.
- Nombres y slugs en español (`futbolbo/grilla-noticias`).

## Hoja de ruta

- **v1.0 — Rediseño:** sistema de diseño, plantillas, rendimiento/SEO/accesibilidad, lanzamiento.
- **v1.1 — Páginas de equipo:** plugin `futbolbo-datos` con la taxonomía `equipo` (escudo, ciudad, estadio).
- **v1.2 — Fixture y tablas de posiciones:** partidos, tabla, ficha de partido, barra de resultados.
