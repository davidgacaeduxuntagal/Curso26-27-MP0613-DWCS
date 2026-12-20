# TAREA-06 (nivel MEDIO): Stock de la tienda con htmx

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y htmx**

## Caso práctico

La tienda de informática de siempre (la de la base de datos `proyecto`: CENTRAL, SUCURSAL1 y SUCURSAL2) apunta las
unidades de cada producto en una hoja de cálculo que se mandan por correo. Siempre hay una copia vieja y nadie sabe
qué está **agotado** en cada tienda. **Antía**, la encargada, le pide a **BK Programación** una pequeña aplicación
para consultar y corregir el stock; **Brais**, de atención al cliente, solo necesita consultarlo.

**María** le pasa el encargo a **Carlos** con una condición: "nada de reescribir la página con JavaScript a mano ni
de devolver JSON. Prueba **htmx**: el servidor devuelve trozos de HTML y unos atributos en la página dicen dónde
van". **Juan** añade lo de siempre: "que el navegador pida lo que quiera, que cada PHP compruebe quién es, qué
puede hacer y qué le llega. Y si la sesión caduca mientras alguien edita, que vuelva al login, no que aparezca el
login dentro de la tabla".

## Enunciado

Programa una aplicación web en PHP que trabaje con la base de datos `t06h_stock`, que se crea con el script
[`stock.sql`](stock.sql): las tablas `tiendas`, `familias`, `productos` y `stocks` con los datos de la tienda de
siempre (sin las descripciones largas) y una tabla `usuarios` (`id`, `usuario` único, `nombre`, `hash` con el
resultado de `password_hash()` y `rol`, `'encargado'` o `'consulta'`). El script crea también el usuario de MySQL
`gestor` (contraseña `secreto`). Usuarios de la aplicación:

| Usuario | Contraseña | Nombre | Rol |
|---|---|---|---|
| `antia` | `encargado123` | Antía Lorenzo Pazos | `encargado`: consulta y cambia las unidades |
| `brais` | `consulta123` | Brais Otero Castro | `consulta`: solo consulta |

Un producto que no tiene fila en `stocks` para una tienda tiene **0 unidades** en esa tienda. Con los datos de
partida, CENTRAL tiene 17 unidades en total y 16 de los 26 productos agotados; SUCURSAL1, 23 y 9; SUCURSAL2, 18 y 15.

Restricciones:

- **htmx 2.0.11** en `public/js/htmx.min.js` (copia local, sin CDN), cargado en el `<head>`. **Ningún fichero `.js`
  propio**: lo que haga htmx se escribe con atributos `hx-*` (como mucho, un `hx-on` corto).
- El servidor responde siempre con **HTML** (página completa o fragmento), nunca con JSON.
- Organización: `config.php` y `arranque.php` (carga las clases con `require`, sin Composer), las clases en `src/`
  (`Conexion`, `Usuario`, `Sesion`, `Stock`), las funciones en `src/funciones.php` y las funciones de vista en
  `src/vistas.php`; las páginas y los fragmentos en `public/`, la única carpeta que debe ver el navegador.
- **PDO** con consultas preparadas; **sesiones** con el usuario guardado en el servidor. Estilos propios en
  `public/estilos.css`, sin librerías.

Estructura que se propone:

```
config.php  arranque.php
src/      Conexion.php  Usuario.php  Sesion.php  Stock.php  funciones.php  vistas.php
public/   index.php  login.php  logout.php  panel.php  fila.php  stock.php  resumen.php  estilos.css  js/htmx.min.js
```

### Las capas y el acceso

