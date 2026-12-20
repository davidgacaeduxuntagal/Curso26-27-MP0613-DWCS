<?php
/*
 * login.php — Autenticación del usuario con un formulario.
 *
 * Toda la lógica va ANTES del HTML: así header('Location: ...') funciona siempre (después de enviar HTML
 * daría el aviso "headers already sent"). Los errores se guardan en la sesión y se redirige a esta misma
 * página (patrón PRG): si el usuario pulsa F5, no se reenvía el formulario.
 */
declare(strict_types=1);
session_start();
require_once __DIR__ . '/conexion.php';

function error(string $mensaje): never
{
    $_SESSION['error'] = $mensaje;
    redirigir('login.php');
}

// Si ya ha iniciado sesión, no tiene sentido volver a pedírsela
if (isset($_SESSION['nombre'])) {
    redirigir('listado.php');
}

if (isset($_POST['login'])) {
    $nombre = trim($_POST['usuario'] ?? '');
    $pass = trim($_POST['pass'] ?? '');
    // required en el HTML no basta: se puede enviar solo con espacios, o saltárselo
    if ($nombre === '' || $pass === '') {
        error('El nombre y la contraseña no pueden estar vacíos ni contener solo espacios.');
    }
    $stmt = conectar()->prepare('SELECT pass FROM usuarios WHERE usuario = :u');
    $stmt->execute([':u' => $nombre]);
    $hash = $stmt->fetchColumn();
    if ($hash === false || !password_verify($pass, $hash)) {
        error('Nombre de usuario o contraseña incorrectos.');   // el mismo mensaje en los dos casos
    }
    // Credenciales correctas: nuevo identificador de sesión y guardamos el usuario
    session_regenerate_id(true);
    $_SESSION['nombre'] = $nombre;
    redirigir('listado.php');
}

// Mensaje "flash": se muestra una vez y se borra
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require __DIR__ . '/cabeza-html.php'; ?>
    <title>Login</title>
</head>
<body class="bg-secondary-subtle">
<div class="container mt-5">
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 24rem">
            <div class="card-header"><h3>Login</h3></div>
            <div class="card-body">
                <form method="post" action="login.php">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" placeholder="usuario" name="usuario" required>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                        <input type="password" class="form-control" placeholder="contraseña" name="pass" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-success float-end">Login</button>
                </form>
            </div>
        </div>
    </div>
    <?php if ($error !== null): ?>
        <div class="alert alert-danger mt-3 text-center"><?= e($error) ?></div>
    <?php endif; ?>
</div>
</body>
</html>
