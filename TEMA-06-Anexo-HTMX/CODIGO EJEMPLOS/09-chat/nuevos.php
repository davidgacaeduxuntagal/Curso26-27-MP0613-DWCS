<?php
/*
 * 09-chat/nuevos.php
 * GET nuevos.php?desde=N — la pide el sondeo (hx-trigger="every 2s") cada 2 segundos.
 *
 *   - 286 si el chat está cerrado: htmx intercambia la respuesta (el aviso se añade al final) y PARA el sondeo
 *     de ese elemento (es un código propio de htmx, no un código HTTP estándar);
 *   - 204 (sin cuerpo) si no hay mensajes con id > N: htmx no toca la página;
 *   - 200 con los mensajes nuevos (se añaden con beforeend) y, fuera de banda (hx-swap-oob), el campo oculto
 *     #desde con el id del último, para que la siguiente petición pida desde ahí.
 *
 * Ojo: devolver 200 con el cuerpo vacío también funciona con beforeend (no añade nada), pero con un
 * hx-swap="innerHTML" BORRARÍA el contenido; el 204 deja claro que no hay que hacer nada.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas.php';

exigirAlias();
// PHP bloquea el fichero de la sesión mientras dura cada petición: con un sondeo cada 2 s conviene soltarlo
// en cuanto ya no hace falta, para no hacer esperar a las demás peticiones del mismo usuario.
session_write_close();
$chat = leerChat();

if (!$chat['abierto']) {
    http_response_code(286);
    echo vistaChatCerrado();
    exit;
}

$desde = filter_input(INPUT_GET, 'desde', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$desde = is_int($desde) ? $desde : 0;          // sin "desde" (o no válido): todos los guardados
$nuevos = array_values(array_filter($chat['mensajes'], fn(array $m) => $m['id'] > $desde));

if ($nuevos === []) {
    http_response_code(204);
    exit;
}

echo vistaMensajes($nuevos);
echo vistaDesde($chat['ultimo_id'], oob: true);