- **R1. Arranque y configuración.** `config.php` define `DB_HOST` y `DB_PUERTO` (con `getenv()` y por defecto
  `localhost` y `3306`), `DB_NOMBRE`, `DB_USUARIO`, `DB_CLAVE` e `INACTIVIDAD` (1200 segundos). Cada PHP de
  `public/` empieza por `require __DIR__ . '/../arranque.php';`, que carga la configuración, las clases y las
  funciones, instala un manejador de excepciones (el detalle con `error_log()`, al usuario "No se ha podido completar
  la operación. Inténtalo más tarde." con código 500) e inicia la sesión.
- **R2. Modelo.** `abstract class Conexion` con una única conexión PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`,
  `ATTR_EMULATE_PREPARES => false`). `final class Usuario` con propiedades `readonly` y los métodos
  `buscarPorNombre()`, `buscarPorId()`, `claveCorrecta()` (`password_verify`) y `puedeEditar()`. `final class Stock`
  con **todo** el SQL de la tienda en métodos `static`: `tiendas()`, `familias()`, `tienda($id)`, `familia($cod)`,
  `productos($tienda, $familia)` (**todos** los productos, con sus unidades en esa tienda: `LEFT JOIN` y
  `COALESCE`), `producto($producto, $tienda)`, `guardar(...)` y `resumen($tienda)`.
- **R3. Login y logout sin JavaScript.** `login.php` es un formulario POST: si el usuario o la contraseña fallan,
  "Usuario o contraseña incorrectos." (el mismo mensaje) con el usuario escrito en su campo; si son correctos,
  `session_regenerate_id(true)`, el **id** del usuario en `$_SESSION` y redirección al panel (**PRG**). Con sesión,
  `login.php` lleva al panel. `logout.php` cierra la sesión **solo por POST** y vuelve al login con "Has cerrado la
  sesión. ¡Hasta pronto!" (`login.php?aviso=salida`: el texto sale de una lista, nunca de la URL).
- **R4. Login con htmx.** El mismo formulario lleva `hx-post="login.php"`, `hx-target="this"` y
  `hx-swap="outerHTML"`. Si la petición es de htmx y falla, `login.php` devuelve **solo el formulario** (con el error
  y el usuario escrito), que sustituye al de la página sin recargarla; si es correcta, responde `204` con la cabecera
  **`HX-Redirect: panel.php`** (un `Location` no sirve: htmx seguiría la redirección por dentro y metería el panel en
  el formulario).

### El panel

- **R5. El panel.** `panel.php` (con sesión) muestra "Antía Lorenzo Pazos · rol: encargado", el botón **Salir**
  (formulario POST a `logout.php`), los desplegables **Tienda** (`id="filtro-tienda"`, `name="tienda"`) y
  **Familia** (`name="familia"`, con "Todas") y, dentro de `<div id="zona-stock">`, la tabla de la tienda elegida
  (por defecto, la primera) con título "CENTRAL · Todas las familias · 26 productos" y una fila por producto:
  código, nombre, familia, PVP ("270,00 €") y unidades, ordenados por familia y nombre. Cada fila es
  `<tr id="stock-19">` y la escribe **una sola función** (`htmlFila()`), que usan la página y los fragmentos. Si la
  familia no tiene productos: "No hay productos de la familia Routers.". Una tienda o una familia que no existen o
  que no son un valor simple (`?tienda=abc`, `?tienda[]=1`, `?familia=XXXX`): código **400** y "La tienda o la
  familia no son válidas.". Sin JavaScript, un botón «Ver» envía el formulario (GET).
- **R6. Filtrar con htmx.** El formulario de los filtros lleva `hx-get="panel.php"`, `hx-trigger="change"`,
  `hx-target="#zona-stock"` y `hx-replace-url="true"`: al cambiar cualquiera de los dos desplegables se recarga solo
  la tabla. `panel.php` devuelve **solo el fragmento** de la tabla si la petición lleva `HX-Request: true` (y no es
  una restauración del historial, `HX-History-Restore-Request: true`), y la página completa si no; en los dos casos
  envía `Vary: HX-Request`. El botón «Ver» queda dentro de `<noscript>`.
- **R7. Editar en la fila.** Para quien puede editar, cada fila tiene un botón **Editar** con
  `hx-get="fila.php?producto=19&tienda=1&modo=editar"`, `hx-target="closest tr"` y `hx-swap="outerHTML"`: `fila.php`
  devuelve la fila de **edición** (`<tr id="stock-19" class="editando">`) con un `<input type="number"
  name="unidades" min="0" max="9999">` con las unidades actuales, los ocultos `producto` y `tienda` y los botones
  **Guardar** (`hx-put="stock.php"`, `hx-include="closest tr"`, mismo destino) y **Cancelar** (`hx-get` a
  `fila.php` sin `modo`, que devuelve la fila normal).
- **R8. Guardar.** `stock.php` atiende el **PUT** (lee el cuerpo con `php://input`: PHP no lo pone en `$_POST`).
  Producto o tienda que no son enteros mayores que 0: **400** "Petición no válida."; que no existen: **404** "Ese
  producto o esa tienda no existen.". Unidades que no son un entero de **0 a 9999** (`-1`, `10000`, `abc`, `2.5`,
  vacío, un array): código **422** y la fila de edición con lo escrito (escapado) y "Escribe un número entero de 0 a
  9999." dentro de la fila. Para que htmx intercambie una respuesta 422 (por defecto descarta las 4xx), la página
  lleva `<meta name="htmx-config">` con `responseHandling`. Si son correctas, se guardan (si el producto no tenía
  fila en esa tienda, **se crea**: `INSERT ... ON DUPLICATE KEY UPDATE`) y se devuelve la fila normal con el valor
  nuevo.
