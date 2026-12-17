# TAREA-06 BÁSICA (htmx): Lista de la compra del Bar Baio — SOLUCIÓN-01

**Enfoque**: una sola página (`index.php`) que dibuja con PHP la lista de la compra leída de `datos/lista.json`.
El formulario y los botones llevan **atributos `hx-*`**: al pulsarlos, htmx hace la petición a `acciones.php`
sin recargar la página, y `acciones.php` responde con un **fragmento de HTML** (una fila `<li>`, nada o la lista
entera) que htmx mete donde dicen `hx-target` y `hx-swap`. Con cada respuesta van también, **fuera de banda**
(`hx-swap-oob`), el contador y la caja de errores. **No hay ni una línea de JavaScript propio**: solo
`js/htmx.min.js` y un `hx-on` de una línea para vaciar el formulario.

Con Jaxon, el servidor respondía con órdenes en JSON (`assign`, `append`, `remove`...) que ejecutaba el JavaScript
de Jaxon; con htmx, el servidor responde con el HTML ya hecho y es la página la que dice dónde va. Por eso la fila
se pinta con **la misma función** (`htmlFila()`, con la plantilla `parciales/fila.php`) al cargar la página y al
responder a htmx.

| Fichero | Qué hace |
|---|---|
| `index.php` | La página: sesión y token CSRF, la lista leída del fichero, `<meta name="htmx-config">`, el `<body hx-headers>`, el formulario de alta, `#errores`, `#contador`, `#lista` (una fila por producto con `htmlFila()`) y «Quitar los comprados». |
| `acciones.php` | Las peticiones de htmx: comprueba el token CSRF (403), mira el método y la acción (`POST anadir`, `POST comprar`, `DELETE borrar`, `POST quitar-comprados`; si no, 400), lee la lista con el fichero **bloqueado**, valida (422 con los mensajes), guarda y responde con el fragmento + el contador y la caja de errores fuera de banda. |
| `funciones.php` | `e()`; los datos (`leerLista()` con `LOCK_SH`, `abrirLista()` / `leerAbierta()` / `guardarAbierta()` / `cerrarLista()` con `LOCK_EX`); la validación (`textoProducto()`, `numeroCantidad()`, `validarAlta()`, `buscarProducto()`); el HTML (`formatearCantidad()`, `htmlFila()`, `htmlContador()`, `htmlErrores()`, `responderErrores()`); la seguridad (`iniciarSesion()`, `tokenCsrf()`, `tokenValido()`). |
| `parciales/fila.php` | La plantilla del `<li>` de un producto, con sus botones «Comprado» y «Borrar». |
| `config.php` | Constantes: `UNIDADES`, límites del producto y de la cantidad, rutas de los ficheros. |
| `estilos.css` | Estilos propios (móvil primero); `#errores:empty`, el tachado de los comprados y las animaciones con las clases `htmx-added` y `htmx-swapping`. |
| `js/htmx.min.js` | htmx 2.0.11 (licencia 0BSD), sin CDN. |
| `datos/lista-inicial.json` | La lista con la que se empieza (5 productos, uno comprado). `datos/lista.json` lo crea la aplicación al guardar el primer cambio (está en `.gitignore`); bórralo para volver a empezar. `datos/.htaccess` impide descargarlo con Apache. |

## Qué hace cada atributo `hx-*`

