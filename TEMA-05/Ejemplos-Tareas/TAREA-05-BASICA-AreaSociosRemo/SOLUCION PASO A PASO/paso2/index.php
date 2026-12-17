<?php
/*
 * >>> PASO 2 de 4: usuarios con sus hashes, configuración, funciones auxiliares, sesión con opciones seguras y formulario de acceso con validación de vacíos <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - index.php: portada del área de socios (socios y directiva). Sin sesión, redirige a login.php.
 *  - Ficheros: arranque.php (sesión), config.php, usuarios.php, funciones.php, login.php, directiva.php
 *    (solo rol "directiva") y logout.php (cerrar la sesión por POST).
 */
declare(strict_types=1);
// cargar arranque.php (configuración, usuarios, funciones y sesión) antes de escribir nada
require __DIR__ . '/arranque.php';

// TODO: control de acceso: solo entra quien ha iniciado sesión (si no, exigirLogin() redirige a login.php)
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
        <!-- TODO: botón "Cerrar sesión": formulario POST a logout.php (cerrar sesión cambia el estado: nunca un enlace GET) -->
    </header>

    <!-- TODO: saludo con el nombre y el rol del socio (escapados) -->

    <!-- TODO: enlace a la zona de la directiva, SOLO si el rol lo permite -->

    <section class="tarjeta">
        <h2>Próximas regatas</h2>
        <!-- TODO: tabla de las próximas regatas (de config.php), con la fecha en formato d/m/Y -->
    </section>
</main>
</body>
</html>
