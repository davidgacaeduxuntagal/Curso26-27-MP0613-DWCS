<?php
/*
 * 11-eventos-cabeceras/pedido.php
 * POST: finaliza la compra (aquí solo se simula: se guarda el pedido en la sesión y se vacía la cesta).
 *  - Cesta vacía: error con HX-Retarget: #error-cesta + HX-Reswap: innerHTML (como en anadir.php).
 *  - Bien: HX-Location: {"path": "confirmacion.php", "target": "#principal"}
 *    htmx hace una petición GET a confirmacion.php (como un hx-get), coloca la respuesta en #principal y
 *    guarda la URL en el historial. Es como HX-Redirect, pero SIN recargar la página entera.
 *    Además, HX-Trigger: carritoCambiado (htmx procesa HX-Trigger antes que HX-Location) para que el
 *    contador y la cesta se vacíen.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirCambio('POST');

$cesta = cesta();
if ($cesta === []) {
    header('HX-Retarget: #error-cesta');
    header('HX-Reswap: innerHTML');
    exit('La cesta está vacía.');
}

try {
    $total = 0.0;
    foreach ($cesta as $id => $unidades) {
        $p = producto($id);
        $total += $p === null ? 0 : $unidades * (float) $p['pvp'];
    }
} catch (PDOException $ex) {
    error_log('pedido.php: ' . $ex->getMessage());
    http_response_code(500);
    exit('No se puede conectar con la base de datos.');
}
$cupon = $_SESSION['cupon'] ?? null;
if ($cupon !== null) {
    $total -= $total * CUPONES[$cupon] / 100;
}

$_SESSION['ultimo_pedido'] = [
    'numero' => ($_SESSION['ultimo_pedido']['numero'] ?? 1000) + 1,
    'unidades' => array_sum($cesta),
    'total' => round($total, 2),
];
$_SESSION['cesta'] = [];
unset($_SESSION['cupon']);

header('HX-Trigger: carritoCambiado');
header('HX-Location: ' . json_encode(['path' => 'confirmacion.php', 'target' => '#principal'], JSON_THROW_ON_ERROR));