| Elemento | Atributos | Petición | Qué se intercambia |
|---|---|---|---|
| `<meta name="htmx-config">` | `responseHandling` | — | Cambia la regla de htmx «los 4xx no se intercambian»: los **422** (errores de validación) y **403** (sin token) **sí** se intercambian (`"swap": true`), pero siguen contando como error (`"error": true`). |
| `<body>` | `hx-headers='{"X-CSRF-Token": "…"}'` | — | Nada: todos los elementos de la página **heredan** la cabecera y la mandan en cada petición. |
| `<form id="alta">` | `hx-post="acciones.php?accion=anadir"` `hx-target="#lista"` `hx-swap="beforeend"` `hx-on::after-request="if (event.detail.successful) this.reset()"` | `POST` con `producto`, `cantidad` y `unidad` (htmx manda los campos del formulario; antes, el navegador comprueba `required` y `maxlength` y, si fallan, no hay envío) | La fila nueva se añade **al final** de `#lista`; si la respuesta es correcta (`successful`), se vacía el formulario. |
| `<button class="comprar">` (en cada fila sin comprar) | `hx-post="acciones.php?accion=comprar"` `hx-vals='{"id": 3}'` `hx-target="closest li"` `hx-swap="outerHTML"` | `POST` con `id=3` | La fila entera (el `<li>` más cercano) se sustituye por la que devuelve el servidor: tachada y sin el botón. |
| `<button class="borrar">` (en cada fila) | `hx-delete="acciones.php?accion=borrar"` `hx-vals='{"id": 3}'` `hx-target="closest li"` `hx-swap="outerHTML swap:300ms"` `hx-confirm="¿Borrar «Leite» de la lista?"` | `DELETE acciones.php?accion=borrar&id=3` (con DELETE, htmx pone los parámetros **en la URL**: `$_GET`) tras confirmar | La fila (con la clase `htmx-swapping` durante 300 ms, que en el CSS la desvanece) se sustituye por la respuesta, que no trae fila: **desaparece**. |
| `<button id="quitar">` | `hx-post="acciones.php?accion=quitar-comprados"` `hx-target="#lista"` `hx-swap="innerHTML"` `hx-confirm="…"` | `POST` sin campos, tras confirmar | Todo el contenido de `#lista` se sustituye por las filas que quedan. |
| Respuestas correctas | `<p id="contador" hx-swap-oob="true">` y `<div id="errores" role="alert" hx-swap-oob="true">` | — | **Fuera de banda**: htmx busca en la página el elemento con el mismo `id` y lo sustituye, además del intercambio principal. Así el contador está siempre al día y desaparece el error anterior. |
| Respuestas con errores (422, 400, 403) | cabeceras `HX-Retarget: #errores` y `HX-Reswap: outerHTML` | — | El servidor cambia el destino: la caja de errores va a `#errores` (no al `hx-target` del elemento: ¡no queremos los errores dentro de la lista!). |

### Los errores con 422 y `responseHandling`

Por defecto, htmx 2 **no intercambia** las respuestas 4xx y 5xx (solo lanza el evento `htmx:responseError`):
si `acciones.php` respondiera 422 con los mensajes, no se vería nada (es lo que pasa en el paso 2). Hay dos
soluciones: responder 200 con los errores (pero entonces htmx cree que ha ido bien y vacía el formulario) o, como
aquí, **configurar htmx** con `<meta name="htmx-config">`:

```json
{"responseHandling": [
    {"code": "204", "swap": false},
    {"code": "[23]..", "swap": true},
    {"code": "422", "swap": true, "error": true},
    {"code": "403", "swap": true, "error": true},
    {"code": "[45]..", "swap": false, "error": true}
]}
```

htmx recorre la lista **en orden** y usa la primera regla cuyo `code` (una expresión regular) encaja con el código
de la respuesta. `"swap": true` hace que se intercambie; `"error": true` hace que la petición siga contando como
fallida: `event.detail.successful` vale `false` y el `hx-on::after-request` **no vacía el formulario** (el usuario
corrige lo que ha escrito). Por eso, con un 422, la consola del navegador muestra en rojo un mensaje que empieza
por `Response Status Error Code 422 from acciones.php?accion=anadir`: es normal. (También se podría poner el
destino en la propia regla, `"target": "#errores"`; aquí lo decide el servidor con `HX-Retarget`, que se ve en la
pestaña Red y vale para cualquier página.)

## Cómo probarla

Desde esta carpeta:

```bash
php -S localhost:8000
```

y abre http://localhost:8000 (o copia la carpeta a `htdocs` de XAMPP). No necesita base de datos ni usuarios. Para
ver que la lista es compartida, ábrela en **dos navegadores**: añade un producto en uno y recarga el otro. Para
volver a la lista inicial, borra `datos/lista.json`. Ojo: con `php -S`, `http://localhost:8000/datos/lista.json`
se puede descargar (con Apache lo impide `datos/.htaccess`); en un servidor real, `datos/` iría fuera de la
carpeta pública.

**Herramientas del navegador (F12)**:

