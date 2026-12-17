# TAREA-06 MEDIA: Stock de la tienda con htmx — SOLUCIÓN-01

**Enfoque**: el servidor devuelve **HTML**, nunca JSON. Cada página completa (login y panel) y cada trozo que pide
htmx (la tabla, una fila, la fila de edición, el resumen) lo escribe **la misma función de vista** de
`src/vistas.php`, así que una fila se pinta igual al cargar la página que al guardarla. Los atributos `hx-*` de la
página dicen qué petición se hace, cuándo y dónde se mete la respuesta; no hay ningún fichero `.js` propio (solo
`js/htmx.min.js` y dos atributos `hx-on` cortos para el aviso de errores).

Con Jaxon escribías `$respuesta->assign('cuerpo', 'innerHTML', $html)` y el navegador ejecutaba la orden. Con htmx
el PHP responde directamente con el `<tr>` y el botón que lo pidió lleva `hx-target="closest tr"` y
`hx-swap="outerHTML"`: la decisión de **dónde** va el HTML está en la página, no en el servidor (salvo que el
servidor la cambie con cabeceras como `HX-Retarget` o `HX-Redirect`).

| Fichero | Qué hace |
|---|---|
| `config.php` | Constantes de la conexión (`DB_HOST` y `DB_PUERTO` de `getenv()`, por defecto `localhost:3306`) e `INACTIVIDAD` (segundos sin peticiones tras los que caduca la sesión: 1200). |
| `arranque.php` | Lo incluye cada página: `require` de la configuración, las clases y las funciones (sin Composer: son pocos ficheros), el manejador de excepciones (detalle a `error_log`, al usuario un mensaje genérico) y `Sesion::iniciar()`. |
| `src/Conexion.php` | `abstract class Conexion`: una única conexión PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, preparadas reales). |
| `src/Usuario.php` | `final class Usuario` con propiedades `readonly`, `buscarPorNombre()`, `buscarPorId()`, `claveCorrecta()` (`password_verify`) y `puedeEditar()` (rol `encargado`). |
| `src/Sesion.php` | `iniciar()` (cookie `httponly`, `SameSite=Lax`, modo estricto y caducidad por inactividad), `entrar()` (`session_regenerate_id(true)`), `salir()`, `usuario()`, `token()` y `tokenValido()` (CSRF con `hash_equals`). |
| `src/Stock.php` | Todo el SQL: tiendas, familias, `productos()` (todos los productos con sus unidades en una tienda: `LEFT JOIN` + `COALESCE`), `producto()`, `guardar()` (`INSERT ... ON DUPLICATE KEY UPDATE`) y `resumen()`. |
| `src/funciones.php` | `e()`, `esPeticionHtmx()`, `leerId()`, `leerCuerpo()` (el cuerpo de un PUT con `php://input`), `terminar()` (código de error + mensaje, en texto plano si lo pidió htmx) y las comprobaciones de **cada** endpoint: `exigirUsuario()`, `exigirEncargado()`, `exigirToken()`, `exigirMetodo()`. |
| `src/vistas.php` | Las funciones de vista: `htmlFormLogin()`, `htmlZonaStock()`, `htmlFila()`, `htmlFilaEdicion()`, `htmlResumen()` (y `precio()`). |
| `public/index.php` | Lleva al panel. |
| `public/login.php` | Formulario de entrada: PRG sin JavaScript; con htmx, el formulario con el error o `HX-Redirect`. |
| `public/logout.php` | Cierra la sesión (solo POST y con el token CSRF del campo oculto). |
| `public/panel.php` | Página completa o, si la pide htmx, solo la tabla (`Vary: HX-Request`). |
| `public/fila.php` | GET: una fila (normal o de edición, esta solo para el rol `encargado`). |
| `public/stock.php` | PUT: guarda las unidades; 422 con la fila de edición si no valen; `HX-Trigger: stockCambiado` si se guardan. |
| `public/resumen.php` | GET: el resumen de una tienda (unidades en total y productos agotados). |
| `public/estilos.css`, `public/js/htmx.min.js` | Estilos propios y htmx 2.0.11 (copia local, licencia 0BSD). |

