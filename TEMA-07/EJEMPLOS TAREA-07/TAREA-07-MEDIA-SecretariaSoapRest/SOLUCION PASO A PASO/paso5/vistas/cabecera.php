<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notas · Secretaría del IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Secretaría del IES de Rodeira · Notas para las familias</h1>
    <!-- con sesión: el usuario y el botón Salir (POST con el token CSRF) -->
    <?php if (isset($_SESSION['usuario'])): ?>
        <form method="post" action="salir" class="usuario">
            <span><?= e($_SESSION['usuario']) ?></span>
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <button>Salir</button>
        </form>
    <?php endif; ?>
</header>
<main>
<!-- el mensaje flash y el de error -->
<?php if (!empty($flash)): ?>
    <p class="aviso"><?= e($flash) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>
