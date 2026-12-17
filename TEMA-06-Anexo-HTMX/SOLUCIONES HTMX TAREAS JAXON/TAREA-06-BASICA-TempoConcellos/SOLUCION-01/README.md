# TAREA-06 BÁSICA: El tiempo de las salidas de senderismo — SOLUCIÓN-01 con htmx (sin Jaxon)

**Enfoque**: el mismo enunciado, resuelto con **htmx 2.0.11** en lugar de Jaxon. Una sola página
(`public/index.php`) con un desplegable de concellos. El desplegable lleva unos atributos `hx-*` que le dicen a htmx
que, **al abrir la página y cada vez que se elige un concello**, haga una petición AJAX `GET prever.php?concello=ID`
y meta en `#tempo` el **HTML** que devuelve el servidor. `prever.php` hace lo que hacía el método `Tempo::prever()`
de Jaxon: valida el id, pide la previsión a la **API web de Open-Meteo** desde PHP (`file_get_contents()`), y
devuelve un trozo de HTML (un *fragmento*) con la tabla de 3 días y, "fuera de banda", el párrafo `#aviso`. Las
respuestas de Open-Meteo se guardan 30 minutos en una **caché en fichero**. **No hay JavaScript propio**: ni
`tempo.js`, ni Jaxon, ni Composer.

Qué cambia respecto a Jaxon, requisito a requisito, en [`../ADAPTACION-HTMX.md`](../ADAPTACION-HTMX.md).

| Fichero | Qué hace |
|---|---|
| `public/index.php` | La página: la próxima salida, el desplegable (con los atributos `hx-*`), el aviso de "Consultando...", el párrafo `#aviso` y el hueco `#tempo`. Carga htmx en el `<head>`. |
| `public/prever.php` | El "endpoint" de htmx (lo que con Jaxon era `Tempo::prever()`): valida `$_GET['concello']`, llama a `OpenMeteo` y escribe el fragmento: `htmlPrevision()` (va a `#tempo`) y `htmlAviso()` (va a `#aviso`), o solo el aviso si hay un error. |
| `public/js/htmx.min.js` | htmx 2.0.11 (licencia 0BSD), copiado en el proyecto: sin CDN. |
| `public/estilos.css` | Estilos propios, sin CDN. El aviso de "Consultando..." se enseña solo mientras tiene la clase `htmx-request`. |
| `src/config.php` | Constantes: `CONCELLOS` (id => nombre, ruta, latitud, longitud), `PROXIMA_SALIDA`, la URL de la API, el User-Agent, el tiempo de espera, el modo sin red y la caché. |
| `src/funciones.php` | `e()`, `grados()`, `milimetros()`, `textoTiempo()` (código del tiempo de la OMM → icono y texto), `nombreDia()` (`IntlDateFormatter`), `htmlPrevision()` (el HTML de la previsión, escapado) y `htmlAviso()` (el párrafo `#aviso` con `hx-swap-oob`). |
| `src/OpenMeteo.php` | Cliente de la API (igual que con Jaxon): `url()` (con `http_build_query`), `prevision()` (caché → descarga → JSON → caché), `descargar()` (`stream_context_create` con timeout y User-Agent; modo sin red) y `decodificar()` (`json_decode` con `JSON_THROW_ON_ERROR` y comprobación de las columnas). Los fallos son `RuntimeException`. |
| `cache/` | La caché (`tempo-ID.json`). Se crea sola. |
| `respuestas/` | Respuestas **reales** de Open-Meteo para el modo sin red (ver su `LEEME.md`). |

`src/`, `cache/` y `respuestas/` están **fuera de `public/`**: el servidor web no los sirve (nadie puede pedir
`/src/config.php` ni leer la caché desde el navegador).

## Qué hace cada atributo de htmx

| Elemento | Atributos | Petición | Qué se intercambia |
|---|---|---|---|
| `<select id="concello" name="concello">` | `hx-get="prever.php"` | `GET prever.php?concello=fisterra`: htmx añade el `name` y el `value` del propio `<select>` a la URL (en un GET, los parámetros van en la URL). | — |
| | `hx-trigger="change, load"` | Cuándo: al **cambiar** la opción y al **cargar** la página (la próxima salida). Es lo que hacían `addEventListener('change', …)` y la llamada inicial de `tempo.js`. | — |
| | `hx-target="#tempo"` | — | El HTML de la respuesta va **dentro** de `<div id="tempo">` (`hx-swap` por defecto: `innerHTML`). Si la respuesta solo trae el aviso, `#tempo` se queda vacío. |
| | `hx-indicator="#consultando"` | Mientras la petición está en marcha, htmx pone la clase `htmx-request` a `#consultando` (y se la quita al terminar). | — (el CSS enseña "Consultando..." y oculta el aviso anterior) |
| `<p id="aviso" … hx-swap-oob="true">` **en la respuesta** | `hx-swap-oob="true"` | — | Fuera de banda: htmx lo saca de la respuesta y **sustituye entero** (`outerHTML`) el `<p id="aviso">` de la página: vacío si todo va bien, con la clase `aviso error` y el mensaje si no. |

