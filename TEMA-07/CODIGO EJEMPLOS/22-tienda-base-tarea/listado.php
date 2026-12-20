<?php
/*
 * listado.php — Listado de productos con un botón "Añadir" por producto; la cesta se guarda en la sesión.
 *
 * $_SESSION['cesta'] es un array cuyas claves son los id de los productos añadidos (cada producto una vez).
 * Los botones envían POST a esta misma página, que actualiza la sesión y redirige (PRG).
 */
declare(strict_types=1);
session_start();
require_once __DIR__ . '/conexion.php';
exigirLogin();                                   // control de acceso: sin sesión, a login.php (con exit)

// 1) Acciones (antes de cualquier salida)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['vaciar'])) {
        unset($_SESSION['cesta']);
    } elseif (isset($_POST['comprar'])) {
        // Validamos el id: viene de un campo oculto que el usuario puede cambiar
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $producto = $id ? consultarProducto($id) : null;
        if ($producto !== null) {
            $_SESSION['cesta'][$producto->id] = $producto->id;
        }
    }
    redirigir('listado.php');
}

// 2) Datos para la vista
$productos = conectar()->query('SELECT id, nombre, pvp FROM productos ORDER BY nombre')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require __DIR__ . '/cabeza-html.php'; ?>
    <title>Tienda online</title>
</head>
<body class="bg-secondary">
<?php require __DIR__ . '/cabecera.php'; ?>
<h4 class="container text-center mt-2 fw-bold text-white">Tienda online</h4>
<div class="container mt-3">
    <form method="post" class="d-flex gap-2">
        <a href="cesta.php" class="btn btn-success">Ir a la cesta</a>
        <button type="submit" name="vaciar" class="btn btn-danger">Vaciar carro</button>
    </form>
    <table class="table table-striped table-dark mt-3">
        <thead>
        <tr class="text-center">
            <th scope="col">Añadir</th>
            <th scope="col">Nombre</th>
            <th scope="col">Añadido</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <th scope="row" class="text-center">
                    <form method="post">
                        <input type="hidden" name="id" value="<?= e($p->id) ?>">
                        <button type="submit" name="comprar" class="btn btn-primary">Añadir</button>
                    </form>
                </th>
                <td><?= e($p->nombre) ?>, precio: <?= e(number_format((float) $p->pvp, 2, ',', '.')) ?> €</td>
                <td class="text-center">
                    <?php if (isset($_SESSION['cesta'][$p->id])): ?>
                        <i class="fa-solid fa-check fa-2x"></i>
                    <?php else: ?>
                        <i class="fa-regular fa-circle-xmark fa-2x"></i>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
