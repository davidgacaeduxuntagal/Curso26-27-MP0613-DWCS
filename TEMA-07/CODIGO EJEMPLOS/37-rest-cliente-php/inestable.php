<?php
/*
 * 37-rest-cliente-php/inestable.php
 *  Un servicio "que falla a ratos", para probar los reintentos de un cliente (rest-cliente.php):
 *  las dos primeras peticiones de cada ronda responden 503 Service Unavailable con Retry-After: 1 y la
 *  tercera, 200. GET /reiniciar pone el contador a cero. Se arranca con servidorLocal().
 */
declare(strict_types=1);

$contador = sys_get_temp_dir() . '/tienda-inestable-' . ($_SERVER['SERVER_PORT'] ?? '0') . '.txt';
header('Content-Type: application/json; charset=utf-8');
if (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === '/reiniciar') {
    file_put_contents($contador, '0');
    echo '{"ok":true}';
    return;
}
$intento = (int) @file_get_contents($contador) + 1;
file_put_contents($contador, (string) $intento);
if ($intento % 3 !== 0) {
    http_response_code(503);
    header('Retry-After: 1');
    echo json_encode(['type' => 'about:blank', 'title' => 'Servicio no disponible', 'status' => 503, 'detail' => "Intento $intento: vuelve a probar"]);
    return;
}
echo json_encode(['mensaje' => "Por fin, al intento $intento"], JSON_UNESCAPED_UNICODE);
