# TAREA-06 (nivel BÁSICO): Inscripción en el obradoiro de robótica

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

## Caso práctico

Para la Semana de la Ciencia, el departamento de Tecnología del IES de Rodeira organiza un **obradoiro de
robótica** por las tardes: tres turnos con muy pocas plazas, porque solo hay ocho kits de Arduino. El año pasado la
inscripción se hizo con un formulario de papel en la conserjería y acabó en desastre: gente apuntada en dos
turnos, alumnado de ESO en el turno avanzado y más nombres que plazas.

**Carlos**, de BK Programación, se ofrece a hacerles una página de inscripción. **María** le avisa:

—Que el formulario te diga los errores **antes** de enviarlo, y que mientras lo rellenas te diga si ese correo ya
está apuntado y cuántas plazas quedan en el turno. Eso es JavaScript y una petición AJAX a un PHP que conteste en
JSON.

—Sí, pero la validación que manda es la del **servidor** —añade **Juan**—. El JavaScript se puede desactivar, y
entre que el AJAX te dice "queda una plaza" y pulsas *Inscribirme*, alguien te la puede quitar. Y no escribas las
reglas dos veces: defínelas en PHP y pásaselas a JavaScript con `json_encode`.

## Enunciado

Programa en PHP y JavaScript la inscripción en el obradoiro. Restricciones:

- **Sin base de datos y sin Composer**: las reglas son constantes de `config.php` y las inscripciones se guardan en
  un fichero JSON.
- La aplicación **funciona entera sin JavaScript**: el JavaScript solo ayuda a rellenar el formulario.
- AJAX "a mano": `fetch()` con `async` / `await` (sin librerías). JavaScript en un fichero `.js` propio.
- Estilos en un `estilos.css` propio (sin CDN).

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `config.php` | Las reglas: cursos, turnos (texto, plazas, cursos que lo pueden elegir), longitudes y la ruta del fichero de datos. |
| `funciones.php` | `e()`, la validación de una inscripción, leer y guardar el fichero JSON, plazas libres, correo ya inscrito... |
| `index.php` | Formulario de inscripción y lista de inscritos de un turno. |
| `comprobar.php` | Responde en JSON si un correo ya está inscrito y cuántas plazas quedan en un turno. |
| `inscripcion.js` | Validación en el navegador y comprobación AJAX. |
| `datos/inscripciones-iniciales.json` | Inscripciones de ejemplo (se dan hechas). |
| `estilos.css` | Los estilos. |

### Bloque 1: las reglas y el formulario

- **R1. Reglas en `config.php`.** Constantes con:

  | Turno (clave) | Texto | Plazas | Cursos que pueden elegirlo |
  |---|---|---:|---|
  | `lunes` | Lunes, 16:30-18:00 (iniciación) | 4 | 3.º ESO, 4.º ESO |
  | `miercoles` | Miércoles, 16:30-18:00 (iniciación) | 4 | todos |
  | `jueves` | Jueves, 16:30-18:30 (avanzado: Arduino & sensores) | 3 | 1.º Bachillerato, 2.º Bachillerato |

  Cursos (clave → texto): `3ESO` → 3.º ESO, `4ESO` → 4.º ESO, `1BAC` → 1.º Bachillerato, `2BAC` → 2.º
  Bachillerato. El nombre tiene entre **3 y 60 caracteres** y el correo, **como mucho 100**. Cambiar un número o un
  curso en `config.php` debe bastar para cambiarlo en el formulario, en el servidor y en JavaScript.
- **R2. Formulario.** `index.php` muestra un formulario POST con *Nombre y apellidos*, *Correo electrónico* y dos
  `<select>` (*Curso* y *Turno*) cuyas opciones salen de las constantes. Lleva los atributos HTML5 que
  correspondan, con los valores de `config.php`: `required`, `minlength`, `maxlength`, `type="email"` y un
  `pattern` para el correo (`type="email"` admite `ana@rodeira`, sin punto; `filter_var` no). Es **pegajoso**: si
  hay errores, vuelve con lo que se escribió y cada error debajo de su campo.
