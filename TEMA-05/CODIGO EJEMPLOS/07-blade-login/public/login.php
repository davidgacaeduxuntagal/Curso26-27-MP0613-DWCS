<?php
/* login.php — Muestra el formulario de login (vista vistaLogin) con el error guardado en la sesión, si lo hay. */
declare(strict_types=1);
$blade = require __DIR__ . '/../arranque.php';

if (isset($_SESSION['nombre'])) {
    redirigir('portada.php');
}
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
echo $blade->run('vistaLogin', ['error' => $error]);
