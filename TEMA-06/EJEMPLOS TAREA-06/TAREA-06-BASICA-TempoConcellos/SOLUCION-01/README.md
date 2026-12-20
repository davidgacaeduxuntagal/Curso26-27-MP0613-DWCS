# TAREA-06 BÁSICA: El tiempo de las salidas de senderismo — SOLUCIÓN-01

**Enfoque**: una sola página (`public/index.php`) con un desplegable de concellos. Al elegir uno, el JavaScript
llama por AJAX, con **Jaxon 5**, al método `prever()` de la clase `Tempo` (que hereda de `Jaxon\App\FuncComponent`),
registrada con `Jaxon::CALLABLE_CLASS`. Ese método, **en el servidor**, pide la previsión a la **API web de
Open-Meteo** (sin clave) con `file_get_contents()`, convierte el JSON en un array y añade a la respuesta de Jaxon
(`$this->response`) los comandos `html` / `assign` / `clear` que dibujan la tabla de 3 días o un aviso. Las respuestas se guardan 30 minutos en una
**caché en fichero**.

| Fichero | Qué hace |
|---|---|
| `composer.json` / `composer.lock` | Dependencia `jaxon-php/jaxon-core` ^5.0 (Jaxon 5, PHP 8.1 o posterior) y autoload PSR-4 de `src/` (clases sin espacio de nombres: `"": "src/"`). |
| `public/index.php` | Carga Composer, `config.php` y `funciones.php`; registra `Tempo`; si la petición es de Jaxon, la atiende **antes de escribir nada** (`canProcessRequest()` / `processRequest()`, con un 400 sin detalles si alguien fabrica una petición con un método que no existe o no se puede llamar). Si no, dibuja la página con `getJs()` y `getScript()`. |
| `public/tempo.js` | Escucha el `change` del desplegable, pone "Consultando..." y llama a `JaxonTempo.prever(id)`. También lo hace al cargar la página (la próxima salida). |
| `public/estilos.css` | Estilos propios, sin CDN. |
| `src/config.php` | Constantes: `CONCELLOS` (id => nombre, ruta, latitud, longitud), `PROXIMA_SALIDA`, la URL de la API, el User-Agent, el tiempo de espera, el modo sin red y la caché. |
| `src/funciones.php` | `e()`, `grados()`, `milimetros()`, `textoTiempo()` (código del tiempo de la OMM → icono y texto), `nombreDia()` (`IntlDateFormatter`) y `htmlPrevision()` (el HTML que se devuelve, escapado). |
| `src/OpenMeteo.php` | Cliente de la API: `url()` (con `http_build_query`), `prevision()` (caché → descarga → JSON → caché), `descargar()` (`stream_context_create` con timeout y User-Agent; modo sin red) y `decodificar()` (`json_decode` con `JSON_THROW_ON_ERROR` y comprobación de las columnas). Los fallos son `RuntimeException`. |
| `src/Tempo.php` | La clase de Jaxon (`extends FuncComponent`): solo `prever()`, que valida el id, llama a `OpenMeteo` y escribe los comandos en `$this->response` (no devuelve nada). |
| `cache/` | La caché (`tempo-ID.json`). Se crea sola. |
| `respuestas/` | Respuestas **reales** de Open-Meteo para el modo sin red (ver su `LEEME.md`). |

Puntos clave:

- **Una API web es una URL que devuelve datos**: `https://api.open-meteo.com/v1/forecast?latitude=42.9049&longitude=-9.2629&current=...&daily=...&timezone=Europe%2FMadrid&forecast_days=3`.
  Ábrela en el navegador para ver el JSON. `daily` trae **columnas paralelas**: `time[1]`, `temperature_2m_max[1]`,
  `precipitation_sum[1]`... son los datos del mismo día (mañana).
- **Desde PHP**, no desde el navegador: la página no habla con Open-Meteo; habla con nuestro servidor (Jaxon) y es el
  servidor el que consulta la API, guarda la caché y decide qué se enseña.
- **Validar lo que llega por Jaxon**: `prever()` recibe lo que el navegador quiera mandar (`'abc'`, `3`, un array,
  nada, `<script>...`). Solo se acepta un texto que sea una clave de `CONCELLOS`; si no, "Elige un concello de la
  lista.".
- **Escapar el HTML que se devuelve**: `htmlPrevision()` pasa todo por `e()`; los avisos se escriben con
  `assign('aviso', 'textContent', ...)`, que el navegador trata como texto.
- **En la clase registrada, solo los métodos que el navegador puede llamar**. Cada método **público** de `Tempo`
  se convierte en una función de JavaScript (`JaxonTempo.metodo(...)`) que cualquiera puede llamar desde la consola
  con los argumentos que quiera. Jaxon 5 **rechaza** los métodos privados y protegidos y los heredados de
  `FuncComponent` (`paginator`...) aunque alguien fabrique la petición a mano (lanza una excepción: el `try/catch`
  responde 400), pero la clase queda más clara si solo tiene lo que se llama desde la página: `htmlPrevision()` y
  las demás auxiliares están en `funciones.php`.
- **El servicio puede fallar** (sin conexión, lento, con un error): `@file_get_contents()` con `timeout` de 5 s,
  comprobación de `false`, `JSON_THROW_ON_ERROR` y de las columnas. El usuario ve "Ahora mismo no se puede consultar
  el tiempo de ...: el servicio no responde."; el detalle técnico va a `error_log()`. Los fallos **no** se guardan en
  la caché.
