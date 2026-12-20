<?php
/*
 * >>> PASO 2 de 6: conexión PDO, listado del alumnado y de los productos, ficha del alumno con sus últimos movimientos (solo lectura) <<<
 *
 * TAREA-04 MEDIA: El monedero de la cantina — index.php
 *  Listado del alumnado con su saldo (cada nombre enlaza con su ficha, alumno.php?id=N) y de los productos de
 *  la cantina con su precio y las unidades que quedan. Esta página solo lee de la base de datos: las
 *  operaciones (recargar y comprar) se hacen en la ficha del alumno.
 */
declare(strict_types=1);

// incluir los ficheros de apoyo (conexión, funciones de ayuda y consultas)
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/monedero.php';

// conectar y leer el alumnado y los productos
$pdo = conectar();
$alumnos = alumnos($pdo);
$productos = productos($pdo);

// aviso si se llega desde la ficha de un alumno que no existe (?error=alumno; nunca se escribe el texto de la URL)
$error = texto($_GET['error'] ?? null) === 'alumno' ? 'Ese alumno no existe' : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Monedero de la cantina</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Monedero de la cantina</h1>
    <p>IES de Rodeira</p>
</header>
<main>
    <!-- aviso de error -->
    <?php if ($error !== null): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <section>
        <h2>Alumnado</h2>
        <!-- tabla del alumnado: nombre (enlace a alumno.php?id=N), curso y saldo (destacado si es 0) -->
        <table>
            <thead>
                <tr><th>Nombre</th><th>Curso</th><th class="num">Saldo</th></tr>
            </thead>
            <tbody>
                <?php foreach ($alumnos as $alumno): ?>
                    <tr>
                        <td><a href="alumno.php?id=<?= $alumno['id'] ?>"><?= e($alumno['nombre']) ?></a></td>
                        <td><?= e($alumno['curso']) ?></td>
                        <td class="num<?= (float) $alumno['saldo'] > 0 ? '' : ' sin-saldo' ?>"><?= euros($alumno['saldo']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Productos</h2>
        <!-- tabla de productos: nombre, precio y unidades que quedan ("agotado" si no queda ninguna) -->
        <table>
            <thead>
                <tr><th>Producto</th><th class="num">Precio</th><th class="num">Unidades</th></tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td><?= e($producto['nombre']) ?></td>
                        <td class="num"><?= euros($producto['precio']) ?></td>
                        <td class="num"><?= $producto['stock'] > 0 ? $producto['stock'] : '<span class="agotado">agotado</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>
