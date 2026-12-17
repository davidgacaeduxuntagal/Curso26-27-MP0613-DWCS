# TAREA-06 (nivel BÁSICO): Aforo de la terraza del Bar Baio

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

## Caso práctico

En verano, la terraza del **Bar Baio** tiene licencia para **40 personas** y el Concello hace inspecciones. Los
viernes por la noche trabajan cuatro camareros (Uxía, Brais, Antía y Xoán) y nadie sabe nunca cuánta gente hay
sentada: uno cuenta con los dedos, otro apunta en una servilleta... y los grupos siguen llegando.

El dueño le pide a **BK Programación** algo muy sencillo para el móvil de cada camarero: un contador de la terraza
con dos botones, «Entra un grupo» y «Sale un grupo», que avise cuando no caben más. **María** diseña la pantalla y
**Carlos** la programa.

—Ojo, que el contador es **el mismo para los cuatro** —le recuerda **Juan**—. Si lo guardas en la sesión, cada
móvil tendrá su propia terraza. Tiene que ir en el servidor, en un fichero, y con **bloqueo**: si Uxía y Brais
pulsan a la vez, no se puede perder ninguna de las dos entradas. Y nada de recargar la página en cada pulsación:
con **Jaxon** registras unas funciones de PHP y los botones las llaman por AJAX; la respuesta ya cambia el número,
el color y la lista de movimientos.

## Enunciado

Programa en PHP una página que controle el aforo de la terraza. Los botones llaman por AJAX a **funciones de PHP
registradas con Jaxon 5** (`Jaxon::CALLABLE_FUNCTION`), que responden con órdenes para cambiar la página sin
recargarla.

Restricciones:

- **Jaxon 5** instalado con **Composer** (`"jaxon-php/jaxon-core": "^5.0"`); se entrega `composer.json` y
  `composer.lock`, **nunca** `vendor/`. Funciones, no clases.
- **Sin base de datos y sin sesiones**: el estado (ocupación y últimos movimientos) se guarda en un **fichero JSON**
  del servidor, fuera de la carpeta pública, con bloqueos `flock()` / `LOCK_EX`.
- La página de entrada es `public/index.php`; el código PHP va en `src/` y el JavaScript propio en
  `public/aforo.js` (sin librerías, salvo la de Jaxon). Estilos en un `estilos.css` propio, sin CDN.
- La página se ve **sin errores aunque JavaScript no se ejecute**: entonces muestra el estado actual.

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `src/config.php` | Constantes: aforo, tamaño máximo de un grupo, movimientos que se guardan, umbrales del semáforo, camareros y ruta del fichero. |
| `src/estado.php` | `e()`, leer y guardar el estado (con bloqueos), porcentaje, semáforo y el HTML de un movimiento y del historial. |
| `src/ajax.php` | Las funciones que llama el navegador: `actualizar()`, `reiniciar()`, `entrarGrupo()`, `salirGrupo()`. |
| `public/index.php` | Registro de Jaxon, `processRequest()` y la página. |
| `public/aforo.js` | Los escuchadores de los botones. |
| `public/estilos.css` | Los estilos (para el móvil). |
| `datos/` | Aquí se crea `terraza.json`. |

### Bloque 1: el estado y la página sin AJAX

- **R1. Configuración.** En `src/config.php`: `AFORO` = 40, `MAX_GRUPO` = 12, `MAX_MOVIMIENTOS` = 10,
  `UMBRAL_AMBAR` = 70 y `UMBRAL_ROJO` = 90 (porcentajes), `CAMAREROS` = Uxía, Brais, Antía y Xoán, y la ruta del
  fichero `datos/terraza.json` (con `__DIR__`). Zona horaria `Europe/Madrid`. Cambiar el aforo no obliga a tocar
  nada más.
- **R2. El fichero del estado.** Un JSON con la ocupación y los últimos movimientos, del más reciente al más
  antiguo:

  ```json
  {"ocupacion": 16, "movimientos": [{"hora": "21:35", "camarero": "Uxía", "tipo": "entra", "personas": 4, "ocupacion": 16}]}
  ```

  Si el fichero no existe (todavía no se ha guardado nada) o está vacío o estropeado, la terraza está vacía y sin
  movimientos (sin avisos de PHP). Para leerlo, `flock()` con `LOCK_SH`.
