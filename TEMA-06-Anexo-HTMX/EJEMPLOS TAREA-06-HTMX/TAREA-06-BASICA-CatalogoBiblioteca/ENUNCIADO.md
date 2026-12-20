# TAREA-06 (nivel BÁSICO): Catálogo de la biblioteca del IES de Rodeira

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y htmx**

## Caso práctico

La biblioteca del **IES de Rodeira** tiene el catálogo en una hoja de cálculo que solo puede abrir quien la lleva.
El alumnado pregunta siempre lo mismo en el recreo: «¿Tenéis algo de Manuel Rivas?», «¿Queda algún *Harry
Potter*?». El equipo de biblioteca le pide a **BK Programación** una página sencilla para consultar el catálogo
desde el móvil o desde los ordenadores del aula.

**María** dibuja la pantalla: un buscador por título o autor, un desplegable de géneros y una tabla con los libros
y los ejemplares disponibles. **Carlos** quiere hacerla «como con Jaxon», con JavaScript que pida los resultados
mientras se escribe, pero **Juan** le propone **htmx**:

—Con htmx no escribes JavaScript: pones atributos en el HTML (`hx-get`, `hx-target`…) y el servidor devuelve
**HTML**, no órdenes ni JSON. Pero hazlo bien: primero que la página funcione **sin JavaScript**, con un
formulario GET normal, y después le añades htmx encima. Y que la URL cambie al buscar: los profes quieren mandar
por el aula virtual un enlace a «los libros de Michael Ende».

## Enunciado

Programa en PHP una página de consulta del catálogo con **búsqueda activa** (los resultados cambian mientras se
escribe) hecha con **htmx 2**, que funcione también sin JavaScript.

Restricciones:

- **htmx 2.0.11** copiado en el proyecto (`js/htmx.min.js`) y cargado con `<script src="js/htmx.min.js">`, **sin
  CDN**. **Sin JavaScript propio**: solo atributos `hx-*`. Sin Composer.
- Los datos están en una base de datos **SQLite** (`pdo_sqlite`) que la aplicación crea sola, la primera vez, a
  partir de `datos/biblioteca.sql` (se entrega con la tarea). Solo se consulta: no se cambia nada.
- **Consultas preparadas** siempre; todo lo que se escribe en el HTML, escapado con `htmlspecialchars()`, también
  en los fragmentos que se devuelven a htmx.
- Estilos en un `estilos.css` propio, sin CDN.

Ficheros que se proponen:

| Fichero | Contenido |
|---|---|
| `config.php` | Constantes: ruta de la base de datos, SQL inicial, géneros, libros por página, longitudes máximas. |
| `biblioteca.php` | `e()`, `esPeticionHtmx()`, la validación de los filtros y las consultas. |
| `vistas.php` | Las funciones que pintan los resultados (el resumen, la tabla, las filas, «Cargar más»). |
| `index.php` | La página entera. |
| `buscar.php` | La dirección a la que llama htmx: el fragmento o la página entera. |
| `estilos.css`, `js/htmx.min.js`, `datos/biblioteca.sql` | Estilos, htmx y los datos iniciales. |

### Bloque 1: la página sin htmx

- **R1. Los datos.** La tabla `libros` (título, autor, género, año y ejemplares disponibles) tiene 42 libros de
  cuatro géneros: `Literatura gallega`, `Literatura castellana`, `Juvenil` e `Informática`. `conectar()` abre la
  base de datos (ruta en `config.php`, que se puede cambiar con la variable de entorno `BIBLIOTECA_BD`) y, si
  todavía no tiene la tabla, ejecuta `datos/biblioteca.sql`. Si la base de datos falla, el error va al registro
  (`error_log`) y el usuario ve un 500 con «El catálogo no está disponible en este momento. Inténtalo más tarde.»,
  sin mensajes técnicos.
- **R2. El buscador.** `index.php` tiene un formulario **GET** a `index.php` (`role="search"`) con:
  - un campo `<input type="search" id="q" name="q" maxlength="50">` para el título o el autor;
  - un desplegable `<select id="genero" name="genero">` con «Todos los géneros» (valor vacío) y los cuatro
    géneros, que salen de una constante;
  - un botón «Buscar».

  El formulario es «pegajoso»: después de buscar, el campo y el desplegable muestran la búsqueda.
