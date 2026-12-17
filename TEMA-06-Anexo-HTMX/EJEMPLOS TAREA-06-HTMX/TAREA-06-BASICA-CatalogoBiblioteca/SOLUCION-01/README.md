# TAREA-06 BÁSICA: Catálogo de la biblioteca del IES de Rodeira — SOLUCIÓN-01

**Enfoque**: primero una página que funciona **sin JavaScript** (un formulario GET normal que `index.php` contesta
con la página entera) y después, encima, **htmx**: el campo de búsqueda y el desplegable piden `buscar.php` mientras
escribes y solo cambia el bloque `#resultados`. El mismo PHP sirve para las dos cosas: `buscar.php` mira la cabecera
`HX-Request` y devuelve **solo el fragmento** si la petición la hace htmx o **la página entera** (`index.php`) si no.
Con Jaxon, el servidor respondía órdenes (`assign`, `append`…) en JSON; aquí responde **HTML** y es el atributo
`hx-target` de la página el que dice dónde va.

| Fichero | Qué hace |
|---|---|
| `index.php` | La página entera: lee y valida los filtros de `$_GET`, consulta el catálogo y pinta el buscador y los resultados. Con `?pagina=3` (el «Cargar más» sin JavaScript) enseña los 30 primeros. |
| `buscar.php` | La dirección a la que llama htmx. Envía `Vary: HX-Request`; si la petición **no** es de htmx (o es una restauración del historial), hace `require 'index.php'`; si lo es, devuelve el resumen y la tabla (búsqueda nueva) o solo las 10 filas siguientes y el nuevo «Cargar más» (`?pagina=2`, `3`…). |
| `biblioteca.php` | `e()`, `esPeticionHtmx()`, `leerFiltros()` (valida `q`, `genero` y `pagina`), `conectar()` (crea la base de datos la primera vez), `patronLike()` (escapa `%`, `_` y `\`), `condicionesSql()`, `contarLibros()`, `buscarLibros()` (`LIMIT`/`OFFSET`) y `consultarCatalogo()` (si la base de datos falla: `error_log` y 500 sin detalles técnicos). |
| `vistas.php` | El HTML de los resultados: `resumen()`, `pintarResultados()`, `pintarFilas()`, `urlBusqueda()` y `pintarCargarMas()`. Las mismas funciones para la página entera y para los fragmentos. |
| `config.php` | `RUTA_BD` (variable de entorno `BIBLIOTECA_BD` o `datos/biblioteca.sqlite`), `SQL_INICIAL`, `GENEROS`, `POR_PAGINA` (10), `MAX_Q` (50) y `MAX_PAGINA` (100). |
| `datos/biblioteca.sql` | La tabla `libros` y 42 libros reales (literatura gallega y castellana, juvenil, informática). |
| `datos/.htaccess` | En Apache, impide descargar la base de datos y el SQL desde el navegador. |
| `js/htmx.min.js` | htmx 2.0.11 (licencia 0BSD), copiado en el proyecto: sin CDN. |
| `estilos.css` | Estilos propios; el indicador de htmx (`.htmx-indicator`) y la fila «Cargar más». |

## Los atributos `hx-*` de la página

| Elemento | Atributos | Petición | Qué se intercambia |
|---|---|---|---|
| `<body>` | `hx-history="false"` | — | htmx no guarda copias de la página en `sessionStorage`: al volver atrás pide la URL al servidor con `HX-Request` **y** `HX-History-Restore-Request`, y `buscar.php` devuelve la página entera. |
| `<form id="buscador">` (además de `action="index.php" method="get"`) | `hx-get="buscar.php"`, `hx-target="#resultados"`, `hx-indicator="#cargando"`, `hx-sync="this:replace"`, `hx-push-url="true"` | Al enviarlo (Intro o «Buscar»): `GET buscar.php?q=…&genero=…` | El contenido de `#resultados` (`innerHTML`, el `hx-swap` por defecto). `hx-target`, `hx-indicator`, `hx-sync` y `hx-push-url` **se heredan**: valen también para el campo y el desplegable. |
| `<input type="search" id="q">` | `hx-get="buscar.php"`, `hx-trigger="input changed delay:300ms, search"`, `hx-include="#genero"` | 300 ms después de la última tecla, si el texto ha cambiado, o con el evento `search` (Intro, la ✕ del campo): `GET buscar.php?q=…&genero=…` | `#resultados` (heredado del formulario). Un `GET` de un campo solo envía ese campo: `hx-include` añade el género. |
| `<select id="genero">` | `hx-get="buscar.php"`, `hx-trigger="change"`, `hx-include="#q"` | Al elegir otro género: `GET buscar.php?genero=…&q=…` | `#resultados` (heredado). |
| `<span id="cargando" class="htmx-indicator">` | — (lo señala `hx-indicator`) | — | htmx le pone la clase `htmx-request` mientras espera; el CSS lo hace visible. |
| `<a class="boton">` «Cargar más» (en la última fila) | `href="index.php?…&pagina=2"`, `hx-get="buscar.php?…&pagina=2"`, `hx-target="closest tr"`, `hx-swap="outerHTML"` | Al pulsarlo: `GET buscar.php?q=…&genero=…&pagina=2` | **Su propia fila** (`outerHTML`) se sustituye por las 10 filas siguientes y una nueva fila «Cargar más» (con `pagina=3`), o por nada si ya no quedan. No está dentro del formulario: no hereda `hx-push-url` (la URL no cambia al cargar más). Sin JavaScript, el `href` lleva a la página entera con los 20 primeros. |

Puntos clave:

- **Mejora progresiva**: sin JavaScript (o si `htmx.min.js` no carga) todo sigue funcionando con el formulario GET y
  los enlaces; htmx solo evita recargar la página. Por eso la página tiene `action`/`href` además de `hx-get`.
- **`HX-Request` solo decide qué HTML se devuelve**, nunca es una medida de seguridad (cualquiera puede enviar esa
  cabecera): los filtros se validan siempre, en las dos ramas.
- **Historial**: `hx-push-url="true"` pone en la barra de direcciones la URL de la petición (`buscar.php?q=ende&genero=Juvenil`);
  si alguien la recarga o la comparte, `buscar.php` recibe una petición normal y pinta la página entera. Al volver
  atrás, htmx pide la URL con `HX-Request: true` y `HX-History-Restore-Request: true` y necesita **la página entera**
  (la mete en el `<body>`): por eso `esPeticionHtmx()` devuelve `false` en ese caso. Sin `hx-history="false"`, htmx
  restauraría una copia guardada de la página en la que el campo de búsqueda conserva el texto con el que se cargó
  la página, no el que tenía al buscar.
- **`Vary: HX-Request`**: la misma URL devuelve dos HTML distintos según esa cabecera; `Vary` avisa a las cachés
  (la del navegador, un proxy) para que no den una por otra.
- **`hx-sync="this:replace"`** (heredado por el campo y el desplegable): si hay una búsqueda en marcha y empieza
  otra, se cancela la primera. Así una respuesta lenta de «ro» no machaca la de «rosalía», y al pulsar Intro (que
  lanza el evento `search` del campo y además envía el formulario) solo cuenta la última.
- **Validación** (`leerFiltros()`): `q` es un texto (`?q[]=x` se ignora), sin espacios a los lados y de 50
  caracteres como mucho (`mb_substr`: «ñ» cuenta como uno); `genero` tiene que ser uno de `GENEROS` (comparación
  estricta: `juvenil` o `Poesía` no valen); `pagina` es un entero de 1 a 100 con `filter_var` (si no, la 1).
- **`LIKE` con comodines escapados**: el texto va en un parámetro de la consulta preparada, pero `%` y `_` siguen
  siendo comodines **dentro** del patrón: sin escaparlos, buscar «%» encuentra los 42 libros. `patronLike()`
  escapa `\`, `%` y `_` con `\` y la consulta dice `LIKE :titulo ESCAPE '\'`.
- **SQLite**: `new PDO('sqlite:…')` crea el fichero si no existe; `conectar()` mira en `sqlite_master` si ya está la
  tabla y, si no, ejecuta `datos/biblioteca.sql`. Para empezar de cero, borra `datos/biblioteca.sqlite`. Ojo:
  `LIKE` de SQLite no distingue mayúsculas **solo en las letras sin tilde** (`castro` encuentra «Castro», pero
  `ROSALÍA` no encuentra «Rosalía»).
- **Escapar también los fragmentos**: el aviso «No hay libros que coincidan con «…»» repite lo que ha escrito el
  usuario, así que pasa por `e()` igual que en la página entera.

## Cómo probarla

En esta carpeta:

```bash
php -S localhost:8000
```

y abre http://localhost:8000 (o copia la carpeta a `htdocs` de XAMPP). Necesita la extensión `pdo_sqlite` (viene
activada en XAMPP). La primera petición crea `datos/biblioteca.sqlite` a partir de `datos/biblioteca.sql`; para
guardarla en otro sitio, define la variable de entorno `BIBLIOTECA_BD` con la ruta del fichero.

