<?php
/*
 * c1_2.php — Muestra la información de autenticación HTTP que recibe PHP en $_SERVER.
 *
 * Para que el navegador pida usuario y contraseña, protege esta carpeta con Apache (copia ejemplo.htaccess
 * como .htaccess y crea el fichero de usuarios con htpasswd) o usa c1_2b.php, que lo pide desde PHP.
 * Mostrar la contraseña es SOLO didáctico: una aplicación real nunca la muestra ni la guarda en claro.
 */
declare(strict_types=1);

function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

// Si la página no está protegida, estas claves no existen: ?? evita el aviso "Undefined array key"
$usuario = $_SERVER['PHP_AUTH_USER'] ?? '(sin autenticar)';
$clave = $_SERVER['PHP_AUTH_PW'] ?? '';
$metodo = $_SERVER['AUTH_TYPE'] ?? '(ninguno)';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Autenticación HTTP</title>
</head>
<body class="bg-secondary">
<h3 class="text-center mt-3 text-white">Variables PHP_AUTH</h3>
<div class="container mt-3">
    <div class="card text-white bg-primary mb-3 mx-auto" style="max-width: 22rem;">
        <div class="card-header fw-bold text-center">PHP_AUTH</div>
        <div class="card-body fs-5">
            <p class="card-text"><span class="fw-bold">Usuario:</span> "<?= e($usuario) ?>"</p>
            <p class="card-text"><span class="fw-bold">Contraseña:</span> "<?= e($clave) ?>"</p>
            <p class="card-text"><span class="fw-bold">Método:</span> "<?= e($metodo) ?>"</p>
        </div>
    </div>
</div>
</body>
</html>
