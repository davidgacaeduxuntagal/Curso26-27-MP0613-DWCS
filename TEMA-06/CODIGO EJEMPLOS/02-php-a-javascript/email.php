<?php
/*
 * 02-php-a-javascript/email.php
 * Muestra el email que llega por GET, para comprobar si la URL estaba bien codificada.
 * Lo abren los enlaces y botones de abrir-email.php.
 */
declare(strict_types=1);

$email = is_string($_GET['email'] ?? null) ? $_GET['email'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Email recibido</title>
</head>
<body>
<p>PHP ha recibido en <code>$_GET['email']</code>: <strong><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></strong></p>
<p><?= filter_var($email, FILTER_VALIDATE_EMAIL) !== false ? 'Es una dirección válida.' : 'No es una dirección válida.' ?></p>
<p><a href="abrir-email.php">Volver</a></p>
</body>
</html>
