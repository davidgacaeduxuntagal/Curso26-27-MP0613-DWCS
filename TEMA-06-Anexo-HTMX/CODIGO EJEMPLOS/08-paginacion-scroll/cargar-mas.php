<?php
/*
 * 08-paginacion-scroll/cargar-mas.php
 * Botón "Cargar más": cada clic añade los 5 productos siguientes al final de la tabla.
 *
 *  - El botón está en la última fila de la tabla (<tr id="fila-cargar-mas">). Con hx-target="closest tr" y
 *    hx-swap="outerHTML", la respuesta SUSTITUYE a esa fila: trae las 5 filas nuevas y, al final, una fila
 *    "Cargar más" nueva que apunta a la página siguiente (o un aviso si ya no quedan productos).
 *    Así no hace falta guardar en ningún sitio "por qué página voy": lo lleva el propio botón.
 *  - Sin JavaScript, el enlace carga cargar-mas.php?pagina=N, que pinta las N primeras páginas de golpe.
 *  - Con htmx (HX-Request: true) la respuesta son solo filas <tr>: htmx 2 las analiza dentro de un <template>,
 *    así que unas <tr> sueltas se colocan bien en la tabla.
 *
 * Necesita la base de datos "proyecto". Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/08-paginacion-scroll/cargar-mas.php
 * F12 → Red: GET cargar-mas.php?pagina=2, ?pagina=3...; en Elementos, cómo crece el <tbody>.
 */
declare(strict_types=1);

require __DIR__ . '/modelo.php';
require __DIR__ . '/vistas.php';

const POR_PAGINA = 5;

/** La fila con el botón "Cargar más" (o el aviso final si ya no hay más páginas). */
function vistaFilaCargarMas(int $siguiente, int $totalPaginas, int $totalProductos): string
{
    if ($siguiente > $totalPaginas) {
        return '<tr><td colspan="4" class="nota">Ya están todos los productos (' . $totalProductos . ').</td></tr>';
    }
    $url = e('cargar-mas.php?' . http_build_query(['pagina' => $siguiente]));
    // hx-indicator="closest tr": mientras dura la petición, la fila recibe la clase htmx-request y se ve
    // el <span class="htmx-indicator"> que hay dentro
    return <<<HTML
        <tr id="fila-cargar-mas">
            <td colspan="4">
                <a class="boton" href="$url"
                   hx-get="$url"
                   hx-target="closest tr"
                   hx-swap="outerHTML"
                   hx-indicator="closest tr">Cargar más</a>
                <span class="htmx-indicator">Cargando…</span>
            </td>
        </tr>
        HTML;
}

header('Vary: HX-Request');
try {
    $totalProductos = contarProductos();
    $totalPaginas = totalPaginas(POR_PAGINA);
    $pagina = min(enteroGet('pagina', 1, 1, PHP_INT_MAX), $totalPaginas);
    if (esPeticionHtmx()) {
        // htmx: solo la página pedida + la nueva fila "Cargar más"
        echo vistaFilas(productosPagina($pagina, POR_PAGINA));
        echo vistaFilaCargarMas($pagina + 1, $totalPaginas, $totalProductos);
        exit;
    }
    // Sin htmx: las $pagina primeras páginas de una vez (una "página" de $pagina * 5 productos)
    $productos = productosPagina(1, $pagina * POR_PAGINA);
} catch (PDOException $ex) {
    error_log('cargar-mas.php: ' . $ex->getMessage());
    http_response_code(500);
    exit('No se puede conectar con la base de datos.');
}

echo vistaInicioPagina('Productos: cargar más con htmx');
?>
<h1>Productos de la tienda ("Cargar más")</h1>
<table>
    <?= vistaCabeceraTabla() ?>
    <tbody>
    <?= vistaFilas($productos) ?>
    <?= vistaFilaCargarMas($pagina + 1, $totalPaginas, $totalProductos) ?>
    </tbody>
</table>
<?= vistaFinPagina() ?>
