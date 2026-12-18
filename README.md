# FutbolBO — tema de bloques

Tema base para el portal de noticias deportivas. Sin dependencias ni proceso de build.

## Estructura

```
futbolbo/
├── style.css               Cabecera del tema (nombre, versión, requisitos)
├── theme.json              Colores, tipografías, espaciados y estilos globales
├── functions.php           Carga de CSS y categoría de patterns
├── assets/css/main.css     CSS que theme.json no cubre (grilla, cabecera, anuncios)
├── parts/                  Partes reutilizables: header.html, footer.html
├── templates/              Plantillas: home, single, archive, search, page, 404, index
└── patterns/               Bloques prearmados (grilla de noticias)
```

## Desarrollo local con wp-env (requiere Docker y Node)

```bash
cd futbolbo
npx @wordpress/env start
```

- Sitio: http://localhost:8888
- Admin: http://localhost:8888/wp-admin (usuario `admin`, contraseña `password`)
- Activa el tema en Apariencia → Temas.

## Flujo de trabajo

1. Diseña en el Editor del sitio (Apariencia → Editor).
2. Guarda los cambios en los archivos del tema con Create Block Theme → "Save Changes to Theme".
3. Revisa el diff y haz commit en git.
4. Sube el tema a staging, pruébalo y recién después actívalo en producción.

## Próximos pasos sugeridos

- Plantilla `tag.html` para páginas de equipo (escudo, descripción, últimas notas).
- Bloques propios en React con `npx @wordpress/create-block`: tabla de posiciones, ficha de partido.
- Fuente propia autoalojada (agregarla en theme.json → fontFamilies con fontFace).
