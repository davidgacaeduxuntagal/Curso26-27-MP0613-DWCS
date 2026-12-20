# TAREA-07 (nivel BÁSICO): API de horarios del bus urbano

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

## Caso práctico

El **Concello de Vilagarcía de Arousa** quiere publicar los horarios de su **bus urbano** como **datos abiertos**:
que cualquiera (la web del concello, una app del móvil, un panel en la estación, un estudiante que hace un
proyecto) pueda consultar las líneas, las paradas y los próximos autobuses sin pedir permiso ni clave. Hasta ahora
los horarios eran un PDF que nadie encontraba y que había que leer con lupa.

**María**, de BK Programación, propone una **API REST de solo lectura**: unas pocas URL que devuelven JSON y que
cualquier programa entiende. **Carlos** la va a programar sin framework, con **un único punto de entrada**
(`public/index.php`), como el controlador frontal de los apuntes.

—Lo difícil no es devolver JSON —le explica **Juan**—, es devolverlo **bien**: el `Content-Type` correcto, un 404
cuando la línea no existe, un 400 claro cuando alguien escribe `25:00` como hora y un 405 si intentan borrar algo.
Y como son datos abiertos, que se puedan usar desde la web de cualquiera: eso es **CORS**. Ah, y una página
sencilla que use la API con `fetch`, para enseñársela al concello.

## Enunciado

Programa en PHP una **API REST de solo lectura** con los horarios del bus urbano y una página web que la use.

Restricciones:

- **Sin base de datos y sin Composer**: los datos están en el fichero `datos/horarios.json` que se da con la tarea
  (fuera de la carpeta pública).
- **Un único punto de entrada**: `public/index.php` recibe todas las peticiones y decide qué hacer con una **tabla de
  rutas con expresiones regulares**. Se arranca con `php -S 127.0.0.1:8000 -t public public/index.php` (con XAMPP,
  con un `.htaccess` que mande todo a `index.php`).
- Todas las rutas empiezan por **`/api/v1`** (versión 1 de la API).
- Respuestas en **JSON** (`json_encode` con `JSON_UNESCAPED_UNICODE`); errores en **`application/problem+json`**.
- **Ningún aviso de PHP** con ninguna entrada, también con parámetros manipulados.
- Estilos en un `estilos.css` propio y JavaScript propio en `horarios.js` (sin librerías ni CDN).

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `datos/horarios.json` | Los datos (se dan hechos). |
| `src/config.php` | Constantes: fichero de datos, métodos admitidos, tipos de día, límites, segundos de caché. |
| `src/http.php` | `ErrorApi`, `responder()`, `responderError()`, `rutaPedida()`, `parametro()`. |
| `src/horarios.php` | Funciones con los datos y los cálculos (sin nada de HTTP). |
| `src/acciones.php` | Una función por ruta. |
| `public/index.php` | El controlador frontal. |
| `public/horarios.html`, `horarios.js`, `estilos.css` | La página que usa la API. |
| `public/openapi.yaml` | La documentación de la API. |

Los datos (`datos/horarios.json`): 13 **paradas** (`id`, `nome`, `lat`, `lon`) y 3 **líneas**. Cada línea tiene
`id`, `codigo` (`L1`), `nome`, `destino`, `color`, la lista ordenada de sus `paradas` con los **minutos** que tarda
el autobús desde la salida (`{"parada": 4, "minutos": 7}`) y sus horas de **salidas** de la primera parada en cada
tipo de día (`laborable`, `sabado`, `festivo`). El concello usa `nome` (en gallego) para los nombres en todos sus
datos abiertos: respétalo en la API.

### Bloque 1: el controlador frontal y las líneas

- **R1. Un único punto de entrada.** `public/index.php`:
  - si la petición es de un fichero que existe en `public/` (`horarios.html`, `estilos.css`...) y se usa `php -S`,
    devuelve `false` para que el servidor lo sirva tal cual;
  - obtiene la ruta con `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)` (sin la consulta `?...` y sin la barra
    final) y la busca en una **tabla de rutas** `expresión regular => acción`. Los `{id}` solo admiten cifras
    (`(?P<id>\d+)`);
  - si ninguna ruta coincide: **404** («No existe la ruta /api/v1/autobuses»);
  - si la ruta existe pero el método no se admite (`POST`, `PUT`, `PATCH`, `DELETE`...): **405** con la cabecera
    **`Allow`** con los métodos admitidos (la API es de solo lectura).
- **R2. Respuestas JSON.** `responder($estado, $datos, $cabeceras)` pone el código, las cabeceras y
  `Content-Type: application/json; charset=utf-8`, y escribe el JSON con `JSON_UNESCAPED_UNICODE` (`"Vilaxoán"`, no
  `"Vilaxoán"`) y `JSON_UNESCAPED_SLASHES`. Las colecciones son `{"total": n, "datos": [...]}`.
