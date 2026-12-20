# Aforo de la terraza del Bar Baio, resuelta con htmx (sin Jaxon)

El [ENUNCIADO](ENUNCIADO.md) y los [Requisitos](Requisitos.md) son los de la tarea de Jaxon (Jaxon 5), sin tocar. Aquí se
explica cómo se cumple cada requisito **usando solo htmx 2.0.11**: sin Jaxon, sin Composer y sin ningún fichero
`.js` propio (queda una línea de JavaScript en un atributo `hx-on`, justificada más abajo). La solución está en
[`SOLUCION-01`](SOLUCION-01/) (con su [README](SOLUCION-01/README.md), que explica cada atributo `hx-*` y qué mirar en
la pestaña Red) y se construye en 4 pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/).

La idea de fondo: **con Jaxon el servidor mandaba órdenes** («pon 16 en `#ocupacion`», «cambia la clase de
`#panel`», «añade este `<li>` al principio de `#historial`», «saca un `alert`») y el JavaScript de Jaxon las
ejecutaba. **Con htmx el servidor manda HTML** (el panel entero, la lista entera, un `<li>`) y los atributos de la
página (`hx-target`, `hx-swap`, `hx-swap-oob`) o las cabeceras de la respuesta (`HX-Retarget`, `HX-Trigger`) dicen
dónde va.

## Lo que se cumple exactamente igual

- **R1 y R2**: las mismas constantes en `src/config.php` y el mismo fichero `datos/terraza.json` fuera de
  `public/`, leído con `LOCK_SH`; si no existe o está estropeado, la terraza está vacía. (Se añade la variable de
  entorno `AFORO_DATOS`, que solo usan las pruebas automáticas para no escribir en `datos/`.)
- **R3**: la página dibuja con PHP el panel (con las clases `verde`, `ambar` y `rojo`), el formulario, los botones y
  los últimos movimientos, con los mismos `id` y textos.
- **R7**: las mismas validaciones y **los mismos mensajes**, letra por letra: «Elige quién eres en la lista de
  camareros.», «El grupo tiene que ser de 1 a 12 personas.», «No hay sitio para un grupo de 5: quedan 4 plazas
  libres.» y «No pueden salir 5 personas: en la terraza hay 4.». El fichero guarda solo los 10 últimos.
- **R8**: el bloqueo **no cambia nada**: `moverGrupo()` abre el fichero con `fopen(..., 'c+')`, lo bloquea con
  `flock(LOCK_EX)` y no lo suelta hasta haber guardado. Es cosa del servidor: da igual que la petición venga de
  Jaxon, de htmx o de un formulario sin JavaScript.

## Cómo se traduce cada requisito que nombra Jaxon

