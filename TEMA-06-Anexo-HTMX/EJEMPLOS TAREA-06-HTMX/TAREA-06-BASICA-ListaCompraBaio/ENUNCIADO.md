# TAREA-06 (nivel BÁSICO): Lista de la compra del Bar Baio (htmx)

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y htmx**

## Caso práctico

En el **Bar Baio**, la lista de la compra es una hoja pegada con un imán en la nevera. El cocinero apunta «Grelos»,
un camarero apunta «grelos» debajo, nadie tacha lo que ya ha comprado y el lunes llegan tres cajas de Estrella
Galicia que nadie había pedido. El dueño le pide a **BK Programación** una lista **compartida** que cada uno
pueda abrir en su móvil: apuntar un producto con su cantidad, marcarlo como comprado al pasar por el súper y
borrar lo que sobra.

**Carlos** quiere hacerlo con Jaxon, como la última vez, pero **María** le propone probar **htmx**:

—Con Jaxon escribías `$respuesta->assign('lista', 'innerHTML', ...)` y el JavaScript de Jaxon ejecutaba las
órdenes. Con htmx no hay órdenes: el servidor devuelve **directamente el HTML** de la fila, y un atributo del
botón (`hx-target`) dice dónde va. Ni una línea de JavaScript propio.

—Y como la lista es **la misma para todos** —añade **Juan**—, va en un fichero del servidor, no en la sesión, y con
`flock()`: si el cocinero y un camarero añaden algo a la vez, no se puede perder ninguno de los dos productos.
Ah, y el token CSRF en todas las peticiones, que esto cambia datos.

## Enunciado

Programa en PHP una página que gestione la lista de la compra del bar. Las acciones se hacen **con htmx 2.0.11**
(atributos `hx-*` en el HTML), **sin recargar la página**: el servidor responde con **fragmentos de HTML** que
htmx coloca en la página.

Restricciones:

- **htmx 2.0.11** en `js/htmx.min.js` (copia local, **sin CDN**), cargado en el `<head>`. **Sin JavaScript propio**
  (ni ficheros `.js` ni `<script>`): lo único permitido es un atributo `hx-on` de una línea para vaciar el
  formulario. Sin Composer, sin base de datos y sin librerías de CSS.
- Los datos van en un **fichero JSON** (`datos/lista.json`), leído y escrito con bloqueos `flock()`.
- La misma **función de PHP pinta cada fila** al cargar la página y en las respuestas a htmx.
- La página de entrada es `index.php`; las peticiones de htmx van a `acciones.php`.

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `config.php` | Constantes: unidades, límites del producto y de la cantidad, rutas de los ficheros. |
| `funciones.php` | `e()`, leer y guardar la lista (con bloqueos), validar, el HTML que se repite (fila, contador, errores) y el token CSRF. |
| `parciales/fila.php` | La plantilla del `<li>` de un producto (la usa `htmlFila()`). |
| `index.php` | La página entera. |
| `acciones.php` | Atiende las peticiones de htmx y responde con fragmentos. |
| `estilos.css`, `js/htmx.min.js` | Estilos propios y la librería. |
| `datos/lista-inicial.json` | La lista con la que se empieza (se entrega). `datos/lista.json` lo crea la aplicación. |

### Bloque 1: los datos y la página

- **R1. Configuración.** En `config.php`: `UNIDADES` = `kg`, `l`, `unidades` y `cajas`; el producto tiene de
  **2 a 40** caracteres; la cantidad es un número **mayor que 0 y como mucho 999**; las rutas de
  `datos/lista.json` y `datos/lista-inicial.json` (con `__DIR__`).