- **R3. Validación en el servidor.** Aunque el navegador ya lo compruebe, el servidor valida todo (también si llega
  un array, como `nombre[]=x`, o un texto que no es UTF-8 válido), sin avisos de PHP:

  | Caso | Mensaje |
  |---|---|
  | Nombre con menos de 3 o más de 60 caracteres (sin contar los espacios de los lados; varios espacios seguidos cuentan como uno) | Escribe tu nombre y apellidos (entre 3 y 60 caracteres). |
  | Correo vacío, no válido según `filter_var` o con más de 100 caracteres | Escribe un correo electrónico válido (como mucho 100 caracteres). |
  | Curso que no está en la lista | Elige tu curso de la lista. |
  | Turno que no está en la lista | Elige un turno de la lista. |
  | El turno no admite ese curso | El turno «Jueves, 16:30-18:30 (avanzado: Arduino & sensores)» es solo para: 1.º Bachillerato, 2.º Bachillerato. |

### Bloque 2: guardar y listar

- **R4. Fichero de inscripciones.** Las inscripciones se guardan en `datos/inscripciones.json` como una lista de
  objetos `{"nombre", "correo", "curso", "turno", "fecha"}`. Si el fichero no existe, se crea copiando
  `datos/inscripciones-iniciales.json`. Se escribe con `file_put_contents(..., LOCK_EX)`; se lee con
  `json_decode(..., JSON_THROW_ON_ERROR)`, y si está roto la página muestra un mensaje sin detalles técnicos (un
  fichero roto **no** es una lista vacía). El nombre se guarda sin espacios de más y el correo, en minúsculas.
- **R5. Plazas y correo repetido, en el servidor.** Si los datos son válidos, antes de guardar se comprueba **otra
  vez** con el fichero: "Ese correo ya está inscrito en el obradoiro: solo se puede elegir un turno." (cada
  persona, un turno; `Ana@Example.com` = `ana@example.com`) y "No quedan plazas en el turno «...».".
- **R6. PRG, mensaje y lista.** Si se guarda, se deja en la sesión el mensaje "Inscripción hecha: Lois Pereira
  Souto, en el turno «...»." y se redirige (`header('Location: ...')` + `exit`) a `index.php?turno=clave`, que
  muestra el mensaje **una sola vez**. La página enseña cada turno con sus plazas ocupadas ("2 de 4 plazas
  ocupadas") y un enlace a su lista, y con `?turno=clave` la tabla de inscritos de ese turno (número, nombre y
  curso, por orden de inscripción; **sin los correos**). Un `?turno=` que no existe no da errores. Las opciones del
  `<select>` de turnos dicen cuántas plazas quedan ("— quedan 2 plazas", "— queda 1 plaza", "— completo").

### Bloque 3: AJAX y JavaScript

- **R7. `comprobar.php` responde JSON.** Solo consulta (no cambia nada) y lee los parámetros de la URL; responde
  con `Content-Type: application/json; charset=utf-8`:

  | Petición | Código | Respuesta |
  |---|---:|---|
  | `comprobar.php?turno=jueves` | 200 | `{"turno":"jueves","plazas":3,"libres":2}` |
  | `comprobar.php?correo=Uxia.Rial@Example.com` | 200 | `{"inscrito":true}` |
  | `comprobar.php?turno=miercoles&correo=uxia.rial@example.com` | 200 | `{"turno":"miercoles","plazas":4,"libres":0,"inscrito":true}` |
  | sin parámetros (o los datos en un POST) | 400 | `{"error":"Indica un turno o un correo."}` |
  | turno que no existe, vacío o `turno[]=lunes` | 400 | `{"error":"Ese turno no existe."}` |
  | correo vacío, no válido, de más de 100 caracteres o `correo[]=...` | 400 | `{"error":"El correo no es válido."}` |
  | el fichero de datos está roto | 500 | `{"error":"Ahora mismo no se pueden consultar las inscripciones."}` |
- **R8. Reglas para JavaScript.** `index.php` pasa las reglas de `config.php` a la página en una constante
  `REGLAS` con `json_encode(..., JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT |
  JSON_THROW_ON_ERROR)` dentro de un `<script>`, y la URL de `comprobar.php` en un atributo `data-comprobar` del
  formulario.
- **R9. Validación en el navegador.** `inscripcion.js` repite con `setCustomValidity()` las reglas que HTML5 no
  sabe expresar, con los mismos mensajes que el servidor: el nombre sin espacios de más, el turno que no admite el
  curso elegido, el correo ya inscrito y el turno completo. Mientras un campo tenga un mensaje, el navegador no
  deja enviar el formulario.
