# TAREA-06 BÁSICA: El tiempo de las salidas de senderismo — adaptación a htmx

El [enunciado](ENUNCIADO.md) y los [requisitos](Requisitos.md) son los de la versión con Jaxon (Jaxon 5) y **no se
han cambiado**. Este documento explica cómo se resuelve la misma tarea con **htmx 2.0.11**, sin Jaxon y sin JavaScript
propio, y qué hay que leer de otra manera. La solución está en [`SOLUCION-01`](SOLUCION-01/) (con su
[README](SOLUCION-01/README.md)) y se construye en 4 pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/).

## La idea en una frase

Con Jaxon, `tempo.js` llamaba a `JaxonTempo.prever(id)`, el servidor contestaba con **comandos** en JSON
(`html` en `#tempo`, `assign` en `#aviso`, `clear`) y la librería los aplicaba. Con htmx, el `<select>` lleva unos
atributos que hacen la petición (`GET prever.php?concello=fisterra`) y el servidor contesta directamente con el
**HTML** que se tiene que ver; los atributos dicen dónde va:

```html
<select id="concello" name="concello"
        hx-get="prever.php"
        hx-trigger="change, load"
        hx-target="#tempo"
        hx-indicator="#consultando">
```

```html
<!-- respuesta de prever.php?concello=fisterra (recortada) -->
<h2>Fisterra · Camiño dos Faros</h2><p class="ahora">Ahora: <strong>13,5 °C</strong> · ⛅ Nubes y claros</p>
<table>…</table><p class="nota">Datos de Open-Meteo descargados a las 13:30.</p>
<p id="aviso" class="aviso" role="status" hx-swap-oob="true"></p>
```

## Requisito a requisito

| R | Con Jaxon | Con htmx |
|---|---|---|
| R1. Concellos | Constantes `CONCELLOS` y `PROXIMA_SALIDA` en `src/config.php`. | **Igual.** |
| R2. La página | `public/index.php` con el `<select id="concello">`, `#aviso`, `#tempo` y la cita. | **Igual**, y el `<select>` lleva además `name="concello"` (htmx envía el `name` y el `value` del elemento) y los atributos `hx-*`. Se añade el párrafo `#consultando` (ver R4). |
| R3. Jaxon | Composer con `jaxon-core` 5; la clase `Tempo` (`extends FuncComponent`, escribe en `$this->response`) registrada con `CALLABLE_CLASS`; `canProcessRequest()` / `processRequest()` antes de escribir nada; `getJs()` y `getScript()`. | **No hay Jaxon ni Composer**: `<script src="js/htmx.min.js">` en el `<head>` (una copia local, sin CDN). Lo que hacía `Tempo::prever()` lo hace `public/prever.php`, un PHP normal que devuelve un **fragmento** de HTML. Ya no hace falta "atender la petición antes de cualquier salida": la página y el fragmento son dos ficheros distintos. |
| R4. JavaScript | `tempo.js`: al cambiar el desplegable y al cargar la página, escribe "Consultando el tiempo de Fisterra · Camiño dos Faros..." en `#aviso` y llama a `JaxonTempo.prever(id)`. | **Sin JavaScript**: `hx-trigger="change, load"` (al cambiar y al cargar) y `hx-indicator="#consultando"`: mientras dura la petición, htmx pone la clase `htmx-request` al párrafo `#consultando` y el CSS lo enseña (y oculta el aviso anterior). El texto es fijo: "Consultando el tiempo del concello elegido..." (ver "Lo que no se puede hacer solo con htmx"). |
| R5. Validar el id | `prever($idConcello)` recibe lo que llegue en el JSON de `jxncall`, con su tipo: un texto, un número, un array, `null`… (`"args":[3]`). Si no es una clave de `CONCELLOS`: `clear('tempo')` y `assign` de `textContent` y `className` en `#aviso`. | `$_GET['concello'] ?? null` solo puede ser un texto, un array (`?concello[]=x`) o no existir; se valida igual (`is_string` + `isset(CONCELLOS[...])`). Si no vale, la respuesta es **solo** `<p id="aviso" class="aviso error" … hx-swap-oob="true">Elige un concello de la lista.</p>`: htmx lo coloca en `#aviso` y `#tempo` se queda vacío porque para él no llega nada. |
| R6. La URL | `OpenMeteo::url()` con `http_build_query()`. | **Igual** (la misma clase). |
| R7. La petición | `file_get_contents()` + `stream_context_create()` (5 s, User-Agent `MP0613-DWCS-ejemplo/1.0`), `json_decode(..., JSON_THROW_ON_ERROR)` y comprobación de `current` y de las cinco columnas. | **Igual.** |
| R8. La previsión | Comando `html` con `htmlPrevision()` en `#tempo` y `clear('aviso')`. | `prever.php` escribe `htmlPrevision()` (va a `#tempo`, el `hx-target`) y `htmlAviso('')`: el `#aviso` vacío, fuera de banda. Todo escapado con `e()`, igual. |
| R9. Tiempo y fechas | `textoTiempo()` con `match` y `nombreDia()` con `IntlDateFormatter`. | **Igual.** |
| R10. El servicio no responde | `clear('tempo')` y el mensaje en `#aviso` con `assign`; detalle a `error_log()`. | **Igual**, con el mensaje fuera de banda (`htmlAviso(...)`) y nada para `#tempo`. |
| R11. Caché de 30 minutos | `cache/tempo-ID.json` con `LOCK_EX`, `filemtime()`, solo respuestas correctas. | **Igual.** |

