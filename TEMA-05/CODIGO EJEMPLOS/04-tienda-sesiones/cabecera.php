<?php
/* cabecera.php — Barra superior común: productos de la cesta, usuario y botón Salir. */
?>
<div class="d-flex justify-content-end align-items-center gap-2 p-2 text-white">
    <i class="fa-solid fa-cart-shopping fa-2x"></i>
    <span class="badge bg-light text-dark fs-6"><?= unidadesCesta() ?></span>
    <i class="fa-solid fa-user fa-2x ms-3"></i>
    <span class="fs-5"><?= e($_SESSION['nombre']) ?></span>
    <form action="cerrar.php" method="post" class="ms-2">
        <button class="btn btn-warning">Salir</button>
    </form>
</div>
