<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - directiva.php: zona solo para el rol "directiva". Sin sesión -> login.php; con otro rol -> 403.
 *    No basta con ocultar el enlace en index.php: cualquiera puede escribir la URL a mano.
 */
declare(strict_types=1);
// cargar arranque.php (configuración, usuarios, funciones y sesión) antes de escribir nada
require __DIR__ . '/arranque.php';

// control de acceso por rol: exigirRol() comprueba la sesión y el rol (403 si no es de la directiva)
$socio = exigirRol('directiva');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zona de la directiva - Club de Remo de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<main>
    <header class="cabecera">
        <div>
            <h1>Zona de la directiva</h1>
            <p class="subtitulo">Club de Remo de Rodeira · Cangas</p>
        </div>
        <!-- botón "Cerrar sesión" (POST a logout.php) -->
        <form method="post" action="logout.php">
            <button type="submit" class="secundario">Cerrar sesión</button>
        </form>
    </header>

    <!-- quién está en la zona de la directiva -->
    <p class="saludo">Sesión de <strong><?= e($socio['nombre']) ?></strong>
        <span class="rol"><?= e(ROLES[$socio['rol']]) ?></span></p>

    <section class="tarjeta">
        <h2>Personas con acceso al área de socios</h2>
        <!-- tabla de usuarios (usuario, nombre y rol; NUNCA el hash) y cuántos hay -->
        <table>
            <thead>
            <tr><th>Usuario</th><th>Nombre</th><th>Rol</th></tr>
            </thead>
            <tbody>
            <?php foreach (USUARIOS as $usuario => $datos): ?>
                <tr>
                    <td><?= e($usuario) ?></td>
                    <td><?= e($datos['nombre']) ?></td>
                    <td><?= e(ROLES[$datos['rol']] ?? $datos['rol']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p>Total: <?= count(USUARIOS) ?> personas.</p>
    </section>

    <p><a href="index.php">Volver al área de socios</a></p>
</main>
</body>
</html>