**Criterios de puntuación**: el 2 (Composer y Jaxon) pasa a ser "htmx cargado desde una copia local y `prever.php`
devolviendo un fragmento"; el 3 (`tempo.js`) pasa a ser "`hx-get`, `hx-trigger="change, load"`, `hx-target` y
`hx-indicator`"; en el 10, "nada auxiliar en la clase registrada" pasa a ser "nada de JavaScript propio ni de
`<script>` en los fragmentos". Los demás no cambian.

**Requisitos no funcionales**: RNF-02 (Composer) no se aplica: no hay dependencias. RNF-08 pasa a ser "htmx se
carga en el `<head>`". RNF-10: los avisos ya no se escriben con `textContent`, sino como HTML escapado con `e()`
(`htmlAviso()`). RNF-11 desaparece: no hay clase registrada (ver más abajo). RNF-15: no hay `vendor/`; sigue sin
entregarse el contenido de `cache/`.

**Criterios de aceptación de RF-02 y RF-03**: en lugar de `JaxonTempo = {` con `prever` y el POST con `jxncall`,
la página contiene `hx-get="prever.php"` y en F12 → Red se ve un `GET prever.php?concello=fisterra` con la cabecera
`HX-Request: true`. Las peticiones fabricadas a Jaxon (un `jxncall` con `"method":"borrar"` o `"name":"OpenMeteo"`) no tienen equivalente:
desde el navegador solo se pueden pedir ficheros (`prever.php`, `index.php`); un fichero que no existe da un 404 del
servidor web, y `src/` está fuera de `public/`.

## El JavaScript que desaparece

- `public/tempo.js` entero: el `addEventListener('change', ...)`, la llamada al cargar la página, el
  `textContent` de "Consultando..." y la llamada a `JaxonTempo.prever()`.
- El JavaScript de Jaxon (`chibi.js` y `jaxon.core.js`, que además venían de un CDN) y el objeto `JaxonTempo` que
  generaba `getScript()`.
- En su lugar, `public/js/htmx.min.js` (una librería, no código propio) y cuatro atributos. **No se usa ningún
  `hx-on`.**

## Lo que no se puede hacer solo con htmx

