<?php
/*
 * e1_3.php — Ejercicio resuelto: credenciales HTTP comprobadas con la tabla "usuarios" de la base de datos
 * "proyecto" (datos/usuarios.sql: admin / secreto y gestor / pass).
 *
 * La tabla guarda el hash de password_hash(); para comprobar se lee el hash del usuario y se usa
 * password_verify(). No se puede buscar "WHERE pass = hash(...)": cada hash lleva una sal aleatoria distinta.
 */
declare(strict_types=1);

// 1) Si el navegador no ha enviado credenciales, las pedimos
if (!isset($_SERVER['PHP_AUTH_USER'])) {
    header('WWW-Authenticate: Basic realm="Contenido restringido", charset="UTF-8"');
    http_response_code(401);
    exit('Usuario no reconocido');
}

// 2) Conexión a la base de datos "proyecto" (si tu MySQL usa otro puerto, cámbialo en el DSN)
$puerto = getenv('DB_PUERTO') ?: '3306';
$dsn = "mysql:host=localhost;port=$puerto;dbname=proyecto;charset=utf8mb4";
try {
    $conProyecto = new PDO($dsn, 'gestor', 'secreto', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    exit('Error al conectar con la base de datos');
}

// 3) Consulta preparada: buscamos SOLO por el usuario y recuperamos su hash
$stmt = $conProyecto->prepare('SELECT pass FROM usuarios WHERE usuario = :u');
$stmt->execute([':u' => $_SERVER['PHP_AUTH_USER']]);
$hash = $stmt->fetchColumn();              // false si no hay ninguna fila

// 4) Si el usuario no existe o la contraseña no coincide, volvemos a pedir las credenciales
if ($hash === false || !password_verify($_SERVER['PHP_AUTH_PW'] ?? '', $hash)) {
    header('WWW-Authenticate: Basic realm="Contenido restringido", charset="UTF-8"');
    http_response_code(401);
    exit('Usuario o contraseña incorrectos');
}

$info = password_get_info($hash);           // algoritmo y opciones con que se calculó el hash
$stmt = null;
$conProyecto = null;                        // opcional: PDO cierra la conexión al terminar el script
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Autenticación con la base de datos</title>
</head>
<body class="bg-light">
<h4 class="mt-3 text-center fw-bold">Acceso concedido</h4>
<div class="container mt-3">
    <div class="row">
        <div class="col-md-4 fw-bold">Nombre de usuario:</div>
        <div class="col-md-8"><?= htmlspecialchars($_SERVER['PHP_AUTH_USER'], ENT_QUOTES, 'UTF-8') ?></div>
    </div>
    <div class="row">
        <div class="col-md-4 fw-bold">Algoritmo del hash guardado:</div>
        <div class="col-md-8"><?= htmlspecialchars($info['algoName'], ENT_QUOTES, 'UTF-8') ?>
            (coste <?= (int) ($info['options']['cost'] ?? 0) ?>)</div>
    </div>
</div>
</body>
</html>
