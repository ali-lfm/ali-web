# CLAUDE.md · Web de la ALI

Tema de bloques de WordPress para la web de la ALI (asociación de padres del Lycée français de Madrid).
Lo editan voluntarias sin conocimientos técnicos y lo mantiene una sola persona en ratos libres:
**la sencillez manda sobre la elegancia técnica.**

## Reglas del tema (no negociables)

- Solo bloques nativos de WordPress. Sin page builders (Elementor, etc.) y sin plugins en el tema.
- Sin dependencias ni build. Se editan ficheros y se suben; no hay npm, composer ni bundlers.
- No se toca el núcleo de WordPress ni se hacen hacks en `wp-config.php` desde el tema.
- Diseño en `theme.json` (colores, tipografía, espaciados). Nada de colores en hex dentro de
  `style.css`, patrones o plantillas: se usan los tokens de la paleta.
- Contraste mínimo AA (4.5:1) en cualquier combinación de texto y fondo. Los fondos claros
  llevan texto oscuro; nunca texto blanco sobre amarillo.
  Excepción: el texto grande (a partir de 24 px, o 18,66 px en negrita) puede bajar a 3:1, como
  permite WCAG AA. Solo se usa para titulares; el texto pequeño (sobretítulos, etiquetas, enlaces,
  botones) siempre cumple 4.5:1. Combinaciones que solo pasan 3:1: ver README.
- Texto por defecto en francés. Las cadenas de PHP van con `__( '…', 'ali' )`.
- El contenido que editan las voluntarias vive en la base de datos, no en Git. Todo lo que deba
  poder editarse se diseña como patrón o plantilla con bloqueo `contentOnly`.

## Entornos

| Entorno | Dónde | Notas |
|---|---|---|
| Local | LocalWP (Windows) | El tema se clona en `wp-content/themes/ali` |
| Staging | `https://nueva.scolidaires.org` (carpeta `/staging` del hosting IONOS) | `noindex` activado; no es público |
| Producción | `alilfmadrid.com` (salida prevista en enero de 2027) | Aún no existe |

- El tema se despliega como carpeta `ali` dentro de `wp-content/themes/`.
- Los menús usan URLs relativas: el sitio debe estar en la raíz del dominio con permalinks
  `/%postname%/`.
- `tools/seed.php` es solo para local y staging. Nunca se ejecuta en producción.

## Flujo de trabajo con Git

- `main` siempre está en estado desplegable. No se empuja directamente a `main`.
- Una rama por cambio (`feat/…`, `fix/…`, `docs/…`) y una PR pequeña y revisable.
- Mensajes de commit en español, en imperativo y concretos.
- Si dos agentes o personas trabajan a la vez, cada uno en su propia rama y clon; nunca dos
  sobre el mismo árbol de trabajo.
- Cada PR que cambie CSS o añada/cambie un patrón sube la versión en la cabecera de `style.css`:
  WordPress cachea el CSS y la lista de patrones por versión del tema, y sin subirla el navegador
  y el insertador siguen viendo lo anterior.
- Antes de abrir una PR: `php tools/check.php --base=origin/main` (colores en hex, dominio de
  traducción, marcado de bloques, versión; lo mismo corre solo en GitHub), revisar la home y una
  entrada en staging o en local.

## Qué NO hacer

- No guardar contraseñas, claves, IPs ni credenciales de ningún tipo en el repositorio, ni en
  README, ni en commits, ni en ejemplos.
- No añadir plugins, bibliotecas JavaScript (un script propio y mínimo sí, como map.js o lang.js), CDNs ni fuentes cargadas desde servidores externos
  (las fuentes se alojan en el propio tema).
- No introducir cambios que solo funcionen si alguien edita la base de datos a mano.
- No borrar contenido ni usuarios existentes del sitio sin confirmación expresa.
- No tocar el DNS, el hosting ni el correo desde el código; eso se decide fuera del repo.

## Estructura

```
style.css        Cabecera del tema + pocas reglas CSS (foco, cartas, categorías)
theme.json       Paleta, tipografía, espaciados, estilos de bloques
functions.php    Carga de estilos y categoría de patrones «ALI»
templates/       front-page, home, index, single, page, archive, 404
parts/           header.html, footer.html
patterns/        Un fichero por sección de la home
inc/             sections.php: piezas comunes de las páginas (cabecera, bloques, banda final); scolidaires.php: textos y maquetación de las actividades de Scolidaires; legal.php: textos legales y datos de la asociación; render.php: retoques al mostrar (migas con enlaces, espacio fino en la puntuación francesa)
tools/seed.php   Datos de ejemplo (WP-CLI)
tools/redirects.htaccess  Redirecciones 301 de la web vieja a la nueva (se pega en la vieja el día de la salida)
tools/check.php  Comprobación automática de estas reglas (solo PHP; también en .github/workflows)
assets/          Fuentes, formas, imágenes y dos scripts propios mínimos (js/map.js: carga el mapa al pulsar; js/lang.js: el selector FR | ES maneja GTranslate)
```

## Decisiones ya tomadas

- Una sola web y un solo dominio; `ali.scolidaires.org` pasará a redirigir con 301.
- Traducción automática con GTranslate (único plugin de traducción), con el francés por defecto.
  Versión gratuita (traducción por cookie, misma URL): el español no se indexa. Se activa Search Console y se
  revisa en fase 2 si hay búsquedas en español antes de pasar a GTranslate de pago o a traducción manual.
- Formularios con Google Forms embebido; sin pagos en la web en la primera versión.
- Fase 2 (después de enero): agenda, actividades como tipos de contenido propios, inscripciones,
  roles granulares. No se adelanta trabajo de fase 2 sin acuerdo previo.
