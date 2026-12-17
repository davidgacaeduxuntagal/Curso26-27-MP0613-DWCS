# Ejemplos de tarea: aplicaciones web dinámicas con PHP y JavaScript (AJAX con Jaxon)

Cinco tareas de ejemplo, de menos a más, sobre los contenidos de los apuntes: validación en el cliente y en el
servidor, paso de datos de PHP a JavaScript, **AJAX "a mano"** con `fetch` y un PHP que responde JSON, una primera
**API web** (Open-Meteo) y la librería **Jaxon 5** (funciones y clases `FuncComponent` registradas, respuestas que cambian la página
sin recargarla, sesiones, PDO y seguridad de las llamadas AJAX).

| Carpeta | Nivel | Contenidos principales |
|---|---|---|
| [`TAREA-06-BASICA-InscripcionObradoiro`](TAREA-06-BASICA-InscripcionObradoiro/ENUNCIADO.md) | Básico | **PHP + JavaScript sin librerías.** Inscripción en un taller con plazas por turno: las reglas se escriben una vez en PHP y pasan a JavaScript con `json_encode` (flags `JSON_HEX_*`) y `data-*`; validación HTML5 + `setCustomValidity` y la misma en el servidor; `fetch` a un PHP que responde JSON (correo repetido, plazas libres; códigos 200/400/500); PRG, flash y fichero JSON con `LOCK_EX`. |
| [`TAREA-06-BASICA-AforoTerraza`](TAREA-06-BASICA-AforoTerraza/ENUNCIADO.md) | Básico | **Primera aplicación con Jaxon: funciones registradas.** Aforo compartido de la terraza del Bar Baio en un JSON con `flock`; `assign`, `html`, `prepend`, `clear`, `alert` y `call`; semáforo con clases CSS; validación de todos los argumentos; la página funciona sin JavaScript. |
| [`TAREA-06-BASICA-TempoConcellos`](TAREA-06-BASICA-TempoConcellos/ENUNCIADO.md) | Básico | **Jaxon con una clase registrada + primera API web.** El tiempo de la próxima salida de senderismo: la clase `Tempo` consulta Open-Meteo desde PHP (`file_get_contents` + `stream_context_create`, `http_build_query`, `json_decode` con `JSON_THROW_ON_ERROR`), caché de 30 minutos y aviso si el servicio no responde. Funciona sin red con respuestas reales grabadas. |
| [`TAREA-06-MEDIA-IncidenciasTIC`](TAREA-06-MEDIA-IncidenciasTIC/ENUNCIADO.md) | Medio | **Jaxon con formularios, sesiones, roles y PDO.** Tablón de incidencias del instituto: filtrar, dar de alta con errores junto a cada campo, cambiar de estado (solo coordinación TIC) y borrar sin recargar; en cada llamada, sesión, rol y argumentos comprobados. Base de datos `t06_incidencias`. |
| [`TAREA-06-MEDIA-QuizAula`](TAREA-06-MEDIA-QuizAula/ENUNCIADO.md) | Medio | **Jaxon con clases por rol y sondeo.** Cuestionario en directo: el profesorado lanza preguntas y el alumnado responde con un alias; reglas en el servidor (`UNIQUE`, error 1062, `UPDATE … WHERE estado`), pantallas que se actualizan solas con `setInterval` enviando solo lo que cambia. Base de datos `t06_quiz`. |

Cada tarea incluye:

- `ENUNCIADO.md`: caso práctico, requisitos numerados (R1, R2…), pistas, ampliaciones y criterios de puntuación sobre 10;
- `Requisitos.md`: requisitos funcionales y no funcionales con sus criterios de aceptación;
- `SOLUCION-01/`: la solución completa, con un `README.md` que explica el enfoque y cómo instalarla y probarla;
- `SOLUCION PASO A PASO/`: la construcción de la solución en 4 pasos (básicas) o 6 (medias). El **paso 1** solo
  tiene la descomposición del problema en comentarios `TODO`; cada paso añade una idea; el **último paso es la
  solución completa**. Para ver qué añade cada paso, desde la carpeta de la tarea:

  ```
  git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
  ```

Las tareas con base de datos traen su `.sql` (se puede ejecutar varias veces: empieza borrando la base de datos).
Las que usan Jaxon no incluyen `vendor/`: antes de probarlas hay que ejecutar `composer install` en la carpeta de la
solución o del paso y arrancar el servidor en `public/` (`php -S 127.0.0.1:8000 -t public`).

**Seguridad de las llamadas con Jaxon 5** (los apuntes lo explican): cualquier método público de una clase registrada se puede llamar a mano (Jaxon 5 rechaza los privados, los protegidos y los heredados), así que esas clases solo contienen los métodos que el navegador puede llamar, y cada uno comprueba la sesión, el rol y sus argumentos (que llegan con su tipo JSON); y una petición a una clase o función que no existe hace que Jaxon lance una excepción, así que el procesado de la petición va dentro de un `try`/`catch` que responde 400.

Todas las soluciones y todos los pasos se han probado automáticamente con PHP 8.2 y MariaDB 10.4 (XAMPP), con
entradas malintencionadas incluidas, y el JavaScript se ha comprobado en el navegador.