- **R3. Validación de los filtros.** En el servidor, sin avisos de PHP con ninguna entrada:
  - `q`: si no es un texto (`?q[]=x`), vale `''`; se le quitan los espacios de los lados y se corta a **50
    caracteres** (una «ñ» cuenta como uno);
  - `genero`: tiene que ser **exactamente** uno de la lista; si no (`juvenil`, `Poesía`, un array), todos.
- **R4. Los resultados.** Debajo, en `<div id="resultados">`:
  - un resumen: «42 libros.», «2 libros con «rivas».», «10 libros en Juvenil.», «2 libros con «ende» en
    Juvenil.» («1 libro» en singular);
  - una tabla con Título, Autor, Género, Año y Disponibles (si no queda ninguno: «prestados»), ordenada por título
    y con los **10 primeros**;
  - si no hay ninguno: «No hay libros que coincidan con «xyz».» (y « en Juvenil» si se ha elegido un género), sin
    tabla. Lo que ha escrito el usuario va **escapado**.

  `q` se busca en cualquier parte del título **o** del autor (`LIKE`), y `genero`, si lo hay, también tiene que
  cumplirse.

### Bloque 2: búsqueda activa con htmx

- **R5. htmx en la página.** Carga `js/htmx.min.js` en el `<head>`. El formulario lleva `hx-get="buscar.php"`,
  `hx-target="#resultados"`, `hx-indicator="#cargando"` y `hx-sync="this:replace"`: al enviarlo (Intro o «Buscar»)
  no se recarga la página. Esos atributos **se heredan** en los elementos de dentro.
- **R6. Búsqueda activa.** El campo `q` lleva `hx-get="buscar.php"`, `hx-trigger="input changed delay:300ms,
  search"` e `hx-include="#genero"`; el desplegable, `hx-get="buscar.php"`, `hx-trigger="change"` e
  `hx-include="#q"`. Un indicador `<span id="cargando" class="htmx-indicator">Buscando…</span>` se ve solo mientras
  se espera la respuesta (y nunca sin JavaScript).
- **R7. Un PHP, dos respuestas.** `buscar.php` valida los filtros igual que `index.php` y:
  - si la petición la hace htmx (cabecera `HX-Request: true`), devuelve **solo lo que va dentro de
    `#resultados`** (el resumen y la tabla, o el aviso), sin `<html>`, `<head>` ni formulario;
  - si no (alguien abre o recarga `buscar.php?q=ende`), devuelve **la página entera**, la misma que `index.php`.

  El HTML del resumen y de la tabla lo pintan **las mismas funciones** en los dos casos.

### Bloque 3: cargar más, URL e historial

- **R8. Cargar más.** Si hay más de los que se ven, la última fila de la tabla (`<tr class="mas">`) tiene un
  enlace «Cargar más (quedan N)» con `href="index.php?q=…&genero=…&pagina=2"` y
  `hx-get="buscar.php?q=…&genero=…&pagina=2"`, `hx-target="closest tr"` y `hx-swap="outerHTML"`: con htmx, la fila
  se sustituye a sí misma por **las 10 filas siguientes** y una nueva fila «Cargar más» (con `pagina=3`), o por
  nada si ya no quedan. Sin JavaScript, `index.php?…&pagina=2` enseña la página entera con los **20 primeros**.
  `pagina` tiene que ser un entero de 1 a 100; si no (`abc`, `0`, `-1`, `2.5`, un array), vale 1.
- **R9. La URL refleja la búsqueda.** El formulario lleva `hx-push-url="true"` (se hereda): al buscar, la barra
  de direcciones cambia a `buscar.php?q=…&genero=…`, que se puede recargar o compartir (R7). «Cargar más» no
  cambia la URL.
- **R10. Historial.** El `<body>` lleva `hx-history="false"`: al volver atrás, htmx pide la URL al servidor con
  `HX-Request: true` **y** `HX-History-Restore-Request: true`. En ese caso `buscar.php` tiene que devolver la página
  **entera**. Además, `buscar.php` envía siempre la cabecera `Vary: HX-Request`.