- **Caché**: si `cache/tempo-ID.json` tiene menos de 30 minutos (`filemtime()`), se usa sin llamar al servicio. La
  nota de debajo de la tabla lo dice: "(copia guardada: esta vez no se ha llamado al servicio)".
- **Modo sin red**: con la variable de entorno `MODO_SIN_RED=1`, `descargar()` lee `respuestas/MD5-DE-LA-URL.json`
  en lugar de llamar a Open-Meteo. Lo usan las pruebas automáticas y sirve para trabajar sin conexión. Ribadeo no
  tiene respuesta guardada: sin red, sirve para ver el aviso de "el servicio no responde".

## Cómo instalarla y probarla

1. En esta carpeta: `composer install` (crea `vendor/`; no se entrega).
2. `php -S localhost:8000 -t public` y abre <http://localhost:8000>. (O copia la carpeta a `htdocs` de XAMPP y abre
   `http://localhost/CARPETA/public/`.)
3. Necesita conexión a Internet: el servidor llama a `api.open-meteo.com` (y el navegador descarga la librería jaxon-js,
   `chibi.js` y `jaxon.core.js`, de jsDelivr). Sin conexión a Open-Meteo: `MODO_SIN_RED=1 php -S localhost:8000 -t public` (en PowerShell,
   `$env:MODO_SIN_RED = '1'` antes), con los datos guardados del 15/12/2026.

No usa base de datos ni hay usuarios.

**Con las herramientas del navegador** (F12):

- *Red* (filtra por *Fetch/XHR*): cada cambio de concello es un **POST a `index.php`** con un único campo,
  `jxncall`, que lleva la llamada en JSON: `{"type":"class","name":"Tempo","method":"prever","args":["fisterra"]}`
  (los argumentos llegan con su tipo JSON: textos, números, `null`, listas...). La respuesta es JSON:
  `{"jxn":{"commands":[...]}}`, una lista de comandos (`"name":"node.assign"` con `args`: el `id` del elemento, el
  atributo `attr` y el valor `value`; `node.clear` para vaciarlo). Fíjate en que **no hay ninguna petición a
  Open-Meteo desde el navegador**.
- *Consola*: escribe `JaxonTempo.prever('abc')` o `JaxonTempo.prever(3)` y mira el aviso; prueba también
  `JaxonTempo.prever('<b>hola</b>')`.
- Elige dos veces seguidas el mismo concello y lee la nota de debajo de la tabla (caché). Mira la carpeta `cache/`.

**Con el depurador** (Xdebug 3 + Visual Studio Code, *Listen for Xdebug*): pon un punto de ruptura en la línea
`$texto = $this->descargar(self::url($concello));` de `OpenMeteo::prevision()` y elige un concello en la página:
el depurador se para en la **petición AJAX**. Mira la URL, entra en `descargar()` y, de vuelta, mira `$datos` en el
panel de variables: `daily` con sus columnas paralelas. Con la caché recién guardada, la segunda vez ya no llega a
esa línea.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar (con `vendor/`: copia la carpeta
del paso, haz `composer install` en ella y arráncala con `php -S localhost:8000 -t public`).

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (constantes, funciones y métodos con su firma, partes de `prever()`) y el esqueleto HTML, sin código PHP. |
| paso2 | Los concellos en `config.php`, `e()`, la página con el desplegable (la próxima salida elegida), **Jaxon**: la clase `Tempo` (`extends FuncComponent`, con `$this->response`) registrada con `Jaxon::CALLABLE_CLASS`, `processRequest()` antes de cualquier salida, `getJs()` / `getScript()`, y `tempo.js` llamando a `JaxonTempo.prever()`. `prever()` ya **valida el id**, pero responde con un texto provisional ("Aquí irá la previsión de Fisterra..."). |
| paso3 | **La primera API web**: la clase `OpenMeteo` (URL con `http_build_query`, `file_get_contents` con `stream_context_create`, `json_decode` con `JSON_THROW_ON_ERROR`, comprobación de las columnas, modo sin red), `htmlPrevision()` con la tabla de 3 días y la temperatura actual, y el aviso si el servicio no responde. Las fechas y los códigos del tiempo salen todavía tal cual llegan (`2026-12-15`, `código 80`). |
| **paso4 (último)** | **Solución completa.** Caché en fichero de 30 minutos (con la nota "copia guardada"), `textoTiempo()` con iconos y textos y `nombreDia()` con `IntlDateFormatter` ("miércoles 16 de diciembre"). |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde la carpeta de la tarea (la que contiene `SOLUCION-01`; las comillas son necesarias por los
espacios):

```bash
git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "SOLUCION PASO A PASO/paso2" "SOLUCION PASO A PASO/paso3"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden. Antes de programar nada,
   abrir en el navegador la URL de la API y leer el JSON entre todos.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso1 → paso2 en `public/index.php` y `src/Tempo.php`: dónde va `processRequest()` y por qué antes del HTML;
     `extends FuncComponent` y `$this->response` (el método no devuelve nada);
     la validación del id con entradas raras desde la consola (`JaxonTempo.prever(3)`);
   - paso2 → paso3 en `src/OpenMeteo.php`: la URL con sus parámetros, el contexto con `timeout` y `user_agent`, qué
     pasa si se desconecta la red (y por qué la `@`), y el bucle de las columnas paralelas en `htmlPrevision()`;
   - paso3 → paso4: la caché (¿por qué se guarda la respuesta **después** de comprobarla?) y la nota que lo enseña.

Datos meteorológicos: [Open-Meteo.com](https://open-meteo.com/), licencia CC BY 4.0.
