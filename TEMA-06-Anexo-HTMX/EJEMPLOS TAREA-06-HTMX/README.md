# Ejemplos de tarea: AJAX sin Jaxon, con htmx

Tres tareas de ejemplo, de menos a más, sobre los contenidos del anexo de htmx: el PHP devuelve **fragmentos de
HTML** y los atributos `hx-*` de la página dicen cuándo se piden y dónde se colocan, sin escribir JavaScript.
Todas usan **htmx 2.0.11**, que va copiado en la carpeta `js/` de cada solución (sin CDN y sin Composer).

| Carpeta | Nivel | Contenidos principales |
|---|---|---|
| [`TAREA-06-BASICA-CatalogoBiblioteca`](TAREA-06-BASICA-CatalogoBiblioteca/ENUNCIADO.md) | Básico | **Búsqueda activa.** El catálogo de la biblioteca del instituto (SQLite que se crea sola): buscador con `hx-trigger="input changed delay:300ms, search"`, filtro por género con `hx-include`, indicador de carga, «Cargar más» que se sustituye a sí mismo (`outerHTML`), `hx-push-url` e historial (`HX-History-Restore-Request`, `Vary: HX-Request`); el mismo PHP pinta la página entera o el fragmento, y la página funciona sin JavaScript. `LIKE` con los comodines escapados. |
| [`TAREA-06-BASICA-ListaCompraBaio`](TAREA-06-BASICA-ListaCompraBaio/ENUNCIADO.md) | Básico | **Altas, cambios y bajas sin recargar.** La lista de la compra del Bar Baio en un JSON con `flock`: alta con `hx-post` + `beforeend`, errores **422** mostrados gracias a `responseHandling`, contador actualizado **fuera de banda** (`hx-swap-oob`), marcar como comprado (`outerHTML`), borrar con `hx-delete` + `hx-confirm` y animación, token CSRF en `hx-headers`. |
| [`TAREA-06-MEDIA-StockTienda`](TAREA-06-MEDIA-StockTienda/ENUNCIADO.md) | Medio | **La tienda con htmx, sesiones, roles y PDO.** Gestión del stock de la tienda (base de datos `t06h_stock`): login con `hx-post` y `HX-Redirect`, filtros por tienda y familia con `hx-get`, **editar en la fila** con `hx-get` / `hx-put` y error 422 dentro de la fila, cabecera `HX-Trigger` que recarga el resumen, roles (`encargado` / `consulta`), CSRF y sesión comprobados en cada petición. |

Cada tarea incluye:

- `ENUNCIADO.md`: caso práctico, requisitos numerados (R1, R2…), pistas, ampliaciones y criterios de puntuación sobre 10;
- `Requisitos.md`: requisitos funcionales y no funcionales con sus criterios de aceptación;
- `SOLUCION-01/`: la solución completa, con un `README.md` que explica el enfoque, **qué hace cada atributo `hx-*`**
  y qué mirar en F12 → Red (las cabeceras `HX-*` de la petición y de la respuesta y el fragmento HTML devuelto);
- `SOLUCION PASO A PASO/`: la construcción de la solución en 4 pasos (básicas) o 6 (media). El **paso 1** solo
  tiene la descomposición del problema en comentarios `TODO`; cada paso añade una idea; el **último paso es la
  solución completa**. Para ver qué añade cada paso, desde la carpeta de la tarea:

  ```
  git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
  ```

Para probarlas: `php -S localhost:8000` en la carpeta de la solución (o `-t public` si tiene carpeta `public/`).
`TAREA-06-MEDIA-StockTienda` trae su `stock.sql` (se puede ejecutar varias veces: empieza borrando la base de datos).

Todas las soluciones y todos los pasos se han probado automáticamente con PHP 8.2 y MariaDB 10.4 (XAMPP), enviando
las mismas peticiones que hace htmx (con sus cabeceras) y entradas malintencionadas, y las soluciones se han
comprobado además en un navegador.