- **R3. La página.** `public/index.php` muestra, con los datos del fichero:
  - un **panel** con la ocupación (`16 / 40`), las plazas libres, el porcentaje ocupado (redondeado) y la hora de
    los datos; el panel lleva la clase `verde` (menos del 70 %), `ambar` (del 70 % al 89 %) o `rojo` (90 % o más),
    que en el CSS le dan el color de un **semáforo**;
  - un formulario con una lista de camareros (primera opción vacía), el número de personas del grupo
    (`<input type="number">` de 1 a `MAX_GRUPO`, por defecto 2) y los botones **Entra un grupo de N** y **Sale un
    grupo de N**;
  - los botones **Actualizar** y **Reiniciar**;
  - los **últimos movimientos** en una lista (`<li>` con la hora, el camarero, «entra/sale un grupo de N» y la
    ocupación después: `→ 16/40`) o, si no hay, «Todavía no hay movimientos.».

  Todos los elementos que va a cambiar Jaxon tienen `id`.

### Bloque 2: las primeras funciones con Jaxon

- **R4. Jaxon.** `public/index.php` carga `vendor/autoload.php`, registra las funciones con
  `Jaxon::CALLABLE_FUNCTION` y, **antes de escribir nada**, si `canProcessRequest()`, llama a `processRequest()`.
  Al final de la página, `getJs()` y `getScript()` (y `getCss()` en la cabecera). Las funciones no devuelven
  nada (`: void`): añaden sus órdenes a la respuesta de la petición, `jaxon()->getResponse()`. Una petición de
  Jaxon manipulada (una función que no está registrada, argumentos mal formados) responde `400` con «Petición no
  válida.», sin mensajes técnicos.
- **R5. Actualizar.** La función `actualizar()` lee el fichero y responde con órdenes `assign` para el número, las
  plazas libres, el porcentaje, la hora y la **clase del panel** (`className`), y con el historial entero (`html`).
  Sirve para ver lo que han hecho los otros camareros.
- **R6. Reiniciar.** `reiniciar()` (al empezar el turno; el navegador pide confirmación antes de llamarla) guarda
  el estado inicial con `LOCK_EX`, pone el panel a 0 y vacía el historial (`clear`).

### Bloque 3: entrar y salir

- **R7. Entra / sale un grupo.** `entrarGrupo($camarero, $personas)` y `salirGrupo($camarero, $personas)` se
  llaman con el camarero elegido y el valor del campo de personas. **Validan en el servidor** todo lo que reciben:

  | Caso | Respuesta (`alert`) |
  |---|---|
  | El camarero no es uno de la lista (`Pepe`, `uxía`, vacío, un número, un array, falta) | Elige quién eres en la lista de camareros. |
  | Las personas no son un entero de 1 a 12 (`0`, `13`, `abc`, `4.5`, vacío, `true`, `null`, un array, falta) | El grupo tiene que ser de 1 a 12 personas. |
  | Entran más de las plazas libres | No hay sitio para un grupo de 5: quedan 4 plazas libres. |
  | Salen más de las que hay | No pueden salir 5 personas: en la terraza hay 4. |

  En los dos últimos casos la respuesta también pone el panel al día (quizá otro camarero lo había cambiado). Si
  todo es correcto, se suma o se resta, se guarda el movimiento (solo los 10 más recientes) y la respuesta pone el
  panel al día (`assign`, también el color), **añade el movimiento al principio** de la lista (`prepend`) y llama
  (`call`) a una función de JavaScript que deja en la página solo los 10 primeros.
- **R8. Sin perder movimientos.** Leer la ocupación, comprobarla y guardarla se hace con el fichero **abierto y
  bloqueado en exclusiva** todo el tiempo (`fopen(..., 'c+')`, `flock(LOCK_EX)`, `ftruncate`, `fwrite`,
  `flock(LOCK_UN)`): si dos camareros pulsan a la vez, el segundo espera y lee el cambio del primero.
- **R9. JavaScript.** En `public/aforo.js`: los escuchadores de los cuatro botones (`addEventListener`), la
  confirmación de «Reiniciar», la validación del formulario en el navegador antes de llamar a Jaxon
  (`reportValidity()`; se repite en el servidor) y el número de los botones, que sigue al campo de personas
  («Entra un grupo de 4»).

### Pistas

- En JavaScript, la función registrada `entrarGrupo` se llama `jaxon_entrarGrupo(...)`. Busca
  `jaxon_entrarGrupo = ` en el código fuente de la página para comprobar que está registrada.