- **R2. El fichero.** Un JSON con el siguiente id que se va a dar y los productos, en el orden en que se
  añadieron:

  ```json
  {"siguienteId": 6, "productos": [{"id": 1, "producto": "Pan de Cea", "cantidad": 4, "unidad": "unidades", "comprado": false}]}
  ```

  Mientras `datos/lista.json` no existe (o si está vacío o estropeado), la lista es la de
  `datos/lista-inicial.json` (5 productos; el Polbo, ya comprado); `lista.json` se crea al guardar el primer cambio.
  Para leerlo, `flock()` con `LOCK_SH`. Sin avisos de PHP en ningún caso.
- **R3. La página.** `index.php` muestra:
  - un formulario `#alta` con el **producto** (texto, `required`, `maxlength="40"`), la **cantidad** (texto con
    `inputmode="decimal"`, `required`, por defecto 1) y la **unidad** (desplegable con las de `UNIDADES`), y el
    botón «Añadir»;
  - una caja de errores vacía `<div id="errores" role="alert"></div>` (el CSS la oculta mientras está vacía);
  - el contador `<p id="contador">` (R7);
  - la lista `<ul id="lista">` con un `<li id="producto-N">` por producto: el nombre, la cantidad (con coma
    decimal: `1,5 kg`) y la unidad, el botón «Comprado» (si aún no lo está) y el botón «Borrar». Los comprados
    llevan la clase `comprado` (tachados en el CSS);
  - el botón «Quitar los comprados».
- **R4. Una sola función para la fila.** `htmlFila(array $producto): string` devuelve el `<li>` (con la plantilla
  `parciales/fila.php`, `ob_start()` y `ob_get_clean()`). La usan **la página y las respuestas**: así la fila es
  idéntica la cargues como la cargues.

### Bloque 2: las acciones con htmx

- **R5. Añadir.** El formulario lleva `hx-post="acciones.php?accion=anadir"`, `hx-target="#lista"` y
  `hx-swap="beforeend"`: la fila nueva que devuelve el servidor **se añade al final** de la lista. Si la respuesta
  es correcta, el formulario se vacía con
  `hx-on::after-request="if (event.detail.successful) this.reset()"`. El servidor valida:

  | Campo | Regla (en el servidor) | Mensaje |
  |---|---|---|
  | producto | Texto de 2 a 40 caracteres después de quitar los espacios del principio y del final y de dejar uno solo entre palabras (`"  Queixo   de Arzúa "` → `Queixo de Arzúa`). | El producto tiene que tener entre 2 y 40 caracteres. |
  | cantidad | Número decimal (con punto o **coma**) mayor que 0 y como mucho 999; se guarda con 2 decimales como mucho. | La cantidad tiene que ser un número mayor que 0 y no mayor que 999. |
  | unidad | Una de `UNIDADES`, tal cual (`KG` no vale). | Elige la unidad en la lista: kg, l, unidades, cajas. |

  Un campo que falta o que llega como array (`producto[]=x`) es un error más, nunca un aviso de PHP.
- **R6. Errores con 422.** Si algo no vale, `acciones.php` responde **422** con la caja de errores
  (`<div id="errores" role="alert"><ul><li>…</li></ul></div>`, todos los mensajes a la vez) y las cabeceras
  `HX-Retarget: #errores` y `HX-Reswap: outerHTML`, y no cambia nada. Como htmx 2 **no intercambia** las
  respuestas 4xx por defecto, la página lo configura con
  `<meta name="htmx-config" content='{"responseHandling": [...]}'>` para que los 422 se intercambien **pero sigan
  contando como error** (así el formulario no se vacía). Explica en un comentario qué hace cada regla.
- **R7. El contador, fuera de banda.** `htmlContador(array $lista, bool $oob = false)` escribe
  `<p id="contador">` con «Quedan **N** productos por comprar.» (N = los que no están comprados), «Queda **1**
  producto por comprar.», «¡Ya está todo comprado!» o «La lista está vacía.». La página lo pinta y **cada
  respuesta correcta** añade otro con `hx-swap-oob="true"` (y la caja `#errores` vacía, también fuera de banda,
  para que desaparezca un error anterior).
