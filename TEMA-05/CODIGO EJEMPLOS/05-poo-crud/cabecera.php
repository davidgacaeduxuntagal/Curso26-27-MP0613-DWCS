<?php /* cabecera.php — barra con el usuario (o "Invitado") y el botón Salir / Login */ ?>
<div class="d-flex justify-content-end align-items-center gap-2 p-2">
    <i class="fa-solid fa-user fa-2x"></i>
    <span class="fs-5"><?= e(usuarioActual() ?? 'Invitado') ?></span>
    <?php if (usuarioActual() !== null): ?>
        <form action="cerrar.php" method="post"><button class="btn btn-danger">Salir</button></form>
    <?php else: ?>
        <a href="login.php" class="btn btn-primary">Login</a>
    <?php endif; ?>
</div>