- **R3. Errores con Problem Details (RFC 9457).** Los errores se **lanzan** como excepción `ErrorApi` (código,
  título, detalle, errores de cada parámetro y cabeceras extra) y el controlador frontal los responde con
  `Content-Type: application/problem+json` y un cuerpo como:

  ```json
  {"type":"about:blank","title":"Parámetros no válidos","status":400,"detail":"Revisa los parámetros de la consulta",
   "errors":{"desde":"Debe ser una hora HH:MM entre 00:00 y 23:59"}}
  ```

  Cualquier otro error (el fichero de datos no existe, un aviso de PHP...) es un **500** «Error interno» **sin
  detalles técnicos** (el detalle, con `error_log()`). Convierte los avisos de PHP en excepciones con
  `set_error_handler()` para que nunca se mezclen con el JSON.
- **R4. Índice y líneas.**

  | Ruta | Respuesta |
  |---|---|
  | `GET /api/v1` (y `GET /`) | Nombre del servicio, versión, fecha de los datos, licencia y enlaces (`/api/v1/lineas`, `/api/v1/paradas`, `/openapi.yaml`, `/horarios.html`). |
  | `GET /api/v1/lineas` | `{"total":3,"datos":[...]}`; cada línea con `id`, `codigo`, `nome`, `destino`, `color`, `num_paradas` y `enlace` (`/api/v1/lineas/1`). |
  | `GET /api/v1/lineas/{id}` | La línea con sus `salidas` de cada tipo de día y el enlace a sus paradas. **404** «No existe la línea 9» si no existe. |

### Bloque 2: paradas y próximos autobuses

- **R5. Paradas de una línea.** `GET /api/v1/lineas/{id}/paradas`: la línea (`id`, `codigo`, `nome`) y sus
  paradas **en orden**, cada una con `orden` (1, 2...), `id`, `nome`, `lat`, `lon`, `minutos` desde la salida y el
  enlace a sus próximos autobuses. 404 si la línea no existe.
- **R6. Buscar paradas.** `GET /api/v1/paradas?nome=texto`: las paradas cuyo nombre **contiene** el texto **sin
  distinguir mayúsculas ni tildes** (`VILAXOAN`, `vilaxoán` y `Vilaxoan` encuentran *Peirao de Vilaxoán*; `saude`
  encuentra *Centro de saúde*), cada una con la lista de códigos de las líneas que paran en ella
  (`"lineas":["L1","L2","L3"]`). Sin `nome`, todas las paradas. Si no hay ninguna: `{"total":0,"datos":[]}` (no
  es un error). El texto (sin espacios al principio ni al final) debe tener **entre 2 y 40 caracteres**; si no,
  **400**. Un parámetro repetido como array (`?nome[]=praza`) también es **400**.
- **R7. Próximos autobuses.** `GET /api/v1/paradas/{id}/proximos?dia=laborable&desde=08:10&limite=5`: los próximos
  autobuses de **todas las líneas** que pasan por la parada, a partir de esa hora (incluida), **ordenados por hora**,
  como mucho `limite`. La hora de paso es la hora de salida de la línea más los minutos que tarda en llegar a esa
  parada. Cada autobús: `hora`, `minutos` (los que faltan desde `desde`), `linea` (código), `nome_linea`,
  `destino` y `color`. La respuesta lleva también la `parada` (`id` y `nome`), el `dia` y el `desde` usados.

  | Parámetro | Valores | Si falta |
  |---|---|---|
  | `dia` | `laborable`, `sabado` o `festivo` (exactamente así) | El tipo de día de hoy (domingo = festivo) |
  | `desde` | `HH:MM` de `00:00` a `23:59`, con dos cifras | La hora actual (`Europe/Madrid`) |
  | `limite` | Entero de 1 a 20 | 5 |

  Ejemplo: en *Praza de Ravella* (parada 4), un día laborable desde las 08:10, salen L3 a las 08:19 (faltan 9
  min), L1 a las 08:37, L2 a las 08:43, L1 a las 09:07 y L3 a las 09:19. 404 si la parada no existe. Si algún
  parámetro no es válido, **400** con **todos** los errores a la vez en `errors` (`dia=domingo&desde=25:00&limite=0`
  da tres errores).

### Bloque 3: HTTP para que la use cualquiera, y la página

- **R8. OPTIONS y HEAD.** Las rutas admiten `GET`, `HEAD` y `OPTIONS` (`Allow: GET, HEAD, OPTIONS` en los 405).
  `OPTIONS` responde **204** sin cuerpo con `Allow`, `Access-Control-Allow-Methods`,
  `Access-Control-Allow-Headers` y `Access-Control-Max-Age`. `HEAD` responde las mismas cabeceras que `GET`, sin
  cuerpo.
- **R9. CORS y caché.** Todas las respuestas llevan `Access-Control-Allow-Origin: *` (datos abiertos, sin cookies
  ni claves). Las respuestas 200 llevan `Cache-Control: public, max-age=3600` (líneas y paradas) o
  `public, max-age=60` (próximos autobuses, que dependen de la hora); los errores, `Cache-Control: no-store`.
