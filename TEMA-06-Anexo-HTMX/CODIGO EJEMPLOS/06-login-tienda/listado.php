<?php
/*
 * 06-login-tienda/listado.php
 * Listado de productos: solo con la sesión iniciada. exigirSesion() lo comprueba en CADA petición:
 * al abrir la página, al llegar desde un enlace con hx-boost y en las peticiones de htmx de esta página
 * (el botón "Ver" de cada fila pide stock.php, que también la comprueba).
 *
 * Cómo probarlo: inicia sesión en http://localhost:8000/06-login-tienda/login.php
 * Prueba: abre esta página en otra pestaña, pulsa "Salir" allí y vuelve aquí a pulsar "Ver": stock.php contesta
 * 401 + HX-Redirect: login.php y el navegador va al login.
 * F12 > Red: el enlace "Familias" del menú (hx-boost) es una petición XHR con HX-Boosted: true.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();
$usuario = exigirSesion();

$error = '';
try {
    $productos = productos();
} catch (PDOException $ex) {
    error_log('listado.php: ' . $ex->getMessage());
    $productos = [];
    $error = 'No se puede conectar con la base de datos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos · Tienda</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body>
<?= pintarCabecera($usuario) ?>
<main>
    <h1>Productos online</h1>
    <?php if ($error !== ''): ?>
        <p class="aviso-error"><?= e($error) ?></p>
    <?php endif; ?>
    <!-- hx-target="closest td" en la tabla: lo heredan los botones "Ver"; la respuesta sustituye al contenido
         de la celda del botón pulsado -->
    <table hx-target="closest td">
        <thead>
        <tr><th class="numero">Código</th><th>Nombre</th><th>Nombre corto</th><th class="numero">Precio</th>
            <th>Familia</th><th>Stock</th></tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td class="numero"><?= (int) $p['id'] ?></td>
                <td><?= e($p['nombre']) ?></td>
                <td><?= e($p['nombre_corto']) ?></td>
                <td class="numero"><?= euros($p['pvp']) ?></td>
                <td><?= e($p['familia']) ?></td>
                <td><button class="secundario" hx-get="stock.php?id=<?= (int) $p['id'] ?>">Ver</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
