# Las tareas de Jaxon, resueltas con htmx

Las cuatro tareas de ejemplo que usan **Jaxon 5** (en `EJEMPLOS TAREA-06` de los materiales de Jaxon), con **el
mismo enunciado** y una propuesta de solución que usa **solo htmx 2.0.11**: sin Jaxon, sin Composer y sin ficheros
JavaScript propios (como mucho, algún atributo `hx-on` corto y explicado). Sirven para comparar las dos maneras de
hacer lo mismo: con Jaxon el servidor devuelve **órdenes** (`assign`, `append`, `alert`…) que ejecuta la librería
JavaScript; con htmx devuelve **HTML** y la página dice dónde se coloca.

| Carpeta | Nivel | Cómo queda con htmx |
|---|---|---|
| [`TAREA-06-BASICA-AforoTerraza`](TAREA-06-BASICA-AforoTerraza/ADAPTACION-HTMX.md) | Básico | Las funciones registradas pasan a acciones de un PHP que devuelve el panel con su semáforo; `prepend` → `afterbegin` fuera de banda, `alert` → caja de aviso con `HX-Retarget`, `call` → cabecera `HX-Trigger`; «Reiniciar» con `hx-confirm`; sondeo cada 30 s; todo funciona también sin JavaScript (PRG). Desaparece `aforo.js`. |
| [`TAREA-06-BASICA-TempoConcellos`](TAREA-06-BASICA-TempoConcellos/ADAPTACION-HTMX.md) | Básico | La clase `Tempo` registrada pasa a `prever.php`, que devuelve la tabla de la previsión; el desplegable lleva `hx-get` + `hx-trigger="change, load"`; «Consultando…» con `hx-indicator`; el aviso de error, fuera de banda. Open-Meteo desde PHP, caché y modo sin red, igual que con Jaxon. Desaparece `tempo.js`. |
| [`TAREA-06-MEDIA-IncidenciasTIC`](TAREA-06-MEDIA-IncidenciasTIC/ADAPTACION-HTMX.md) | Medio | La clase `Tablon` pasa a cinco endpoints (`filtrar`, `crear`, `resolver`, `estado`, `borrar`), cada uno con sus comprobaciones de sesión, rol, token CSRF y argumentos; errores del alta con 422 junto a cada campo; la fila nueva y los contadores, fuera de banda; un `<dialog>` que se abre y se cierra con `hx-on` y `HX-Trigger`. |
| [`TAREA-06-MEDIA-QuizAula`](TAREA-06-MEDIA-QuizAula/ADAPTACION-HTMX.md) | Medio | Las clases por rol pasan a `panel.php` y `pantalla.php` con una lista blanca de acciones; el sondeo de `setInterval` pasa a `hx-trigger="every 2s"` que envía la firma de cada bloque: el servidor responde **204** si nada ha cambiado, solo los bloques nuevos (fuera de banda) si algo cambia y **286** cuando termina la partida, que detiene el sondeo. |

Cada tarea incluye:

- `ENUNCIADO.md` y `Requisitos.md`: **los mismos** que la versión de Jaxon (se conservan tal cual: los requisitos que
  nombran Jaxon se cumplen con su equivalente de htmx);
- `ADAPTACION-HTMX.md`: tabla requisito a requisito (con Jaxon | con htmx), el JavaScript que desaparece, lo que
  no se puede hacer "solo con htmx" y las ventajas e inconvenientes que se ven en esa tarea;
- `SOLUCION-01/` (con su `README.md`) y `SOLUCION PASO A PASO/` (4 pasos en las básicas, 6 en las medias; el último
  es la solución completa). Las de nivel medio traen su `.sql` (el mismo de la versión de Jaxon).

Para probarlas: `php -S localhost:8000 -t public` en la carpeta de la solución. Todas las soluciones y todos los
pasos se han probado automáticamente con PHP 8.2 y MariaDB 10.4 (XAMPP), con las mismas peticiones que hace htmx y
entradas malintencionadas, y las cuatro soluciones se han comprobado en un navegador (en QuizAula, con un profesor
y un alumno a la vez).
