# Ejemplos de código: AJAX sin Jaxon, con htmx

Código del anexo sobre **htmx**, probado con PHP 8.2 y MariaDB 10.4 (XAMPP del aula) y **htmx 2.0.11** (en el
último ejemplo, htmx 4.0.2). No hace falta Composer: htmx es un único fichero JavaScript que cada ejemplo lleva en su
carpeta `js/` (`htmx.min.js`, licencia 0BSD), así que **funcionan sin Internet** (salvo la llamada de PHP a
Open-Meteo en `10-api-tiempo`).

## Antes de empezar

1. Para los ejemplos que usan la tienda (`05`, `06`, `08`, `11` y `12`), crea la base de datos con los scripts de
   `datos/`, en este orden (phpMyAdmin → Importar, o `mysql -u root -p < fichero.sql`):
   - `proyecto.sql`: base de datos `proyecto`, sus tablas y el usuario `gestor` / `secreto`;
   - `datosProyecto.sql`: familias, productos, tiendas y stocks;
   - `usuarios.sql`: tabla `usuarios` con los usuarios de prueba **admin / secreto** y **gestor / pass**;
   - para `12-valoraciones`, además, `12-valoraciones/sql/votos.sql`.

   Si ya la creaste para los ejemplos de Jaxon, es la misma. `datos/open-meteo-santiago.json` es una respuesta real
   de Open-Meteo para ver su formato.
2. Arranca el servidor de PHP **en esta carpeta** (`CODIGO EJEMPLOS`) y abre cada ejemplo con su ruta:

   ```bash
   php -S localhost:8000
   ```

   por ejemplo http://localhost:8000/01-primeros-pasos/ (también puedes copiar la carpeta a `htdocs`). El
   comentario del principio de cada fichero dice qué muestra, qué URL abrir, qué mirar en F12 y cuál es el
   ejemplo equivalente con Jaxon (los de la unidad, con **Jaxon 5**).
3. Si tu MySQL / MariaDB no usa el puerto 3306 (en algunos XAMPP es el 3307), cámbialo en `conexion.php`
   (los ejemplos también leen `DB_HOST`, `DB_PUERTO` y `DB_NOMBRE` de variables de entorno).
4. Abre las herramientas del navegador (**F12**): en **Red** verás cada petición de htmx con sus cabeceras `HX-*`
   y, en la respuesta, **el fragmento HTML** que devuelve el PHP (no JSON); en **Elementos**, cómo cambia la página.

## Contenido

Los apartados son los de `APUNTES/Anexo-htmx.pdf`.