## Qué hace cada atributo `hx-*`

| Elemento | Atributos | Petición | Qué se intercambia |
|---|---|---|---|
| `<form id="form-login">` (login) | `hx-post="login.php"` `hx-target="this"` `hx-swap="outerHTML"` | POST `login.php` con `usuario` y `clave` | Si falla, el formulario entero por el que devuelve el servidor (con el error y el usuario escrito). Si es correcto, nada: la respuesta `204` lleva `HX-Redirect: panel.php` y htmx navega al panel. |
| `<form id="filtros">` | `hx-get="panel.php"` `hx-trigger="change"` `hx-target="#zona-stock"` `hx-replace-url="true"` | GET `panel.php?tienda=2&familia=TV` (el formulario envía sus dos campos) | El contenido de `#zona-stock` (la tabla). La URL de la barra cambia a la de la petición, así que al recargar se ve el mismo filtro. |
| `<section id="resumen">` | `hx-get="resumen.php"` `hx-trigger="stockCambiado from:body, change from:#filtro-tienda"` `hx-include="#filtro-tienda"` | GET `resumen.php?tienda=2` cuando llega el evento `stockCambiado` o cambia la tienda | El contenido de la sección (innerHTML). |
| Botón **Editar** (cada fila) | `hx-get="fila.php?producto=19&tienda=1&modo=editar"` `hx-target="closest tr"` `hx-swap="outerHTML"` | GET `fila.php` | La fila entera por la fila de edición. |
| Botón **Guardar** | `hx-put="stock.php"` `hx-include="closest tr"` `hx-target="closest tr"` `hx-swap="outerHTML"` | PUT `stock.php` con `unidades`, `producto` y `tienda` (los campos de la fila) en el cuerpo | 200: la fila normal (y `HX-Trigger`). 422: la fila de edición con el error. |
| Botón **Cancelar** | `hx-get="fila.php?producto=19&tienda=1"` `hx-target="closest tr"` `hx-swap="outerHTML"` | GET `fila.php` | La fila de edición por la fila normal. |
| `<body>` | `hx-headers='{"X-CSRF-Token": "…"}'` `hx-on::before-request` `hx-on::response-error` | — (se **heredan**: todas las peticiones llevan la cabecera) | Antes de cada petición se vacía `#aviso`; si la respuesta es un error que no se intercambia (403, 404, 405…), su texto se escribe en `#aviso` con `textContent`. |
| `<meta name="htmx-config">` | `responseHandling` | — | Por defecto htmx **no** intercambia las respuestas 4xx; aquí se añade que la **422** sí. |

## Puntos clave

- **Página o fragmento**: `panel.php` mira `esPeticionHtmx()` (cabecera `HX-Request: true` y que no sea una
  restauración del historial, `HX-History-Restore-Request`). Esa cabecera solo decide **qué HTML** se devuelve: no
  es seguridad (cualquiera puede enviarla). `Vary: HX-Request` evita que una caché sirva el fragmento como página.
- **`HX-Redirect` y no `Location`**: el XHR de htmx sigue las redirecciones sin avisar, así que un `Location:
  panel.php` después del login metería **el panel entero dentro del formulario**. Lo mismo con la sesión caducada:
  `exigirUsuario()` responde `401` + `HX-Redirect: login.php?aviso=caducada` a htmx y `Location` a una visita
  normal. Pruébalo en el paso 5: cierra la sesión en otra pestaña y cambia el filtro: el login aparece dentro de la
  tabla. En el paso 6 ya no.
- **PUT y `php://input`**: htmx envía el cuerpo de un `hx-put` como un formulario (`producto=19&tienda=1&unidades=5`),
  pero PHP solo rellena `$_POST` en los POST: `parse_str(file_get_contents('php://input'), $datos)` (en PHP 8.4
  existe `request_parse_body()`). Todo lo que llega se valida: `leerId()`, `ctype_digit()` + longitud para las
  unidades, el producto y la tienda deben existir (`Stock::producto()` hace `JOIN tiendas`).
