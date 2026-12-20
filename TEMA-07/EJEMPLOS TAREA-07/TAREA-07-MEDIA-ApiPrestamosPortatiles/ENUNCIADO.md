# TAREA-07 (nivel MEDIO): API REST de préstamos de portátiles del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Web APIs: servicios web SOAP y REST**

## Caso práctico

El IES de Rodeira tiene tres carros de portátiles (A, B y C) que el profesorado se lleva a clase. Hasta ahora se
reservan en una hoja colgada en la sala de profesores: hay tachones, dos profesores que cuentan con el mismo portátil
a la misma hora y nadie sabe cuáles están averiados. Rosa Abal, la coordinadora TIC, le pide a **BK Programación**
algo que se pueda usar desde la web del centro y, más adelante, desde una app de móvil.

**María** lo tiene claro: «Si va a haber una web y una app, lo que hay que hacer primero es una **API REST**. Las dos
hablarán con ella por HTTP y en JSON». **Carlos** se encarga de programarla y **Juan** le pone condiciones: «Nada de
sesiones de PHP en la API: cada petición lleva un **token Bearer**. Errores siempre con el formato estándar
*problem+json*, para que la app los entienda. Las listas, paginadas. Y que nadie pise los cambios de otro: con
**ETag** e `If-Match`». Para comprobar que la API se puede usar de verdad, Carlos hará también un pequeño **cliente
en PHP con cURL**.

## Enunciado

Programa en PHP una API REST con **un único punto de entrada** (`public/index.php`, el controlador frontal) que
guarda los datos en **SQLite** (`pdo_sqlite`), y un cliente web que la usa. Se proporcionan:

- [`openapi.yaml`](SOLUCION-01/openapi.yaml): el **contrato** de la API (rutas, parámetros, cuerpos, respuestas y
  errores). Tu API tiene que cumplirlo. Léelo antes de empezar (pégalo en *Swagger Editor* o ábrelo en VS Code con la
  extensión *OpenAPI (Swagger) Editor*).
- [`datos/prestamos.sql`](SOLUCION-01/datos/prestamos.sql): el script que crea las tablas y los datos de prueba:
  - `usuarios` (`id`, `usuario`, `nombre`, `hash` de `password_hash()`, `rol` `'docente'` o `'tic'`);
  - `tokens` (`hash` SHA-256 del token, `usuario_id`, `caduca` como marca de tiempo Unix);
  - `portatiles` (`id`, `codigo` como `A-01`, `carro`, `modelo`, `estado`: `disponible`, `averiado` o `retirado`);
  - `prestamos` (`id`, `portatil_id`, `usuario_id`, `fecha`, `franja` de 1 a 6, `grupo`, `observaciones`) con
    **`UNIQUE (portatil_id, fecha, franja)`**: un préstamo ocupa un portátil un día en una sesión de clase.

| Usuario | Contraseña | Nombre | Rol |
|---|---|---|---|
| `rosa` | `Rosa.2026` | Rosa Abal | `tic` (coordinación TIC) |
| `uxia` | `Uxia.2026` | Uxía Rodal | `docente` |
| `brais` | `Brais.2026` | Brais Lorenzo | `docente` |
| `antia` | `Antia.2026` | Antía Souto | `docente` |

Las franjas son las sesiones del instituto: 1 (08:45-09:35), 2 (09:35-10:25), 3 (10:25-11:15), 4 (11:45-12:35),
5 (12:35-13:25) y 6 (13:25-14:15).

Restricciones:

- **Composer solo para el autoload** PSR-4 `Prestamos\` → `src/` (sin librerías). Se entrega `composer.lock`,
  **nunca** `vendor/`.
- Organización por capas: `src/Http/` (petición, respuesta, error HTTP, enrutador), `src/Datos/` (conexión y
  repositorios con **todo** el SQL, en consultas preparadas), `src/Validador.php`, `src/Paginacion.php`,
  `src/Autenticacion.php` y `src/Controlador/`.
- Todas las respuestas en JSON (`Content-Type: application/json`); los errores, en `application/problem+json`.
- La API no usa `$_SESSION` ni cookies.

### La base de la API

- **R1. Base de datos.** `config.php` define la ruta del fichero SQLite: `datos/prestamos.sqlite`, o la que diga la
  variable de entorno **`PRESTAMOS_BD`** (absoluta o relativa a la carpeta del proyecto). `Conexion::abrir()` abre la
  base de datos con `ERRMODE_EXCEPTION` y `FETCH_ASSOC` y, si el fichero **no existe**, lo crea ejecutando
  `datos/prestamos.sql` (si el script falla, borra el fichero a medias).
- **R2. Controlador frontal.** Todas las peticiones pasan por `public/index.php`
  (`php -S 127.0.0.1:8000 -t public public/index.php`). `Peticion::desdeGlobales()` lee el método, la ruta (sin la
  barra final), `$_GET`, las cabeceras y el cuerpo (`php://input`). El `Enrutador` guarda MÉTODO + patrón
  (`/api/v1/prestamos/{id}`, donde `{id}` es un entero positivo) y ejecuta la acción que coincide: **404** si ninguna
  ruta coincide y **405** con la cabecera **`Allow`** si la ruta existe con otros métodos. `GET /` describe la API y
  `GET /openapi.yaml` devuelve el contrato.
