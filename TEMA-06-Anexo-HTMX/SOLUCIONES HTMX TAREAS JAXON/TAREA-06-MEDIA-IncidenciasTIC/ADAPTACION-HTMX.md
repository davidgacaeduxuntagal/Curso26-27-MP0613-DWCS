# TAREA-06 MEDIA: Tablón de incidencias TIC del IES de Rodeira — adaptación a htmx

El [enunciado](ENUNCIADO.md), los [requisitos](Requisitos.md) y la base de datos
([`incidencias.sql`](incidencias.sql), la misma `t06_incidencias`) son los de la versión con Jaxon (Jaxon 5) y **no se
han cambiado**. Este documento explica cómo se resuelve la misma tarea con **htmx 2.0.11**, sin Jaxon, sin Composer y
sin JavaScript propio (salvo dos atributos `hx-on` de una línea para la ventana), y qué hay que leer de otra manera.
La solución está en [`SOLUCION-01`](SOLUCION-01/) (con su [README](SOLUCION-01/README.md), que explica cada
atributo `hx-*`) y se construye en 6 pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/).

## La idea en una frase

Con Jaxon, `tablon.js` llamaba a `JaxonTablon.crear(jaxon.getFormValues('fNueva'))` y el servidor contestaba con
una lista de **órdenes** en JSON (`assign` de cada error, `prepend` de la fila, `assign` de los campos, `html` de los
contadores). Con htmx, el formulario lleva unos atributos que hacen la petición y el servidor contesta con el
**HTML** que se tiene que ver:

```html
<form id="fNueva" class="formulario" hx-post="crear.php" hx-target="this" hx-swap="outerHTML">
```

```html
<!-- respuesta de crear.php (recortada): el formulario vacío y, "fuera de banda", lo demás -->
<form id="fNueva" class="formulario" hx-post="crear.php" hx-target="this" hx-swap="outerHTML">…</form>
<template><tbody hx-swap-oob="afterbegin:#cuerpo"><tr id="inc-8" class="estado-abierta">…</tr></tbody></template>
<p id="sinResultados" hx-swap-oob="true"></p>
<p id="mensaje" class="mensaje ok" role="status" hx-swap-oob="true">Incidencia n.º 8 registrada.</p>
<p id="contadores" class="contadores" hx-swap-oob="true">… <strong id="cont-abierta">4</strong> …</p>
```

La clase `Tablon` registrada en Jaxon (`extends FuncComponent`) pasa a ser un **conjunto de endpoints** (un PHP por acción, en `public/`), y
`AyudasTablon` pasa a ser `src/Peticion.php`:

| Con Jaxon | Con htmx | Método HTTP |
|---|---|---|
| `Tablon::filtrar($filtro)` | `public/filtrar.php` | GET |
| `Tablon::crear($datos)` | `public/crear.php` | POST |
| (`abrirResolver()` en `tablon.js`) | `public/resolver.php` (trae el formulario de la ventana) | GET |
| `Tablon::cambiarEstado($id, $estado, $comentario)` | `public/estado.php` | POST |
| `Tablon::borrar($id)` | `public/borrar.php` | DELETE |
| `AyudasTablon` (no registrada) | `src/Peticion.php` (fuera de `public/`) | — |

## Requisito a requisito