- **R9. Resumen y agotados.** Encima de la tabla, `<section id="resumen">` con "Resumen de CENTRAL" y "**17**
  unidades en total · **16** de 26 productos agotados" (los números en `id="total-unidades"` e `id="agotados"`).
  Al guardar, `stock.php` envía la cabecera **`HX-Trigger: stockCambiado`** y la sección, con
  `hx-trigger="stockCambiado from:body, change from:#filtro-tienda"`, `hx-get="resumen.php"` e
  `hx-include="#filtro-tienda"`, se recarga sola (también al cambiar de tienda). `resumen.php?tienda=2` devuelve el
  contenido del resumen (tienda mal: 400 / 404 "Esa tienda no existe."). Las filas con 0 unidades llevan la clase
  `agotado` y se ven en rojo.

### Seguridad en cada endpoint

- **R10. Comprobaciones.** Todos los PHP de `public/`, sin excepción:
  - **sesión**: sin sesión (o caducada: más de `INACTIVIDAD` segundos sin peticiones), una petición de htmx recibe
    **401** con `HX-Redirect: login.php?aviso=caducada` ("Tu sesión ha caducado. Vuelve a entrar.") y una visita
    normal, `Location: login.php`;
  - **rol**: el rol `consulta` no ve la columna de acciones ni los botones Editar; si pide la fila de edición o el
    PUT a mano: **403** "Tu usuario solo puede consultar el stock.";
  - **CSRF**: el `<body>` lleva `hx-headers='{"X-CSRF-Token": "…"}'` (se hereda: todas las peticiones de htmx
    envían la cabecera) y `stock.php` la compara con la de la sesión (`hash_equals`): sin ella o distinta, **403**
    "La petición no es válida: recarga la página."; el formulario de Salir lleva el token en un campo oculto;
  - **método**: `stock.php` solo acepta PUT (**405** "Método no permitido." con la cabecera `Allow: PUT`);
  - **datos**: ids con `filter_var`, existencia comprobada, todo escapado con `htmlspecialchars` (también en los
    fragmentos), ningún `<script>` en las respuestas, ningún aviso de PHP con ninguna entrada y ningún mensaje
    técnico. Los errores que htmx no intercambia (403, 404, 405) se muestran en `<p id="aviso">` con
    `hx-on::response-error` (y `textContent`).

### Pistas

- `esPeticionHtmx()`: `($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'` y que **no** llegue
  `HX-History-Restore-Request: true` (al restaurar el historial htmx pide la página entera con las dos cabeceras).
  Esa cabecera solo decide **qué HTML** devuelves; no es una medida de seguridad.
