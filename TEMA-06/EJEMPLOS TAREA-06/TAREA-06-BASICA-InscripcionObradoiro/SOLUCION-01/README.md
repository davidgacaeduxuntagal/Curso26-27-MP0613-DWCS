# TAREA-06 BÁSICA: Inscripción en el obradoiro de robótica — SOLUCIÓN-01

**Enfoque**: una página PHP (`index.php`) con el formulario de inscripción y la lista de inscritos, un script PHP
que **no devuelve HTML sino JSON** (`comprobar.php`) y un fichero JavaScript (`inscripcion.js`) que repite la
validación en el navegador y pregunta al servidor con `fetch()` mientras se rellena el formulario. Las reglas
(cursos, turnos, plazas, longitudes) están escritas **una sola vez**, en `config.php`, y llegan a JavaScript con
`json_encode()`. La validación que manda es la del servidor: sin JavaScript la aplicación funciona igual.

| Fichero | Qué hace |
|---|---|
| `config.php` | Las reglas: `CURSOS`, `TURNOS` (texto, plazas y cursos que pueden elegirlo), `NOMBRE_MIN`, `NOMBRE_MAX`, `CORREO_MAX`, `CORREO_PATRON` y la ruta del fichero de datos. |
| `funciones.php` | `e()`, `texto()`, `correoValido()`, `validarInscripcion()`, `leerInscripciones()`, `guardarInscripciones()` (con `LOCK_EX`), `inscritosEn()`, `plazasLibres()`, `estaInscrito()` y `erroresDisponibilidad()`. No escriben nada. |
| `index.php` | Formulario pegajoso con atributos HTML5 sacados de `config.php`; al enviarlo (POST) valida, comprueba **otra vez** plazas y correo repetido, guarda y redirige (PRG) con un mensaje flash; con `?turno=jueves` muestra la lista de ese turno. Pasa las reglas a JavaScript en la constante `REGLAS`. |
| `comprobar.php` | Consulta en JSON: `?turno=jueves` → `{"turno":"jueves","plazas":3,"libres":2}`; `?correo=...` → `{"inscrito":true}`; con algo inválido, código 400 y `{"error": "..."}`. Solo lee: no cambia nada. |
| `inscripcion.js` | `setCustomValidity()` para el nombre (sin espacios de más), el curso que no admite el turno, el correo ya inscrito y el turno completo; `fetch()` a `comprobar.php` al cambiar el correo o el turno. |
| `estilos.css` | Estilos propios, sin CDN. |
| `datos/inscripciones-iniciales.json` | 7 inscripciones de ejemplo. La primera vez se copian a `datos/inscripciones.json`, que es el fichero que se va modificando. |

Puntos clave:

- **Una sola definición de las reglas.** El formulario (`minlength`, `maxlength`, `pattern`, las opciones de los
  `<select>`), el servidor (`validarInscripcion()`) y JavaScript (`REGLAS`) usan las mismas constantes. Cambia las
  plazas del jueves en `config.php` y cambian las tres cosas.
- **PHP → JavaScript sin riesgos**: `json_encode($reglas, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS |
  JSON_HEX_QUOT | JSON_THROW_ON_ERROR)` dentro de `<script>`. Fíjate en el código fuente de la página: el `&` de
  "Arduino & sensores" sale como `\u0026`, y un `</script>` en un texto saldría como `\u003C\/script\u003E` y no
  cerraría el script antes de tiempo. La URL de `comprobar.php` va en un atributo `data-comprobar` del formulario
  (JavaScript la lee con `formulario.dataset.comprobar`).
- **El cliente no es de fiar.** Lo que dice el AJAX ("quedan 2 plazas", "correo no inscrito") puede haber cambiado
  cuando se pulsa *Inscribirme* (otra persona se ha inscrito entretanto) y el JavaScript se puede desactivar o
  saltar. Por eso `index.php` vuelve a comprobar todo antes de guardar.
- **Formato del correo**: `type="email"` admite `ana@rodeira` (sin punto), pero `filter_var(...,
  FILTER_VALIDATE_EMAIL)` no; el atributo `pattern` (`CORREO_PATRON`) acerca las dos validaciones. El correo se
  guarda en minúsculas, para que `Ana@Example.com` y `ana@example.com` cuenten como el mismo.
- **El fichero JSON**: se escribe con `file_put_contents(..., LOCK_EX)`. Si al leerlo está vacío o roto,
  `leerInscripciones()` lanza `JsonException` en lugar de devolver una lista vacía (si no, la siguiente inscripción
  borraría todas las demás); la página muestra un mensaje sin detalles técnicos.
- La lista de inscritos **no enseña los correos** (son datos personales). Ojo: `comprobar.php?correo=` permite
  averiguar si un correo está inscrito; en una aplicación real se limitaría (por ejemplo, solo con sesión iniciada).

## Cómo probarla

Desde esta carpeta, `php -S localhost:8000` y abre http://localhost:8000 (o copia la carpeta a `htdocs` de XAMPP).
No necesita base de datos ni Composer. La primera vez se crea `datos/inscripciones.json`; para volver a empezar,
bórralo.