- *Red* (filtra por *Fetch/XHR*): cada acción es una petición a `acciones.php`. En las **cabeceras de la
  petición** verás `HX-Request: true`, `HX-Trigger` (el `id` del elemento, p. ej. `alta`), `HX-Target` (`lista`),
  `HX-Current-URL` y `X-CSRF-Token` (la ha puesto `hx-headers`). En *Carga útil*, los campos (`producto=Grelos…`
  o `id=3`); en el borrado, el `id` está en la URL. En *Respuesta*, el **fragmento de HTML**: la fila, el
  `<p id="contador" hx-swap-oob="true">` y el `<div id="errores" … hx-swap-oob="true">`. En un error, el código
  **422** y las cabeceras de respuesta `HX-Retarget: #errores` y `HX-Reswap: outerHTML`.
- *Elementos*: mira cómo aparece la fila nueva al final de `#lista` y cómo cambia el `<p id="contador">`.
- *Consola*: `htmx.logAll()` escribe todos los eventos de htmx (`htmx:beforeRequest`, `htmx:beforeSwap`,
  `htmx:oobAfterSwap`, `htmx:afterRequest`...).
- Prueba la seguridad: en *Elementos*, cambia el `hx-vals` de un botón a `{"id": 999}` (422) o borra el
  `hx-headers` del `<body>` y pulsa un botón (403: «La sesión ha caducado…»).

**Con el depurador** (Xdebug 3 + Visual Studio Code, *Listen for Xdebug*): pon un punto de ruptura en el `switch`
de `acciones.php` y pulsa «Comprado»: verás `$metodo`, `$accion` y `$_POST['id']`; con «Borrar», el `id` en
`$_GET`. Para ver el bloqueo, pon el punto de ruptura justo después de `abrirLista()` y añade un producto desde
dos navegadores: el segundo se queda esperando en `flock()` hasta que continúas el primero, y después lee ya la
lista con su producto.

**Desde la terminal** (lo mismo que hace htmx; sin la cookie de sesión y el token, 403):

```bash
curl -i -X POST "http://localhost:8000/acciones.php?accion=anadir" -H "HX-Request: true" -d "producto=Grelos&cantidad=1&unidad=kg"
```

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación tal como queda al
terminar cada paso. Todos se pueden ejecutar con `php -S localhost:8000` en la carpeta del paso.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: los TODO de cada fichero (funciones con su firma) y el esqueleto HTML con datos fijos, sin atributos `hx-*` ni código PHP. Ya carga `js/htmx.min.js`. |
| paso2 | La lista de `datos/lista.json` (o la inicial) pintada con `htmlFila()`; el formulario con `hx-post`, `hx-target="#lista"`, `hx-swap="beforeend"` y `hx-on::after-request`; `acciones.php` valida el alta y responde con la fila nueva (si algo no vale, solo un 422 que htmx **no enseña**). |
| paso3 | Los errores: `responseHandling` en `<meta name="htmx-config">`, la caja `#errores` y `HX-Retarget`; el contador en la página y **fuera de banda** (`hx-swap-oob`) en cada respuesta; «Comprado» (`hx-post` + `hx-vals` + `closest li` + `outerHTML`) y «Borrar» (`hx-delete` + `hx-confirm`). |
| **paso4 (último)** | **Solución completa.** Token CSRF de la sesión en `hx-headers` del `<body>` (403 sin él); «Quitar los comprados»; leer-cambiar-guardar con el fichero **bloqueado** (`flock`); animaciones (`swap:300ms`, `htmx-added`, `htmx-swapping`); validación completa (coma decimal, espacios repetidos). |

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

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3 en `index.php` y `funciones.php`: por qué en el paso 2 un error «no hace nada» (pestaña Red:
     hay un 422, pero htmx no lo intercambia) y qué cambia `responseHandling`; dónde acabaría el mensaje de error
     sin `HX-Retarget` (dentro de la lista, al final);
   - paso2 → paso3 en `parciales/fila.php`: `closest li` + `outerHTML` y el `id` que viaja en `hx-vals` (y en
     la URL con `hx-delete`);
   - paso3 → paso4 en `funciones.php` y `acciones.php`: por qué no basta con `leerLista()` + `guardarLista()`
     (dos navegadores a la vez con el depurador) y por qué el token CSRF va en `hx-headers` del `<body>`.
