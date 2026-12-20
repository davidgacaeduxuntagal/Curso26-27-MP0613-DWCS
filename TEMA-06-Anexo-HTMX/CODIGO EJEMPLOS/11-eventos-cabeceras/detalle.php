<?php
/*
 * 11-eventos-cabeceras/detalle.php
 * GET detalle.php?id=N: el detalle de un producto para el <dialog> (va a #detalle).
 * Si el producto no existe: 404. htmx 2 no lo intercambia (el diálogo no se abre) y lanza htmx:responseError,
 * que js/eventos.js convierte en un aviso.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

session_write_close();
$id = idProducto($_GET);
try {
    $p = $id === null ? null : producto($id);
} catch (PDOException $ex) {
    error_log('detalle.php: ' . $ex->getMessage());
    http_response_code(500);
    exit('No se puede conectar con la base de datos.');
}
if ($p === null) {
    http_response_code(404);
    exit('Producto no encontrado.');
}
?>
<h2><?= e($p['nombre']) ?></h2>
<p><?= e($p['familia']) ?> · <?= e(euros((float) $p['pvp'])) ?> · <?= e($p['stock']) ?> unidades en las tiendas</p>
<!-- nl2br() después de e(): primero se escapa y después se cambian los saltos de línea por <br> -->
<p><small><?= nl2br(e($p['descripcion'] ?? '')) ?></small></p>
