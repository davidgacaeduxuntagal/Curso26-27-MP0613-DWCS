<?php
/*
 * 08-paginacion-scroll/scroll-infinito.php
 * Scroll infinito: al bajar hasta el final de la tabla se cargan solos los productos siguientes.
 *
 *  - La ÚLTIMA fila de cada bloque lleva hx-get="scroll-infinito.php?pagina=N+1", hx-trigger="revealed" y
 *    hx-swap="afterend": cuando esa fila aparece en la pantalla, htmx pide el bloque siguiente y lo coloca
 *    DESPUÉS de ella. La nueva última fila lleva a su vez el disparador de la página siguiente, y así hasta el
 *    final (el último bloque ya no lo lleva y se para).
 *  - "revealed" solo vigila el scroll de la VENTANA. Si la tabla estuviera dentro de una caja con su propia
 *    barra de desplazamiento (overflow: auto), habría que usar hx-trigger="intersect once".
 *  - Si la ventana es tan alta que la última fila ya se ve al cargar, se dispara enseguida y se encadenan las
 *    peticiones hasta llenar la pantalla: es lo esperado.
 *  - Cada bloque tarda 0,3 s a propósito (usleep) para que se vea el indicador "Cargando…".
 *
 * Necesita la base de datos "proyecto". Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/08-paginacion-scroll/scroll-infinito.php  (haz la ventana pequeña y baja).
 * F12 → Red: una petición GET scroll-infinito.php?pagina=N cada vez que llegas al final.
 */
declare(strict_types=1);

require __DIR__ . '/modelo.php';
require __DIR__ . '/vistas.php';

const POR_PAGINA = 5;

/** Filas de una página; la última lleva el disparador de la página siguiente (si la hay). */
function vistaBloque(int $pagina, int $totalPaginas): string
{
    $atributos = [];
    if ($pagina < $totalPaginas) {
        $atributos = [
            'hx-get' => 'scroll-infinito.php?' . http_build_query(['pagina' => $pagina + 1]),
            'hx-trigger' => 'revealed',          // cuando la fila aparece en la pantalla (una vez)
            'hx-swap' => 'afterend',             // las filas nuevas, justo DESPUÉS de esta fila
            'hx-indicator' => '#cargando',
        ];
    }
    return vistaFilas(productosPagina($pagina, POR_PAGINA), $atributos);
}

header('Vary: HX-Request');
try {
    $totalPaginas = totalPaginas(POR_PAGINA);
    $pagina = min(enteroGet('pagina', 1, 1, PHP_INT_MAX), $totalPaginas);
    if (esPeticionHtmx()) {
        usleep(300_000);                     // 0,3 s: solo para que se vea el indicador
        echo vistaBloque($pagina, $totalPaginas);
        exit;
    }
    $primerBloque = vistaBloque(1, $totalPaginas);   // la página completa empieza siempre por el principio
} catch (PDOException $ex) {
    error_log('scroll-infinito.php: ' . $ex->getMessage());
    http_response_code(500);
    exit('No se puede conectar con la base de datos.');
}

echo vistaInicioPagina('Productos: scroll infinito con htmx');
?>
<h1>Productos de la tienda (scroll infinito)</h1>
<table>
    <?= vistaCabeceraTabla() ?>
    <tbody>
    <?= $primerBloque ?>
    </tbody>
</table>
<p id="cargando" class="htmx-indicator">Cargando más productos…</p>
<noscript><p>Sin JavaScript no hay scroll infinito: usa <a href="paginas.php">la paginación</a>.</p></noscript>
<?= vistaFinPagina() ?>
