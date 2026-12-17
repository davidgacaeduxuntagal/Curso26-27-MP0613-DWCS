# QuizAula, resuelta con htmx (sin Jaxon)

El [ENUNCIADO](ENUNCIADO.md) y los [Requisitos](Requisitos.md) son los de la tarea de Jaxon (Jaxon 5), sin tocar, y la base de
datos es la misma: [`quizaula.sql`](quizaula.sql) (`t06_quiz`, sin ningún cambio). Aquí se explica cómo se cumple
cada requisito **usando solo htmx 2.0.11**: sin Jaxon, sin Composer y **sin ningún JavaScript propio** (ni ficheros
`.js` ni atributos `hx-on`). La solución está en [`SOLUCION-01`](SOLUCION-01/) (con su [README](SOLUCION-01/README.md),
que explica cada atributo `hx-*` y qué mirar en la pestaña Red) y se construye en 6 pasos, los mismos que con Jaxon,
en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/).

La idea de fondo: **con Jaxon el navegador llamaba a métodos** (`JaxonPanelProfesor.abrir()`) y **el servidor
mandaba órdenes** (`html('partida', …)`, `alert`, `redirect`, `call('detenerSondeo')`) que ejecutaba el JavaScript de
Jaxon. **Con htmx el navegador hace peticiones HTTP normales** (`POST panel.php` con `accion=abrir`) que describen
los atributos de la página, y **el servidor manda HTML** (cada bloque con su `id` y `hx-swap-oob`) y cabeceras
(`HX-Redirect`, `HX-Refresh`) o códigos de estado (204, 286) que htmx entiende.

## Lo que se cumple exactamente igual

- **R2** (conexión y modelo): `Conexion`, `Profesor`, `Cuestionario`, `Pregunta`, `Estado`, `Partida` y `Jugador`
  son **los mismos ficheros** que con Jaxon: el SQL no sabe nada de cómo llega la petición.
- **R7, R8, R10 y R12** (las reglas): las mismas comprobaciones, en el mismo orden y con **los mismos mensajes**
  («Ese cuestionario no existe.», «Solo se puede abrir una pregunta que está preparada.», «Ese alias ya está en uso
  en esta partida: elige otro.», «Esa pregunta no está abierta: ya no se admiten respuestas.», «Ya has respondido a
  esta pregunta.»…). Código aleatorio con reintento si el `UNIQUE` da 1062, `UPDATE … WHERE id = ? AND estado = ?`
  con `rowCount()`, el alias y la respuesta únicos por el 1062, los puntos (100 + 50/30/10).
- **R9 y R11** (lo que se ve): las vistas son las mismas; solo cambian los botones de `panel-partida.php` y
  `alumno-pregunta.php`. Mientras una pregunta está abierta, la clasificación no cuenta sus puntos.
- **R3** (sesión): `iniciar()`, `entrar()` con `session_regenerate_id(true)`, `id(rol)` y `salir()` iguales. En la
  sesión se guarda **además** el token CSRF (y ya no las firmas del sondeo, ver R14).
- **R13**: *Salir* cierra la sesión y vuelve a la portada.

## Cómo se traduce cada requisito que nombra Jaxon

