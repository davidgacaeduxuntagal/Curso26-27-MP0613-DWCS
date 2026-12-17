<?php
/*
 * preferencias.php — El usuario elige sus preferencias y se guardan en la sesión.
 *
 * - Lógica antes del HTML; al guardar se redirige a esta misma página (PRG) con un mensaje flash.
 * - Cada valor recibido se comprueba contra la lista de opciones (el <select> se puede manipular).
 * - Las preferencias guardadas salen seleccionadas en los cuadros desplegables.
 */
declare(strict_types=1);
session_start();
require 'opciones.php';

if (isset($_POST['establecer'])) {
    $nuevas = [];
    foreach (PREFERENCIAS as $clave => $pref) {
        $valor = $_POST[$clave] ?? null;
        if (!is_string($valor) || !array_key_exists($valor, $pref['opciones'])) {
            $_SESSION['mensaje'] = "Valor no válido en «{$pref['titulo']}».";
            redirigir('preferencias.php');
        }
        $nuevas[$clave] = $valor;
    }
    $_SESSION['preferencias'] = $nuevas;
    $_SESSION['mensaje'] = 'Preferencias de usuario guardadas.';
    redirigir('preferencias.php');
}

$guardadas = $_SESSION['preferencias'] ?? [];
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require 'cabeza-html.php'; ?>
    <title>Preferencias</title>
</head>
<body class="bg-secondary-subtle">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 30rem">
        <div class="card-header"><h3><i class="fa-solid fa-user-gear me-2"></i>Preferencias de usuario</h3></div>
        <div class="card-body">
            <?php if ($mensaje !== null): ?>
                <p class="alert alert-info"><?= e($mensaje) ?></p>
            <?php endif; ?>
            <form method="post">
                <?php foreach (PREFERENCIAS as $clave => $pref): ?>
                    <label class="form-label" for="<?= e($clave) ?>"><?= e($pref['titulo']) ?></label>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid <?= e($pref['icono']) ?>"></i></span>
                        <select class="form-select" name="<?= e($clave) ?>" id="<?= e($clave) ?>">
                            <?php foreach ($pref['opciones'] as $valor => $texto): ?>
                                <option value="<?= e($valor) ?>" <?= ($guardadas[$clave] ?? null) === $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
                <a href="mostrar.php" class="btn btn-primary">Mostrar preferencias</a>
                <button type="submit" name="establecer" class="btn btn-success float-end">Establecer preferencias</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
