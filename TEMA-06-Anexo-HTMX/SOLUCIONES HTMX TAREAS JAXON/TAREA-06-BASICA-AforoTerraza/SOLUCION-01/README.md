# TAREA-06 BÁSICA: Aforo de la terraza del Bar Baio — SOLUCIÓN-01 con htmx (sin Jaxon)

**Enfoque**: la misma terraza, las mismas reglas y los mismos mensajes que la solución con Jaxon, pero **sin
Jaxon, sin Composer y sin un solo fichero `.js` propio**. Los botones son **formularios HTML normales** que envían
a `public/index.php` (POST para cambiar datos, GET para actualizar). Sin JavaScript la página funciona igual
(se recarga con PRG); con **htmx 2.0.11** (`public/js/htmx.min.js`, nuestra copia, sin CDN) los mismos formularios
llevan atributos `hx-*` y el mismo PHP, al ver la cabecera `HX-Request`, contesta solo con el **trozo de HTML** que
cambia. Con Jaxon el servidor mandaba **órdenes** (`assign`, `prepend`, `alert`...) que ejecutaba su JavaScript;
con htmx manda **HTML**, y los atributos dicen dónde va.

El estado lo **comparten todos los camareros**, así que sigue en `datos/terraza.json`, **fuera de `public/`**, con
bloqueos (`flock`), exactamente como con Jaxon.

| Fichero | Qué hace |
|---|---|
| `src/config.php` | Constantes: `AFORO` (40), `MAX_GRUPO` (12), `MAX_MOVIMIENTOS` (10), umbrales del semáforo (70 % y 90 %), `CAMAREROS` y `FICHERO_ESTADO` (`datos/terraza.json`; la variable de entorno `AFORO_DATOS` solo la usan las pruebas automáticas). |
| `src/estado.php` | El estado: `estadoInicial()`, `decodificarEstado()`, `leerEstado()` (`LOCK_SH`), `guardarEstado()` (`LOCK_EX`) y `abrirParaCambiar()` / `leerAbierto()` / `guardarAbierto()` / `cerrar()` (leer, cambiar y guardar con el **mismo** bloqueo exclusivo); `porcentaje()` y `semaforo()`. |
| `src/vistas.php` | **Todo el HTML que se repite** en la página y en las respuestas a htmx: `e()`, `esPeticionHtmx()`, `htmlPanel()`, `htmlAviso()`, `htmlMovimiento()` y `htmlHistorial()`. Una sola función por trozo: el panel sale igual al cargar la página y al responder a htmx. |
| `src/acciones.php` | Lo que hacen los botones: `reiniciar()` y `moverGrupo()` (con `validarCamarero()` y `validarPersonas()`). No escriben nada: devuelven el resultado e `index.php` decide qué contestar. |
| `public/index.php` | El controlador y la página: atiende el POST de los botones (`accion` = `reiniciar`, `entra` o `sale`; cualquier otra cosa → **400** «Petición no válida.») y el GET de «Actualizar»; con htmx contesta un fragmento y sin htmx redirige (PRG) o dibuja la página entera. |
| `public/js/htmx.min.js` | htmx 2.0.11 (licencia 0BSD), copiado tal cual. **No hay más JavaScript.** |
| `public/estilos.css` | Estilos propios (móvil primero); las clases `verde`, `ambar` y `rojo` del semáforo; `#aviso`, que vacío no se ve. |
| `datos/` | Aquí se crea `terraza.json` al guardar por primera vez (está en `.gitignore`). |

## Qué hace cada atributo `hx-*`

