<?php
/*
 * 08-paginacion-scroll/paginas.php
 * Paginación clásica (anterior / siguiente) de los productos de la tienda con htmx.
 *
 *  - Cada enlace tiene href (funciona sin JavaScript: la página se carga entera) y hx-get (con htmx solo se
 *    pide y se cambia el <div id="listado">).
 *  - hx-push-url="true": htmx cambia la dirección del navegador (paginas.php?pagina=3&por=5), así que se puede
 *    recargar, guardar en marcadores o volver atrás.
 *  - El MISMO paginas.php devuelve la página entera (petición normal, recarga o restauración del historial) o
 *    solo el contenido de #listado (petición de htmx). Por eso envía "Vary: HX-Request": la misma URL tiene dos
 *    respuestas distintas y las cachés (del navegador o de un proxy) no deben confundirlas.
 *  - pagina y por se validan (enteroGet + lista blanca) antes de llegar al LIMIT / OFFSET.
 *
 * Necesita la base de datos "proyecto" (../datos/proyecto.sql y datosProyecto.sql).
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/08-paginacion-scroll/paginas.php
 * En F12 → Red: cada clic es una petición GET paginas.php?pagina=N&por=M con la cabecera HX-Request: true cuya
 * respuesta es solo el trozo de HTML (sin <html> ni <head>); mira también cómo cambia la barra de direcciones.
 * Con Jaxon habrías escrito una función paginar($pagina) registrada que hiciera
 * $respuesta->assign('listado', 'innerHTML', $html); aquí el servidor devuelve directamente el HTML.
 */
declare(strict_types=1);

require __DIR__ . '/modelo.php';
require __DIR__ . '/vistas.php';

/** URL de una página del listado (http_build_query codifica los parámetros). */
function urlPagina(int $pagina, int $porPagina): string
{
    return 'paginas.php?' . http_build_query(['pagina' => $pagina, 'por' => $porPagina]);
}

/** Un botón de la barra: enlace normal + hx-get a la misma URL, o un botón desactivado. */
function enlacePagina(string $texto, int $pagina, int $porPagina, bool $activo): string
{
    if (!$activo) {
        return '<span class="boton secundario desactivado">' . e($texto) . '</span>';
    }
    $url = e(urlPagina($pagina, $porPagina));
    return "<a class=\"boton secundario\" href=\"$url\" hx-get=\"$url\">" . e($texto) . '</a>';
}

/** Lo que hay DENTRO de <div id="listado">: tabla, barra de paginación y tamaño de página. */
function vistaListado(array $productos, int $pagina, int $totalPaginas, int $porPagina): string
{
    ob_start();
    ?>
    <table>
        <?= vistaCabeceraTabla() ?>
        <tbody><?= vistaFilas($productos) ?></tbody>
    </table>
    <!-- hx-target y hx-push-url se ponen UNA vez en el <nav> y los HEREDAN los enlaces que llevan hx-get
         (en htmx 2 la herencia es automática; en htmx 4 habría que escribir hx-target:inherited) -->
    <nav class="menu" hx-target="#listado" hx-push-url="true" hx-indicator="#cargando">
        <?= enlacePagina('« Primera', 1, $porPagina, $pagina > 1) ?>
        <?= enlacePagina('‹ Anterior', $pagina - 1, $porPagina, $pagina > 1) ?>
        <span>Página <?= $pagina ?> de <?= $totalPaginas ?></span>
        <?= enlacePagina('Siguiente ›', $pagina + 1, $porPagina, $pagina < $totalPaginas) ?>
        <?= enlacePagina('Última »', $totalPaginas, $porPagina, $pagina < $totalPaginas) ?>
        <span id="cargando" class="htmx-indicator">Cargando…</span>
    </nav>
    <!-- Sin JavaScript se usa el formulario (GET); con htmx, el <select> hace su propia petición al cambiar
         (el disparador por defecto de un <select> es "change") y envía su name=value: por=10 -->
    <form method="get" action="paginas.php">
        <label>Productos por página:
            <select name="por" hx-get="paginas.php" hx-target="#listado" hx-push-url="true">
                <?php foreach (TAMANOS_PAGINA as $n): ?>
                    <option value="<?= $n ?>"<?= $n === $porPagina ? ' selected' : '' ?>><?= $n ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <noscript><button>Cambiar</button></noscript>
    </form>
    <?php
    return (string) ob_get_clean();
}

// 1. Parámetros validados: por (lista blanca) y pagina (de 1 al total de páginas)
$porPagina = enteroGet('por', TAMANOS_PAGINA[0], 1, 100);
if (!in_array($porPagina, TAMANOS_PAGINA, true)) {
    $porPagina = TAMANOS_PAGINA[0];
}
header('Vary: HX-Request');

try {
    $totalPaginas = totalPaginas($porPagina);
    $pagina = min(enteroGet('pagina', 1, 1, PHP_INT_MAX), $totalPaginas);   // ?pagina=999 → la última
    $productos = productosPagina($pagina, $porPagina);
} catch (PDOException $ex) {
    error_log('paginas.php: ' . $ex->getMessage());       // el detalle técnico, al log; al usuario, un mensaje
    http_response_code(500);
    exit('No se puede conectar con la base de datos.');
}

// 2. Petición de htmx: solo el contenido de #listado
if (esPeticionHtmx()) {
    echo vistaListado($productos, $pagina, $totalPaginas, $porPagina);
    exit;
}

// 3. Petición normal: la página entera
echo vistaInicioPagina('Productos: paginación con htmx');
?>
<h1>Productos de la tienda (anterior / siguiente)</h1>
<div id="listado">
    <?= vistaListado($productos, $pagina, $totalPaginas, $porPagina) ?>
</div>
<?= vistaFinPagina() ?>