Con Jaxon, la respuesta eran **comandos** (`html` en `#tempo`, `assign` de `textContent` y `className` en
`#aviso`, `clear`); con htmx la respuesta es el **HTML** que se ve, y los atributos dicen dónde va.

Si eliges otro concello antes de que llegue la respuesta del anterior, htmx no lanza dos peticiones a la vez desde el
mismo elemento: pone la nueva en cola y la hace al terminar la primera (con `hx-sync="this:replace"` cancelaría la
primera). Así no puede llegar la respuesta de Cangas después de la de Fisterra y dejar el concello equivocado.

## Cómo probarla

1. Sin instalar nada (no hay Composer): en esta carpeta, `php -S localhost:8000 -t public` y abre
   <http://localhost:8000>. (O copia la carpeta a `htdocs` de XAMPP y abre `http://localhost/CARPETA/public/`.)
2. Necesita conexión a Internet: el servidor llama a `api.open-meteo.com`. Sin conexión:
   `MODO_SIN_RED=1 php -S localhost:8000 -t public` (en PowerShell, `$env:MODO_SIN_RED = '1'` antes), con los datos
   guardados del 15/12/2026. htmx está en `public/js/`, así que la página funciona entera sin Internet.
3. Abre también el fragmento suelto: <http://localhost:8000/prever.php?concello=cangas>, `?concello=abc`,
   `?concello[]=x`... Es lo mismo que recibe htmx.

No usa base de datos ni hay usuarios.

**Con las herramientas del navegador** (F12):

- *Red* (filtra por *Fetch/XHR*): al abrir la página hay un **GET a `prever.php?concello=fisterra`** (el `load`), y
  otro cada vez que cambias de concello. En las **cabeceras de la petición** verás las que pone htmx:
  `HX-Request: true`, `HX-Trigger: concello` (el id del elemento), `HX-Trigger-Name: concello` (su `name`),
  `HX-Target: tempo` y `HX-Current-URL`. En la **respuesta**, HTML normal: la tabla y, al final,
  `<p id="aviso" class="aviso" role="status" hx-swap-oob="true"></p>`. Compáralo con el JSON de comandos de
  Jaxon 5 (`{"jxn":{"commands":[...]}}`). Fíjate en que **no hay ninguna petición a Open-Meteo desde el navegador**.
- *Red* con *Limitación* (*throttling*) "3G lenta": verás el aviso azul "Consultando el tiempo del concello
  elegido..." mientras llega la respuesta.
- *Elementos*: mientras se consulta, `#consultando` tiene la clase `htmx-request`; después de elegir Ribadeo sin
  red, `#aviso` tiene la clase `aviso error`.
- Elige dos veces seguidas el mismo concello y lee la nota de debajo de la tabla (caché). Mira la carpeta `cache/`.

**Con el depurador** (Xdebug 3 + Visual Studio Code, *Listen for Xdebug*): pon un punto de ruptura en la línea
`$texto = $this->descargar(self::url($concello));` de `OpenMeteo::prevision()` y elige un concello en la página:
el depurador se para en la **petición de htmx** a `prever.php`. Mira la URL, entra en `descargar()` y, de vuelta,
mira `$datos` en el panel de variables: `daily` con sus columnas paralelas. Con la caché recién guardada, la segunda
vez ya no llega a esa línea. También puedes depurar abriendo `prever.php?concello=cangas` directamente.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa (todos los
ficheros) tal como queda al terminar cada paso. Todos los pasos se pueden ejecutar con
`php -S localhost:8000 -t public` en la carpeta del paso.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO (constantes, funciones y métodos con su firma, partes de `prever.php`) y el esqueleto HTML con htmx cargado, pero sin atributos `hx-*` ni código PHP. |
| paso2 | Los concellos en `config.php`, `e()`, la página con el desplegable (la próxima salida elegida) y **htmx**: `hx-get` + `hx-trigger="change, load"` + `hx-target="#tempo"`, el aviso "Consultando..." con `hx-indicator`; `prever.php` ya **valida el id** y devuelve el aviso **fuera de banda** (`htmlAviso()` con `hx-swap-oob`), pero la previsión es un texto provisional ("Aquí irá la previsión de Fisterra..."). |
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

1. Entregar el enunciado, [`ADAPTACION-HTMX.md`](../ADAPTACION-HTMX.md) y el **paso1**, y pedir que se completen los
   TODO en orden. Antes de programar nada, abrir en el navegador la URL de la API y leer el JSON entre todos.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso1 → paso2 en `public/index.php`: los cuatro atributos del `<select>` frente a `tempo.js` + Jaxon de la
     versión con Jaxon; y en `public/prever.php` / `htmlAviso()`: cómo una sola respuesta cambia dos sitios
     (`hx-swap-oob`); probar `prever.php?concello=3` o `?concello[]=x` en el navegador;
   - paso2 → paso3 en `src/OpenMeteo.php`: la URL con sus parámetros, el contexto con `timeout` y `user_agent`, qué
     pasa si se desconecta la red (y por qué la `@`), y el bucle de las columnas paralelas en `htmlPrevision()`;
   - paso3 → paso4: la caché (¿por qué se guarda la respuesta **después** de comprobarla?) y la nota que lo enseña.

Datos meteorológicos: [Open-Meteo.com](https://open-meteo.com/), licencia CC BY 4.0.
