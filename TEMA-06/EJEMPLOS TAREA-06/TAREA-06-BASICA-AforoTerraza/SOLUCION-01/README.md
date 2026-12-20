# TAREA-06 BÁSICA: Aforo de la terraza del Bar Baio — SOLUCIÓN-01

**Enfoque**: una sola página (`public/index.php`) que, en una visita normal, dibuja el estado de la terraza leído
de un fichero JSON y, si la petición la hace Jaxon, ejecuta una de las **funciones PHP registradas** con
`Jaxon::CALLABLE_FUNCTION` (Jaxon 5) y responde con órdenes para cambiar la página (`assign`, `prepend`, `clear`,
`alert`, `call`...). El estado lo **comparten todos los camareros**, así que no puede ir en la sesión (cada navegador tiene la
suya): se guarda en `datos/terraza.json`, **fuera de `public/`**, con bloqueos (`flock`).

| Fichero | Qué hace |
|---|---|
| `composer.json` / `composer.lock` | La dependencia `jaxon-php/jaxon-core` ^5.0 (`vendor/` no se entrega: `composer install`). |
| `src/config.php` | Constantes: `AFORO` (40), `MAX_GRUPO` (12), `MAX_MOVIMIENTOS` (10), umbrales del semáforo (70 % y 90 %), `CAMAREROS` y `FICHERO_ESTADO`. |
| `src/estado.php` | `e()`; el estado: `estadoInicial()`, `decodificarEstado()`, `leerEstado()` (`LOCK_SH`), `guardarEstado()` (`file_put_contents` con `LOCK_EX`), y `abrirParaCambiar()` / `leerAbierto()` / `guardarAbierto()` / `cerrar()` (leer, cambiar y guardar con el **mismo** bloqueo exclusivo); el HTML que se repite: `porcentaje()`, `semaforo()`, `htmlMovimiento()`, `htmlHistorial()`. |
| `src/ajax.php` | Las funciones que llama el navegador (`: void`: escriben las órdenes en `jaxon()->getResponse()`): `actualizar()`, `reiniciar()`, `entrarGrupo($camarero, $personas)` y `salirGrupo(...)` (las dos con `moverGrupo()`), más `pintarEstado()`, `validarCamarero()` y `validarPersonas()`, que **no** se registran (no se pueden llamar desde fuera). |
| `public/index.php` | Registra las funciones, atiende las peticiones de Jaxon **antes de escribir nada** (`canProcessRequest()` / `processRequest()`) y, si no, dibuja la página: panel, formulario del grupo, botones y últimos movimientos. Al final, `getJs()` y `getScript()`. |
| `public/aforo.js` | Los escuchadores de los botones (`jaxon_actualizar()`, `jaxon_reiniciar()`, `jaxon_entrarGrupo(...)`...), la validación HTML5 con `reportValidity()` antes de llamar y `recortarHistorial()`, que llama el servidor con `call`. |
| `public/estilos.css` | Estilos propios (móvil primero); las clases `verde`, `ambar` y `rojo` del semáforo. |
| `datos/` | Aquí la aplicación crea `terraza.json` al guardar por primera vez (está en `.gitignore`). |

Puntos clave:

- **El orden de Jaxon**: cargar la librería, registrar, `canProcessRequest()` + `processRequest()` antes de
  cualquier salida (responde con JSON y termina) y, al final del HTML, `getJs()` + `getScript()`. Una petición
  manipulada (una función no registrada como `pintarEstado`, unos `args` que no son una lista) hace que Jaxon
  lance una excepción: se registra con `error_log()` y se responde `400 Petición no válida.`, sin mensajes técnicos.
- **Las funciones no devuelven la respuesta**: son `: void` y añaden sus órdenes a la respuesta de la petición,
  `jaxon()->getResponse()`, que `processRequest()` envía al terminar. Por eso `moverGrupo()` acaba con un simple
  `return;` después de un `alert`, y `entrarGrupo()` y `salirGrupo()` solo la llaman.
- **Todo lo que llega a una función de Jaxon viene del cliente.** Los argumentos viajan en JSON y llegan con su
  tipo de JavaScript: el `.value` de un `<input>` llega como string (`'4'`), un número como `int` (o `float`, `2.5`)
  y desde la consola cualquiera puede mandar un array, un objeto (llega como array asociativo), `true` o `null`. `validarPersonas()` solo acepta textos y enteros de 1 a 12 (`filter_var` con
  `min_range`/`max_range`); `validarCamarero()`, uno de la lista (`in_array(..., true)`). Las funciones registradas
  tienen **valores por defecto** en sus parámetros: si falta un argumento no hay `ArgumentCountError`.
- **`assign()` pide un string**: con `declare(strict_types=1)`, `assign('ocupacion', 'innerHTML', 4)` sería un
  `TypeError`; por eso `(string) $ocupacion`.
- **El semáforo es una clase CSS**: `assign('panel', 'className', 'panel ambar')`.
- **Leer, cambiar y guardar con el mismo bloqueo** (`moverGrupo()`): se abre el fichero con `fopen(..., 'c+')`, se
  bloquea con `flock(LOCK_EX)` y no se suelta hasta haber guardado. Con `leerEstado()` + `guardarEstado()`, dos
  camareros que pulsan a la vez podrían leer los dos 16 y guardar 20 y 22: se perdería una entrada.
  `reiniciar()` sí puede usar `guardarEstado()`: no depende de lo que había.
