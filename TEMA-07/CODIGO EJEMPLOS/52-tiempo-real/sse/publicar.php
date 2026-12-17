<?php
/*
 * 52-tiempo-real/sse/publicar.php
 *  La cocina avisa de que un pedido está listo: POST con pedido y mesa. Guarda el evento (con un id que
 *  siempre crece) en sse/datos/pedidos-listos.json; eventos.php se lo hará llegar a todas las pantallas.
 *  Responde JSON: 201 con el evento creado o 422 si los datos no valen.
 */
declare(strict_types=1);

require_once __DIR__ . '/../../09-comun-api/utilidades.php';

header('Content-Type: application/json; charset=utf-8');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => 'Usa POST']);
    exit;
}

$pedido = filter_input(INPUT_POST, 'pedido', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 999]]);
$mesa = filter_input(INPUT_POST, 'mesa', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 30]]);
if (!$pedido || !$mesa) {
    http_response_code(422);
    echo json_encode(['error' => 'El pedido (1-999) y la mesa (1-30) deben ser números'], JSON_UNESCAPED_UNICODE);
    exit;
}

$fichero = rutaDatos('pedidos-listos.json');
$f = fopen($fichero, 'c+');
flock($f, LOCK_EX);                                       // dos cocineros a la vez no se pisan el id
$eventos = json_decode(stream_get_contents($f) ?: '[]', true) ?: [];
$id = ($eventos === [] ? 0 : end($eventos)['id']) + 1;
$evento = ['id' => $id, 'tipo' => 'listo', 'datos' => ['pedido' => $pedido, 'mesa' => $mesa, 'hora' => date('H:i:s')]];
$eventos[] = $evento;
$eventos = array_slice($eventos, -50);                    // solo los 50 últimos
ftruncate($f, 0);
rewind($f);
fwrite($f, json_encode($eventos, JSON_UNESCAPED_UNICODE));
flock($f, LOCK_UN);
fclose($f);

http_response_code(201);
echo json_encode($evento, JSON_UNESCAPED_UNICODE);
