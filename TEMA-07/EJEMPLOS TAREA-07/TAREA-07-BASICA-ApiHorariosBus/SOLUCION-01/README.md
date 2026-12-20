# TAREA-07 BÁSICA: API de horarios del bus urbano — SOLUCIÓN-01

**Enfoque**: PHP sin framework, sin base de datos y sin Composer. Los datos son un fichero JSON y la API es de
**solo lectura**. `public/index.php` es el **único punto de entrada** (controlador frontal): todas las peticiones
llegan a él, una tabla `expresión regular de la ruta => acción` decide qué función de `src/acciones.php` responde
y cada acción devuelve el array que se envía como JSON. Los errores se **lanzan** como `ErrorApi` y el
controlador frontal los convierte en respuestas `application/problem+json`.

| Fichero | Qué hace |
|---|---|
| `datos/horarios.json` | Los datos abiertos: 13 paradas (con coordenadas), 3 líneas con sus paradas en orden (minutos desde la salida) y sus horas de salida en días laborables, sábados y festivos. Fuera de `public/`: no se descarga directamente. |
| `src/config.php` | Constantes: fichero de datos, zona horaria, métodos admitidos, tipos de día, límites y segundos de caché. |
| `src/http.php` | `ErrorApi`, `responder()` (código, cabeceras, CORS y JSON), `responderError()` (problem+json), `rutaPedida()` y `parametro()` (400 si un parámetro llega como array). |
| `src/horarios.php` | Los datos y los cálculos, sin nada de HTTP: `cargarHorarios()`, `buscarLinea()`, `buscarParada()`, `paradasDeLinea()`, `normalizar()`, `buscarParadas()`, `aMinutos()` / `aHora()`, `tipoDeDia()` y `proximosPasos()`. |
| `src/acciones.php` | Una función por ruta: `accionIndice`, `accionLineas`, `accionLinea`, `accionParadasLinea`, `accionParadas` y `accionProximos` (con la validación de `dia`, `desde` y `limite`). |
| `public/index.php` | Controlador frontal: deja pasar los ficheros que existen, carga las funciones, convierte los avisos de PHP en excepciones, busca la ruta y responde (404, 405 + `Allow`, `OPTIONS`, `Cache-Control`, 500 sin detalles). |
| `public/horarios.html`, `horarios.js`, `estilos.css` | La página que **consume** la API con `fetch`: elegir una parada (por línea o buscando por nombre), el día y la hora, y ver los próximos autobuses. |
| `public/openapi.yaml` | La documentación OpenAPI 3 de las rutas, parámetros, respuestas y errores. |
| `public/.htaccess` | Solo para Apache (XAMPP): manda a `index.php` todas las rutas que no son un fichero. |
| `peticiones.http` | Todas las peticiones (también las que fallan) para la extensión *REST Client* de VS Code. |

Las rutas:

| Método y ruta | Respuesta |
|---|---|
| `GET /api/v1` (o `/`) | Índice: nombre, fecha de los datos, licencia y enlaces. |
| `GET /api/v1/lineas` | `{"total":3,"datos":[{"id":1,"codigo":"L1","nome":"Circular centro",...}]}` |
| `GET /api/v1/lineas/{id}` | La línea con `salidas` (`laborable`, `sabado`, `festivo`); 404 si no existe. |
| `GET /api/v1/lineas/{id}/paradas` | Sus paradas en orden con `lat`, `lon` y `minutos` desde la salida; 404 si no existe. |
| `GET /api/v1/paradas?nome=texto` | Paradas cuyo nombre contiene el texto, sin distinguir mayúsculas ni tildes (sin `nome`, todas); 400 si el texto no tiene entre 2 y 40 caracteres. |
| `GET /api/v1/paradas/{id}/proximos?dia=&desde=&limite=` | Próximos autobuses de todas las líneas, ordenados por hora, con los minutos que faltan. Sin `dia` ni `desde`, los de ahora. 404 si no existe la parada, 400 con todos los errores de los parámetros en `errors`. |

Puntos clave:

