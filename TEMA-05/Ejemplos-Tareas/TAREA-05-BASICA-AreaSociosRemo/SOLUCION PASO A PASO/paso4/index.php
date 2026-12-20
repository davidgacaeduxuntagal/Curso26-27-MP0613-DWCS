<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - index.php: portada del área de socios (socios y directiva). Sin sesión, redirige a login.php.
 *  - Ficheros: arranque.php (sesión), config.php, usuarios.php, funciones.php, login.php, directiva.php
 *    (solo rol "directiva") y logout.php (cerrar la sesión por POST).
 */
declare(strict_types=1);
// cargar arranque.php (configuración, usuarios, funciones y sesión) antes de escribir nada
require __DIR__ . '/arranque.php';

// control de acceso: solo entra quien ha iniciado sesión (si no, exigirLogin() redirige a login.php)
$socio = exigirLogin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Área de socios - Club de Remo de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<main>
    <header class="cabecera">
        <div>
            <h1>Club de Remo de Rodeira</h1>
            <p class="subtitulo">Área de socios · Cangas</p>
        </div>
        <!-- botón "Cerrar sesión": formulario POST a logout.php (cerrar sesión cambia el estado: nunca un enlace GET) -->
        <form method="post" action="logout.php">
            <button type="submit" class="secundario">Cerrar sesión</button>
        </form>
    </header>

    <!-- saludo con el nombre y el rol del socio (escapados) -->
    <p class="saludo">Hola, <strong><?= e($socio['nombre']) ?></strong>
        <span class="rol"><?= e(ROLES[$socio['rol']] ?? $socio['rol']) ?></span></p>

    <!-- enlace a la zona de la directiva, SOLO si el rol lo permite -->
    <?php if ($socio['rol'] === 'directiva'): ?>
        <p class="tarjeta destacada"><a href="directiva.php">Ir a la zona de la directiva</a>: listado de socios y roles.</p>
    <?php endif; ?>

    <section class="tarjeta">
        <h2>Próximas regatas</h2>
        <!-- tabla de las próximas regatas (de config.php), con la fecha en formato d/m/Y -->
        <table>
            <thead>
            <tr><th>Fecha</th><th>Regata</th><th>Lugar</th><th>Embarcación</th></tr>
            </thead>
            <tbody>
            <?php foreach (REGATAS as $regata): ?>
                <tr>
                    <td><?= e(date('d/m/Y', strtotime($regata['fecha']))) ?></td>
                    <td><?= e($regata['nombre']) ?></td>
                    <td><?= e($regata['lugar']) ?></td>
                    <td><?= e($regata['embarcacion']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>
