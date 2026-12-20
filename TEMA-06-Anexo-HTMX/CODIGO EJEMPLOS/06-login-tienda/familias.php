<?php
/*
 * 06-login-tienda/familias.php
 * Segunda página con sesión, para navegar con los enlaces del menú (hx-boost). Con htmx, esta página llega por
 * AJAX (cabeceras HX-Request y HX-Boosted) y htmx cambia el <body> y el <title>; el PHP no lo nota: devuelve
 * la página completa igual que con un enlace normal.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();
$usuario = exigirSesion();

$error = '';
try {
    $familias = familiasConProductos();
} catch (PDOException $ex) {
    error_log('familias.php: ' . $ex->getMessage());
    $familias = [];
    $error = 'No se puede conectar con la base de datos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Familias · Tienda</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body>
<?= pintarCabecera($usuario) ?>
<main>
    <h1>Familias de productos</h1>
    <?php if ($error !== ''): ?>
        <p class="aviso-error"><?= e($error) ?></p>
    <?php endif; ?>
    <table>
        <thead><tr><th>Familia</th><th class="numero">Productos</th></tr></thead>
        <tbody>
        <?php foreach ($familias as $f): ?>
            <tr><td><?= e($f['nombre']) ?></td><td class="numero"><?= (int) $f['cuantos'] ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
