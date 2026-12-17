<?php
/*
 * 09-jaxon-login-tienda/public/listado.php
 * Listado de productos: solo con la sesión iniciada en login.php (si no, vuelve al login).
 * Es una página normal de PHP: no usa Jaxon.
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\Producto;

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
if (!isset($_SESSION['usu'])) {
    header('Location: login.php');
    exit;
}

$error = '';
try {
    $productos = (new Producto())->listadoProductos();
} catch (PDOException $ex) {
    error_log('listado.php: ' . $ex->getMessage());
    $productos = [];
    $error = 'No se puede conectar con la base de datos.';
}

/** Escapa un texto para escribirlo en HTML (contenido o atributo). */
function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
          integrity="sha384-nRgPTkuX86pH8yjPJUAFuASXQSSl2/bBUiNV47vSYpKFxHJhbcrGnmlYpYJMeD7a" crossorigin="anonymous">
    <title>Productos</title>
</head>
<body style="background: gainsboro;">
<div class="d-flex justify-content-end align-items-center gap-2 m-2">
    <i class="fa-solid fa-user fa-2x"></i>
    <span class="fw-bold text-info"><?= e($_SESSION['usu']) ?></span>
    <form method="post" action="cerrar.php" class="m-0">
        <button class="btn btn-warning">Salir</button>
    </form>
</div>
<div class="container mt-3">
    <h4 class="text-center fw-bold">Productos online</h4>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <table class="table table-striped table-dark">
        <thead>
        <tr class="text-center">
            <th>Código</th><th>Nombre</th><th>Nombre corto</th><th>Precio (€)</th><th>Familia</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $item): ?>
            <tr class="text-center">
                <th scope="row"><?= e($item->id) ?></th>
                <td><?= e($item->nombre) ?></td>
                <td><?= e($item->nombre_corto) ?></td>
                <td><?= e(number_format((float) $item->pvp, 2, ',', '.')) ?></td>
                <td><?= e($item->familia) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
