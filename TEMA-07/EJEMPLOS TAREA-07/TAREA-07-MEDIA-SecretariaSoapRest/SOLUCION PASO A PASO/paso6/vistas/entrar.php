<?php
// cabecera común
require __DIR__ . '/cabecera.php';
?>
<section class="tarjeta">
    <h2>Entrar</h2>
    <p>Escribe el usuario y la contraseña que te dio la secretaría del instituto.</p>
    <form method="post" action="entrar">
        <!-- campos usuario (pegajoso) y clave, y el token CSRF oculto -->
        <label>Usuario <input name="usuario" value="<?= e($usuario) ?>" autocomplete="username" required></label>
        <label>Contraseña <input type="password" name="clave" autocomplete="current-password" required></label>
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <!-- elegir el servicio: SOAP o REST (marcado el de config.php) -->
        <fieldset>
            <legend>Conectar con la secretaría por</legend>
            <label><input type="radio" name="servicio" value="soap" <?= $servicio === 'soap' ? 'checked' : '' ?>> SOAP (WSDL)</label>
            <label><input type="radio" name="servicio" value="rest" <?= $servicio === 'rest' ? 'checked' : '' ?>> REST (JSON)</label>
        </fieldset>
        <button>Entrar</button>
    </form>
</section>
<!-- pie común -->
<?php require __DIR__ . '/pie.php'; ?>
