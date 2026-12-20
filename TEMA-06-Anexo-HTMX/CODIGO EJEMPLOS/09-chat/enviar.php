<?php
/*
 * 09-chat/enviar.php
 * POST texto=...: guarda un mensaje del usuario de la sesión.
 *
 *   - con htmx: 204 (nada que intercambiar) + la cabecera HX-Trigger: mensajeEnviado. htmx lanza ese evento en
 *     el formulario; sube hasta <body> y el sondeo, que escucha "mensajeEnviado from:body", pide enseguida los
 *     mensajes nuevos (el tuyo incluido). Así los mensajes solo llegan por un camino y nunca se duplican.
 *   - sin JavaScript: PRG (303 a index.php).
 *   - errores: 422 (mensaje vacío o largo), 409 (chat cerrado), 403 (sin token CSRF), 401 + HX-Redirect (sin
 *     alias). htmx 2 NO intercambia las respuestas 4xx: el formulario muestra el texto con hx-on::response-error.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirPost();
$alias = exigirAlias();
comprobarCsrf();

$texto = limpiarTexto($_POST['texto'] ?? '');
if ($texto === '' || mb_strlen($texto) > MAX_LONGITUD) {
    http_response_code(422);
    exit('El mensaje debe tener entre 1 y ' . MAX_LONGITUD . ' caracteres.');
}

$cerrado = false;
modificarChat(function (array $chat) use ($alias, $texto, &$cerrado): array {
    if (!$chat['abierto']) {
        $cerrado = true;
        return $chat;
    }
    $chat['ultimo_id']++;
    $chat['mensajes'][] = ['id' => $chat['ultimo_id'], 'alias' => $alias, 'texto' => $texto, 'hora' => date('H:i')];
    $chat['mensajes'] = array_slice($chat['mensajes'], -MAX_MENSAJES);      // solo los últimos
    return $chat;
});

if ($cerrado) {
    http_response_code(409);
    exit('El chat está cerrado.');
}

if (esPeticionHtmx()) {
    http_response_code(204);
    header('HX-Trigger: mensajeEnviado');
} else {
    header('Location: index.php', true, 303);
}