- **R10. Página `horarios.html`.** Con `horarios.js` (`fetch`, sin recargar la página):
  - al cargar, rellena el desplegable de **líneas** (`GET /api/v1/lineas`) y el de **paradas** (todas) y pone el
    día y la hora de ahora;
  - al elegir una línea, el desplegable de paradas pasa a tener solo las de esa línea, en orden; al escribir en
    el cuadro de **búsqueda**, las paradas que contienen el texto (`?nome=`);
  - al pulsar **Ver los próximos autobuses**, una tabla con la hora, lo que falta («9 min», «1 h 9 min»), la línea
    (con su color) y el destino; si no hay ninguno, un mensaje;
  - si la API responde con un error, se muestra su `detail`. Los datos se escriben con `textContent` (nunca
    `innerHTML`).
- **R11. Documentación OpenAPI.** `public/openapi.yaml` (OpenAPI 3) documenta las cinco rutas de `/api/v1`, sus
  parámetros (con tipos, valores permitidos y límites) y sus respuestas 200, 400 y 404 (el esquema del problema).

### Pistas

- La tabla de rutas puede ser un array `'#^/api/v1/lineas/(?P<id>\d+)$#' => 'accionLinea'`; con
  `preg_match($patron, $ruta, $partes)` el id está en `$partes['id']` y la acción se llama con `$accion(...)`.
  Comprueba el método **después** de encontrar la ruta: así distingues 404 de 405.
- `php -S 127.0.0.1:8000 -t public public/index.php`: el último argumento es el **script enrutador**; si devuelve
  `false`, `php -S` sirve el fichero pedido. En Windows usa `127.0.0.1` mejor que `localhost`.
- `$_GET['nome'] ?? null` puede ser un **array** (`?nome[]=x`): compruébalo con `is_array()` en una función
  `parametro()` que lance el 400.
- **Sin tildes**: `mb_strtolower()` y después `strtr($texto, ['á' => 'a', 'é' => 'e', ...])`; compara con
  `str_contains()`.
- **Horas**: pásalas a minutos desde las 00:00 (`08:10` → 490) para sumar y comparar enteros, y vuelve a `HH:MM`
  con `sprintf('%02d:%02d', intdiv($m, 60), $m % 60)`. Para validar `desde`, `preg_match('/^([01]\d|2[0-3]):[0-5]\d$/D', ...)`:
  sin la `D`, `$` acepta un salto de línea al final.
- `limite`: `filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]])`.
- Para la respuesta 204 sin `Content-Type`: `ini_set('default_mimetype', '')`.
- Prueba con `curl -i` (enseña las cabeceras), `curl -i -X DELETE ...`, `curl -i -X OPTIONS ...`, con la extensión
  *REST Client* de VS Code o con la pestaña **Red** de las herramientas del navegador.
- En JavaScript, `new URLSearchParams({nome: texto})` codifica las tildes y los espacios; `respuesta.ok` es `false`
  con los 4xx (`fetch` no lanza excepción con ellos).

### Ampliaciones opcionales

- `GET /api/v1/paradas/{id}` con los datos de la parada y sus líneas, y `GET /api/v1/paradas/cerca?lat=&lon=` con
  las 3 paradas más próximas (distancia de Haversine).
- `ETag` con un hash de la respuesta y `If-None-Match` → **304 Not Modified**.
- Ver la API con Swagger UI (`docs.html`) a partir de `openapi.yaml`, o un mapa de las paradas con Leaflet.
- Un calendario de festivos (`datos/festivos.json`) para que el tipo de día por defecto sea `festivo` también en
  los festivos que caen entre semana.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Controlador frontal con tabla de rutas por expresiones regulares; ficheros estáticos servidos; 404 y 405 + `Allow` (R1). | 1,50 |
| 2. Respuestas JSON correctas (`Content-Type`, `JSON_UNESCAPED_UNICODE`, colecciones con `total` y `datos`) (R2). | 0,75 |
| 3. Errores con `ErrorApi` y `application/problem+json`; 500 sin detalles; ningún aviso de PHP (R3). | 1,00 |
| 4. Índice, lista de líneas y línea por id con su 404 (R4). | 0,75 |
| 5. Paradas de una línea en orden (R5). | 0,75 |
| 6. Búsqueda sin mayúsculas ni tildes y su validación (R6). | 1,00 |
| 7. Próximos autobuses: cálculo, orden, límite y valores por defecto (R7). | 1,25 |
| 8. Validación de `dia`, `desde` y `limite` con todos los errores a la vez (R7). | 0,75 |
| 9. `OPTIONS`, `HEAD`, CORS y `Cache-Control` (R8, R9). | 1,00 |
| 10. Página con `fetch`: líneas, paradas, búsqueda, tabla y errores, con `textContent` (R10). | 0,75 |
| 11. `openapi.yaml` (R11), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md), con un `peticiones.http` para
probar todas las rutas) y construida en 4 pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1`
(solo TODO), `paso2` (controlador frontal, respuestas y errores, índice y líneas), `paso3` (paradas, búsqueda y
próximos autobuses con validación) y `paso4` (OPTIONS, HEAD, CORS, caché y la página con `fetch` = solución
completa). Pon un punto de ruptura en el `foreach ($rutas ...)` de `public/index.php` y mira qué patrón coincide
con cada petición y qué hay en `$partes`.
