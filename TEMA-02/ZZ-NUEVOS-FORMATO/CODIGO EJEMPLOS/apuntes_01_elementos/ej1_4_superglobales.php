<?php
/*
 * ej1_4_superglobales.php — Algunas variables superglobales
 * ENLACE: https://www.php.net/manual/es/language.variables.superglobals.php
 * ENLACE: https://www.php.net/manual/es/reserved.variables.server.php
 *
 * Ábrelo en el navegador (http://localhost/.../ej1_4_superglobales.php?modulo=DWCS) y en la terminal
 * (php ej1_4_superglobales.php): en la terminal no hay servidor web y muchas claves de $_SERVER no existen.
 */
$claves = ['PHP_SELF', 'SCRIPT_NAME', 'SERVER_NAME', 'SERVER_ADDR', 'SERVER_PORT', 'DOCUMENT_ROOT',
           'REMOTE_ADDR', 'REQUEST_METHOD', 'QUERY_STRING', 'HTTP_USER_AGENT'];
$modulo = $_GET['modulo'] ?? '(no se ha pasado ?modulo=... en la URL)';

function mostrarGlobal(): string
{
    // Las superglobales se ven dentro de las funciones sin declararlas con global
    return "Método: " . ($_SERVER['REQUEST_METHOD'] ?? 'ninguno (terminal)');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Superglobales</title>
</head>
<body>
<table border="1">
    <thead><tr><th>Clave de $_SERVER</th><th>Valor</th></tr></thead>
    <tbody>
    <?php foreach ($claves as $clave): ?>
        <tr><td><?= $clave ?></td><td><?= htmlspecialchars($_SERVER[$clave] ?? '(no existe)') ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p>$_GET['modulo']: <?= htmlspecialchars($modulo) ?></p>
<p><?= htmlspecialchars(mostrarGlobal()) ?></p>
</body>
</html>
