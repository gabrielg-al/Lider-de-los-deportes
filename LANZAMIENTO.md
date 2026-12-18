# Lanzamiento de FutbolBO 1.0.0

Lista para cambiar el tema del sitio en vivo (liderdelosdeportes.com, en Hostinger) de Newsup a FutbolBO.

El cambio de tema no toca las notas, las fotos ni las URLs: solo cambia cómo se ven. Si algo sale mal, se vuelve a activar Newsup y todo queda como estaba.

## 1. Antes del día: ajustes del sitio en vivo

Estos ajustes viven en la base de datos del sitio en vivo, no en el tema. Se pueden hacer con Newsup todavía activo.

**Ajustes de WordPress**

- [ ] **Ajustes → Generales**
  - Título del sitio: `El Líder de los Deportes`, con tilde. Rank Math lo usa en los títulos de Google.
  - Zona horaria: `La Paz`.
  - Formato de fecha personalizado: `j \d\e F \d\e Y`, para que salga "13 de diciembre de 2026".
- [ ] **Ajustes → Comentarios**
  - Desmarcar "Permitir que se publiquen comentarios" y los avisos de enlaces (pingbacks).
  - En Entradas → seleccionar todas → Editar → Comentarios: No permitir.
- [ ] **Medios:** al logo, darle el texto alternativo `El Líder de los Deportes`.

**Rank Math**

- [ ] **Ajustes generales → Migas de pan:** activadas, separador `›`, etiqueta de inicio `Inicio` y "Quitar título de la entrada" activado. Si quedan desactivadas, el tema muestra su propia ruta, pero sin datos para Google.
- [ ] **Títulos y metadatos → Entradas → Tipo de esquema:** Artículo, tipo **News Article** (hoy dice BlogPosting).
- [ ] **Títulos y metadatos → Página de inicio:**
  - Título sin el " -" del final.
  - Una descripción de una o dos oraciones.
  - Una imagen para compartir en redes.

**Imagify**

- [ ] Activar la creación y el uso de **WebP**. Hoy la portada pesa 4.6 MB, casi todo en fotos.

## 2. Antes del día: contenido

- [ ] **Reescribir las descripciones de las categorías** (Entradas → Categorías). Google las muestra como descripción de cada sección y hoy son notas internas, como "contenido secundario" o "alto tráfico de búsqueda". También corregir "EUFA" en Champions League.
- [ ] **7 notas con URL numérica** (por ejemplo `/futbol-nacional/889/`): ponerles un slug con palabras y crear una redirección 301 desde la URL vieja (Rank Math → Redirecciones).
- [ ] **7 notas en "Uncategorized":** asignarles una sección y crear su redirección 301, porque la URL cambia.
- [ ] **Insertados rotos:**
  - Los 3 bloques de Código que pegaron un tuit, un TikTok y un enlace: convertirlos en insertados.
  - La playlist del Mundial: cambiar la dirección por `https://www.youtube.com/playlist?list=PL-uToctFZL9xeh1KGOH91tEY5dRVXQu85`.
  - El video de Facebook no se puede insertar: subirlo a YouTube o dejarlo como enlace.
- [ ] **3 imágenes enlazadas desde Facebook,** que ya no cargan: descargarlas de nuevo y subirlas a Medios.
- [ ] **Etiquetas duplicadas de clubes:** unir `Wilstermann SA` con `Wilstermann`, `Club Bolívar` con `Bolívar` y `Club Aurora` con `Aurora`.
- [ ] *(Opcional)* Crear la página **Contacto** para enlazarla desde el pie.

## 3. El día del lanzamiento

1. [ ] **Copia de seguridad completa.** En hPanel de Hostinger: Sitios web → Copias de seguridad → generar una copia nueva (archivos y base de datos). Descargarla.
2. [ ] **Subir el tema.** Apariencia → Temas → Añadir nuevo → Subir tema → `futbolbo-1.0.0.zip` → Instalar ahora. **Todavía no activar.**
3. [ ] **Vista previa.** En Apariencia → Temas, pasar el cursor sobre FutbolBO → **Vista previa en vivo**. Se ve el sitio con el tema nuevo, sin que los lectores lo vean. Revisar la portada, una nota y una sección.
4. [ ] **Activar FutbolBO.**
5. [ ] **Vaciar la caché.** LiteSpeed Cache → Purgar todo, o en hPanel → Caché.
6. [ ] **Comprobar, en el teléfono y en la computadora:**
   - [ ] Portada: las secciones muestran notas recientes.
   - [ ] Una nota: migas "Inicio › Sección", compartir por WhatsApp y notas relacionadas.
   - [ ] Una sección y un tema (por ejemplo `/tag/wilstermann/`).
   - [ ] La búsqueda y una URL inventada (debe mostrar "Página no encontrada").
   - [ ] El menú del teléfono abre y cierra, y el buscador de la cabecera funciona.
   - [ ] URLs viejas que deben seguir funcionando:
     - [ ] `/deportes-bolivia/a-bolivar-se-le-escapo-de-las-manos-y-always-ready-grita-bicampeon/`
     - [ ] `/futbol-nacional/889/` (o su URL nueva, si ya se redirigió)
     - [ ] `/category/futbol-nacional/`
     - [ ] `/sobre-nosotros/` y `/privacy-policy/`
7. [ ] **Google Search Console** → Inspección de URLs → pegar una nota → "Probar URL publicada": debe verse bien y sin errores.
8. [ ] **Desactivar el plugin "Ansar Import".** Solo servía para importar la demo de Newsup.
9. [ ] *(Opcional)* Probar la portada en [PageSpeed Insights](https://pagespeed.web.dev/).

## Si algo sale mal

- **Un detalle visual:** anotarlo y corregirlo en el tema local. Después se sube la versión nueva (Apariencia → Temas → Añadir nuevo → Subir tema reemplaza la anterior).
- **Algo grave:** Apariencia → Temas → **activar Newsup**. El sitio vuelve a verse como antes, con el mismo contenido y las mismas URLs.
- **Si se rompió algo más que el tema:** restaurar la copia de seguridad del paso 1.

## Después del lanzamiento

- [ ] **Git:** unir la rama `rediseno-v1` a `main`, crear la etiqueta `v1.0.0` y subir los cambios a GitHub.
- [ ] **Revisar Search Console durante 2 semanas:** páginas indexadas y Métricas web principales. Las URLs no cambian, así que no debería haber caídas.
- [ ] **Siguiente versión (1.1):** páginas de equipo.