- **R3. Errores.** Cualquier parte de la API lanza `ErrorHttp` (código, título, detalle, errores por campo y
  cabeceras). El controlador frontal la convierte en una respuesta **`application/problem+json`** (RFC 9457) con
  `type`, `title`, `status`, `detail` y, si hay, `errors` (un mensaje por campo). Cualquier otra excepción se escribe
  con `error_log()` y se responde **500** "Error interno" **sin** ningún detalle técnico. Todas las respuestas llevan
  `X-Content-Type-Options: nosniff`.

### Autenticación

- **R4. Iniciar sesión.** `POST /api/v1/tokens` con `{"usuario": "...", "clave": "..."}`: **415** si el cuerpo no se
  envía como `application/json`, **400** si el JSON está mal formado o no es un objeto, **422** si falta algún campo o
  no es un texto, **401** "Usuario o contraseña incorrectos." (el mismo mensaje si el usuario no existe) y, si
  `password_verify()` acepta la contraseña, **201** con `{"token", "tipo": "Bearer", "caduca", "usuario": {id, nombre,
  rol}}` y la cabecera `Cache-Control: no-store`. El token son 64 caracteres hexadecimales de `random_bytes(32)`;
  en la tabla `tokens` se guarda **su hash SHA-256** y la caducidad (2 horas). Al crear un token se borran los
  caducados.
- **R5. Rutas protegidas.** Todas las rutas que empiezan por `/api/` (salvo `POST /api/v1/tokens`) exigen
  `Authorization: Bearer <token>`. Si falta, tiene otra forma, el token no existe o ha caducado: **401** con la
  cabecera **`WWW-Authenticate: Bearer realm="prestamos"`** (con `, error="invalid_token"` si el token no vale) y un
  detalle distinto para cada caso.
- **R6. Cerrar sesión.** `DELETE /api/v1/tokens/actual` borra el token de la petición y responde **204**. Ese token
  ya no vale (401).

### Portátiles

- **R7. Un portátil.** `GET /api/v1/portatiles/{id}`: `{"id", "codigo", "carro", "modelo", "estado"}` o **404**.
- **R8. Lista paginada.** `GET /api/v1/portatiles` admite:

  | Parámetro | Valores | Por defecto |
  |---|---|---|
  | `estado` | `disponible`, `averiado`, `retirado` | todos |
  | `carro` | una letra mayúscula | todos |
  | `orden` | `codigo`, `-codigo`, `modelo`, `-modelo`, `carro`, `-carro` (`-` = descendente) | `codigo` |
  | `page` | entero desde 1 | 1 |
  | `per_page` | entero de 1 a 50 | 10 |

  Si algún parámetro no vale (`?page=abc`, `?page[]=1`, `?orden=precio`, `?carro=A' OR '1'='1`...): **400** con un
  error en `errors` **por cada parámetro**. El orden se elige de una **lista blanca** (el `ORDER BY` no admite
  parámetros `?`). La respuesta es `{"datos": [...], "paginacion": {"pagina", "por_pagina", "total", "paginas"}}`
  con las cabeceras **`X-Total-Count`** (total con esos filtros) y **`Link`** con los enlaces `first`, `prev` (si no
  es la primera), `next` (si no es la última) y `last`, que repiten los filtros:
  `</api/v1/portatiles?page=3&per_page=5&estado=disponible>; rel="next"`. Una página que no existe devuelve
  `"datos": []`.

### Préstamos

- **R9. Ver préstamos.** Cada préstamo se representa como `{"id", "portatil_id", "portatil" (código), "usuario_id",
  "profesor" (nombre), "fecha", "franja", "horario", "grupo", "observaciones"}`.
  `GET /api/v1/prestamos` (con `fecha`, `page` y `per_page`, que se validan como en R8) devuelve, paginados y por
  fecha y franja, **los préstamos del usuario** si es `docente` y **todos** si es `tic`.
  `GET /api/v1/prestamos/{id}`: **404** si no existe; **403** si es de otro profesor y el usuario no es `tic`.