- **R11. Comodines.** En `LIKE`, `%` y `_` son comodines: buscar `%` no puede encontrar los 42 libros. Escapa
  `\`, `%` y `_` en el patrón y usa `ESCAPE '\'` en la consulta: «%», «_», «Manuel%Rivas» o «Rosal_a» no
  encuentran nada.

### Pistas

- La cabecera `HX-Request` llega a PHP como `$_SERVER['HTTP_HX_REQUEST']`. Escribe una función
  `esPeticionHtmx(): bool` y úsala **solo** para decidir qué HTML devuelves, nunca como seguridad: cualquiera
  puede enviar esa cabecera.
- `buscar.php` puede pintar la página entera con un simple `require __DIR__ . '/index.php';`.
- Un `GET` lanzado por un `<input>` solo envía ese campo (y lo que diga `hx-include`); un `GET` lanzado por el
  formulario envía todos sus campos.
- `mb_substr()` cuenta caracteres; `substr()` cuenta bytes y puede partir una «ñ» por la mitad.
- `filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]])` devuelve
  `false` también si `$valor` es un array, sin avisos.
- `LIMIT :cuantos OFFSET :desde` con `bindValue(..., PDO::PARAM_INT)`. Para el total, `SELECT COUNT(*)` con el
  mismo `WHERE`.
- `http_build_query(['q' => $q, 'genero' => $genero, 'pagina' => 2])` construye la parte `?…` de la URL bien
  codificada; luego, `e()` para meterla en el atributo.
- Las clases `htmx-indicator` y `htmx-request`: `.htmx-indicator { opacity: 0 }` y
  `.htmx-request.htmx-indicator { opacity: 1 }`.
- **F12 → Red**: mira las cabeceras `HX-*` de cada petición y el fragmento que devuelve el servidor. Para probar la
  página sin JavaScript, desactívalo en las herramientas del navegador.

### Ampliaciones opcionales

- Buscar sin distinguir tildes ni mayúsculas (`ROSALÍA`, `rosalia`): una columna normalizada o una función propia
  registrada en SQLite con `$pdo->sqliteCreateFunction()` (desde PHP 8.4, `Pdo\Sqlite::createFunction()`).
- Ordenar por título, autor o año con enlaces en la cabecera de la tabla (con htmx y sin él).
- Cargar más automáticamente al llegar al final (`hx-trigger="revealed"`).
- Marcar en el resultado el texto buscado (`<mark>`), escapando bien lo demás.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Base de datos SQLite creada a partir del SQL, consultas preparadas, errores sin mensajes técnicos (R1). | 1,00 |
| 2. Página sin JavaScript: formulario GET pegajoso, resumen, tabla de 10 y aviso «No hay libros…» escapado (R2, R4). | 1,75 |
| 3. Validación de `q`, `genero` y `pagina` sin avisos con ninguna entrada (R3, R8). | 1,25 |
| 4. Búsqueda activa: `hx-get`, `hx-trigger`, `hx-include`, `hx-target`, indicador y herencia de atributos (R5, R6). | 1,50 |
| 5. `buscar.php`: fragmento o página entera según `HX-Request`, con las mismas funciones de vista (R7). | 1,50 |
| 6. «Cargar más» con `outerHTML` y su versión sin JavaScript (R8). | 1,25 |
| 7. `hx-push-url`, historial con `HX-History-Restore-Request` y `Vary: HX-Request` (R9, R10). | 1,00 |
| 8. Comodines de `LIKE` escapados (R11). | 0,50 |
| 9. Escapado en la página y en los fragmentos, comentarios y presentación. | 0,25 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md), con una tabla de qué hace cada
atributo `hx-*`) y construida en 4 pasos en [`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo
TODO y el esqueleto HTML), `paso2` (la página entera sin htmx), `paso3` (búsqueda activa con htmx y `buscar.php`) y
`paso4` (cargar más, URL, historial, `Vary` y comodines = solución completa). Arráncala con `php -S localhost:8000`
en la carpeta de la solución. Abre **F12 → Red** mientras escribes en el buscador: verás cada `GET buscar.php` con
sus cabeceras `HX-*` y el fragmento HTML que devuelve el servidor.