- Escribe cada trozo de HTML en una función que lo devuelva como texto (`ob_start()` … `return ob_get_clean();`):
  `htmlZonaStock()` sirve para la página y para el fragmento; `htmlFila()` para la tabla, para Cancelar y para
  la respuesta del PUT.
- `<form>` no puede ir dentro de un `<tr>`: por eso Guardar no es un formulario, sino un botón con
  `hx-include="closest tr"`, que envía todos los campos de su fila.
- `parse_str(file_get_contents('php://input'), $datos);` (en PHP 8.4 existe `request_parse_body()`).
- `ctype_digit($texto) && strlen($texto) <= 4` es exactamente "un entero de 0 a 9999" (después de `trim`).
- htmx procesa `HX-Redirect` y `HX-Trigger` **antes** de mirar el código de la respuesta: sirven con un 401, y no
  debes enviar `HX-Trigger` con un 422.
- Para ver qué pasa: pestaña **Red** de F12 (cabeceras `HX-*` de la petición y de la respuesta, el fragmento) y, en
  la consola, `htmx.logAll()`.

### Ampliaciones opcionales

- Guardar al pulsar **Intro** en el número (`hx-trigger="keyup[key=='Enter']"` en el `<input>`) y cancelar con
  **Escape**.
- Un historial de cambios (quién, cuándo, de cuánto a cuánto) en otra tabla, guardado con el stock en una
  **transacción**, y la fecha del último cambio en cada fila.
- Un aviso de éxito ("Guardado: PS3320GB en CENTRAL, 5 unidades") con un elemento `hx-swap-oob="true"` en la
  respuesta del PUT.
- Sondeo (`hx-trigger="every 30s"`) del resumen, para ver los cambios que hacen otras personas.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Arranque, configuración y modelo: `Conexion`, `Usuario` readonly, todo el SQL en `Stock` con consultas preparadas y `LEFT JOIN` (R1, R2). | 1,25 |
| 2. Login clásico con PRG y `session_regenerate_id`; logout por POST; login con htmx: el formulario con el error en su sitio y `HX-Redirect` (R3, R4). | 1,50 |
| 3. Panel y tabla con una sola función por fila; filtros con `hx-get`, `change`, `hx-target`, fragmento según `HX-Request` y `Vary` (R5, R6). | 1,50 |
| 4. Editar en la fila: `hx-get` de la fila de edición, `hx-put` con `hx-include="closest tr"`, `php://input`, Cancelar (R7). | 1,50 |
| 5. Validación de las unidades con 422 y `responseHandling`; la fila de `stocks` se crea si no existe (R8). | 1,00 |
| 6. `HX-Trigger: stockCambiado`, resumen con `from:body` y `hx-include`; filas agotadas (R9). | 1,00 |
| 7. Sesión en cada endpoint: caducidad por inactividad, 401 + `HX-Redirect` a htmx y `Location` al resto (R10). | 0,75 |
| 8. Rol `consulta`: sin botones y 403 en la fila de edición y en el PUT (R10). | 0,50 |
| 9. Token CSRF en `hx-headers` (y en Salir) comprobado con `hash_equals`; solo PUT en `stock.php` (R10). | 0,50 |
| 10. Validación de todos los parámetros, escapado en páginas y fragmentos, errores en `#aviso`, sin avisos ni mensajes técnicos (R10). | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md), con una tabla de lo que hace cada
atributo `hx-*`) y construida en 6 pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo
TODO), `paso2` (sin htmx: clases, login clásico con PRG y el panel con un formulario GET), `paso3` (htmx en el
login y en los filtros), `paso4` (editar en la fila con `hx-get` / `hx-put` y el 422), `paso5` (`HX-Trigger`, el
resumen y los agotados) y `paso6` (seguridad en cada endpoint = solución completa). Pon un punto de ruptura en
`$datos = leerCuerpo();` de `stock.php` y pulsa Guardar: `$_POST` está vacío y `$datos` tiene los campos de la
fila.