- **R10. Pedir un portátil.** `POST /api/v1/prestamos` con `portatil_id`, `fecha`, `franja`, `grupo` y
  `observaciones` (opcional). El préstamo es **siempre del usuario del token** (un `usuario_id` en el cuerpo no se
  tiene en cuenta). Antes, 415 / 400 como en R4. Reglas (todas a la vez: **422** con un error por campo):

  | Campo | Regla | Mensaje |
  |---|---|---|
  | `portatil_id` | entero | "Indica el id del portátil (un número entero)" |
  | | que existe | "No existe ningún portátil con ese id" |
  | | que está disponible | "El portátil A-04 está averiado: no se puede prestar" |
  | `fecha` | `aaaa-mm-dd` real | "Indica la fecha con el formato aaaa-mm-dd" |
  | | desde hoy | "La fecha no puede ser anterior a hoy" |
  | | hasta hoy + 30 días | "Solo se puede reservar con 30 días de antelación como mucho" |
  | | de lunes a viernes | "Los portátiles se prestan de lunes a viernes" |
  | `franja` | entero de 1 a 6 | "La franja es una sesión de 1 a 6" |
  | `grupo` | de 2 a 30 caracteres: letras, números, espacios y `º ª . - /` | "El grupo tiene de 2 a 30 caracteres: ..." |
  | `observaciones` | texto de 200 caracteres como mucho | "Las observaciones son un texto de 200 caracteres como mucho" |

  Si el portátil ya está prestado ese día en esa franja: **409** "El portátil A-05 ya está prestado el 2027-01-18 en
  la sesión 3.". No se consulta antes: el `INSERT` falla por el `UNIQUE` y se captura la `PDOException` (en SQLite,
  `errorInfo[1]` vale 19). Si todo va bien: **201**, la cabecera **`Location: /api/v1/prestamos/{id}`** y el préstamo.
- **R11. "Hoy" configurable.** La fecha de hoy es `date('Y-m-d')` o, si existe, la variable de entorno
  **`PRESTAMOS_HOY`** (así las pruebas no dependen del día en que se ejecutan).

### Concurrencia: ETag, If-None-Match e If-Match

- **R12. ETag.** `GET` de un portátil o de un préstamo (y la respuesta de `POST` y `PATCH`) lleva la cabecera
  **`ETag`** (una huella de la representación, entre comillas, que cambia en cuanto cambia un dato) y
  `Cache-Control: private, no-cache`. Si el `GET` trae **`If-None-Match`** con ese ETag (o `*`): **304** sin cuerpo.
- **R13. Cambiar un préstamo.** `PATCH /api/v1/prestamos/{id}` (JSON Merge Patch: `application/merge-patch+json` o
  `application/json`) con los campos que cambian; se mezclan con los actuales y el resultado se valida como en R10
  (422, 409). Solo el dueño o la coordinación TIC (**403**). Exige **`If-Match`**: si falta, **428**; si no coincide
  con el ETag actual (alguien lo ha cambiado desde que el cliente lo leyó), **412** con el ETag actual. Si todo va
  bien, **200** con el préstamo y su ETag nuevo.
- **R14. Anular un préstamo.** `DELETE /api/v1/prestamos/{id}`: 404, 403, 428 y 412 como en R13; si no, **204**. La
  comprobación del ETag y el `UPDATE` / `DELETE` se hacen dentro de una transacción `BEGIN IMMEDIATE`.

### El cliente

- **R15. Cliente con cURL.** En `cliente/` (otra aplicación, en otro puerto:
  `php -S 127.0.0.1:8001 -t cliente`), una página que usa la API con una clase `ApiPrestamos` (`curl_init`,
  `CURLOPT_RETURNTRANSFER`, `CURLOPT_CUSTOMREQUEST`, `CURLOPT_HTTPHEADER`, `CURLOPT_POSTFIELDS`,
  `CURLOPT_HEADERFUNCTION`, `CURLOPT_TIMEOUT`, `curl_getinfo(..., CURLINFO_RESPONSE_CODE)`):
  - entrar con usuario y contraseña (el token se guarda en la **sesión del cliente**, nunca en el navegador) y salir;
  - la lista de portátiles con un filtro por carro y enlaces de página calculados con `X-Total-Count`;
  - la tabla de préstamos y un formulario para pedir uno que muestra **junto a cada campo** el error que devuelve la
    API (422) y, como aviso, el 409 o cualquier otro error;
  - anular un préstamo: primero se pide (GET) y se confirma; el formulario lleva el ETag y el `DELETE` lo envía en
    `If-Match`;
  - formularios POST con token CSRF y patrón PRG; `htmlspecialchars` en toda la salida; si la API no responde, un
    aviso sin datos técnicos; si el token caduca (401), se cierra la sesión del cliente.

