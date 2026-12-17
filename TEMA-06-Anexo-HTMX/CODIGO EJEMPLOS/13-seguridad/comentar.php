<?php
/*
 * 13-seguridad/comentar.php
 * POST autor, texto (+ token CSRF): guarda un comentario y devuelve SOLO ese comentario (htmx lo coloca al
 * principio de #comentarios con hx-swap="afterbegin"). Sin JavaScript: PRG a comentarios.php.
 * El fragmento se escapa igual que la página: la respuesta a htmx también es HTML que va al navegador.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/comentarios-datos.php';

exigirPostConCsrf();

$autor = is_string($_POST['autor'] ?? null) ? trim($_POST['autor']) : '';
$texto = is_string($_POST['texto'] ?? null) ? trim($_POST['texto']) : '';
if ($autor === '' || $texto === '' || mb_strlen($autor) > 30 || mb_strlen($texto) > 300) {
    http_response_code(422);
    exit('<p class="mensaje-error">El nombre (hasta 30 caracteres) y el comentario (hasta 300) son obligatorios.</p>');
}
$nuevo = anadirComentario($autor, $texto);
$formato = ($_POST['formato'] ?? '') === '1';

if (esPeticionHtmx()) {
    echo vistaComentario($nuevo, $formato);
} else {
    header('Location: comentarios.php' . ($formato ? '?formato=1' : ''), true, 303);
}
