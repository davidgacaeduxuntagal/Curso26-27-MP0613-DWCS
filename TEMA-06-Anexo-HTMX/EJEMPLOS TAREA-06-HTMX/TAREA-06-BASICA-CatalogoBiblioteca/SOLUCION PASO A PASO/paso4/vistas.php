<?php
/*
 * vistas.php — El HTML de los resultados. Cada trozo lo pinta UNA función, que usan tanto la página entera
 * (index.php) como las respuestas a htmx (buscar.php): la tabla sale igual de las dos formas.
 */
// cargar las funciones (e(), la configuración)
declare(strict_types=1);

require_once __DIR__ . '/biblioteca.php';

// función resumen(array $filtros, int $total): string -> «40 libros.», «2 libros con «rivas».», «No hay libros que coincidan con «…».»
function resumen(array $filtros, int $total): string
{
    $q = $filtros['q'];
    $enGenero = $filtros['genero'] !== '' ? ' en ' . $filtros['genero'] : '';
    if ($total === 0) {
        return $q === '' ? "No hay libros{$enGenero}." : "No hay libros que coincidan con «{$q}»{$enGenero}.";
    }
    $libros = $total === 1 ? '1 libro' : "{$total} libros";
    return $libros . ($q === '' ? '' : " con «{$q}»") . $enGenero . '.';
}

// función pintarResultados(array $filtros, int $total, array $libros): void -> lo que va DENTRO de #resultados: el resumen y la tabla, o el aviso si no hay libros
function pintarResultados(array $filtros, int $total, array $libros): void
{
    if ($total === 0): ?>
        <p class="vacio"><?= e(resumen($filtros, $total)) ?></p>
<?php else: ?>
        <p class="resumen"><?= e(resumen($filtros, $total)) ?></p>
        <table class="libros">
            <thead>
                <tr><th scope="col">Título</th><th scope="col">Autor</th><th scope="col">Género</th><th scope="col">Año</th><th scope="col">Disponibles</th></tr>
            </thead>
            <tbody>
<?php
        pintarFilas($libros);
        // al final de la tabla, la fila con «Cargar más» (si quedan libros)
        pintarCargarMas($filtros, $total);
        ?>
            </tbody>
        </table>
<?php endif;
}

// función pintarFilas(array $libros): void -> una fila <tr> por libro (todo escapado con e())
function pintarFilas(array $libros): void
{
    foreach ($libros as $libro):
        $disponibles = (int) $libro['disponibles']; ?>
                <tr>
                    <td><?= e($libro['titulo']) ?></td>
                    <td><?= e($libro['autor']) ?></td>
                    <td><?= e($libro['genero']) ?></td>
                    <td class="num"><?= (int) $libro['anio'] ?></td>
                    <td class="num<?= $disponibles === 0 ? ' agotado' : '' ?>"><?= $disponibles === 0 ? 'prestados' : $disponibles ?></td>
                </tr>
<?php endforeach;
}

// función urlBusqueda(string $pagina, array $filtros, int $numero): string -> «index.php?q=...&genero=...&pagina=3» (http_build_query codifica los valores)
function urlBusqueda(string $pagina, array $filtros, int $numero): string
{
    return $pagina . '?' . http_build_query(['q' => $filtros['q'], 'genero' => $filtros['genero'], 'pagina' => $numero]);
}

// función pintarCargarMas(array $filtros, int $total): void -> la fila con el enlace a la página siguiente; con htmx, la fila se sustituye a sí misma (outerHTML) por las 10 filas siguientes y su propio «Cargar más»
function pintarCargarMas(array $filtros, int $total): void
{
    $vistos = $filtros['pagina'] * POR_PAGINA;
    if ($vistos >= $total) {
        return;                       // ya se ven todos: no hay botón
    }
    // sin JavaScript, el enlace lleva a la página entera con los 10 siguientes (index.php?...&pagina=2 enseña 20);
    // con htmx, hx-get pide a buscar.php solo las filas nuevas y hx-target="closest tr" es la fila del botón
    $siguiente = $filtros['pagina'] + 1;
    ?>
                <tr class="mas">
                    <td colspan="5">
                        <a class="boton" href="<?= e(urlBusqueda('index.php', $filtros, $siguiente)) ?>"
                           hx-get="<?= e(urlBusqueda('buscar.php', $filtros, $siguiente)) ?>" hx-target="closest tr" hx-swap="outerHTML">Cargar más (quedan <?= $total - $vistos ?>)</a>
                    </td>
                </tr>
<?php
}