- **R8. Comprar.** El botón «Comprado» de cada fila lleva `hx-post="acciones.php?accion=comprar"`,
  `hx-vals='{"id": N}'`, `hx-target="closest li"` y `hx-swap="outerHTML"`: la respuesta es la fila ya tachada,
  sin el botón, que sustituye a la anterior. Comprar algo ya comprado no cambia nada. Si el id no es un entero o
  no existe: 422 con «Ese producto ya no está en la lista (quizá lo ha borrado otro compañero): recarga la página.».
- **R9. Borrar.** El botón «Borrar» lleva `hx-delete="acciones.php?accion=borrar"`, `hx-vals='{"id": N}'`,
  `hx-confirm="¿Borrar «Leite» de la lista?"`, `hx-target="closest li"` y `hx-swap="outerHTML swap:300ms"`. La
  respuesta **no trae fila** (solo el contador fuera de banda), así que la fila desaparece; durante los 300 ms
  tiene la clase `htmx-swapping`, que en el CSS la desvanece. Con DELETE, htmx manda los parámetros **en la
  URL**: el id se lee de `$_GET`. Id que no vale o no existe: el mismo 422 que en R8. Las filas nuevas aparecen
  también poco a poco (clase `htmx-added`).
- **R10. Quitar los comprados.** El botón lleva `hx-post="acciones.php?accion=quitar-comprados"`,
  `hx-target="#lista"`, `hx-swap="innerHTML"` y una confirmación; la respuesta son **todas las filas** que quedan.

### Bloque 3: seguridad y datos compartidos

- **R11. Token CSRF.** La sesión guarda un token (`bin2hex(random_bytes(32))`) que la página pone en
  `<body hx-headers='{"X-CSRF-Token": "…"}'>`: todos los elementos lo **heredan** y htmx lo manda en cada petición.
  `acciones.php` lo comprueba **antes de nada** con `hash_equals()`; si falta o no coincide (o no hay sesión):
  **403** con «La sesión ha caducado o la petición no es válida: recarga la página.» en `#errores` (añade la regla
  del 403 a `responseHandling`).
- **R12. Sin perder cambios.** Leer la lista, cambiarla y guardarla se hace con el fichero **abierto y bloqueado
  en exclusiva** todo el tiempo (`fopen(..., 'c+')`, `flock(LOCK_EX)`, `ftruncate`, `fwrite`, `flock(LOCK_UN)`):
  si dos personas añaden a la vez, la segunda espera y lee ya el producto de la primera.
- **R13. Peticiones no válidas.** Cualquier otra combinación de método y acción (un `GET`, `PUT`,
  `POST ...?accion=borrar`, `DELETE ...?accion=comprar`, `?accion[]=x`, sin acción) responde **400**
  «Petición no válida.» y no cambia nada: los datos se cambian solo con POST o DELETE, nunca con GET. Todo lo que
  se escribe en la página o en un fragmento pasa por `htmlspecialchars()` (también lo que va dentro de
  `hx-confirm`): un producto llamado `<b hx-get="/x">Viño</b>` se ve tal cual y no se convierte en un elemento de
  htmx. Ningún aviso de PHP con ninguna entrada.

### Pistas

- Mira el código que devuelve el servidor en **F12 → Red** (filtra por *Fetch/XHR*): en la petición, las cabeceras
  `HX-Request: true`, `HX-Trigger`, `HX-Target` y `X-CSRF-Token`; en la respuesta, el fragmento de HTML y, en los
  errores, el código 422 y las cabeceras `HX-Retarget` y `HX-Reswap`.
- `responseHandling` es una lista de reglas que htmx prueba **en orden**; `code` es una expresión regular
  (`"[45].."` = cualquier 4xx o 5xx). Pon las reglas del 422 y del 403 **antes** de la general.
