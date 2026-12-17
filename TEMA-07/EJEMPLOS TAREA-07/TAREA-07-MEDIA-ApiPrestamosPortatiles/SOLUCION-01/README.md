# TAREA-07 MEDIA: API REST de préstamos de portátiles — SOLUCIÓN-01

**Enfoque**: una API REST con **un único punto de entrada** (`public/index.php`, el controlador frontal) organizada
por capas, con Composer solo para el autoload PSR-4 (`Prestamos\` → `src/`), y una base de datos **SQLite** que la
propia API crea la primera vez desde `datos/prestamos.sql`. Al lado, un **cliente web en PHP con cURL** (`cliente/`),
que es otra aplicación: solo habla con la API por HTTP.

| Fichero | Qué hace |
|---|---|
| `openapi.yaml` | El **contrato** de la API (OpenAPI 3.0): rutas, parámetros, cuerpos, respuestas y errores. Está completo desde el paso 1: primero se diseña la API y después se programa. La API lo sirve en `GET /openapi.yaml`. |
| `public/index.php` | Controlador frontal: lee la petición, abre la base de datos, comprueba el token, registra las rutas, despacha y envía la respuesta. Convierte las excepciones `ErrorHttp` en su error y cualquier otra en un 500 sin detalles. |
| `config.php` | Ruta del SQLite (`PRESTAMOS_BD`), duración de los tokens, tamaño de página, "hoy" (`PRESTAMOS_HOY`) y franjas. |
| `src/Http/Peticion.php` | La petición como objeto: método, ruta, `$_GET`, cabeceras, cuerpo; `json()` (415 / 400) y `etagCoincide()`. |
| `src/Http/Respuesta.php` | La respuesta como objeto: `json()`, `problema()` (application/problem+json), `vacia()` (204 / 304), `recurso()` (ETag y 304) y `enviar()`. |
| `src/Http/ErrorHttp.php` | Excepción con el código HTTP, el título, el detalle, los errores por campo y cabeceras (`Allow`, `WWW-Authenticate`, `ETag`). |
| `src/Http/Enrutador.php` | MÉTODO + patrón (`/api/v1/prestamos/{id}`) → acción; 404 y 405 con `Allow`. |
| `src/Datos/Conexion.php` | Abre el SQLite y, si no existe, lo crea con el script SQL. |
| `src/Datos/*Repositorio.php` | Todo el SQL, con consultas preparadas: portátiles (filtros, orden y páginas), usuarios y tokens, préstamos (`UNIQUE` → 409, `BEGIN IMMEDIATE`). |
| `src/Validador.php` | Reglas reutilizables (`texto`, `entero`, `opcion`, `fecha`) que acumulan un error por campo; `comprobar()` lanza 400 o 422. |
| `src/Paginacion.php` | `page` / `per_page` y la respuesta de una colección con `X-Total-Count` y `Link`. |
| `src/Autenticacion.php` | Tokens Bearer: `password_verify`, `random_bytes`, hash SHA-256 en la base de datos, caducidad y 401 con `WWW-Authenticate`. |
| `src/Controlador/*.php` | Tokens, portátiles y préstamos: cada método atiende una ruta y devuelve una `Respuesta`. |
| `cliente/index.php`, `cliente/ApiPrestamos.php`, `cliente/estilos.css` | El cliente: inicia sesión (guarda el token en **su** sesión), lista y filtra portátiles, lista los préstamos, pide uno mostrando los errores de la API junto a cada campo y anula con `If-Match`. |
| `public/.htaccess` | Solo para Apache (XAMPP): manda todo a `index.php` y deja pasar la cabecera `Authorization`. |
| `cache/` | Ficheros temporales: aquí crean las pruebas automáticas su base de datos (`PRESTAMOS_BD=cache/pruebas.sqlite`). |

## Cómo instalarla

1. PHP 8.2 o posterior con las extensiones `pdo_sqlite` y `curl` (las dos vienen activadas en el XAMPP del aula:
   compruébalo con `php -m`).
2. En esta carpeta: `composer install` (crea `vendor/autoload.php`; no hay ninguna librería que descargar).
3. Nada más: la primera petición crea `datos/prestamos.sqlite` con `datos/prestamos.sql`. Para volver a empezar con
   los datos de prueba, **borra `datos/prestamos.sqlite`**.

## Cómo probarla

Abre **dos terminales** en esta carpeta (el servidor de PHP atiende una petición cada vez y el cliente llama a la API
mientras atiende al navegador: con un solo servidor se quedaría esperando para siempre). Usa `127.0.0.1` y no
`localhost`: en Windows, `localhost` prueba antes IPv6 y cada petición tarda unos 2 segundos más.

    php -S 127.0.0.1:8000 -t public public/index.php      (la API)
    php -S 127.0.0.1:8001 -t cliente                       (el cliente: abre http://127.0.0.1:8001)

La API sola se prueba con `curl` (o con la extensión *Thunder Client* / *REST Client* de VS Code):

    curl -i http://127.0.0.1:8000/api/v1/portatiles                                   → 401
    curl -i -X POST http://127.0.0.1:8000/api/v1/tokens -H "Content-Type: application/json" -d "{\"usuario\":\"uxia\",\"clave\":\"Uxia.2026\"}"
    curl -i "http://127.0.0.1:8000/api/v1/portatiles?estado=disponible&per_page=5&page=2" -H "Authorization: Bearer EL_TOKEN"
    curl -i -X POST http://127.0.0.1:8000/api/v1/prestamos -H "Authorization: Bearer EL_TOKEN" -H "Content-Type: application/json" -d "{\"portatil_id\":5,\"fecha\":\"2027-01-18\",\"franja\":3,\"grupo\":\"1º DAW\"}"
    curl -i http://127.0.0.1:8000/api/v1/prestamos/7 -H "Authorization: Bearer EL_TOKEN" -H "If-None-Match: \"EL_ETAG\""      → 304
    curl -i -X DELETE http://127.0.0.1:8000/api/v1/prestamos/7 -H "Authorization: Bearer EL_TOKEN" -H "If-Match: \"EL_ETAG\""  → 204

(En PowerShell escribe `curl.exe`, no `curl`.) Las fechas de los préstamos tienen que ser de hoy a dentro de 30 días
y de lunes a viernes: cámbialas por fechas que valgan el día que lo pruebes, o arranca la API con un "hoy" fijo:
`PRESTAMOS_HOY=2027-01-11 php -S ...` en Git Bash (`$env:PRESTAMOS_HOY="2027-01-11"` en PowerShell).

**Con XAMPP (Apache)**: copia la carpeta a `htdocs/prestamos`, haz `composer install` y usa
`http://localhost/prestamos/public/api/v1/...`; el `.htaccess` de `public/` manda todas las rutas a `index.php` (hace
falta `mod_rewrite` y `AllowOverride All`). Para el cliente: variable de entorno `API_URL` con esa dirección.

### Datos de prueba

| Usuario | Contraseña | Nombre | Rol | Préstamos |
|---|---|---|---|---|
| `rosa` | `Rosa.2026` | Rosa Abal | `tic` (coordinación TIC: ve, cambia y anula todos) | 5 |
| `uxia` | `Uxia.2026` | Uxía Rodal | `docente` | 1, 2 y 6 (este, de un día pasado) |
| `brais` | `Brais.2026` | Brais Lorenzo | `docente` | 3 y 4 |
| `antia` | `Antia.2026` | Antía Souto | `docente` | ninguno |

15 portátiles en los carros A, B y C (A-04 y B-05 averiados, C-05 retirado). El token `cad0` repetido 16 veces está
**caducado** (para probar ese 401). Los préstamos de prueba son de enero de 2027.

### Qué mirar

- **Pestaña Red** de las herramientas del navegador (F12): abre `http://127.0.0.1:8000/api/v1/portatiles` y mira el
  código 401 y la cabecera `WWW-Authenticate`; abre `http://127.0.0.1:8000/openapi.yaml`. En el cliente, la pestaña
  Red solo enseña las peticiones del navegador al cliente (el POST y la redirección 302 del patrón PRG): las
  peticiones del cliente a la API **no pasan por el navegador** y por eso el token nunca llega a él.
- **Depurador** (Xdebug + VS Code, configuración *Listen for Xdebug*): pon un punto de ruptura en
  `Enrutador::despachar()` y mira `$peticion` (método, ruta, cabeceras); en `PrestamoRepositorio::crear()`, dentro
  del `catch`, provoca un 409 y mira `$e->errorInfo` (código 19, `UNIQUE constraint failed`); en
  `PrestamosControlador::comprobarVersion()` compara el `If-Match` recibido con el ETag actual. Para depurar el
  cliente, pon el punto de ruptura en `ApiPrestamos::enviar()` y mira `$recibidas` (las cabeceras de la respuesta).
- **Orden de las comprobaciones** de una petición: 401 (token) → 415 / 400 (cuerpo) → 404 → 403 → 428 / 412
  (`If-Match`) → 422 (validación) → 409 (portátil ocupado).

### Decisiones

- **428 si falta `If-Match`** en `PATCH` y `DELETE`: sin esa cabecera el servidor no puede saber si el cliente ha
  visto la última versión, así que la exige (RFC 6585). `If-Match: *` vale para "me da igual la versión".
- El **ETag** es un trozo del SHA-256 del JSON del recurso: cambia en cuanto cambia cualquier dato. La comprobación
  del ETag y el `UPDATE` / `DELETE` van dentro de `BEGIN IMMEDIATE` para que nadie cambie el préstamo entre las dos.
- Que un portátil no se preste dos veces lo garantiza el `UNIQUE (portatil_id, fecha, franja)` de la base de datos (no
  se consulta antes): así también funciona si llegan dos peticiones a la vez.
- Los parámetros de la consulta que no valen dan **400**; los campos del cuerpo, **422** (el JSON está bien formado,
  pero su contenido no cumple las reglas).
- El usuario de un préstamo es **siempre el del token**: `usuario_id` o `id` en el cuerpo no se tienen en cuenta
  (asignación masiva).
- El token se guarda como **hash SHA-256** y se busca por ese hash: no hace falta `hash_equals()` porque no se
  compara el token con un secreto carácter a carácter; si alguien copia la base de datos, no puede usar los tokens.

### Pruebas automáticas

Las pruebas arrancan la API con `PRESTAMOS_BD=cache/pruebas.sqlite` (una base de datos nueva en cada carpeta, que se
borra al terminar) y `PRESTAMOS_HOY=2027-01-11` (un lunes), y hacen más de cien peticiones con todos los códigos de
estado (200, 201, 204, 304, 400, 401, 403, 404, 405, 409, 412, 415, 422 y 428) y entradas malintencionadas (SQL en
los parámetros, `<script>`, arrays donde se esperan textos, JSON mal formado, `usuario_id` de otro profesor...). El
500 se comprueba a mano: `PRESTAMOS_BD=cache` (una carpeta) responde "Error interno" sin ningún detalle técnico.

## Construcción paso a paso

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición en TODOs de todos los ficheros (cada clase con sus métodos). El contrato `openapi.yaml` y `datos/prestamos.sql` ya están completos. |
| paso2 | Controlador frontal, `Peticion`, `Respuesta` (JSON y problem+json), `ErrorHttp`, `Enrutador` (404, 405 + `Allow`), la conexión SQLite y `GET /api/v1/portatiles` y `/{id}` sin filtros. El cliente lista los portátiles con cURL. |
| paso3 | Autenticación: `POST /api/v1/tokens` (`password_verify`, token aleatorio guardado como hash, caducidad), `DELETE /api/v1/tokens/actual` y 401 con `WWW-Authenticate` en todas las rutas de la API; cuerpos JSON (415, 400) y el `Validador` (422). El cliente inicia y cierra sesión con token CSRF y PRG. |
| paso4 | Filtros `estado` y `carro`, orden con **lista blanca**, `page` / `per_page`, 400 con un error por parámetro, `X-Total-Count` y `Link`. El cliente filtra por carro y pagina. |
| paso5 | Préstamos: `GET` (los míos o todos), `GET /{id}` (403 si es de otro), `POST` con validación (422), reglas del instituto, 409 por el `UNIQUE` y 201 + `Location`. El cliente muestra los préstamos y el formulario con los errores de cada campo. |
| **paso6 (último)** | **Solución completa.** `ETag` y 304 con `If-None-Match`; `PATCH` (JSON Merge Patch) y `DELETE` con `If-Match` (428, 412) dentro de `BEGIN IMMEDIATE`. El cliente anula un préstamo con el ETag que leyó al confirmar. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o ficheros, botón derecho y *Comparar seleccionados* (para
carpetas enteras, la extensión *Compare Folders*).

**Terminal** (desde la carpeta de la tarea; las comillas son necesarias por los espacios):

    git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
    git diff --no-index --stat "SOLUCION PASO A PASO/paso4" "SOLUCION PASO A PASO/paso5"

## Propuesta de uso en clase

1. Leer juntos `openapi.yaml` (el contrato) y entregar el **paso1** con el enunciado: los TODOs dicen qué hace cada
   método.
2. Si alguien se atasca, darle el paso siguiente como pista. Para probar, `curl -i` enseña el código y las cabeceras.
3. Diffs que merece la pena comentar: paso2 → paso3 (`Autenticacion` y el `if` del controlador frontal que protege
   todas las rutas), paso4 → paso5 (`validar()`: reglas genéricas del `Validador` + reglas del instituto, y el
   `catch` del `UNIQUE`) y paso5 → paso6 (`Respuesta::recurso()` pasa de provisional a ETag + 304, y
   `comprobarVersion()`).
