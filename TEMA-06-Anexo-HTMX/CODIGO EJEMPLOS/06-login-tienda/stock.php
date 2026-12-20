<?php
/*
 * 06-login-tienda/stock.php?id=N
 * Unidades de un producto en cada tienda (lo pide el botón "Ver" del listado). Devuelve un trozo de HTML.
 * También comprueba la sesión: si ha caducado, contesta 401 con HX-Redirect: login.php.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();
exigirSesion();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!is_int($id)) {
    http_response_code(400);
    exit('Producto no válido.');
}
try {
    $stock = stockProducto($id);
} catch (PDOException $ex) {
    error_log('stock.php: ' . $ex->getMessage());
    exit('<span class="error">No disponible</span>');
}
if ($stock === null) {
    http_response_code(404);
    exit('No existe ese producto.');
}
if ($stock === []) {
    exit('<span class="pequeno aparece">Sin existencias</span>');
}
$partes = array_map(fn(array $s): string => e($s['nombre']) . ': ' . (int) $s['unidades'], $stock);
echo '<span class="pequeno aparece">', implode(' · ', $partes), '</span>';