| R | Con Jaxon | Con htmx |
|---|---|---|
| Enunciado, RNF-01, RNF-13 | `jaxon-php/jaxon-core` con Composer; se entregan `composer.json` y `composer.lock`; el JavaScript de Jaxon llega de un CDN. | **Sin Composer**: no hay dependencias de PHP. htmx es un único fichero, `public/js/htmx.min.js`, que va con la tarea (funciona sin Internet). Se entrega sin `vendor/` porque no existe. |
| Ficheros, RNF-05 | `src/ajax.php` (las funciones que llama el navegador) y `public/aforo.js` (los escuchadores). | `src/acciones.php` (`reiniciar()`, `moverGrupo()` y las validaciones: devuelven el resultado, sin escribir nada) y `src/vistas.php` (todo el HTML que se repite: `htmlPanel()`, `htmlAviso()`, `htmlMovimiento()`, `htmlHistorial()`). `aforo.js` **desaparece**. El HTML de un movimiento (y ahora también el del panel) lo pinta una sola función, que usan la página y las respuestas. |
| R4, RF-02, RNF-03 | Registrar funciones con `Jaxon::CALLABLE_FUNCTION` (funciones `: void` que añaden sus órdenes a `jaxon()->getResponse()`), `processRequest()` antes de escribir nada, `getJs()` / `getScript()`; un `jxncall` con una función no registrada → 400. | Ya no hay funciones «llamables»: hay **una URL** (`index.php`) y un campo `accion` (el `name`/`value` del botón pulsado). `index.php` acepta solo `reiniciar`, `entra` y `sale`; cualquier otra cosa (`pintarEstado`, `accion[]=…`, nada) → **400** «Petición no válida.». Antes de escribir la página, si la petición es de htmx (`HX-Request: true`, función `esPeticionHtmx()`) se contesta el fragmento y `exit`: es el equivalente de `processRequest()`. En la cabecera, `<script src="js/htmx.min.js">` en vez de `getJs()`/`getScript()`. |
| RNF-06 | Las funciones auxiliares no se registran para que no se puedan llamar desde el navegador. | El navegador solo puede pedir URLs; qué se ejecuta lo decide `index.php` con la lista de acciones permitidas. Las funciones auxiliares no están expuestas de ninguna manera. |
| R5, RF-03 (Actualizar) | `actualizar()` añade a la respuesta cinco `assign` (número, libres, porcentaje, hora y `className` del panel) y un `html` con el historial. | El formulario «Actualizar» hace `hx-get="index.php"` con `hx-target="#panel"` y `hx-swap="outerHTML"`: el servidor devuelve **el panel entero** (con su clase del semáforo ya puesta) y la lista entera con `hx-swap-oob="true"`, que htmx coloca en `#historial` por su `id`. Los cinco `assign` se convierten en «sustituye el panel». Además `hx-trigger="submit, every 30s, …"`: **sondeo** cada 30 segundos (la primera ampliación opcional, sin `setInterval`). |
| R6, RF-03 (Reiniciar) | `confirm()` en `aforo.js`; `reiniciar()` añade los `assign` del panel y `clear('historial')`. | `hx-confirm="¿Vaciar la terraza…?"` en el formulario (htmx llama a `confirm()`). La respuesta **no trae el panel**: trae la cabecera `HX-Trigger: terrazaCambiada` (y el `#aviso` vacío por OOB, con `hx-swap="none"`), y el formulario «Actualizar», que escucha con `hx-trigger="… terrazaCambiada from:body"`, pide y pinta la terraza vacía (el `clear` es la lista vacía que llega). Es la traducción de `call`: el servidor no ejecuta nada en el navegador, lanza un **evento** al que reacciona un atributo. |
| R7 (`alert`) | `$respuesta->alert('…')`. | Una caja `<div id="aviso" role="alert">` en la página (vacía no se ve, `#aviso:empty`). Si los datos no valen, la respuesta es solo esa caja y el servidor **cambia el destino**: `HX-Retarget: #aviso` y `HX-Reswap: outerHTML`. Si no caben (o no hay tantas personas), la respuesta es el panel al día **y** la caja con `hx-swap-oob="true"`. Si todo va bien, el aviso vuelve vacío. |
| R7 (`assign` del panel) | `pintarEstado()` con cinco `assign`, también `className`. | `htmlPanel()`: el `<section id="panel" class="panel ambar">` entero. Como la sección nueva tiene el mismo `id`, htmx pone un instante la clase vieja y después la nueva (*settle*): la transición de color del CSS se sigue viendo. |
| R7 (`prepend`) | `$respuesta->prepend('historial', 'innerHTML', htmlMovimiento(...))`. | `<ol hx-swap-oob="afterbegin:#historial"><li …>…</li></ol>`: con un estilo que no es `outerHTML`, htmx mete **el contenido** del `<ol>` (el `<li>`) al principio de `#historial`. |
| R7 (`call`) | `$respuesta->call('recortarHistorial', 10)` y una función de `aforo.js` que borra los `<li>` que sobran. | No hace falta JavaScript: una regla CSS escrita por PHP con `MAX_MOVIMIENTOS`, `#historial > li:nth-child(n + 11) { display: none; }`, esconde los que pasan de 10, y el siguiente «Actualizar» (o el sondeo) sustituye la lista por la del fichero, que ya solo tiene 10. Se ve exactamente lo mismo que con Jaxon. |
| R9, RF-08 | En `aforo.js`: los escuchadores de los cuatro botones, la confirmación, `reportValidity()` antes de llamar a Jaxon y el número de los botones. | Los **escuchadores** son los atributos `hx-post` / `hx-get`. La **confirmación**, `hx-confirm`. **`reportValidity()` sobra**: los botones son botones de envío de un `<form>`, y el navegador no lanza el `submit` (ni htmx hace la petición) si `required`, `min` o `max` no se cumplen; el servidor lo vuelve a comprobar. El **número de los botones** es lo único que queda en JavaScript: `hx-on:input="for (const n of document.querySelectorAll('#grupo .n')) n.textContent = this.value"`. |
| RF-05 | Los argumentos viajan en JSON (`jxncall`) y llegan con su tipo: se prueba con `'4'`, `4`, `2.5`, `4.0`, `true`, `null`, `['4']`, `{personas: 4}`. | Un formulario solo manda **textos**, o **arrays** si el nombre lleva corchetes (`personas[]=4`). Se valida igual (`is_string()`, `filter_var(..., FILTER_VALIDATE_INT, …)`, `in_array(..., true)`) y se prueba con `0`, `13`, `abc`, `4.5`, vacío, `-1`, `99`, `1e1`, `0x4`, `personas[]=4`, sin el campo, y camareros `Pepe`, `uxía`, `<script>…`, `Uxía ` (con espacio), `camarero[]=Uxía`… |
| RNF-12 | La página no se recarga; sin JavaScript solo muestra el estado y un aviso `<noscript>`. | Con htmx la página no se recarga. **Sin JavaScript funciona todo** (mejora progresiva): los formularios tienen `method` y `action`; si el grupo entra o sale, **PRG** (`303` a `index.php?camarero=Uxía`, para que el camarero siga elegido); si no, la página entera con el aviso y lo que se había elegido. El `<noscript>` lo explica. |

