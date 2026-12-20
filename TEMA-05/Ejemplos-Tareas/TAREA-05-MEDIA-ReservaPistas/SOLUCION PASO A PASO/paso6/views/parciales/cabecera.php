<?php
/*
 * views/parciales/cabecera.php: el principio de todas las páginas (lo incluye cada vista).
 * Usa $titulo y, cuando ya hay sesiones, $usuario, $csrf y $flash (los añade vista()).
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- título de la página (lo manda el controlador) -->
    <title><?= e($titulo) ?> · Polideportivo de Cangas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera">
    <h1><a href="index.php">Polideportivo municipal de Cangas</a></h1>
    <nav class="menu">
        <a href="index.php">Cuadrante</a>
        <!-- menú del usuario conectado (su nombre y el botón de salir, un POST con el token); si no hay sesión, enlace para entrar -->
        <?php if ($usuario !== null): ?>
            <!-- enlace a sus reservas -->
            <a href="mis-reservas.php">Mis reservas</a>
            <!-- enlace a la administración (solo para el administrador) -->
            <?php if ($usuario->esAdmin()): ?>
                <a href="admin.php">Administración</a>
            <?php endif; ?>
            <span class="quien"><?= e($usuario->nombre) ?></span>
            <form method="post" action="logout.php" class="en-linea">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <button>Salir</button>
            </form>
        <?php else: ?>
            <a href="login.php">Entrar</a>
        <?php endif; ?>
    </nav>
</header>
<main>
<!-- mensaje flash de la página anterior (se muestra una sola vez) -->
<?php if ($flash !== null): ?>
    <p class="mensaje <?= e($flash['tipo']) ?>"><?= e($flash['texto']) ?></p>
<?php endif; ?>
