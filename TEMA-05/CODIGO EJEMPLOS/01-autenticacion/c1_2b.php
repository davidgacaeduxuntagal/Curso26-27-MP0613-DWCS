<?php
/*
 * c1_2b.php — Pedir las credenciales HTTP desde PHP, sin .htaccess.
 *
 * Si el navegador no envía credenciales, se responde con el código 401 y la cabecera WWW-Authenticate:
 * el navegador muestra su ventana de usuario y contraseña. Las cabeceras se envían ANTES de cualquier salida.
 * (Ojo: esto solo PIDE las credenciales; comprobarlas es cosa nuestra: ver e1_2.php y e1_3.php.)
 */
if (!isset($_SERVER['PHP_AUTH_USER'])) {
    header('WWW-Authenticate: Basic realm="Contenido restringido", charset="UTF-8"');
    http_response_code(401);
    echo 'Usuario no reconocido';          // solo se ve si se pulsa "Cancelar"
    exit;
}
echo 'Has escrito el usuario: ' . htmlspecialchars($_SERVER['PHP_AUTH_USER'], ENT_QUOTES, 'UTF-8');
