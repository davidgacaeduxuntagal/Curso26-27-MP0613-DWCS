<?php
/*
 * 03-disparadores/eco.php?evento=...
 * Dice qué disparador ha hecho la petición, qué elemento (cabecera HX-Trigger = su id) y qué datos han llegado.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

$eventos = ['click', 'once', 'change', 'intro', 'load', 'revealed', 'from'];
$evento = parametro('evento');
if (!in_array($evento, $eventos, true)) {
    http_response_code(400);
    exit('Evento no válido.');
}
$datos = $_GET;
unset($datos['evento']);
$elemento = $_SERVER['HTTP_HX_TRIGGER'] ?? '';
?>
<p>Disparador <strong><?= e($evento) ?></strong> a las <?= hora() ?>
    · elemento (HX-Trigger): <code><?= $elemento === '' ? '(sin id)' : e($elemento) ?></code>
    · datos: <code><?= $datos === [] ? '(ninguno)' : e(urldecode(http_build_query($datos))) ?></code></p>
