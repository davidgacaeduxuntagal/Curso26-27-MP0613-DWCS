<?php
/*
 * e1_2.php — Ejercicio resuelto: pedir las credenciales con header() y comprobar que el usuario es "gestor" y
 * la contraseña "secreto" (datos fijos en el código: solo para aprender; ver e1_3.php con la base de datos).
 *
 * Fíjate en las dos correcciones importantes:
 *  - TODO el PHP que envía cabeceras va antes del <!DOCTYPE html>: después ya habría salida.
 *  - Se rechaza si el usuario es distinto O (||) la contraseña es distinta. Con && bastaría acertar una de las dos.
 */
declare(strict_types=1);

function pedir(): never
{
    header('WWW-Authenticate: Basic realm="Contenido protegido", charset="UTF-8"');
    http_response_code(401);
    echo 'Datos incorrectos o usuario no reconocido';
    exit;
}

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$usuario = $_SERVER['PHP_AUTH_USER'] ?? null;
$clave = $_SERVER['PHP_AUTH_PW'] ?? '';

// hash_equals() compara en tiempo constante (no da pistas por el tiempo de respuesta)
if ($usuario === null || $usuario !== 'gestor' || !hash_equals('secreto', $clave)) {
    pedir();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Autenticación con header()</title>
</head>
<body class="bg-secondary">
<h3 class="text-center mt-3 text-white">Acceso concedido</h3>
<div class="container mt-3">
    <div class="card text-white bg-primary mb-3 mx-auto" style="max-width: 22rem;">
        <div class="card-header fw-bold text-center">PHP_AUTH</div>
        <div class="card-body fs-5">
            <p class="card-text"><span class="fw-bold">Usuario:</span> "<?= e($usuario) ?>"</p>
            <p class="card-text"><span class="fw-bold">Método:</span> "<?= e($_SERVER['AUTH_TYPE'] ?? 'Basic') ?>"</p>
        </div>
    </div>
</div>
</body>
</html>