- **Un único punto de entrada**: `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)` da la ruta sin la consulta;
  `preg_match('#^/api/v1/lineas/(?P<id>\d+)$#', ...)` la compara y captura el id. Como `{id}` solo admite cifras,
  `/api/v1/lineas/abc` no coincide con ninguna ruta: 404 «No existe la ruta».
- **Códigos y cabeceras**: 200 con `Content-Type: application/json; charset=utf-8`; 404, 400 y 405 con
  `application/problem+json` (`type`, `title`, `status`, `detail` y, en los 400, `errors`); 405 con `Allow: GET,
  HEAD, OPTIONS`; `OPTIONS` responde 204 sin cuerpo; `HEAD`, las cabeceras de GET sin cuerpo.
- **`json_encode` con `JSON_UNESCAPED_UNICODE`** (`"Vilaxoán"` y no `"Vilaxoán"`) y
  `JSON_UNESCAPED_SLASHES` (`"/api/v1"` y no `"\/api\/v1"`).
- **Validación de los parámetros**: `parametro()` rechaza los arrays (`?desde[]=1`); `dia` con una lista blanca
  (`in_array(..., true)`); `desde` con `/^([01]\d|2[0-3]):[0-5]\d$/D` (la `D` hace que `$` no acepte un salto de
  línea al final: `08:10%0A` también es 400); `limite` con `FILTER_VALIDATE_INT` y `min_range` / `max_range`.
- **Las horas, en minutos desde las 00:00**: `08:10` → 490; la hora de paso por una parada es la hora de salida más
  los minutos que tarda el autobús en llegar a ella, y así comparar y restar horas es comparar y restar enteros.
- **CORS**: `Access-Control-Allow-Origin: *` en todas las respuestas, porque son datos abiertos sin cookies ni
  claves; una web de otro dominio puede usar la API con `fetch`. **Caché**: `Cache-Control: public, max-age=3600`
  en líneas y paradas, `max-age=60` en los próximos autobuses (dependen de la hora) y `no-store` en los errores.
- **Ningún aviso de PHP se mezcla con el JSON**: `set_error_handler()` convierte cualquier aviso en una excepción,
  que acaba en un 500 «Error interno» sin detalles (el detalle va al registro con `error_log()`).
- **El cliente** (`horarios.js`) usa `fetch`, comprueba `respuesta.ok` y, si hay error, enseña el `detail` del
  problem+json; construye la consulta con `URLSearchParams` (codifica tildes y espacios) y escribe los datos con
  `textContent`, `append()` y `new Option()`, nunca con `innerHTML`.

## Cómo probarla

Desde **esta carpeta** (la que contiene `public/` y `src/`):

    php -S 127.0.0.1:8000 -t public public/index.php

- `-t public`: la carpeta pública es `public/` (los datos y `src/` no se pueden descargar).
- `public/index.php` al final: es el **script enrutador**: `php -S` le pasa **todas** las peticiones; si la ruta es
  un fichero que existe (`horarios.html`, `estilos.css`...), `index.php` devuelve `false` y `php -S` lo sirve tal cual.

Después abre `http://127.0.0.1:8000/api/v1/lineas` en el navegador (Firefox enseña el JSON ordenado), la página
`http://127.0.0.1:8000/horarios.html`, o prueba con curl (`-i` enseña las cabeceras):

    curl -i "http://127.0.0.1:8000/api/v1/paradas/4/proximos?dia=laborable&desde=08:10"
    curl -i -X DELETE http://127.0.0.1:8000/api/v1/lineas/1
    curl -i -X OPTIONS http://127.0.0.1:8000/api/v1/lineas

o con `peticiones.http` (extensión *REST Client* de VS Code). En Windows usa `127.0.0.1` mejor que `localhost`
(con `localhost` cada petición puede tardar un par de segundos más).

**Con XAMPP**: copia la carpeta a `htdocs` y abre `http://localhost/<carpeta>/public/horarios.html`. El
`.htaccess` de `public/` (necesita `mod_rewrite`, activo en XAMPP) manda a `index.php` las rutas como
`/<carpeta>/public/api/v1/lineas`, y `rutaPedida()` les quita el principio `/<carpeta>/public`. Sin `.htaccess`
también funciona escribiendo `index.php` en la URL: `http://localhost/<carpeta>/public/index.php/api/v1/lineas`.
(Los `enlace` de las respuestas empiezan por `/api/v1`, como si la API estuviera en la raíz del servidor; la página
no los usa: construye sus URL relativas, `api/v1/...`, que funcionan en las dos formas de arrancarla.)