| Carpeta | Contenido | Apartado de los apuntes |
|---|---|---|
| `01-primeros-pasos` | El "hola mundo" de htmx: un botón con `hx-get` que trae la hora del servidor (`hora.php`) a `#saludo`; el hola mundo de Jaxon con htmx (`hola.php`: el servidor devuelve HTML, no órdenes JSON); saludo con el valor de un `<input>` (`hx-include`) y con un formulario `hx-post` (`saludo.php`); `cabeceras.php` muestra las cabeceras `HX-*` que llegan (también `HX-Prompt` de `hx-prompt`) | 1.3, 2.1 y 2.2 |
| `02-intercambios` | Dónde y cómo se coloca la respuesta: `hx-target` (`#id`, `this`, `closest tr` heredado de la tabla, `next .x`, `find .x`), los ocho `hx-swap` y sus modificadores (`swap:`, `settle:`, `transition:true`, `show:top`, `scroll:bottom`), `hx-select` sobre una página completa (`menu.php`), una respuesta que cambia cuatro sitios con `hx-swap-oob` (`mesa.php`) y las clases `htmx-added` / `htmx-swapping` / `htmx-settling` para animar | 3 |
| `03-disparadores` | `hx-trigger`: `click`, `click once`, `change`, `keyup changed delay:500ms` (buscador), filtro `keyup[key=='Enter']`, `load`, `revealed`, `every 5s`, `from:#id`, varios a la vez; indicador de carga (`hx-indicator`, `htmx-request`, `hx-disabled-elt`) y `hx-sync="this:replace"` con un PHP que tarda (`lento.php`) | 4 |
| `04-formularios-validacion` | El formulario de registro con htmx: validación de cada campo al salir de él (`validar.php?campo=…`), envío con los errores junto a cada campo con 422 + `responseHandling` (`registro.php`) o con 200 (`registro-200.php`), funciona igual sin JavaScript (PRG + flash); `boletin.php` vacía el formulario con `hx-on::after-request`; `metodos.php` + `nota.php`: `hx-put`, `hx-patch`, `hx-delete` y cómo lee PHP sus datos (`php://input` + `parse_str`) | 5 |
| `05-busqueda-tienda` | Búsqueda activa en los productos de la tienda: `hx-trigger="input changed delay:300ms, search"`, desplegable de familias con `hx-include`, `hx-indicator`, `hx-push-url`; el mismo `productos.php` devuelve la página entera o solo las filas (más el número de resultados por OOB) según `HX-Request` / `HX-History-Restore-Request`, con `Vary: HX-Request` | 2.3, 6.1 y 6.2 |
| `06-login-tienda` | El login de la tienda con htmx (el ejercicio resuelto de Jaxon): `hx-post`, error en su sitio, `HX-Redirect` al entrar, `session_regenerate_id(true)` y `password_verify`; listado y familias que comprueban la sesión en cada petición (`HX-Redirect` + 401 si es htmx, `Location` si no), stock de cada producto con `hx-get`, menú con `hx-boost` y "Salir" con `hx-post` | 6.4 |
| `07-crud-carta` | Mantenimiento de la carta del Bar Baio en SQLite: alta (`hx-post` + `beforeend` + contador OOB; errores con `HX-Retarget`/`HX-Reswap`), editar en la fila (`hx-get` de la fila con campos, `hx-put` con `hx-include="closest tr"`, cancelar), borrar (`hx-delete` + `hx-confirm` + `outerHTML swap:500ms` y animación CSS), token CSRF en `hx-headers` del `<body>`, filas pintadas con las mismas funciones en la página y en las respuestas | 6.5 y 9.3 |
| `08-paginacion-scroll` | Los productos de la tienda de 5 en 5, de tres formas: anterior / siguiente con `hx-get` + `hx-push-url` (`paginas.php`, que devuelve la página entera o solo el listado según `HX-Request`, con `Vary: HX-Request`, y elige 5 / 10 / 20 por página), "Cargar más" que se sustituye a sí mismo (`cargar-mas.php`: `hx-target="closest tr"` + `outerHTML`) y scroll infinito (`scroll-infinito.php`: `hx-trigger="revealed"` + `hx-swap="afterend"` en la última fila); `LIMIT` / `OFFSET` con parámetros validados y `bindValue(..., PDO::PARAM_INT)` | 6.3 |
| `09-chat` | El chat de los apuntes de Jaxon con htmx y sin JavaScript propio: alias en la sesión, mensajes en un JSON con `flock`, sondeo `hx-trigger="every 2s, mensajeEnviado from:body"` que pide solo los mensajes nuevos (`nuevos.php?desde=N`, el último id en un campo oculto que se actualiza por OOB) y los añade con `beforeend`; 204 si no hay nada nuevo, **286** para parar el sondeo al cerrar el chat; enviar con `hx-post` (204 + `HX-Trigger`) y `hx-on::after-request` / `hx-on::response-error`; token CSRF; funciona sin JavaScript (PRG) | 4.2 y 8.1 |
| `10-api-tiempo` | Open-Meteo desde PHP devolviendo HTML (el ejemplo de Jaxon con htmx): `<select name="ciudad" hx-get hx-trigger="change, load" hx-sync="this:replace">` con indicador de carga; `file_get_contents` + `stream_context_create` (timeout, User-Agent), `http_build_query`, `json_decode(..., flags: JSON_THROW_ON_ERROR)`, caché en fichero de 30 min (y la última guardada si la API no responde), aviso sin red y `MODO_SIN_RED=1` con respuestas reales grabadas (`grabadas/`, `php grabar.php`) | 8.2 |
| `11-eventos-cabeceras` | El servidor manda en el navegador, con la cesta de la tienda: `HX-Trigger` con y sin JSON (`carritoCambiado`, `aviso`) que recarga el contador y la cesta (`hx-trigger="carritoCambiado from:body"`), `HX-Retarget` + `HX-Reswap` para llevar un error a la cesta, `HX-Location` (finalizar compra), `HX-Refresh` (vaciar), `hx-delete`; el lado JavaScript (`js/eventos.js`): `htmx:configRequest` (token CSRF desde un `<meta>`), `htmx:beforeSwap` (dejar intercambiar un 422), `htmx:responseError` / `htmx:sendError`, `htmx:afterSwap`; `htmx.ajax()`, `htmx.trigger()` y un `<dialog>` que se abre con `hx-on::after-swap` | 7 |
| `12-valoraciones` | El ejercicio resuelto de valorar los productos con estrellas, con htmx: login (`HX-Redirect`), cada estrella `hx-post` + `hx-vals='{"producto": 3, "puntos": 4}'`, `hx-target="this"` heredado del contenedor, la respuesta trae las estrellas y, por OOB, la media del producto y el número de productos valorados; validación, sesión y CSRF en cada petición, un voto por usuario y producto (`INSERT … ON DUPLICATE KEY UPDATE`) | 8.3 |
| `13-seguridad` | Seguridad con htmx con demostraciones: XSS (comentarios con `<img onerror>`, `<b onmouseover>` y atributos `hx-get` inyectados: `e()`, `hx-disable` en la zona del usuario y el error de `strip_tags`), CSRF (`hx-headers` en el `<body>`, `hash_equals`, 403), `HX-Request` no es autenticación (`secreto-mal.php` frente a `secreto-bien.php`, con `curl`), cabecera `Content-Security-Policy` y `<meta name="htmx-config">` con `allowEval: false`, `allowScriptTags: false`, `selfRequestsOnly`: qué deja de funcionar (`hx-on`, `js:`, filtros de `hx-trigger`) | 9 |
| `14-htmx4` | Para saber más: tres ejemplos con **htmx 4.0.2** (hola con las cabeceras `HX-Source` / `HX-Request-Type` y `hx-on::after:swap`; formulario cuyo 422 se intercambia sin configurar nada y `hx-disable` = el antiguo `hx-disabled-elt`; lista con `hx-target:inherited`, `hx-headers:inherited` y `hx-ignore`) y una tabla con las diferencias respecto a htmx 2 | 10.4 |