Prueba a escribir `ende`, a elegir **Juvenil**, a borrar el texto con la ✕, a pulsar «Cargar más» hasta el final, a
recargar la página después de buscar y a usar los botones **Atrás** / **Adelante** del navegador. Después desactiva
JavaScript (F12 → ⋮ → *Settings* → *Debugger* → *Disable JavaScript*, o `about:config` → `javascript.enabled` en
Firefox) y repite: el formulario y «Cargar más» siguen funcionando, recargando la página.

**Herramientas del navegador (F12)**, pestaña **Red** (filtra por *Fetch/XHR*):

- Cada búsqueda es un `GET buscar.php?q=…&genero=…`. En las **cabeceras de la petición** verás `HX-Request: true`,
  `HX-Trigger: q` (el `id` del elemento que la lanza), `HX-Trigger-Name: q`, `HX-Target: resultados` y
  `HX-Current-URL`; en las **de la respuesta**, `Vary: HX-Request`.
- En **Respuesta** verás el fragmento: solo `<p class="resumen">…</p><table>…</table>`, sin `<html>` ni `<head>`.
  En «Cargar más», solo filas `<tr>` (sin `HX-Trigger`: el enlace no tiene `id`).
- Escribe deprisa: las peticiones que se quedan a medias aparecen como *(cancelado)* (`hx-sync`).
- Al volver atrás verás un `GET` con `HX-History-Restore-Request: true` cuya respuesta es la página entera.
- En la pestaña **Elementos**, mira cómo `#cargando` gana y pierde la clase `htmx-request` mientras busca.