- **El historial**: el movimiento nuevo se pone al principio con `prepend` y `call('recortarHistorial', 10)` deja
  en la página solo los 10 primeros; el fichero también guarda solo 10 (`array_slice`). «Actualizar» lo sustituye
  entero (`html`), con lo que hayan hecho los demás camareros, y «Reiniciar» lo vacía (`clear`). El texto
  "Todavía no hay movimientos." se ve solo con la lista vacía (`#historial:not(:empty) + .vacio` en el CSS).
- **Sin JavaScript** la página muestra el estado actual (lo dibuja PHP) y un aviso `<noscript>`.

## Cómo instalarla y probarla

Desde esta carpeta:

```bash
composer install
php -S localhost:8000 -t public
```

y abre http://localhost:8000 (con `-t public` el fichero `datos/terraza.json` no se puede pedir desde el
navegador). En XAMPP, copia la carpeta a `htdocs` y abre `http://localhost/<carpeta>/public/`. No necesita base de
datos ni usuarios: elige un camarero (Uxía, Brais, Antía o Xoán) en la lista. La librería JavaScript de Jaxon
(`chibi.js` y `jaxon.core.js`, de jaxon-js 5) la carga `getJs()` desde jsDelivr, así que el navegador necesita
conexión a Internet.

Para ver el estado compartido, abre la página en **dos navegadores** (o en el ordenador y en el móvil, con
`php -S 0.0.0.0:8000 -t public` y la IP del ordenador): mete un grupo en uno y pulsa «Actualizar» en el otro.

**Herramientas del navegador (F12)**:

- *Red*: cada botón hace un `POST` a `index.php` con un solo campo, `jxncall`, que lleva la llamada en JSON:
  `{"type":"func","name":"entrarGrupo","args":["Uxía","4"]}` (el `"4"` va entre comillas: es el `.value` del
  campo). La respuesta es un JSON `{"jxn":{"commands":[...]}}` con una orden por elemento, por ejemplo
  `{"name":"node.assign","args":{"id":"ocupacion","attr":"innerHTML","value":"4"}}`; las demás se llaman
  `node.prepend`, `node.clear`, `dialog.alert.show` (alert) y `script.exec.call` (call). PHP escribe `Uxía` como
  `Ux\u00eda` y la barra `/` como `\/`.
- *Consola*: prueba a saltarte la validación del navegador con `jaxon_entrarGrupo('Uxía', 50)`,
  `jaxon_entrarGrupo('Pepe', '2')` o `jaxon_entrarGrupo('Uxía', ['4'])`: el servidor lo rechaza con un `alert`.
  `jaxon_pintarEstado` no existe: solo se pueden llamar las funciones registradas (y si alguien manda a mano un
  `jxncall` con `"name":"pintarEstado"`, la respuesta es `400 Petición no válida.`).

**Con el depurador** (Xdebug 3 + Visual Studio Code, *Listen for Xdebug*): pon un punto de ruptura en
`$estado = leerAbierto($fichero);` de `moverGrupo()` y pulsa «Entra» en dos navegadores: el segundo se queda
esperando en `flock()` hasta que continúas el primero, y después lee ya su cambio. Mira también qué tipo tiene
`$personas` (string o int) según cómo se llame a la función.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa tal como queda
al terminar cada paso. Todos los pasos se pueden ejecutar (desde el paso 3 hace falta `composer install` en la
carpeta del paso).

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: los TODO de cada fichero (funciones con su firma) y el esqueleto HTML con valores fijos, sin código PHP. |
| paso2 | El estado en el fichero JSON: `config.php`, `e()`, `leerEstado()` con `LOCK_SH` (si no existe el fichero, la terraza está vacía), el porcentaje, el semáforo y el HTML del historial. La página ya muestra el estado real **sin JavaScript**; los botones todavía no hacen nada. |
| paso3 | Jaxon: `composer`, registrar `actualizar()` y `reiniciar()` (sin argumentos, `: void`), `processRequest()` antes de la salida (con el `try`/`catch` de las peticiones manipuladas), `getCss()`/`getJs()`/`getScript()`, `jaxon()->getResponse()` y `pintarEstado()` con `assign` (también de la clase del panel), `html` y `clear`; `guardarEstado()` con `LOCK_EX`; los dos botones en `aforo.js`. |
| **paso4 (último)** | **Solución completa.** `entrarGrupo()` y `salirGrupo()`: validar el camarero y las personas, leer-comprobar-guardar con el fichero bloqueado, `alert` si no caben o si salen más de los que hay, `prepend` del movimiento y `call('recortarHistorial')`; en `aforo.js`, `reportValidity()` y el número de los botones. |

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
   - paso2 → paso3 en `public/index.php`: dónde va `processRequest()` (¿qué pasa si se pone después del
     `<!DOCTYPE html>`?) y qué crea `getScript()` (busca `jaxon_actualizar = ` en el código fuente de la
     página);
   - paso3 → paso4 en `src/estado.php` y `src/ajax.php`: por qué `moverGrupo()` no usa `leerEstado()` +
     `guardarEstado()` (dos navegadores a la vez con el depurador) y la validación de `$personas` según su tipo.
