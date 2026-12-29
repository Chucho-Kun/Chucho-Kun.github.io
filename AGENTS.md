# AGENTS.md

Sitio de portafolio estático (HTML/CSS/JS plano, sin package.json, sin build, sin tests) servido directamente desde la raíz del repo por GitHub Pages en `Chucho-Kun.github.io`.

## Estructura

- Cuatro páginas principales, cada una es un cascarón mínimo: `index.html` (frontend dev, `js/sitios.js`), `design.html` (`js/design.js`), `mailing.html` (`js/mailing.js`), `gaming.html` (`js/gaming.js`). Todas comparten `css/styles.css` y cargan `js/nav.js` al final del body.
- Cada `js/<pagina>.js` define un `let sitios = [...]` global y construye la cuadrícula de proyectos en `#cont`. Para agregar/editar un proyecto, edita solo su arreglo de datos; las imágenes deben existir en `img/<img>.jpg`.
- `js/nav.js` define el arreglo `navigation` y renderiza el menú en `#nav`, marcando `seleccionado` comparando `window.location.pathname` con la URL. Para agregar una página/sección, actualiza `navigation` y agrega `<td id="nav"></td>` + los dos scripts en orden (`js/<pagina>.js` y luego `js/nav.js`).
- `img/` contiene las capturas; `editable.psd` es el archivo fuente de diseño (6 MB, no tocar).
- `unity/` es una exportación legacy de Unity WebGL (assets binarios/ofuscados generados). No editar; los enlaces de juegos en vivo apuntan a `https://impresionypublicidad.com.mx/portfolio/`, no a `unity/`.

## Trampas comunes

- `css/styles.css` usa variables de tema en `:root` (`--fondo-texto`, `--titulo-web`, `--githuburl`) y la fuente Jost auto-hospedada desde `css/fonts/`.
- Los enlaces del nav usan rutas absolutas desde la raíz (`/design.html`), así que previsualiza con un servidor en la raíz del repo (p. ej. `python3 -m http.server`), no desde un subdirectorio ni `file://` (el estado `seleccionado` depende de `pathname`).
- Los assets y la imagen de perfil usan sufijos para romper caché (`?1`, `?2`); súbelos al reemplazar una imagen existente para que los usuarios de GitHub Pages vean el cambio.
- El deploy real es GitHub Pages sirviendo `main`; no agregues Next.js ni workflows de build que requieran `package.json`.
- `.gitignore` excluye `.DS_Store`, `*.psd` y `unity/online/HTML5.zip`; no los vuelvas a versionar.
- El contenido mezcla inglés y español; usa el idioma de la sección/archivo que edites.
