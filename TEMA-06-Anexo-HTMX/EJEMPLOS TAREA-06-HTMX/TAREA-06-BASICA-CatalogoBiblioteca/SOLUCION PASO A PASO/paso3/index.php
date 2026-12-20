<?php
/*
 * >>> PASO 3 de 4: búsqueda activa con htmx: hx-get, hx-trigger, hx-include, hx-indicator y buscar.php devuelve el fragmento según HX-Request <<<
 *
 * TAREA-06 BÁSICA: Catálogo de la biblioteca del IES de Rodeira
 *  - index.php pinta la página ENTERA: el buscador (un formulario GET normal) y los resultados. Funciona sin
 *    JavaScript. Con htmx, el campo de búsqueda y el desplegable piden buscar.php y solo cambia #resultados.
 *  - buscar.php devuelve solo el fragmento si la petición la hace htmx y, si no, la página entera (este fichero).
 *  - biblioteca.php: e(), esPeticionHtmx(), validar los filtros y consultar SQLite (consultas preparadas).
 *  - vistas.php: el HTML de los resultados (las mismas funciones para la página y para los fragmentos).
 */
// cargar las funciones y las vistas (biblioteca.php carga config.php)
declare(strict_types=1);

require_once __DIR__ . '/biblioteca.php';
require_once __DIR__ . '/vistas.php';

// leer y validar los filtros de la URL (?q=...&genero=...): todo lo que llega puede ser cualquier cosa
$filtros = leerFiltros($_GET);

// buscar los libros que se ven en la página (los 10 primeros)
// TODO: con «Cargar más» sin JavaScript (?pagina=3) la página entera enseña todo lo cargado: los 30 primeros
$resultado = consultarCatalogo($filtros, 0, POR_PAGINA);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo de la biblioteca · IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- cargar htmx (nuestra copia, sin CDN) -->
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<!-- TODO: hx-history="false": htmx no guarda copias de la página; al volver atrás la pide al servidor (con HX-History-Restore-Request) -->
<body>
<header>
    <h1>Catálogo de la biblioteca</h1>
    <p>IES de Rodeira · Busca por título o autor y mira cuántos ejemplares quedan para prestar.</p>
</header>
<main>
    <!-- el buscador es un formulario GET normal a index.php: sin JavaScript también funciona (y la URL se puede compartir) -->
    <!-- htmx en el formulario: al enviarlo (Intro o «Buscar») pide buscar.php y pone la respuesta en #resultados; hx-target, hx-indicator y hx-sync los heredan el campo y el desplegable -->
    <!-- TODO: hx-push-url="true": la barra de direcciones refleja la búsqueda (también se hereda) -->
    <form id="buscador" action="index.php" method="get" role="search"
          hx-get="buscar.php" hx-target="#resultados" hx-indicator="#cargando" hx-sync="this:replace"
          >
        <p class="campo">
            <label for="q">Título o autor</label>
            <!-- búsqueda activa: pide buscar.php 300 ms después de dejar de escribir (si el texto ha cambiado) o con Intro / la ✕ del campo; hx-include añade el género -->
            <input type="search" id="q" name="q" maxlength="50" placeholder="Rosalía, Ende, PHP…" autocomplete="off"
                   value="<?= e($filtros['q']) ?>"
                   hx-get="buscar.php" hx-trigger="input changed delay:300ms, search" hx-include="#genero"
                   >
        </p>
        <p class="campo">
            <label for="genero">Género</label>
            <!-- el desplegable busca al cambiar e incluye el texto del campo -->
            <select id="genero" name="genero"
                    hx-get="buscar.php" hx-trigger="change" hx-include="#q"
                    >
                <option value="">Todos los géneros</option>
<!-- las opciones salen de GENEROS y queda elegida la de la búsqueda (formulario «pegajoso») -->
<?php foreach (GENEROS as $genero): ?>
                <option<?= $genero === $filtros['genero'] ? ' selected' : '' ?>><?= e($genero) ?></option>
<?php endforeach; ?>
            </select>
        </p>
        <button type="submit">Buscar</button>
        <!-- el indicador: mientras espera la respuesta, htmx le pone la clase htmx-request (y el CSS lo enseña) -->
        <span id="cargando" class="htmx-indicator">Buscando…</span>
    </form>

    <div id="resultados" aria-live="polite">
<!-- los resultados: la misma función que usará buscar.php para responder a htmx -->
<?php pintarResultados($filtros, $resultado['total'], $resultado['libros']); ?>
    </div>
</main>
<footer>
    <p>Biblioteca del IES de Rodeira · Préstamos en el recreo, de lunes a viernes.</p>
</footer>
</body>
</html>