Datos de ejemplo: el **lunes** tiene 2 de 4 plazas ocupadas, el **miércoles** está **completo** (4 de 4) y el
**jueves** (solo Bachillerato) tiene 1 de 3. Correos ya inscritos: `uxia.rial@example.com`,
`brais.lorenzo@example.com`, `sabela.dominguez@example.com`...

Qué probar:

1. Escribe `comprobar.php?turno=jueves` y `comprobar.php?correo=uxia.rial@example.com` en la barra de direcciones:
   eso es lo que recibe JavaScript. Prueba también `comprobar.php?turno=sabado` (400).
2. En el formulario, elige 3.º ESO y el turno del jueves: el navegador no deja enviar ("es solo para: ..."). Escribe
   `uxia.rial@example.com` y sal del campo: "Ese correo ya está inscrito".
3. Desactiva JavaScript (o quita los atributos con F12, o añade `novalidate` al `<form>`) y envía lo mismo: ahora
   es el servidor el que lo rechaza, con los mismos mensajes.
4. Abre dos pestañas con el formulario, inscribe a alguien en la última plaza del jueves en una y luego en la otra:
   la segunda pestaña aún "cree" que queda una plaza, pero el servidor dice que no.

**Herramientas del navegador (F12)**: en la pestaña **Red** (filtro *Fetch/XHR*) verás cada petición a
`comprobar.php` al cambiar el correo o el turno: su URL con los parámetros, el código de estado (200 o 400), la
cabecera `Content-Type: application/json` y la respuesta. En la **Consola** puedes escribir `REGLAS` para ver las
reglas que llegaron de PHP, o `document.querySelector('#turno').validationMessage` para ver el mensaje de
`setCustomValidity()`.

**Con el depurador** (Xdebug 3 + Visual Studio Code, configuración *Listen for Xdebug*): pon un punto de ruptura en
la línea `$errores = erroresDisponibilidad($datos, $inscripciones);` de `index.php` y mira `$datos` (ya limpio) y
`$inscripciones`; pon otro en `responder(200, $respuesta);` de `comprobar.php` y cambia el turno en el formulario:
verás que cada `fetch()` es una petición nueva al servidor. El JavaScript se depura en el navegador (pestaña
*Fuentes*, punto de ruptura dentro de `comprobarEnServidor()`).

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar: lo que aún no está hecho no
aparece o tiene un valor provisional.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (funciones con su firma, partes de cada página) y el esqueleto HTML del formulario, sin código PHP ni JavaScript. |
| paso2 | Las reglas en `config.php`, `e()`, `texto()`, `correoValido()` y `validarInscripcion()`; el formulario con las opciones de `CURSOS` y `TURNOS`, pegajoso, con los atributos HTML5 sacados de las constantes y los errores del servidor debajo de cada campo. Con datos correctos solo dice "Los datos son correctos" (todavía no se guarda nada). |
| paso3 | El fichero JSON: leer (copiando las inscripciones de ejemplo la primera vez), comprobar otra vez plazas y correo repetido, guardar con `LOCK_EX`, PRG con mensaje flash en la sesión, plazas en las opciones del turno, lista de inscritos de un turno (`?turno=`) y `comprobar.php`, que responde JSON con su `Content-Type` y códigos 200 / 400. |
| **paso4 (último)** | **Solución completa.** JavaScript: las reglas pasan a la página con `json_encode` y `JSON_HEX_*`, la URL de `comprobar.php` en `data-comprobar`, `inscripcion.js` con `setCustomValidity()` y la comprobación AJAX con `fetch()` / `await`. |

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
   - paso1 → paso2 en `config.php` e `index.php`: las constantes que se convierten en `minlength`, `maxlength` y
     `pattern`; y en `funciones.php`, por qué `texto()` comprueba `is_string()` (`nombre[]=x`);
   - paso2 → paso3 en `index.php`: la segunda comprobación (`erroresDisponibilidad()`) justo antes de guardar y
     el `header('Location: ...')` seguido de `exit`; y `comprobar.php` entero: una "página" que es solo JSON;
   - paso3 → paso4 en `inscripcion.js`: `setCustomValidity('')` = válido, por qué se borra `correoInscrito` en
     cuanto se escribe, y el `try` / `catch` que, si falla el AJAX, **no** bloquea el envío.

## Para saber más

- `file_put_contents(..., LOCK_EX)` bloquea solo la escritura. Entre leer el fichero, comprobar las plazas y
  guardar, otra petición podría colarse. Para cerrar ese hueco se bloquea toda la operación: `fopen($f, 'c+')`,
  `flock($fp, LOCK_EX)`, leer, comprobar, `ftruncate()`, escribir y `flock($fp, LOCK_UN)`. Con una base de datos,
  una transacción.
- `fetch()` no da error con un 400 o un 500: la promesa solo falla si no hay respuesta (red caída). Por eso se
  comprueba `respuesta.ok`.
