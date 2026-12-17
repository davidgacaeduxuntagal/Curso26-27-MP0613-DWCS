<?php
/*
 * views/login.php: formulario de entrada. Variables: $titulo, $nombreUsuario, $error, $despedida
 * (y $usuario, $csrf, $flash).
 */
?>
<?php require __DIR__ . '/parciales/cabecera.php'; ?>
<h2>Entrar</h2>
<!-- despedida después de cerrar la sesión y error de usuario o contraseña -->
<?php if ($despedida): ?>
    <p class="mensaje ok">Has cerrado la sesión. ¡Hasta pronto!</p>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <p class="mensaje error"><?= e($error) ?></p>
<?php endif; ?>
<form method="post" action="login.php" class="formulario">
    <!-- token CSRF en un campo oculto -->
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <label for="usuario">Usuario</label>
    <!-- campo pegajoso: conserva el usuario escrito -->
    <input id="usuario" name="usuario" required autocomplete="username" value="<?= e($nombreUsuario) ?>">
    <label for="clave">Contraseña</label>
    <input id="clave" type="password" name="clave" required autocomplete="current-password">
    <button>Entrar</button>
</form>
<?php require __DIR__ . '/parciales/pie.php'; ?>
