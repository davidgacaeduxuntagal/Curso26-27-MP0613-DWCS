<?php
/*
 * mostrar.php — Muestra las preferencias guardadas en la sesión y permite borrarlas.
 * Solo se borran las preferencias (unset de su clave), no toda la sesión: session_unset() borraría también
 * cualquier otro dato que la aplicación tuviera en ella.
 */
declare(strict_types=1);
session_start();
require 'opciones.php';

if (isset($_POST['borrar'])) {
    if (isset($_SESSION['preferencias'])) {
        unset($_SESSION['preferencias']);
        $_SESSION['mensaje'] = 'Preferencias borradas.';
    } else {
        $_SESSION['mensaje'] = 'Debes fijar primero las preferencias.';
    }
    redirigir('mostrar.php');
}

$guardadas = $_SESSION['preferencias'] ?? [];
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require 'cabeza-html.php'; ?>
    <title>Mostrar preferencias</title>
</head>
<body class="bg-secondary">
<div class="container mt-4">
    <div class="card text-white bg-success mx-auto" style="max-width: 35rem">
        <div class="card-body fs-5">
            <h3 class="card-title"><i class="fa-solid fa-user-gear me-2"></i>Preferencias</h3>
            <?php if ($mensaje !== null): ?>
                <p class="card-text fw-bold text-warning"><?= e($mensaje) ?></p>
            <?php endif; ?>
            <?php foreach (PREFERENCIAS as $clave => $pref): ?>
                <p class="card-text"><span class="fw-bold"><?= e($pref['titulo']) ?>:</span>
                    <?= e(isset($guardadas[$clave]) ? $pref['opciones'][$guardadas[$clave]] : 'No establecido') ?></p>
            <?php endforeach; ?>
            <form method="post" class="d-flex gap-2">
                <a href="preferencias.php" class="btn btn-primary">Establecer</a>
                <button type="submit" name="borrar" class="btn btn-danger">Borrar</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
