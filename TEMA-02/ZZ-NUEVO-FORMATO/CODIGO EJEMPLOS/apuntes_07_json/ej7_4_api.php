<?php
/*
 * ej7_4_api.php — Una página que devuelve JSON (una pequeña API)
 * ENLACE: https://www.php.net/manual/es/function.header.php
 *
 * ENUNCIADO EJEMPLO: ej7_4_api.php?ciclo=DAW devuelve en JSON los módulos de ese ciclo. Si el ciclo no existe,
 * responde con el código HTTP 404 y un mensaje de error, también en JSON.
 * Pruébalo en el navegador o con: curl -i "http://localhost/.../ej7_4_api.php?ciclo=DAW"
 */
$ciclos = [
    'DAW' => ['DWCS' => 'Desarrollo web en entorno servidor', 'DWEC' => 'Desarrollo web en entorno cliente'],
    'DAM' => ['PMDM' => 'Programación multimedia y dispositivos móviles', 'PSP' => 'Programación de servicios y procesos'],
];
$ciclo = strtoupper(trim($_GET['ciclo'] ?? ''));

header('Content-Type: application/json; charset=utf-8');   // antes de enviar nada
if (!array_key_exists($ciclo, $ciclos)) {
    http_response_code(404);
    echo json_encode(['error' => "No existe el ciclo «{$ciclo}»"], JSON_UNESCAPED_UNICODE);
    exit;
}
$modulos = [];
foreach ($ciclos[$ciclo] as $codigo => $nombre) {
    $modulos[] = ['codigo' => $codigo, 'nombre' => $nombre];
}
echo json_encode(['ciclo' => $ciclo, 'modulos' => $modulos], JSON_UNESCAPED_UNICODE);