Para ver `openapi.yaml` de forma visual, ábrelo en https://editor.swagger.io (*File → Import file*) o con la
extensión *OpenAPI (Swagger) Editor* de VS Code.

**Con las herramientas del navegador** (F12), pestaña **Red**: al cargar `horarios.html` salen las peticiones
`lineas` y `paradas`; al cambiar de línea, `paradas` de esa línea; al buscar, `paradas?nome=...`; al pulsar el
botón, `proximos?dia=...&desde=...`. En cada una mira el código, las cabeceras (`Content-Type`, `Cache-Control`,
`Access-Control-Allow-Origin`) y la respuesta JSON. Para provocar un error, cambia con F12 el `value` de una opción
del desplegable de paradas a `99` y pulsa el botón: el 404 sale como mensaje en la página.

**Con el depurador** (Xdebug 3 + VS Code, *Listen for Xdebug*; arranca `php -S` con
`-d xdebug.mode=debug -d xdebug.start_with_request=yes`): pon un punto de ruptura en el `foreach ($rutas ...)` de
`public/index.php` para ver qué patrón coincide y qué hay en `$partes`, y otro en `proximosPasos()` para ver cómo
se calcula cada hora de paso.

Las pruebas automáticas arrancan `php -S` con la carpeta de la solución como raíz (no `public/`): por eso en ellas
los ficheros estáticos se piden como `/public/horarios.html`.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos arrancan con `php -S` sin avisos; lo que aún no está
hecho responde 404 o 405. `horarios.html`, `estilos.css` y `openapi.yaml` están desde el paso 1: la página es el
esqueleto que hay que hacer funcionar y la documentación OpenAPI es el **contrato** que la API tiene que cumplir
(primero se diseña la API y después se programa).

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición en TODOs de cada fichero (funciones con su firma, partes del controlador frontal, funciones de `horarios.js`), sin código PHP ni JavaScript. |
| paso2 | Controlador frontal: ficheros estáticos, avisos → excepciones, tabla de rutas, 404 y 405 + `Allow`, 500 sin detalles. `ErrorApi`, `responder()`, `responderError()` (problem+json) y `rutaPedida()`. Cargar el JSON y `GET /api/v1`, `/api/v1/lineas` y `/api/v1/lineas/{id}`. |
| paso3 | Paradas: `GET /api/v1/lineas/{id}/paradas`, la búsqueda `GET /api/v1/paradas?nome=` con `normalizar()` (minúsculas y sin tildes) y `GET /api/v1/paradas/{id}/proximos` con la validación de `dia`, `desde` y `limite` (400 con `errors`) y el cálculo de los próximos pasos. |
| **paso4 (último)** | **Solución completa.** `OPTIONS` (204, `Allow` y cabeceras CORS), `HEAD`, `Access-Control-Allow-Origin: *`, `Cache-Control` (3600 s, 60 s y `no-store` en los errores) y el cliente `horarios.js` con `fetch`. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso3" "SOLUCION PASO A PASO/paso4"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden, probando cada ruta con el
   navegador, curl o `peticiones.http`.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso1 → paso2 en `public/index.php`: cómo una tabla de expresiones regulares sustituye a un `index.php` por
     página, y la diferencia entre 404 (la ruta no existe) y 405 (la ruta existe, pero no con ese método);
   - paso2 → paso3 en `src/acciones.php`: por qué se comprueban **todos** los parámetros antes de responder y se
     devuelven todos los errores a la vez, y la `D` de la expresión regular de la hora;
   - paso3 → paso4 en `src/http.php` y `horarios.js`: qué hace el navegador con `Access-Control-Allow-Origin` y con
     `Cache-Control` (en la pestaña Red, la segunda petición igual sale «de la caché»).
