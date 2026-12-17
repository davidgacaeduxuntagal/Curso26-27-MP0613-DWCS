<?php
/*
 * >>> PASO 3 de 4: comprobar la contraseña con password_verify(), guardar al socio en la sesión (regenerando el id), zona de socios protegida y cierre de sesión completo <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - directiva.php: zona solo para el rol "directiva". Sin sesión -> login.php; con otro rol -> 403.
 *    No basta con ocultar el enlace en index.php: cualquiera puede escribir la URL a mano.
 */
declare(strict_types=1);
// cargar arranque.php (configuración, usuarios, funciones y sesión) antes de escribir nada
require __DIR__ . '/arranque.php';

// TODO: control de acceso por rol: exigirRol() comprueba la sesión y el rol (403 si no es de la directiva)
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
        <!-- TODO: botón "Cerrar sesión" (POST a logout.php) -->
    </header>

    <!-- TODO: quién está en la zona de la directiva -->

    <section class="tarjeta">
        <h2>Personas con acceso al área de socios</h2>
        <!-- TODO: tabla de usuarios (usuario, nombre y rol; NUNCA el hash) y cuántos hay -->
    </section>

    <p><a href="index.php">Volver al área de socios</a></p>
</main>
</body>
</html>