- **R10. Comprobación AJAX.** Al cambiar el correo (si su formato es válido) o el turno, `inscripcion.js` llama con
  `fetch()` a `comprobar.php`, comprueba `respuesta.ok` y escribe con `textContent` "Quedan 2 de 3 plazas.",
  "Este turno está completo.", "Ese correo ya está inscrito." o "Correo no inscrito todavía.". Si la petición
  falla, avisa sin bloquear el envío (el servidor lo comprobará al guardar).

### Pistas

- `is_string($v) ? trim($v) : ''` convierte cualquier cosa que llegue (también un array) en una cadena segura.
- `mb_strlen()` cuenta caracteres ("Uxía" tiene 4); `strlen()`, bytes (5). `preg_replace('/\s+/u', ' ', $t)`
  junta los espacios; con un texto que no es UTF-8 válido devuelve `null`.
- `array_column($lista, 'correo')` saca todos los correos; `array_filter()` se queda con los de un turno.
- En `comprobar.php`: `header('Content-Type: application/json; charset=utf-8')`, `http_response_code(400)`,
  `echo json_encode([...])` y `exit`. Pruébalo escribiendo la URL en el navegador antes de usarlo desde JavaScript.
- En JavaScript, `campo.setCustomValidity('mensaje')` marca el campo como no válido y `setCustomValidity('')` lo
  vuelve a dar por bueno. `campo.validity.valid` dice si un campo cumple sus atributos.
- `new URLSearchParams({turno: 'jueves'})` construye la query string con la codificación correcta.
- `fetch()` no lanza un error con un 400 o un 500: mira `respuesta.ok`.
- Para probar la validación del servidor, desactiva JavaScript, quita los atributos con F12 o añade `novalidate`
  al `<form>`. En la pestaña **Red** (filtro *Fetch/XHR*) verás las peticiones a `comprobar.php` y sus respuestas.

### Ampliaciones opcionales

- Bloquear toda la operación leer-comprobar-guardar con `flock()` (dos inscripciones a la vez en la última plaza).
- Lista de espera cuando un turno está completo.
- Que cada inscrito reciba un código para anular su inscripción (formulario POST con el código).
- Esperar a que se deje de escribir (`setTimeout` / `clearTimeout`) para comprobar el correo mientras se escribe,
  en lugar de al salir del campo.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Reglas en constantes de `config.php`; formulario con las opciones y los atributos HTML5 sacados de ellas, pegajoso, con el error de cada campo (R1, R2). | 1,25 |
| 2. Validación en el servidor con los mensajes pedidos, sin avisos con entradas manipuladas (R3). | 1,50 |
| 3. Fichero JSON: crear desde las inscripciones de ejemplo, leer con `JSON_THROW_ON_ERROR`, guardar con `LOCK_EX`, nombre y correo normalizados (R4). | 1,00 |
| 4. Plazas y correo repetido comprobados de nuevo en el servidor antes de guardar (R5). | 1,25 |
| 5. PRG con mensaje flash, plazas de cada turno y lista de inscritos sin correos (R6). | 1,00 |
| 6. `comprobar.php`: JSON con su `Content-Type`, códigos 200 / 400 / 500 y validación de los parámetros (R7). | 1,50 |
| 7. Reglas pasadas a JavaScript con `json_encode` y `JSON_HEX_*`, URL en `data-*` (R8). | 0,50 |
| 8. Validación en el navegador con `setCustomValidity()` y los mismos mensajes (R9). | 0,75 |
| 9. Comprobación AJAX con `fetch()`, `respuesta.ok` y `textContent`, sin bloquear si falla (R10). | 0,75 |
| 10. Seguridad (`htmlspecialchars` en toda salida), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 4 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO y el esqueleto HTML), `paso2` (reglas,
formulario y validación en el servidor), `paso3` (fichero JSON, PRG, lista de inscritos y `comprobar.php`) y
`paso4` (JavaScript: reglas con `json_encode`, `setCustomValidity` y `fetch` = solución completa). Abre la pestaña
**Red** de las herramientas del navegador mientras cambias el turno, y pon un punto de ruptura en `comprobar.php`
para ver que cada `fetch()` es una petición nueva al servidor.