**Con el depurador** (Xdebug 3 + Visual Studio Code, *Listen for Xdebug*): pon un punto de ruptura en
`if (!esPeticionHtmx())` de `buscar.php` y mira `$_SERVER['HTTP_HX_REQUEST']` al escribir en el campo, al recargar la
URL de la barra de direcciones y al volver atrás. En `condicionesSql()` mira cómo queda `$parametros` al buscar `%`.

## Construcción paso a paso

La carpeta [`../SOLUCION PASO A PASO`](../SOLUCION%20PASO%20A%20PASO/) tiene la aplicación completa tal como queda
al terminar cada paso. Todos los pasos se pueden ejecutar.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: los TODO de cada fichero (funciones con su firma) y el esqueleto HTML de la página con datos fijos, sin código PHP. `js/htmx.min.js` ya está en la carpeta. |
| paso2 | La página entera **sin htmx**: `config.php`, la base de datos SQLite creada sola, `leerFiltros()` (`q` y `genero`), las consultas preparadas con `LIKE`, `COUNT(*)` y `LIMIT`, el formulario «pegajoso» y las funciones de `vistas.php` (resumen, tabla con los 10 primeros o «No hay libros que coincidan con «…»»). Buscar «%» todavía encuentra todos los libros. |
| paso3 | **Búsqueda activa con htmx**: el `<script>` de htmx, `hx-get`, `hx-trigger`, `hx-include`, `hx-target`, `hx-indicator` y `hx-sync`; `esPeticionHtmx()` y `buscar.php`, que devuelve el fragmento o, si no lo pide htmx, la página entera. |
| **paso4 (último)** | **Solución completa.** «Cargar más» (`pagina` validada, `OFFSET`, `hx-target="closest tr"` + `hx-swap="outerHTML"`, y sin JavaScript `?pagina=N` enseña los N×10 primeros), `hx-push-url` y el historial (`hx-history="false"`, `HX-History-Restore-Request`), `Vary: HX-Request` y los comodines de `LIKE` escapados. |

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

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden: primero que funcione sin
   JavaScript (paso 2) y solo después htmx.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3 en `index.php` y `buscar.php`: los atributos `hx-*` que se añaden (¿cuáles se heredan del
     formulario?) y las dos ramas de `buscar.php` (abrir `buscar.php?q=ende` en otra pestaña);
   - paso3 → paso4 en `biblioteca.php`: qué pasa al volver atrás sin la condición de `HX-History-Restore-Request`
     (el `<body>` se queda solo con la tabla) y por qué «%» encontraba todos los libros.