- **Errores de validación con 422**: la respuesta es la fila de edición con el mensaje y lo que se escribió
  (escapado). Sin la `<meta name="htmx-config">`, htmx **descartaría** la respuesta (4xx = error) y no se vería
  nada. La alternativa sencilla sería responder 200 con la fila y el error.
- **Guardar sin perder filas**: un producto sin fila en `stocks` para esa tienda tiene 0 unidades (`LEFT JOIN` +
  `COALESCE`). Un `UPDATE` solo no lo guardaría; `INSERT ... ON DUPLICATE KEY UPDATE` crea la fila o cambia sus
  unidades en una sola sentencia (atómica).
- **`HX-Trigger`**: después de guardar, `stock.php` añade `HX-Trigger: stockCambiado`. htmx lanza ese evento en el
  botón que hizo la petición; el evento sube hasta `<body>` y la sección del resumen, que escucha
  `stockCambiado from:body`, pide `resumen.php` con la tienda del desplegable (`hx-include="#filtro-tienda"`). El
  servidor no sabe nada del resumen: solo avisa de que algo ha cambiado (en un 422 no se envía, porque htmx procesa
  `HX-Trigger` antes de mirar el código).
- **Seguridad en cada endpoint** (paso 6): `exigirUsuario()` en todos; `exigirEncargado()` en la fila de edición y
  en el PUT (el rol `consulta` no ve los botones, pero puede escribir la URL: 403); `exigirToken()` compara la
  cabecera `X-CSRF-Token` (puesta por `hx-headers` en `<body>`) con la de la sesión; `exigirMetodo('PUT')` (405 con
  `Allow`); `logout.php` comprueba el token del campo oculto. Todo se escapa con `e()` y los fragmentos no llevan
  `<script>`. Las plantillas usan comentarios de PHP, no de HTML, para que no viajen en cada fila.
- **¿Por qué `hx-replace-url` y no `hx-push-url`?** Con `push`, cada filtro sería una entrada del historial y al
  pulsar *Atrás* htmx restauraría una copia guardada del `<body>`… en la que los `<select>` muestran la opción que
  traían al cargar la página (el valor elegido no está en el HTML). Con `replace` la URL refleja el filtro (se puede
  recargar o compartir) sin ese problema.
- **Sin JavaScript** se puede entrar, filtrar (botón «Ver» dentro de `<noscript>`) y salir; editar necesita htmx.

## Cómo instalarla y probarla

1. Crea la base de datos `t06h_stock` con el script de la tarea (está en la carpeta superior):
   `mysql -u root -p < stock.sql` (o phpMyAdmin → Importar). Crea también el usuario de MySQL `gestor` /
   `secreto`. Si tu MySQL no está en el puerto 3306, cámbialo en `config.php`.
2. Desde esta carpeta: `php -S localhost:8000 -t public` y abre http://localhost:8000. En XAMPP, copia la carpeta a
   `htdocs` y abre `http://localhost/<carpeta>/public/`.
3. Usuarios: **antia / encargado123** (Antía Lorenzo Pazos, rol `encargado`: cambia unidades) y
   **brais / consulta123** (Brais Otero Castro, rol `consulta`: solo mira).

Datos de partida (los de la tienda de siempre): CENTRAL tiene 17 unidades y 16 de los 26 productos agotados;
SUCURSAL1, 23 y 9; SUCURSAL2, 18 y 15.

**Herramientas del navegador (F12)**:

- *Red* (filtra por *Fetch/XHR*): al cambiar un desplegable verás `GET panel.php?tienda=…&familia=…` con las
  cabeceras de petición `HX-Request: true`, `HX-Current-URL`, `HX-Target: zona-stock` y `X-CSRF-Token`; la respuesta
  es solo la tabla y lleva `Vary: HX-Request`. Al guardar: `PUT stock.php`, en *Carga útil* el cuerpo
  `unidades=…&producto=…&tienda=…`, y en la respuesta la cabecera `HX-Trigger: stockCambiado` seguida de un
  `GET resumen.php?tienda=…`. Escribe `-3` y guarda: respuesta **422** con la fila de edición. En el login correcto:
  respuesta **204** con `HX-Redirect: panel.php`.
