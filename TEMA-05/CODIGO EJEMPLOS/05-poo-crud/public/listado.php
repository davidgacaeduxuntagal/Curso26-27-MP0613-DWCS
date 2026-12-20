<?php
/* listado.php — Listado de productos. Los invitados solo ven el detalle; los usuarios validados pueden crear,
   actualizar y borrar. */
declare(strict_types=1);
require __DIR__ . '/../comun.php';

$validado = usuarioActual() !== null;
$productos = (new Producto())->recuperarProductos();
$mensaje = flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require __DIR__ . '/../cabeza-html.php'; ?>
    <title>Gestión de productos</title>
</head>
<body style="background: #4dd0e1">
<?php require __DIR__ . '/../cabecera.php'; ?>
<h3 class="text-center fw-bold">Gestión de productos</h3>
<div class="container mt-3">
    <?php if ($mensaje !== null): ?>
        <p class="alert alert-info"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($mensaje) ?></p>
    <?php endif; ?>
    <a href="crear.php" class="btn btn-success my-2 <?= $validado ? '' : 'disabled' ?>"><i class="fa-solid fa-plus"></i> Crear</a>
    <table class="table table-striped table-dark">
        <thead>
        <tr class="text-center">
            <th scope="col">Detalle</th><th scope="col">Código</th><th scope="col">Nombre</th><th scope="col">Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
            <tr class="text-center">
                <th scope="row"><a href="detalle.php?id=<?= e($p->id) ?>" class="btn btn-info">Detalle</a></th>
                <td><?= e($p->id) ?></td>
                <td><?= e($p->nombre) ?></td>
                <td>
                    <?php if ($validado): ?>
                        <a href="update.php?id=<?= e($p->id) ?>" class="btn btn-warning me-2">Actualizar</a>
                        <!-- Borrar SIEMPRE por POST (y con token CSRF), nunca con un enlace -->
                        <form action="borrar.php" method="post" class="d-inline">
                            <input type="hidden" name="id" value="<?= e($p->id) ?>">
                            <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
                            <button class="btn btn-danger" onclick="return confirm('¿Borrar el producto?')">Borrar</button>
                        </form>
                    <?php else: ?>
                        <span class="btn btn-warning disabled">Actualizar</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