## Qué necesita cada ejemplo

| Carpeta | Necesita | Abrir |
|---|---|---|
| `01-primeros-pasos` | nada | http://localhost:8000/01-primeros-pasos/ |
| `02-intercambios` | nada (datos en arrays) | http://localhost:8000/02-intercambios/ |
| `03-disparadores` | nada | http://localhost:8000/03-disparadores/ |
| `04-formularios-validacion` | sesiones de PHP (flash, nota del día y token CSRF) | http://localhost:8000/04-formularios-validacion/ (índice con las cuatro páginas) |
| `05-busqueda-tienda` | base de datos `proyecto` (`datos/proyecto.sql` y `datosProyecto.sql`) | http://localhost:8000/05-busqueda-tienda/productos.php |
| `06-login-tienda` | base de datos `proyecto` con la tabla `usuarios` (`datos/usuarios.sql`); usuarios **admin / secreto** y **gestor / pass** | http://localhost:8000/06-login-tienda/login.php |
| `07-crud-carta` | extensión `pdo_sqlite` (viene activada en el XAMPP) y permiso de escritura en `07-crud-carta/datos/`: la base de datos `datos/carta.sqlite` se crea sola la primera vez a partir de `datos/carta-inicial.sql` (para volver a empezar, se borra `carta.sqlite`) | http://localhost:8000/07-crud-carta/ |
| `08-paginacion-scroll` | base de datos `proyecto` (`datos/proyecto.sql` y `datosProyecto.sql`) | http://localhost:8000/08-paginacion-scroll/ |
| `09-chat` | sesiones de PHP y permiso de escritura en `09-chat/datos/` (ahí se crea `chat.json` copiando `chat-inicial.json`; para empezar de cero, se borra `chat.json`) | http://localhost:8000/09-chat/ en dos navegadores (o uno en privado) |
| `10-api-tiempo` | Internet en el servidor (`allow_url_fopen` y `openssl`, activos en XAMPP) y permiso de escritura en `10-api-tiempo/` (crea `cache/`); sin red, arrancar con `MODO_SIN_RED=1` (`$env:MODO_SIN_RED="1"; php -S localhost:8000` en PowerShell) | http://localhost:8000/10-api-tiempo/ |
| `11-eventos-cabeceras` | base de datos `proyecto` (productos, familias y stocks) y sesiones | http://localhost:8000/11-eventos-cabeceras/ |
| `12-valoraciones` | base de datos `proyecto` con `datos/usuarios.sql` y además `12-valoraciones/sql/votos.sql`; usuarios **admin / secreto** y **gestor / pass** | http://localhost:8000/12-valoraciones/login.php |
| `13-seguridad` | sesiones y permiso de escritura en `13-seguridad/datos/` (se crea `comentarios.json` copiando `comentarios-iniciales.json`); `curl` para las pruebas de consola | http://localhost:8000/13-seguridad/ |
| `14-htmx4` | sesiones | http://localhost:8000/14-htmx4/ |

`09-chat`, `10-api-tiempo` y `13-seguridad` escriben ficheros (en su `datos/` o, `10`, en su `cache/`): el
servidor necesita permiso de escritura ahí (en Linux, el usuario del servidor web). Se crean solos la primera vez a
partir de unos iniciales; para volver a empezar basta borrarlos. `07-crud-carta` crea igual su SQLite
(`datos/carta.sqlite`).

Sin JavaScript siguen funcionando `04` (registro y boletín, con PRG), `05` (botón "Buscar"), `06` (login, enlaces y
"Salir"), el alta de `07`, la paginación de `08` y el chat de `09`: htmx **mejora** formularios y enlaces que ya
funcionan. Lo que usa PUT, PATCH o DELETE (`metodos.php` de `04`, editar y borrar de `07`) necesita JavaScript,
porque un formulario HTML solo sabe enviar GET y POST.