| R | Con Jaxon | Con htmx |
|---|---|---|
| Enunciado, R1, RNF-02 | Proyecto Composer con `jaxon-php/jaxon-core`, PSR-4 y `classmap` de `src/Ajax/`; `arranque.php` configura Jaxon (`core.request.uri`, `register(CALLABLE_CLASS, …)`). | **Sin Composer**: no hay ninguna dependencia de PHP. `arranque.php` registra un **autoload propio** de 10 líneas (`spl_autoload_register`: `QuizAula\Modelo\Partida` → `src/Modelo/Partida.php`, lo mismo que hacía PSR-4). htmx es un fichero, `public/js/htmx.min.js`, que se carga con `<script>` en cada página (sin CDN: funciona sin Internet). |
| R1, R5 (clases registradas) | `src/Ajax/PanelProfesor.php` y `PantallaAlumno.php`, sin namespace y heredando de `FuncComponent`, con **solo** los métodos que puede llamar el navegador; lo auxiliar en `QuizAula\Pantalla`. | **Dos puntos de entrada**: `public/panel.php` y `public/pantalla.php`. Cada «método» es una `accion` de una **lista blanca** (`estado`, `crearPartida`, `abrir`, `cerrar`, `siguiente`, `terminar`, `salir`; `estado`, `responder`, `salir`) y un `case` del `switch`. El navegador solo puede pedir URLs: no hay forma de ejecutar nada que no esté en la lista (con Jaxon, cualquier método público de la clase registrada se podía pedir; los privados y los heredados de `FuncComponent`, Jaxon 5 ya los rechaza). `src/Ajax/` desaparece; `Pantalla` sigue, pero devuelve HTML en vez de escribir órdenes en la respuesta de Jaxon. |
| R4 (`ajax.php`) | Un único `ajax.php`; GET → 400 «Este script solo atiende peticiones de Jaxon.»; clase/método inexistente o que no se puede llamar, o unos `args` que no son una lista → 400 «Petición no válida.»; `QuizException` → `alert` (con `$jaxon->callback()->error(...)`); otro error → `error_log` + `alert` genérico. | `accionPedida()` en cada punto de entrada: si no es un `POST` con `HX-Request` → **400** «Esta dirección solo atiende las peticiones de htmx de la página.»; acción fuera de la lista o un campo que es un array (`accion[]=…`, `cuestionario[]=1`, `opcion[]=b`) → **400** «Petición no válida.». `QuizException` → la caja `#aviso` con su mensaje (fuera de banda); otro error → `error_log` + «No se ha podido completar la operación.» en `#aviso`. |
| R5 (sesión y rol en cada método) | Al principio de cada método: `Sesion::id(...)`; si no, `Pantalla::sinPermiso()` (`alert` + `redirect`). | Al principio de cada punto de entrada, **para todas sus acciones**: sin la sesión del rol → **403** + `HX-Redirect: profesor.php?aviso=permiso` (o `index.php?aviso=fuera`). htmx sigue `HX-Redirect` aunque el código sea 403, y la página de destino enseña el aviso (una **lista blanca** de claves: en la URL nunca va el texto). |
| R5 (argumentos `mixed`) | `filter_var`, `in_array` y `campo()` porque con Jaxon los argumentos llegan en JSON con su tipo (texto, número, `true`, `null`, array, objeto). | Un formulario solo manda **textos** (o arrays con `[]`, que ya rechaza `accionPedida()`): se valida igual (`filter_var(…, FILTER_VALIDATE_INT, ['min_range' => 1])`, `in_array(…, Pregunta::OPCIONES, true)`) y se prueba con `abc`, `0`, `-1`, `1.5`, `1 OR 1=1`, vacío, sin el campo, `B`, `e`, `<script>`… |
| (nuevo) CSRF | Sin token: `SameSite=Lax` (aparecía como ampliación). | Token CSRF en la sesión (`Sesion::token()`), en `hx-headers` del `<body>` (se **hereda**: todas las peticiones de htmx llevan `X-CSRF-Token`) y en un campo oculto de los formularios de acceso y de unirse (que también funcionan sin JavaScript). Sin token o con otro: **403** + `HX-Refresh: true` (la página se recarga y coge el bueno: pasa si en otra pestaña se ha vuelto a entrar). |
| R6 (acceso) | `profesor.js`: `preventDefault` y `JaxonPanelProfesor.entrar(jaxon.getFormValues('fLogin'))`; `html('error', …)`, `assign('clave', 'value', '')`, `redirect('profesor.php')`. | `<form hx-post="profesor.php" hx-target="#error">`: el formulario se envía **a la propia página**. Mal: el texto del error (va a `#error`) y `<input id="clave" … hx-swap-oob="true">` (sustituye al campo por su `id`: la contraseña queda vacía). Bien: **204** + `HX-Redirect: profesor.php`. Además lleva `method` y `action`: **sin JavaScript funciona** (la página con el error, o PRG con 303). |
| R6 (bloques vacíos que rellena `estado()` al cargar) | `#partida`, `#respuestas` y `#clasificacion` vacíos («Cargando…»); `profesor.js` llama a `estado()`. | La página **ya llega con los bloques dibujados**: `profesor.php` escribe `Pantalla::panel()`, el mismo código que usa `panel.php` para responder. Una petición menos y nada de «Cargando…». |
| R7, R8 (botones) | `data-accion="abrir"`, `data-cuestionario="1"` y un `addEventListener('click')` en el documento con un `switch`; `confirm()` antes de terminar. | `<button hx-post="panel.php" name="accion" value="abrir">` (htmx envía el `name`/`value` del botón pulsado); *Empezar* añade `hx-vals='{"cuestionario": 1}'`; *Terminar* lleva `hx-confirm="¿Seguro…?"`. Los botones que llegan del servidor funcionan solos: htmx procesa el HTML nuevo (no hace falta escuchar en el documento). |
| R8, R9 (respuesta de las acciones) | `Pantalla::panel()`: `html('partida', …)`, `html('respuestas', …)`, `html('clasificacion', …)`. | `Pantalla::oob()`: `<div id="partida" hx-swap-oob="innerHTML">…</div>` por bloque (cambia el **contenido** de la `<section>`, que conserva su clase). `<main id="panel" hx-swap="none">` (se hereda) evita que la respuesta se meta en el botón. Después de un botón, `#aviso` vuelve vacío. |
| R4, R7, R8, R12 (`alert`) | `$respuesta->alert('…')`. | La caja `<div id="aviso" role="alert">` (vacía no se ve) llega fuera de banda con el mensaje. El sondeo no la toca (si no, borraría un aviso recién salido). |
| R10 (unirse) | `portada.js` + `JaxonPantallaAlumno.entrar(jaxon.getFormValues('fUnirse'))`. | `<form hx-post="index.php" hx-target="#error">` con `method`/`action` (funciona sin JavaScript). Bien: **204** + `HX-Redirect: alumno.php`. El navegador comprueba `pattern`, `minlength`… antes de enviar (htmx no envía un formulario que no los cumple); el servidor lo repite todo. |
| R11 (`data-numero`, `data-opcion`) | `<div data-numero="1">` y `<button data-opcion="a">`; `alumno.js` los lee con `dataset`. | `<div class="respuestas" hx-vals='{"accion": "responder", "numero": 1}'>` (htmx **hereda** `hx-vals` y lo junta con lo del botón) y `<button hx-post="pantalla.php" name="opcion" value="a">`. |
| R12 (desactivar los botones) | `alumno.js`: `b.disabled = true` en los cuatro antes de llamar a `responder()`. | `hx-disabled-elt="#pregunta button"` en el `div` (se hereda): htmx los desactiva mientras dura la petición **y los vuelve a activar** si la respuesta es un aviso (con Jaxon se quedaban desactivados hasta que cambiaba el bloque). |
| R13, salir del profesor | `redirect('index.php')` / `redirect('profesor.php')`. | **204** + `HX-Redirect` (función `irA()`). Un `Location` no serviría: lo seguiría la propia petición de htmx y la página nueva acabaría **dentro** de la actual. |
| R14 (sondeo) | `setInterval(() => …estado(), 2000)` en dos `.js`; firmas `md5` de cada bloque **en la sesión** (`haCambiado()`), olvidadas al cargar la página (`olvidarFirmas()`). | `<form id="sondeo" hx-post="panel.php" hx-trigger="every 2s">` con `accion=estado` y un campo oculto por bloque, `firmas[partida]` = `md5` del HTML que tiene **ese navegador**. El servidor envía solo los bloques cuya firma no coincide, cada uno con su campo de firma nuevo fuera de banda (`<input id="firma-partida" … hx-swap-oob="true">`). Si no ha cambiado ninguno: **204 No Content** (htmx no hace nada). `olvidarFirmas()` sobra: la página ya llega con sus firmas. |
| R14 (`detenerSondeo`) | `$respuesta->call('detenerSondeo')` y una función de `alumno.js` con `clearInterval`. | El sondeo del alumno con la partida terminada responde **286**: htmx intercambia lo que traiga y **deja de preguntar** (lo hace htmx solo, sin JavaScript nuestro). |
| RNF-04, RNF-08 | Respuestas JSON con órdenes; en JavaScript `textContent`. | Respuestas HTML hechas con `e()` en todas las vistas; ningún `<script>` en los fragmentos; no hay JavaScript propio que pueda usar `innerHTML` con datos. |