| R | Con Jaxon | Con htmx |
|---|---|---|
| R1. Proyecto Composer | `composer.json` con `jaxon-core`, PSR-4, `classmap` y `files`; `arranque.php` carga `vendor/autoload.php`. | **Sin Composer**: no hay dependencias. `arranque.php` registra un **autoload propio** con `spl_autoload_register` (el mismo PSR-4, `Tic\` → `src/`, escrito a mano) y hace `require` de `src/funciones.php`. El manejador de excepciones y la sesión, **igual**. |
| R2. Modelo | `Conexion`, `Usuario`, `enum Estado`, `Incidencias`. | **Igual** (los mismos ficheros). `Sesion` gana `token()` (CSRF). |
| R3. Sesión y login | `login.php` y `logout.php` normales. | **Igual**. El login enseña además "Tu sesión ha terminado. Vuelve a entrar." cuando llega desde una petición de htmx sin sesión (ver R6). |
| R4. El tablón | Página con usuario, Salir, contadores (`cont-abierta`…), alta, filtro y tabla; `filaIncidencia()` para la página y para Jaxon. | **Igual**, y el principio "una sola función" se extiende: `filaIncidencia()`, `htmlContadores()`, `htmlMensaje()`, `formularioNueva()` y `formularioResolver()` escriben el HTML de la página **y** el de las respuestas. Los contadores van en `<p id="contadores">` (cada número sigue en su `<strong id="cont-…">`). Ya no hace falta `celdasIncidencia()`: se sustituye la fila entera. |
| R5. Registro | `register(CALLABLE_CLASS, Tablon::class)` (hereda de `FuncComponent`; sus métodos `void` escriben en `$this->response`); `processRequest()` antes de cualquier salida; `getJs()`, `getScript()` y `tablon.js`. | No se registra nada: `<script src="js/htmx.min.js">` en el `<head>` (copia local, sin CDN) y un `<meta name="htmx-config">` con `responseHandling`. Cada acción es un fichero, así que tampoco hace falta "atender la petición antes de escribir nada" en `index.php`. |
| R6. Comprobaciones en cada método | Sin sesión: `alert` + `redirect`. Argumentos `mixed` validados. Sin permiso: `alert` y nada cambia. Clase o método inexistente: 400 "Petición no válida.". | **En cada endpoint**: sin sesión, **401 + `HX-Redirect: login.php?sesion=caducada`** (htmx cambia de página; sin htmx, `Location`). Método equivocado: **405** "Petición no válida." (el equivalente al método inexistente; un fichero inexistente es un 404 del servidor web). Los que cambian datos, **token CSRF** en la cabecera `X-CSRF-Token` (`hx-headers` en `<body>`) o 403. Rol y datos, igual que con Jaxon. El `alert` pasa a ser el párrafo **`#mensaje`** con la clase `error`, que el servidor coloca con `HX-Retarget: #mensaje` + `HX-Reswap: outerHTML` y un código 403 (sin permiso), 404 (no existe), 409 (estado que no toca o cambiado por otra persona) o 422 (filtro no válido); nada más cambia. Todo escapado con `e()`. |
| R7. Filtrar | `JaxonTablon.filtrar(jaxon.getFormValues('fFiltro'))`; `html` de `tbody#cuerpo`; "El filtro no es válido." con `alert`. | `<form id="fFiltro" hx-get="filtrar.php" hx-target="#cuerpo">`: `GET filtrar.php?aula=3&estado=&texto=pc` y las filas van **dentro** de `#cuerpo`; `#sinResultados` y `#mensaje` (vacío) fuera de banda. El texto filtra además mientras se escribe (`hx-trigger="input changed delay:400ms"` + `hx-include="#fFiltro"`). Las mismas reglas (lista blanca, `LIKE` escapado, 50 caracteres); un filtro no válido → 422 y el aviso en `#mensaje`, la tabla no cambia. "Un argumento que no es un formulario" no tiene equivalente: `$_GET` siempre es un array (sin parámetros → todas). |
| R8. Dar de alta | `JaxonTablon.crear(...)`; `assign` de cada error en su `<span>`; `prepend` de la fila; `assign` para vaciar los campos; mensaje y contadores. | `hx-post="crear.php"` con `hx-target="this"` y `hx-swap="outerHTML"`. Con errores, **422** y el **formulario otra vez**, con lo escrito y cada error en su `<span>` (vacío en los campos correctos). Si va bien, 200: un formulario **vacío** (eso es "vaciar el formulario") y, **fuera de banda**, la fila nueva al principio de `#cuerpo` (`hx-swap-oob="afterbegin:#cuerpo"`, dentro de un `<template>`), el mensaje y los contadores. Mismos mensajes y reglas. |
| R9. Cambiar el estado | Botones con `data-accion`; `JaxonTablon.cambiarEstado(id, estado, comentario)`; `html` de la fila y `assign` de `className`; la ventana se abre en `tablon.js` y se cierra con `call('cerrarResolver')`. | **Empezar**: `hx-post="estado.php"` con `hx-vals='{"id":1,"estado":"en_curso"}'`, `hx-target="closest tr"`, `hx-swap="outerHTML"`: la respuesta es **la fila nueva** (contenido, clase y botones a la vez). **Resolver**: `hx-get="resolver.php?id=2"` trae el formulario a la ventana y el `<dialog>` se abre con `hx-on::after-swap`; el formulario envía a `estado.php` (destino: la fila `#inc-2`); si falta el comentario, 422 + `HX-Retarget: #fResolver` y la ventana sigue abierta con el error; si va bien, `HX-Trigger: cerrar-resolver` y el `<dialog>` se cierra con `hx-on:cerrar-resolver`. Mismos mensajes, solo la coordinación, `UPDATE` con el estado anterior. |
| R10. Borrar | `confirm()` en `tablon.js`; `JaxonTablon.borrar(id)`; `remove` de la fila. | `hx-delete="borrar.php?id=5"` + `hx-confirm="¿Seguro que quieres borrar la incidencia n.º 5?"` + `hx-swap="delete"` (htmx quita la fila). Mismos permisos (botón solo a quien puede, regla repetida en el `WHERE`). |

**Criterios de puntuación**: el 1 (Composer y manejador) pasa a ser "autoload propio, `arranque.php` y manejador";
el 5 (registro de la clase, `processRequest()`, `try`/`catch`, ayudas fuera de la clase registrada) pasa a ser
"htmx cargado en local, `responseHandling`, un endpoint por acción con las ayudas en `src/Peticion.php`"; en el 6 se
añade el token CSRF; en el 7, `getFormValues` → `hx-get` + `hx-include`; en el 8, `assign`/`prepend` → 422 con el
formulario + `hx-swap-oob`; en el 9, `html` + `className` + `call` → `outerHTML` de la fila + `hx-on` + `HX-Trigger`;
en el 10, `confirm` + `remove` → `hx-confirm` + `hx-swap="delete"`. Los demás no cambian.

**Requisitos no funcionales**: RNF-02 (Composer) y RNF-04 (registro de Jaxon) no se aplican. RNF-05: los
endpoints no tienen SQL ni escriben HTML a mano (usan el modelo y las funciones de `src/funciones.php`). RNF-07:
los parámetros de Jaxon eran `mixed`; ahora todo llega en `$_GET` / `$_POST` (textos o arrays) y se valida igual.
RNF-08 (`tablon.js`) pasa a ser "sin JavaScript propio: atributos `hx-*` y, para la ventana, dos `hx-on`". RNF-11
desaparece (no hay clase registrada). RNF-13: los 400/500 genéricos siguen; además 401, 403, 404, 405, 409 y 422.
RNF-14: en las peticiones de htmx, `HX-Redirect` en lugar de `$respuesta->redirect()`. RNF-18: no hay `vendor/`.

**Criterios de aceptación**: los de RF-01, RF-02 y los textos, números y reglas de RF-05 a RF-08 se cumplen igual.
Cambian la forma: donde dicen `alert`, el mensaje aparece en `#mensaje` (con su código de error); los argumentos
que iban en el JSON de `jxncall` (con su tipo) son parámetros de `GET`/`POST`/`DELETE` (textos o arrays); "la ventana no se cierra" es "la respuesta es el formulario con
el error (422)". RF-04 (métodos no permitidos, también los heredados de `FuncComponent`) se traduce en: método
equivocado → 405, y las ayudas no son accesibles porque están fuera de `public/`.

## El JavaScript que desaparece

- `public/tablon.js` entero: los dos `addEventListener('submit', …)` con `preventDefault()` y
  `jaxon.getFormValues()`, el escuchador `click` del documento con `data-accion`/`data-id`, el `confirm()`, y las
  funciones `abrirResolver()` y `cerrarResolver()` de la ventana.
- `chibi.js` y `jaxon.core.js` (que venían de un CDN) y el objeto `JaxonTablon` que generaba `getScript()`.
- En su lugar, `public/js/htmx.min.js` (una librería, no código propio), los atributos `hx-*` y **dos `hx-on`** en
  el `<dialog>`:

  ```html
  <dialog id="dResolver" hx-on::after-swap="if (!this.open) this.showModal()" hx-on:cerrar-resolver="this.close()">
  ```

  Son lo único que no se puede hacer con atributos: una ventana `<dialog>` **modal** (con el fondo oscurecido y el
  resto de la página bloqueado) solo se abre con `showModal()`. Cuando el formulario del comentario llega a
  `#resolver`, el evento `htmx:afterSwap` sube hasta el `<dialog>` y lo abre (si ya está abierto, por ejemplo al
  llegar el error del comentario, no hace nada). Para cerrarlo, el servidor manda `HX-Trigger: cerrar-resolver`
  (como el `call('cerrarResolver')` de Jaxon) y el segundo `hx-on` llama a `close()`. *Cancelar* no necesita
  JavaScript: es un `<form method="dialog">`, que cierra la ventana por sí solo (y la tecla *Esc* también).

## Lo que no se puede hacer "solo con htmx"

- **Abrir una ventana modal** (ver arriba): hace falta `showModal()`, aunque sea en un `hx-on`. Alternativas: un
  `<dialog open>` que mande el servidor (se ve, pero no es modal: ni fondo ni bloqueo), o los *Invoker Commands*
  de HTML (`<button commandfor="dResolver" command="show-modal">`), recientes y que abrirían la ventana antes de que
  el servidor diga si se puede resolver esa incidencia.
- **El `alert()`**: con htmx los avisos son HTML en la página (`#mensaje`), lo que suele ser más cómodo. Si se
  quisiera exactamente un `alert`, el servidor podría mandar `HX-Trigger: {"aviso": "texto"}` y el `<body>`
  escucharlo con `hx-on:aviso="alert(event.detail.value)"`.
- Un error **500** (por ejemplo, MariaDB parado) no se ve: htmx 2 no intercambia los 5xx (solo lanza el evento
  `htmx:responseError`). Para enseñar un aviso habría que añadir una regla `{"code": "500", "swap": true}` y que
  el manejador de excepciones respondiera con `HX-Retarget: #mensaje`.

## Ventajas e inconvenientes en esta tarea

Ventajas:

- **Menos piezas**: sin Composer, sin `vendor/`, sin CDN y sin `tablon.js`. La página funciona sin Internet.
- **Una sola forma de pintar**: la fila, los contadores y los formularios se escriben con las mismas funciones en
  la página y en las respuestas. Con Jaxon, `cambiarEstado()` tenía que acordarse de cambiar el contenido (`html`)
  **y** la clase (`className`) de la fila; ahora se sustituye la fila entera y no se puede olvidar nada.
- **El servidor devuelve lo que se ve**: en F12 → Red la respuesta es HTML legible, y `filtrar.php?aula=3` o
  `resolver.php?id=2` se pueden abrir en el navegador o depurar sin montar una llamada de Jaxon.
- **Métodos HTTP con sentido**: leer con GET (filtrar, el formulario de la ventana), crear y cambiar con POST,
  borrar con DELETE. Con Jaxon todo era POST a `index.php`.
- **Menos superficie de ataque**: no hay "clase registrada" en la que cada método público se pueda pedir a mano
  (Jaxon 5 ya rechaza los privados y los heredados de `FuncComponent`, pero hay que acordarse de dejar las ayudas
  fuera) ni nombres de clases o métodos que lleguen del navegador en un JSON. Además, el token CSRF (una
  ampliación con Jaxon) cuesta una línea: `hx-headers` en el `<body>`, que se hereda.
- **Los códigos de estado dicen la verdad** (401, 403, 404, 405, 409, 422) y las pruebas los comprueban.

Inconvenientes:

- **El servidor tiene que conocer la página**: los ids `#cuerpo`, `#mensaje`, `#contadores`, `#fResolver` aparecen
  en `hx-swap-oob` y en `HX-Retarget`. Con Jaxon también (`assign('cont-abierta', …)`), pero ahora están repartidos
  entre atributos, cabeceras y HTML. Por eso las fuentes tienen un comprobador que revisa que cada destino exista.
- **Detalles del HTML**: una fila `<tr>` suelta detrás de un `<form>` no sobrevive al análisis del navegador; hay
  que envolverla en `<template>` (lo explica `filaNuevaFueraDeBanda()`).
- **Configuración de htmx**: para ver los errores con su código 4xx hay que cambiar `responseHandling` (por
  defecto, htmx 2 no intercambia los 4xx). Con esa regla, un 422 cuenta como petición "correcta" en
  `event.detail.successful`; aquí no se usa (el formulario se vacía porque el servidor manda uno vacío, no con
  `hx-on::after-request` + `this.reset()`), pero conviene saberlo.
- **Abrir la ventana cuesta una petición más** (`resolver.php`): con Jaxon se abría al momento, en el navegador. A
  cambio, el servidor comprueba el rol y el estado antes de enseñar el formulario.
- Igual que con Jaxon, sin JavaScript en el navegador solo funcionan el login, el listado inicial y Salir.

## Cómo se ha probado

Las pruebas automáticas (155 peticiones, sobre la solución y cada paso, con la base de datos recreada) no ejecutan
JavaScript, pero hacen **las mismas peticiones que htmx**: el método (GET, POST o DELETE), los parámetros y las
cabeceras `HX-Request`, `HX-Trigger`, `HX-Target`, `HX-Current-URL` y `X-CSRF-Token` (capturado de la página), con
la cookie de sesión de cada usuario. Comprueban el fragmento (filas, formularios, elementos fuera de banda), el
código (200, 302, 401, 403, 404, 405, 409, 422) y las cabeceras de la respuesta (`HX-Redirect`, `HX-Retarget`,
`HX-Reswap`, `HX-Trigger`, `Allow`), los criterios de aceptación de RF-01 a RF-08 traducidos, y entradas
malintencionadas (`<script>`, arrays, ids inexistentes, sin sesión, sin token o con otro token, el rol que no
toca, el método equivocado). Además, un comprobador pide la página y una respuesta de cada endpoint y verifica que
cada `hx-target`, `hx-include`, `hx-swap-oob` y `HX-Retarget` apunta a un id que existe en la página.
