<?php
/*
 * 02-intercambios/datos.php
 * Datos del Bar Baio (en arrays, para no necesitar base de datos) y las FUNCIONES DE VISTA que pintan una fila
 * de tapa o el pedido de una mesa. Las usan la página (index.php) y los PHP que responden a htmx: así una fila
 * se pinta con el mismo código al cargar la página y al cambiarla.
 */
declare(strict_types=1);

const TAPAS = [
    1 => ['nombre' => 'Pulpo á feira', 'precio' => 12.5, 'descripcion' => 'Con aceite, pimentón y sal gorda, servido sobre madera.'],
    2 => ['nombre' => 'Tortilla de Betanzos', 'precio' => 2.5, 'descripcion' => 'Pincho de tortilla jugosa, poco cuajada.'],
    3 => ['nombre' => 'Pementos de Padrón', 'precio' => 6.0, 'descripcion' => 'Uns pican e outros non.'],
    4 => ['nombre' => 'Zorza con patacas', 'precio' => 8.5, 'descripcion' => 'Carne de cerdo adobada con patatas fritas caseras.'],
    5 => ['nombre' => 'Tarta de Santiago', 'precio' => 4.0, 'descripcion' => 'De almendra, con la cruz de Santiago en azúcar glas.'],
];

/** Pedido de cada mesa: id de la tapa => cantidad */
const MESAS = [
    1 => [1 => 1, 3 => 2],
    2 => [2 => 4, 5 => 2],
    3 => [4 => 1, 1 => 2, 3 => 1],
];

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function euros(float $cantidad): string
{
    return number_format($cantidad, 2, ',', '.') . ' €';
}

/** Hora del servidor (para ver en cada respuesta que es nueva). */
function hora(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone('Europe/Madrid')))->format('H:i:s');
}

/**
 * Fila normal de una tapa. El botón no lleva hx-target ni hx-swap: los HEREDA de la <table> (ver index.php).
 * La URL se escapa con e(): en HTML el & de un atributo se escribe &amp;.
 */
function filaTapa(int $id): string
{
    $tapa = TAPAS[$id];
    $url = 'tapa.php?' . http_build_query(['id' => $id, 'detalle' => 1]);
    return '<tr id="tapa-' . $id . '"><td>' . e($tapa['nombre']) . '</td><td class="numero">' . euros($tapa['precio'])
        . '</td><td><button hx-get="' . e($url) . '">Ver detalle</button></td></tr>';
}

/** La misma fila "abierta", con la descripción. La clase "aparece" la hace aparecer poco a poco (estilos.css). */
function filaTapaDetalle(int $id): string
{
    $tapa = TAPAS[$id];
    return '<tr id="tapa-' . $id . '" class="aparece"><td colspan="2"><strong>' . e($tapa['nombre']) . '</strong>: '
        . e($tapa['descripcion']) . '</td><td><button class="secundario" hx-get="tapa.php?id=' . $id
        . '">Ocultar</button></td></tr>';
}

/** Lista con el pedido de una mesa. */
function pedidoMesa(int $mesa): string
{
    $html = '<ul class="aparece">';
    foreach (MESAS[$mesa] as $idTapa => $cantidad) {
        $html .= '<li>' . $cantidad . ' × ' . e(TAPAS[$idTapa]['nombre']) . ' ('
            . euros($cantidad * TAPAS[$idTapa]['precio']) . ')</li>';
    }
    return $html . '</ul>';
}

function totalMesa(int $mesa): float
{
    $total = 0.0;
    foreach (MESAS[$mesa] as $idTapa => $cantidad) {
        $total += $cantidad * TAPAS[$idTapa]['precio'];
    }
    return $total;
}