| Elemento | Atributos | Petición | Qué se intercambia |
|---|---|---|---|
| `<script src="js/htmx.min.js">` | — | — | Carga htmx: busca en la página los atributos `hx-*`. |
| `<form id="grupo">` | `hx-post="index.php"`, `hx-target="#panel"`, `hx-swap="outerHTML"` | `POST index.php` con `camarero`, `personas` y el botón pulsado (`accion=entra` o `accion=sale`), y `HX-Request: true` | Bien: el **panel entero** (sustituye a `#panel`), `#aviso` vacío (OOB) y el `<li>` nuevo al principio de `#historial` (OOB `afterbegin:#historial`). No caben: el panel al día y el aviso (OOB). Datos que no valen: solo el aviso, porque el servidor cambia el destino con `HX-Retarget: #aviso` + `HX-Reswap: outerHTML`. |
| `<input id="personas">` | `hx-on:input="…"` | ninguna | El único JavaScript propio, una línea: copia el número a los botones («Entra un grupo de 4»). |
| `<form id="form-actualizar">` | `hx-get="index.php"`, `hx-target="#panel"`, `hx-swap="outerHTML"`, `hx-trigger="submit, every 30s, terrazaCambiada from:body"` | `GET index.php` con `HX-Request: true`: al pulsar, **cada 30 segundos** (sondeo: así se ve lo que hacen los demás camareros) y cuando el servidor lanza el evento `terrazaCambiada` | El panel entero y la lista entera (`<ol id="historial" hx-swap-oob="true">`). No toca `#aviso` (si no, el sondeo borraría un aviso recién salido). |
| `<form id="form-reiniciar">` | `hx-post="index.php"`, `hx-swap="none"`, `hx-confirm="¿Vaciar la terraza…?"` | `confirm()` del navegador y, si se acepta, `POST index.php` con `accion=reiniciar` | Nada en el destino (`none`): la respuesta trae `#aviso` vacío (OOB) y la cabecera **`HX-Trigger: terrazaCambiada`**, que hace que el formulario «Actualizar» pida y pinte la terraza vacía. |

Y en el `<head>`, una regla CSS escrita por PHP con `MAX_MOVIMIENTOS`:
`#historial > li:nth-child(n + 11) { display: none; }`: en la página solo se ven los 10 movimientos más recientes
(lo que con Jaxon hacía `recortarHistorial()` desde `$respuesta->call()`); el siguiente «Actualizar» (o el sondeo)
sustituye la lista por la del fichero, que ya tiene solo 10.

## Cómo probarla

No hace falta `composer install` (no hay dependencias). Desde esta carpeta:

```bash
php -S localhost:8000 -t public
```

y abre http://localhost:8000 (con `-t public` el fichero `datos/terraza.json` no se puede pedir desde el
navegador). En XAMPP, copia la carpeta a `htdocs` y abre `http://localhost/<carpeta>/public/`. No necesita base de
datos ni usuarios: elige un camarero (Uxía, Brais, Antía o Xoán) en la lista. htmx va en `public/js/`, así que
funciona **sin conexión a Internet** (la versión de Jaxon cargaba su JavaScript de un CDN).

Para ver el estado compartido, abre la página en **dos navegadores** (o en el ordenador y en el móvil, con
`php -S 0.0.0.0:8000 -t public` y la IP del ordenador): mete un grupo en uno y pulsa «Actualizar» en el otro, o
espera como mucho 30 segundos.

Para verla **sin JavaScript**, desactívalo en el navegador (en Chrome: F12, `Ctrl+Mayús+P` y «Disable
JavaScript»): los botones siguen funcionando, pero cada uno recarga la página; si algo no vale, la página vuelve
con el aviso y lo que habías elegido.

**Herramientas del navegador (F12)**:

- *Red* (filtro *Fetch/XHR*): cada botón hace una petición a `index.php`. En **Encabezados de la solicitud** verás
  `HX-Request: true`, `HX-Trigger` (el `id` del formulario: `grupo`, `form-actualizar`, `form-reiniciar`),
  `HX-Target` (`panel`) y `HX-Current-URL`; en la **Carga útil**, `camarero`, `personas` y `accion` (el botón
  pulsado). En **Respuesta**, el HTML: `<section id="panel" …>`, `<div id="aviso" … hx-swap-oob="true">`,
  `<ol hx-swap-oob="afterbegin:#historial"><li …>`. En **Encabezados de la respuesta**: `Vary: HX-Request` siempre,
  `HX-Trigger: terrazaCambiada` al reiniciar y `HX-Retarget: #aviso` / `HX-Reswap: outerHTML` cuando el camarero o
  las personas no valen. Cada 30 segundos aparece sola una petición GET: es el sondeo.
