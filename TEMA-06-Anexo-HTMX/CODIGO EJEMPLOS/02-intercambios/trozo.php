<?php
/*
 * 02-intercambios/trozo.php?que=id|this|next|find
 * Devuelve un párrafo para las demostraciones de hx-target. El PHP NO sabe dónde se colocará: lo decide la página.
 * (Si quisiera saberlo, htmx se lo dice en la cabecera HX-Target... solo si el destino tiene id.)
 */
declare(strict_types=1);

require __DIR__ . '/datos.php';

$textos = [
    'id' => 'hx-target="#destino-id": va al elemento con ese id.',
    'this' => 'hx-target="this": me he cambiado a mí mismo. Vuelve a hacer clic.',
    'next' => 'hx-target="next .resultado": el siguiente .resultado de la página.',
    'find' => 'hx-target="find .resultado": el primer .resultado de dentro.',
];
$que = $_GET['que'] ?? '';
if (!is_string($que) || !isset($textos[$que])) {
    http_response_code(400);                   // htmx 2 no intercambia las respuestas 4xx (por defecto)
    exit('Parámetro "que" no válido.');
}
?>
<p class="aparece"><?= e($textos[$que]) ?> <span class="pequeno">(<?= hora() ?>)</span></p>
