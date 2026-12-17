<?php
/*
 * 01-javascript-ajax/email.php
 * El servidor recibe el email (POST), lo vuelve a validar y contesta con una línea de TEXTO.
 *
 * Lo usan las tres páginas de esta carpeta:
 *  - validar-email.html lo pone como action del formulario: el navegador carga una página nueva con este texto;
 *  - ajax-jquery.html y ajax-fetch.html lo llaman por AJAX: el texto llega a JavaScript, que lo escribe en la
 *    página sin recargarla.
 * Pruébalo también sin navegador:  curl -d "email=ana@example.com" http://localhost:8000/01-javascript-ajax/email.php
 */
declare(strict_types=1);

// Siempre texto plano en UTF-8 (y nada escrito antes de header(): ni un espacio)
header('Content-Type: text/plain; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);                     // 405: método no permitido
    exit('Envía el email por POST.');
}

// Lo que llega puede no existir o ser un array (email[]=...): solo aceptamos un texto
$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';

// El servidor NUNCA se fía de la validación del navegador
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    http_response_code(422);                     // 422: datos no válidos
    exit('La dirección de correo no es válida.');
}

// Aquí se guardaría en la base de datos. Como la respuesta es text/plain, el navegador no interpreta
// el email como HTML (con text/html habría que escribir htmlspecialchars($email)).
echo "Suscripción registrada: $email";