- *Consola*: `htmx.logAll()` escribe cada evento de htmx (`htmx:configRequest`, `htmx:beforeSwap`,
  `htmx:afterSwap`, `stockCambiado`…). Entrando como **brais**, prueba
  `htmx.ajax('GET', 'fila.php?producto=19&tienda=1&modo=editar', {target: '#aviso'})`: la respuesta es 403 y el
  mensaje aparece en el aviso rojo.
- Para ver la sesión caducada sin esperar 20 minutos, cambia `INACTIVIDAD` en `config.php` (o arranca con
  `STOCK_INACTIVIDAD=30`), espera y pulsa Editar: el navegador va al login con «Tu sesión ha caducado».

**Con el depurador** (Xdebug 3 + Visual Studio Code, *Listen for Xdebug*): pon un punto de ruptura en
`$datos = leerCuerpo();` de `stock.php` y pulsa Guardar: `$_POST` está vacío y `$datos` tiene los tres campos. En
`panel.php`, uno en `if (esPeticionHtmx())`: mira `$_SERVER['HTTP_HX_REQUEST']` al cargar la página y al cambiar
el filtro.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación tal como queda al
terminar cada paso. Todos se pueden ejecutar (desde el paso 2, con la base de datos creada).

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: los TODO de cada fichero (clases con sus métodos, funciones con su firma) y el esqueleto HTML del login y del panel, sin código PHP. |
| paso2 | **Sin htmx**: las clases `Conexion`, `Usuario`, `Sesion` y `Stock`, `e()`, `leerId()`, `terminar()`, `exigirUsuario()`; login clásico con `password_verify`, `session_regenerate_id(true)` y PRG; logout por POST; el panel con el formulario GET de tienda y familia (botón «Ver») y la tabla de `htmlZonaStock()` / `htmlFila()`. |
| paso3 | htmx en el **login** (`hx-post`, el formulario con el error sustituye al anterior, `HX-Redirect` al entrar) y en los **filtros** (`hx-get` al cambiar, `hx-target="#zona-stock"`, `hx-replace-url`); `esPeticionHtmx()`, el fragmento de la tabla en `panel.php`, `Vary`, errores en texto plano para htmx. |
| paso4 | **Editar en la fila**: botón Editar (`hx-get` a `fila.php`, `closest tr` + `outerHTML`), `htmlFilaEdicion()`, Guardar con `hx-put` + `hx-include="closest tr"`, `leerCuerpo()` con `php://input`, validación 0-9999 con **422** y `responseHandling` en `<meta name="htmx-config">`, `Stock::guardar()` con `ON DUPLICATE KEY UPDATE`, Cancelar. |
| paso5 | **`HX-Trigger: stockCambiado`** al guardar, el **resumen** (`resumen.php`, `Stock::resumen()`, `htmlResumen()`) con `hx-trigger="stockCambiado from:body, change from:#filtro-tienda"` y `hx-include`, y las filas **agotadas** en rojo. |
| **paso6 (último)** | **Solución completa.** Seguridad en cada endpoint: sesión caducada (inactividad, `401` + `HX-Redirect`), rol (`puedeEditar()`, sin botones para `consulta`, 403), token CSRF en `hx-headers` del `<body>` y en el campo oculto de Salir, `exigirMetodo('PUT')` (405) y los errores en `#aviso` con `hx-on::response-error`. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso2" "SOLUCION PASO A PASO/paso3"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso5" "SOLUCION PASO A PASO/paso6"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden (el paso 2 es repaso: sesiones,
   PDO y PRG sin nada de htmx).
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3 en `login.php` y `panel.php`: por qué el login con htmx no puede usar `Location` (quita el
     `HX-Redirect` y mira qué pasa) y cómo la misma URL devuelve página o fragmento;
   - paso3 → paso4 en `stock.php` y en la `<meta name="htmx-config">`: borra la meta, guarda `-3` y mira en la
     pestaña Red que la respuesta llega pero no se ve;
   - paso4 → paso5: el servidor no toca el resumen, solo lanza un evento (`HX-Trigger`);
   - paso5 → paso6: entra como `brais` y pide a mano la fila de edición o el PUT; quita `hx-headers` y guarda.
