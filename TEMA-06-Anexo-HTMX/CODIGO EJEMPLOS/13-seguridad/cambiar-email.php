<?php
/*
 * 13-seguridad/cambiar-email.php
 * POST email (+ token CSRF): cambia el email de avisos (en la sesión, para la demostración).
 *   - sin token o con uno incorrecto: 403 (htmx lo muestra porque estas páginas intercambian los 4xx);
 *   - email no válido: 422;   - bien: el mensaje y, fuera de banda, el email actual (#email-actual).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirPostConCsrf();

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
if (!is_string($email)) {
    http_response_code(422);
    exit('<p class="mensaje-error">El email no es válido.</p>');
}
$_SESSION['email'] = $email;

if (!esPeticionHtmx()) {
    header('Location: csrf.php', true, 303);
    exit;
}
echo '<p class="mensaje-ok">Email cambiado.</p>';
echo '<strong id="email-actual" hx-swap-oob="true">' . e($email) . '</strong>';