- Sin `HX-Retarget`, el mensaje del 422 iría al `hx-target` del formulario... ¡dentro de la lista!
- `hx-vals` lleva JSON: escríbelo entre comillas simples (`hx-vals='{"id": 3}'`). Para leer el JSON del
  `hx-headers`, igual.
- Un elemento con `hx-swap-oob="true"` en la respuesta sustituye al elemento de la página que tiene **el mismo
  `id`**: el `<p id="contador">` de la respuesta y el de la página deben tener el mismo id.
- En `hx-on::after-request`, `event.detail.successful` es `false` si la respuesta cuenta como error
  (`"error": true` en `responseHandling`).
- La cabecera `X-CSRF-Token` llega a PHP como `$_SERVER['HTTP_X_CSRF_TOKEN']`. La cabecera `HX-Request` **no** es
  una medida de seguridad: cualquiera la puede mandar con `curl`.
- Para que la plantilla de la fila devuelva texto en vez de escribirlo: `ob_start(); require ...; return ob_get_clean();`.
- `htmx.logAll()` en la consola del navegador escribe todos los eventos de htmx.

### Ampliaciones opcionales

- Que la página funcione también **sin JavaScript**: `action` y `method` en el formulario y en unos formularios
  para los botones, y en `acciones.php`, si la petición no la hace htmx, PRG (`Location` + `exit`) con un mensaje
  flash.
- Editar la cantidad en la propia fila: «Editar» con `hx-get` trae un formulario a la fila y «Guardar» lo manda
  con `hx-put` (lee el cuerpo con `parse_str(file_get_contents('php://input'), $datos)`).
- Volver a marcar un producto como pendiente (el botón «Comprado» pasa a ser «Pendiente»).
- Refrescar la lista cada 30 segundos con `hx-trigger="every 30s"` para ver lo que apuntan los demás.
- Un indicador «Guardando…» con `hx-indicator` y la clase `htmx-request`, y `hx-disabled-elt` en el botón «Añadir».

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Configuración, fichero JSON leído con `LOCK_SH` (lista inicial si no existe o está estropeado) y la página con la lista, el formulario y la caja de errores (R1-R3). | 1,25 |
| 2. Una sola función (y plantilla) para la fila, usada en la página y en las respuestas (R4). | 0,75 |
| 3. Alta con `hx-post`, `hx-target`, `beforeend` y `hx-on` para vaciar el formulario; validación completa en el servidor (R5). | 1,50 |
| 4. Errores 422 con `responseHandling` explicado, `HX-Retarget` y `HX-Reswap`; el formulario no se vacía (R6). | 1,25 |
| 5. Contador y caja de errores fuera de banda (`hx-swap-oob`) en cada respuesta (R7). | 1,00 |
| 6. Comprar (`hx-vals`, `closest li`, `outerHTML`) y borrar (`hx-delete`, `hx-confirm`, el id en `$_GET`, `swap:300ms` y animación), con el id validado (R8, R9). | 1,50 |
| 7. Quitar los comprados (R10). | 0,50 |
| 8. Token CSRF en `hx-headers` del `<body>`, comprobado con `hash_equals` (403) (R11). | 1,00 |
| 9. Leer-cambiar-guardar con el mismo bloqueo exclusivo (R12). | 0,75 |
| 10. Peticiones no válidas (400), escapado de todo, sin JavaScript propio ni avisos de PHP; comentarios y presentación (R13). | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md), con una tabla de lo que hace
cada atributo `hx-*`) y construida en 4 pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1`
(solo TODO y el esqueleto HTML), `paso2` (la lista desde el JSON y el alta con `hx-post` + `beforeend`), `paso3`
(errores 422, contador fuera de banda, comprar y borrar) y `paso4` (CSRF, quitar los comprados, `flock`,
animaciones y validación completa = solución completa). Arráncala con `php -S localhost:8000` en la carpeta.
Abre la pestaña **Red** de F12 y mira, en cada acción, el fragmento de HTML que devuelve el servidor.