## El JavaScript propio que desaparece

Los tres ficheros: `js/portada.js` (el `submit` del formulario), `js/profesor.js` (el formulario de acceso, el
`switch` de `data-accion`, `confirm()`, el `setInterval`) y `js/alumno.js` (el clic en las opciones con `closest` y
`dataset`, desactivar los botones, *Salir*, el `setInterval` y `detenerSondeo()`), unas 110 líneas, y el
JavaScript que generaba Jaxon (`getJs()` y `getScript()`). **No queda ningún `hx-on`**: todo lo que hacían esos
ficheros tiene su atributo (`hx-post`, `hx-vals`, `hx-confirm`, `hx-disabled-elt`, `hx-trigger="every 2s"`) o su
respuesta del servidor (`HX-Redirect`, 204, 286, `hx-swap-oob`).

## Lo que no se hace igual «solo con htmx»

- El **`alert`** no es una ventana modal sino la caja `#aviso` de la página (en el móvil se lee mejor, no bloquea
  y la lee el lector de pantalla). Para una ventana de verdad haría falta JavaScript (`HX-Trigger` + `hx-on`).
- El aviso de «sin permiso» no sale **antes** de la redirección: viaja en la URL (`?aviso=permiso`) y lo enseña la
  página de destino.
- Los errores **4xx** (400, 403) htmx no los intercambia por defecto: solo se ven en la pestaña Red. Aquí está bien,
  porque solo llegan si alguien manipula la petición (o, el 403 del token, se arregla solo con `HX-Refresh`).