- **El nombre del concello en "Consultando..."**. `tempo.js` escribía "Consultando el tiempo de Fisterra · Camiño dos
  Faros...", con el texto de la opción elegida. Un `hx-indicator` solo enseña un elemento que ya está en la página: su
  texto no puede cambiar según la opción (el servidor aún no ha contestado). La solución usa un texto fijo ("del
  concello elegido"), que se lee justo debajo del desplegable que lo dice. Si se quiere el texto exacto, hace falta
  una línea de JavaScript en un atributo `hx-on` del `<select>`:

  ```html
  hx-on::before-request="document.querySelector('#consultando').textContent =
      'Consultando el tiempo de ' + this.selectedOptions[0].text + '...'"
  ```

  No se ha puesto porque el encargo era quitar el JavaScript propio y el aviso fijo cumple la misma función.
- Nada más: todo lo demás del enunciado se hace con atributos de htmx y PHP.

## Ventajas e inconvenientes en esta tarea

Ventajas:

- **Menos piezas**: sin Composer, sin `vendor/`, sin CDN y sin `tempo.js`. Con `MODO_SIN_RED=1` la página funciona
  entera sin Internet (con Jaxon 5, su JavaScript se descarga del CDN jsDelivr).
- **El servidor devuelve lo que se ve**. En F12 → Red la respuesta es HTML legible, y `prever.php?concello=cangas`
  se puede abrir en el navegador (o con el depurador) sin montar una llamada de Jaxon.
- **GET para leer**: pedir la previsión no cambia nada en el servidor (la caché es un detalle interno), así que GET
  con el id en la URL es el método natural. Jaxon lo hacía todo por POST.
- **Menos superficie de ataque**: no hay "clase registrada" en la que cada método público sea una función que se
  puede llamar desde la consola (Jaxon 5 ya rechaza los privados y los heredados de `FuncComponent`, pero hay que
  acordarse de no poner nada más en ella), ni nombres de clases y métodos que llegan del navegador en un JSON. El
  navegador solo puede pedir `prever.php` con un parámetro, y ese parámetro se valida.
- **Sin carreras**: si se cambia de concello antes de que llegue la respuesta anterior, htmx no lanza dos
  peticiones a la vez desde el mismo elemento: pone la nueva en cola y la hace al terminar la primera (o la sustituye
  con `hx-sync="this:replace"`). Así la última respuesta que se pinta es siempre la del último concello elegido, sin
  escribir nada para conseguirlo.

Inconvenientes:

- El texto de "Consultando..." ya no lleva el nombre del concello sin una línea de JavaScript (ver arriba).
- **El servidor tiene que conocer los ids de la página**: `htmlAviso()` escribe `id="aviso"` y `hx-swap-oob`
  (con Jaxon pasaba lo mismo con `assign('aviso', ...)`, pero estaba en una llamada y no dentro del HTML).
- **Los errores van con código 200**. htmx 2 no intercambia por defecto las respuestas 4xx/5xx, así que el "Elige un
  concello" y el "servicio no responde" se devuelven como un 200 con el aviso fuera de banda. Lo "correcto" para
  una API sería un 400 o un 503; con htmx haría falta configurar `responseHandling` en
  `<meta name="htmx-config">` para que esos códigos también se intercambien.
- Igual que con Jaxon, sin JavaScript en el navegador no se ve la previsión. (La ampliación opcional del enlace
  `?concello=folgoso` sería con htmx casi gratis: `index.php` podría llamar a las mismas `htmlPrevision()` y
  `htmlAviso()` para pintar la previsión al cargar la página.)

## Cómo se ha probado

Las pruebas automáticas no ejecutan JavaScript, pero hacen **las mismas peticiones que htmx**: `GET
public/prever.php?concello=...` con las cabeceras `HX-Request`, `HX-Trigger`, `HX-Trigger-Name`, `HX-Target` y
`HX-Current-URL`, y comprueban el fragmento: la tabla de los siete concellos con respuesta guardada (modo sin red),
el párrafo `#aviso` fuera de banda vacío o con el error, las entradas malintencionadas (`abc`, `Fisterra`, `cangas `,
vacío, `3`, `__proto__`, `concello[]=fisterra`, `<script>`, sin parámetro, por POST), Ribadeo sin respuesta ("el
servicio no responde") y la caché (con 2 segundos de duración durante las pruebas). Además, se ha comprobado una vez
contra Open-Meteo de verdad y con un dominio que no existe.
