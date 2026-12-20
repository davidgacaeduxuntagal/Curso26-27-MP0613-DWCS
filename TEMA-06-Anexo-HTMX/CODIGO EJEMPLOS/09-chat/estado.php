<?php
/*
 * 09-chat/estado.php
 * POST abierto=0|1: cierra o abre el chat (para probar el código 286, que para el sondeo).
 *   - Al cerrar: 204. En la siguiente vuelta del sondeo, nuevos.php responde 286 y cada navegador deja de
 *     preguntar (y añade el aviso de chat cerrado).
 *   - Al abrir: HX-Refresh: true → htmx recarga la página entera (y con ella, el sondeo).
 * En una aplicación real esto solo lo podría hacer quien modere el chat (comprobando su rol en la sesión).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirPost();
exigirAlias();
comprobarCsrf();

$abierto = filter_input(INPUT_POST, 'abierto', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);
if (!is_int($abierto)) {
    http_response_code(422);
    exit('El parámetro abierto debe ser 0 o 1.');
}

modificarChat(function (array $chat) use ($abierto): array {
    $chat['abierto'] = $abierto === 1;
    return $chat;
});

if (!esPeticionHtmx()) {
    header('Location: index.php', true, 303);
} elseif ($abierto === 1) {
    header('HX-Refresh: true');
} else {
    http_response_code(204);
}