- *Elementos*: mira cómo cambia la clase del `<section id="panel">` (`panel verde` → `panel ambar`); htmx pone un
  momento la clase vieja y luego la nueva (*settle*), por eso se ve la transición de color del CSS.
- Prueba a saltarte la validación del navegador: en *Elementos* borra el `max="12"` del campo y manda 50, o cambia
  el texto de una opción a `Pepe`. El servidor lo rechaza con su aviso.
- Busca en la pestaña Red la petición de «Entra»: botón derecho → *Copiar como cURL* y repítela con otro valor de
  `accion` (`pintarEstado`): responde **400** «Petición no válida.». `HX-Request` no da permiso para nada: es solo
  la forma de saber qué HTML devolver.

**Con el depurador** (Xdebug 3 + Visual Studio Code, *Listen for Xdebug*): pon un punto de ruptura en
`$estado = leerAbierto($fichero);` de `moverGrupo()` y pulsa «Entra» en dos navegadores: el segundo se queda
esperando en `flock()` hasta que continúas el primero, y después lee ya su cambio. Pon otro en
`if (esPeticionHtmx())` de `index.php` y compara una petición de htmx con un envío sin JavaScript.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa tal como queda
al terminar cada paso. Todos los pasos se pueden ejecutar.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: los TODO de cada fichero (funciones con su firma) y el esqueleto HTML con valores fijos: los formularios ya tienen `method`, `action`, `name` y los botones `name="accion"`, pero ningún atributo `hx-*`. Sin código PHP. |
| paso2 | El estado en el fichero JSON: `config.php`, `leerEstado()` con `LOCK_SH`, el porcentaje, el semáforo y las vistas (`e()`, `htmlPanel()`, `htmlMovimiento()`, `htmlHistorial()`). La página ya muestra el estado real **sin JavaScript**; los botones todavía no hacen nada. |
| paso3 | htmx: el `<script>`, `esPeticionHtmx()` y `Vary: HX-Request`; «Actualizar» con `hx-get` (el panel como destino con `outerHTML` y la lista por OOB), sondeo `every 30s`; «Reiniciar» con `hx-post`, `hx-confirm`, `hx-swap="none"` y `HX-Trigger: terrazaCambiada` (que escucha «Actualizar» con `from:body`); sin JavaScript, el GET normal y el POST con PRG; `guardarEstado()` con `LOCK_EX`; 400 para cualquier otra `accion`. |
| **paso4 (último)** | **Solución completa.** «Entra» y «Sale»: validar el camarero y las personas, leer-comprobar-guardar con el fichero bloqueado; con htmx, el panel + el aviso (OOB) + el `<li>` con `afterbegin` (OOB), y `HX-Retarget` al `#aviso` si los datos no valen; sin JavaScript, PRG recordando el camarero o la página con el aviso; la regla CSS de los 10 movimientos y el `hx-on:input` de los botones. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso2" "SOLUCION PASO A PASO/paso3"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso3" "SOLUCION PASO A PASO/paso4"
```

## Propuesta de uso en clase

1. Entregar el enunciado, el [ADAPTACION-HTMX.md](../ADAPTACION-HTMX.md) y el **paso1**, y pedir que se completen
   los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3 en `public/index.php`: el mismo GET devuelve la página o un fragmento según `HX-Request`
     (`Vary: HX-Request`, y por qué `esPeticionHtmx()` mira también `HX-History-Restore-Request`); «Reiniciar» no
     pinta nada: avisa con `HX-Trigger` y reacciona «Actualizar»;
   - paso3 → paso4: las tres respuestas de `moverGrupo()` (bien / no caben / no valen) y cómo cada una llega a su
     sitio (destino, `hx-swap-oob`, `HX-Retarget`); y, en `src/estado.php`, que el bloqueo `flock` es el mismo que
     con Jaxon: es cosa del servidor.