- En cada función, `$respuesta = jaxon()->getResponse();` y después `$respuesta->assign(...)`, `->alert(...)`...;
  sin `return` (para acabar antes, después de un `alert`, basta con `return;`).
- Los argumentos viajan en JSON y llegan con su tipo de JavaScript: el `.value` de un `<input>` llega a PHP como
  string (`'4'`), un número como `int` (o `float`), y desde la consola del navegador se puede mandar cualquier cosa
  (`jaxon_entrarGrupo('Uxía', ['4'])`).
  Declara los parámetros sin tipo (o `mixed`), dales un valor por defecto (`= null`, para que no falle si falta uno)
  y valida con `is_string()`, `filter_var(..., FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]])`
  e `in_array(..., true)`.
- `assign()` pide un string: con `declare(strict_types=1)`, convierte los números con `(string)`.
- `$respuesta->assign('panel', 'className', 'panel ambar')` cambia la clase entera del elemento.
- Escapa con `htmlspecialchars()` también el HTML que se manda para meterlo en la página.
- Para que «Todavía no hay movimientos.» desaparezca solo cuando haya movimientos, sin JavaScript:
  `<ol id="historial"></ol><p class="vacio">...</p>` y en el CSS `#historial:not(:empty) + .vacio { display: none; }`
  (sin espacios dentro de `<ol>` si está vacía).
- `json_decode($json, true, 512, JSON_THROW_ON_ERROR)` dentro de un `try`/`catch (JsonException)`: un fichero vacío
  o estropeado no debe dar avisos.
- **F12 → Red**: cada botón hace un POST con un solo campo, `jxncall`, con la llamada en JSON
  (`{"type":"func","name":"entrarGrupo","args":["Uxía","4"]}`); la respuesta es un JSON `{"jxn":{"commands":[...]}}`
  con las órdenes (`"name":"node.assign"`, `"node.prepend"`, `"dialog.alert.show"`...). Abre la página en dos
  navegadores para probar el estado compartido.

### Ampliaciones opcionales

- Actualizar solo cada 30 segundos con `setInterval` (y solo si la pestaña está visible).
- Recordar el camarero elegido en el navegador (`localStorage`).
- Botones rápidos «+1», «+2», «+4» para los grupos más habituales.
- Separar la atención de las peticiones en un `ajax.php` con la opción `core.request.uri`.
- Registrar en otro fichero el histórico completo del día (una línea JSON por movimiento) y mostrar el máximo de
  ocupación de la noche.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Composer y Jaxon: `composer.json`, registro de funciones, `processRequest()` antes de la salida, `getJs()`/`getScript()` y respuesta 400 a las peticiones manipuladas (R4). | 1,50 |
| 2. Configuración en constantes y estado en el fichero JSON fuera de `public/`, leído con `LOCK_SH` y sin avisos si no existe o está estropeado (R1, R2). | 1,25 |
| 3. Página sin AJAX: panel con ocupación, libres, porcentaje y semáforo; formulario y últimos movimientos (R3). | 1,25 |
| 4. `actualizar()` y `reiniciar()` con `assign` (también de la clase), `html` y `clear` (R5, R6). | 1,25 |
| 5. Validación en el servidor del camarero y de las personas, con los mensajes pedidos y sin avisos de PHP con ningún tipo (R7). | 1,50 |
| 6. Entradas y salidas: aforo y ocupación comprobados, movimiento guardado (máximo 10), `prepend` y `call` (R7). | 1,25 |
| 7. Leer, comprobar y guardar con el mismo bloqueo exclusivo (R8). | 1,00 |
| 8. JavaScript: escuchadores, confirmación, `reportValidity()` y el número de los botones (R9). | 0,50 |
| 9. Seguridad (escapar también el HTML de las respuestas), comentarios y presentación en el móvil. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 4 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO y el esqueleto HTML), `paso2` (el
estado en el fichero JSON y la página sin AJAX), `paso3` (Jaxon con `actualizar()` y `reiniciar()`) y `paso4`
(entrar y salir con validación y bloqueo = solución completa). Instala las dependencias con `composer install` y
arráncala con `php -S localhost:8000 -t public`. Pon un punto de ruptura en `moverGrupo()` y pulsa «Entra» desde
dos navegadores: verás cómo el segundo espera en `flock()`.