- Las reglas del juego (`QuizException`) se responden con **200** y la caja `#aviso`, como con Jaxon (que mandaba el
  `alert` en una respuesta normal). Con un 409 o un 422 habría que configurar `responseHandling` en
  `<meta name="htmx-config">` para que htmx los intercambie.

## Ventajas e inconvenientes que se ven en esta tarea

**Ventajas**

- **Nada que instalar**: ni Composer, ni `vendor/`, ni CDN; con Jaxon, sin Internet la página no cargaba
  su JavaScript (`chibi.js` y `jaxon.core.js`).
- **Cero JavaScript propio**: desaparecen tres ficheros y, con ellos, los fallos típicos (escuchar el clic en el
  documento porque los botones llegan después, olvidar `preventDefault`, el `clearInterval`).
- **Un solo código para cada bloque**: la página y las respuestas usan `Pantalla::panel()` / `alumno()`; la página
  llega ya dibujada.
- **La seguridad se ve mejor**: cada punto de entrada empieza con las mismas cuatro comprobaciones (petición, sesión,
  token, datos) para todas sus acciones, y la lista blanca es explícita. Con Jaxon cada método repetía la suya y había
  que acordarse de que cualquier método público de la clase registrada se podía llamar.
- **El sondeo es más barato y más correcto**: casi todas las respuestas son un **204 vacío** (con Jaxon, un JSON casi
  vacío), y como las firmas las envía el navegador, **varias pestañas** funcionan bien (era una ampliación opcional).
- Las peticiones se leen y se repiten fácilmente (formularios y HTML, no un `jxncall` en JSON ni JSON de órdenes) y los
  formularios de acceso y de unirse **funcionan sin JavaScript**.

**Inconvenientes**

- Se envía más HTML que con órdenes pequeñas (un bloque entero en vez de un texto), aunque el sondeo lo compensa con
  creces al contestar 204.
- **Cuidado con los `id`**: el fuera de banda funciona por `id`; si la página y el fragmento no coinciden, no pasa
  nada visible (solo un error en la consola). Por eso hay un comprobador estático de los `id` en las fuentes.
- Hay que conocer bien qué hereda htmx (`hx-swap`, `hx-vals`, `hx-headers`, `hx-disabled-elt`) y sus códigos
  especiales (204, 286, los 4xx que no se intercambian).
- `HX-Request` **no es seguridad**: cualquiera puede enviarla. Solo decide qué se contesta; la sesión, el rol, el
  token y la validación se comprueban siempre.
