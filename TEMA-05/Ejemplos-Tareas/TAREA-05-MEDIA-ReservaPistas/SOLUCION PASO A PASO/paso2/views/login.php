<?php
/*
 * views/login.php: formulario de entrada. Variables: $titulo, $nombreUsuario, $error, $despedida
 * (y $usuario, $csrf, $flash).
 */
?>
<h2>Entrar</h2>
<!-- TODO: despedida después de cerrar la sesión y error de usuario o contraseña -->
<form method="post" action="login.php" class="formulario">
    <!-- TODO: token CSRF en un campo oculto -->
    <label for="usuario">Usuario</label>
    <!-- TODO: campo pegajoso: conserva el usuario escrito -->
    <input id="usuario" name="usuario" required autocomplete="username">
    <label for="clave">Contraseña</label>
    <input id="clave" type="password" name="clave" required autocomplete="current-password">
    <button>Entrar</button>
</form>