### Pistas

- Prueba la API con `curl -i` (enseña el código y las cabeceras) o con *Thunder Client* / *REST Client* en VS Code.
  En PowerShell, `curl.exe`. Usa `127.0.0.1` y no `localhost` (en Windows, `localhost` tarda 2 segundos más).
- El servidor de PHP atiende **una petición cada vez**: si el cliente y la API estuvieran en el mismo servidor, el
  cliente se quedaría esperando a la API para siempre. Arranca cada uno en su terminal y su puerto.
- `json_decode($cuerpo, true, 16, JSON_THROW_ON_ERROR)` y `catch (JsonException $e)`: 400. `{}` y `[]` dan los dos un
  array vacío: mira el primer carácter.
- Las cabeceras llegan en `$_SERVER['HTTP_AUTHORIZATION']`, `$_SERVER['HTTP_IF_MATCH']`...; `Content-Type`, en
  `$_SERVER['CONTENT_TYPE']`.
- `filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 6]])`, pero cuidado:
  `filter_var(true, ...)` da 1. Para las fechas, `DateTimeImmutable::createFromFormat('!Y-m-d', ...)` y compara con
  el texto original (2027-02-30 no vale). `format('N')` da 1 (lunes) ... 7 (domingo).
- Con SQLite, `LIMIT ? OFFSET ?` admite parámetros; `ORDER BY` no: lista blanca.
- `$pdo->exec('BEGIN IMMEDIATE')` ... `COMMIT` / `ROLLBACK`: SQLite reserva la escritura desde el principio.
- `header("ETag: \"...\"")`: las comillas son parte del ETag. En el cliente,
  `CURLOPT_HEADERFUNCTION => function ($curl, string $linea) use (&$cabeceras): int {...; return strlen($linea); }`.
- Para que las pruebas empiecen siempre igual, borra el fichero SQLite (o usa `PRESTAMOS_BD` con otro).

### Ampliaciones opcionales

- `PATCH /api/v1/portatiles/{id}` para que la coordinación TIC marque un portátil como averiado (403 al profesorado).
- Pedir varios portátiles a la vez (`POST` con una lista) en una sola transacción: o todos o ninguno.
- Límite de peticiones a `POST /api/v1/tokens` (429 + `Retry-After`) para frenar los ataques de fuerza bruta.
- Un cliente en JavaScript con `fetch` y las cabeceras CORS (`OPTIONS`, `Access-Control-Allow-*`).

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Proyecto Composer, capas y SQLite que se crea sola con `PRESTAMOS_BD` (R1). | 0,50 |
| 2. Controlador frontal, `Peticion` y `Enrutador` con 404 y 405 + `Allow` (R2). | 1,00 |
| 3. `ErrorHttp` y problem+json en todos los errores; 500 sin detalles técnicos (R3). | 0,75 |
| 4. Tokens: `password_verify`, `random_bytes`, hash SHA-256, caducidad, 201 / 401 / 415 / 400 / 422 (R4). | 1,25 |
| 5. Rutas protegidas con 401 + `WWW-Authenticate` y cerrar sesión (R5, R6). | 0,75 |
| 6. Portátiles: filtros, orden con lista blanca, paginación con `X-Total-Count` y `Link`, 400 por parámetro (R7, R8). | 1,25 |
| 7. Préstamos: listar según el rol, ver (403 / 404), crear con validación 422 por campo, 409 por el `UNIQUE` y 201 + `Location` (R9-R11). | 1,75 |
| 8. ETag, 304, `PATCH` y `DELETE` con `If-Match` (428 / 412) y `BEGIN IMMEDIATE` (R12-R14). | 1,25 |
| 9. Cliente con cURL: sesión, listas, formulario con los errores de la API, anular con `If-Match`, CSRF y PRG (R15). | 1,00 |
| 10. Seguridad general (consultas preparadas, ninguna entrada produce avisos de PHP, `e()` en el cliente) y comentarios. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 6 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO; el contrato y la base de datos ya
están), `paso2` (controlador frontal, enrutador, errores problem+json, SQLite y portátiles de solo lectura),
`paso3` (tokens Bearer y cuerpos JSON), `paso4` (filtros, orden y paginación), `paso5` (préstamos: listar, ver y
crear con 422 / 409 / 201) y `paso6` (ETag, 304, `PATCH` y `DELETE` con `If-Match` = solución completa). Cada paso
incluye la parte del cliente que usa lo nuevo de la API.
Pon un punto de ruptura en el `catch` de `PrestamoRepositorio::crear()` y pide un portátil ya prestado: verás el
código 19 en `$e->errorInfo`.
