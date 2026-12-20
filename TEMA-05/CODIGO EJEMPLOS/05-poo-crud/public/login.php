<?php
/* login.php — Formulario de acceso. Toda la lógica antes del HTML; errores en la sesión y PRG. */
declare(strict_types=1);
require __DIR__ . '/../comun.php';

if (isset($_POST['login'])) {
    $nombre = trim((string) ($_POST['usuario'] ?? ''));
    $pass = trim((string) ($_POST['pass'] ?? ''));
    if ($nombre === '' || $pass === '') {
        flash('El nombre y la contraseña no pueden estar vacíos ni contener solo espacios.');
        redirigir('login.php');
    }
    $usuario = new Usuario();
    if (!$usuario->isValido($nombre, $pass)) {
        flash('Credenciales inválidas');
        redirigir('login.php');
    }
    session_regenerate_id(true);
    $_SESSION['nombre'] = $nombre;
    redirigir('listado.php');
}
$mensaje = flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require __DIR__ . '/../cabeza-html.php'; ?>
    <title>Login</title>
</head>
<body class="bg-secondary-subtle">
<div class="container mt-5">
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 24rem">
            <div class="card-header"><h3>Login</h3></div>
            <div class="card-body">
                <form method="post">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" placeholder="usuario" name="usuario" required>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                        <input type="password" class="form-control" placeholder="contraseña" name="pass" required>
                    </div>
                    <a href="listado.php" class="btn btn-info">Acceso como invitado</a>
                    <button type="submit" name="login" class="btn btn-success float-end">Login</button>
                </form>
            </div>
        </div>
    </div>
    <?php if ($mensaje !== null): ?>
        <div class="alert alert-danger mt-3 text-center"><?= e($mensaje) ?></div>
    <?php endif; ?>
</div>
</body>
</html>