## El JavaScript propio que desaparece

Todo `public/aforo.js` (unas 50 líneas: cuatro `addEventListener`, `confirm()`, `reportValidity()`, las llamadas
`jaxon_…()` y `recortarHistorial()`) y el JavaScript que generaba Jaxon. Queda **una línea** en un `hx-on:input`:
copiar el número del campo a los dos botones. htmx no tiene ningún atributo para «copiar un valor a otro sitio»
sin preguntar al servidor. Se podría hacer «solo con htmx» pidiéndole los botones al servidor
(`hx-post="index.php" hx-trigger="input changed delay:200ms" hx-target=".botones"` con una acción `botones`),
pero sería **una petición por cada tecla** para algo que el navegador sabe hacer solo: no compensa.

## Lo que no se hace igual «solo con htmx»

- El **`alert`** no es una ventana modal sino una caja en la página. Es una decisión: en el móvil se lee mejor, no
  bloquea, funciona sin JavaScript y la lee el lector de pantalla (`role="alert"`). Si se quisiera la ventana de
  verdad, bastaría con `HX-Trigger: {"aviso": "No hay sitio…"}` y `hx-on:aviso="alert(event.detail.value)"` en
  el `<body>`: otra vez JavaScript propio.
- **Sin JavaScript, «Reiniciar» no pide confirmación** (`hx-confirm` es de htmx). Con Jaxon, sin JavaScript no se
  podía reiniciar; aquí se puede, sin preguntar. Si molesta, se puede añadir una página intermedia de confirmación
  para el caso sin JavaScript.
- Con Jaxon, `recortarHistorial()` borraba de verdad los `<li>` sobrantes; aquí quedan **escondidos** hasta el
  siguiente «Actualizar» (como mucho, 30 segundos). Se podrían borrar desde el servidor con un OOB con selector,
  `<template hx-swap-oob="delete:#historial > li:nth-child(n + 11)">`, pero si en la página no sobra ninguno htmx
  lo considera un error (`htmx:oobErrorNoTarget` en la consola); la regla CSS no tiene ese problema.

## Ventajas e inconvenientes que se ven en esta tarea

**Ventajas**

- Nada que instalar: ni Composer ni `vendor/` ni CDN. Un fichero de 50 KB y la aplicación funciona sin Internet.
- **Un solo sitio para cada trozo de HTML**: `htmlPanel()` pinta el panel al cargar la página, al actualizar y al
  entrar un grupo. Con Jaxon, el panel se pintaba en el HTML de la página y, otra vez, a trozos, con los `assign`
  de `pintarEstado()` (dos códigos que había que mantener iguales).
- **Funciona sin JavaScript**: los mismos formularios, el mismo PHP, PRG.
- La respuesta se lee en la pestaña Red tal cual (es HTML), y se prueba con cualquier cliente HTTP mandando la
  cabecera `HX-Request`; con Jaxon había que construir el campo `jxncall` con la llamada en JSON
  (`{"type":"func","name":"entrarGrupo","args":["Uxía","4"]}`) y leer las órdenes de la respuesta.
- El servidor decide dónde va cada cosa (`HX-Retarget`, `hx-swap-oob`, `HX-Trigger`) sin que el navegador tenga
  que saberlo de antemano.

**Inconvenientes**

- Se manda más HTML: el panel entero en vez de cinco valores (en esta tarea, unos 300 bytes: da igual).
- Hay que tener **cuidado con los `id`**: el OOB y `HX-Retarget` funcionan por `id`; si la página y el fragmento no
  coinciden, no pasa nada visible y solo se ve un error en la consola.
- «Reiniciar» hace **dos peticiones** (el POST y, al llegar el evento, el GET de «Actualizar»). Es a propósito, para
  ver `HX-Trigger`; habría bastado con devolver el mismo fragmento que «Actualizar».
- Los errores 4xx no se intercambian por defecto en htmx 2: el 400 de una petición manipulada no enseña nada en la
  página (aquí está bien: nadie lo hace pulsando un botón).
- `HX-Request` **no es seguridad**: cualquiera puede mandar esa cabecera. Solo decide si se contesta un fragmento o la
  página entera; las validaciones están igual en los dos casos. Igual que la versión de Jaxon (sin sesiones), no hay
  token CSRF; si hubiera usuarios, iría en `hx-headers` del `<body>`.
