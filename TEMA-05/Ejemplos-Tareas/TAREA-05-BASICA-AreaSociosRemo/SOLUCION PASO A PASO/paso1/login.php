<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - login.php: formulario de acceso. Comprueba la contraseña con password_verify(); si es correcta, regenera
 *    el identificador de sesión, guarda al socio en $_SESSION y redirige a index.php (patrón PRG).
 */
// TODO: cargar arranque.php (configuración, usuarios, funciones y sesión) antes de escribir nada

// TODO: si ya ha entrado, no tiene sentido volver a identificarse: a index.php

// TODO: valores iniciales: usuario escrito (formulario pegajoso), errores y mensaje informativo

// TODO: mensaje después de cerrar la sesión (llega por la URL: la sesión ya se ha destruido)
// TODO: mensaje si la sesión ha caducado por inactividad (también por la URL)

// TODO: si se ha enviado el formulario: recoger los datos y comprobar que no están vacíos
    // TODO: si están los dos: comprobar el usuario y la contraseña con autenticar()
            // TODO: incorrectos: el MISMO mensaje si no existe el usuario o si falla la contraseña
            // TODO: incorrectos: contar el intento fallido en la sesión
            // TODO: correctos: olvidar los intentos fallidos
            // TODO: correctos: identificador de sesión nuevo, guardar al socio y la hora, y a index.php (PRG)

// TODO: aviso a partir del tercer intento fallido (sin bloquear la cuenta)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso - Club de Remo de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<main class="estrecho">
    <h1>Club de Remo de Rodeira</h1>
    <p class="subtitulo">Área de socios · Cangas</p>

    <!-- TODO: mensaje informativo (si lo hay) -->
    <!-- TODO: error general de acceso (si lo hay) -->
    <!-- TODO: aviso de intentos fallidos -->

    <form method="post" action="login.php" class="tarjeta" novalidate>
        <h2>Iniciar sesión</h2>
        <p>
            <label for="usuario">Usuario</label>
            <!-- TODO: campo usuario pegajoso (con lo escrito, escapado) y su error -->
            <input type="text" id="usuario" name="usuario" autocomplete="username" autofocus>
        </p>
        <p>
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" autocomplete="current-password">
            <!-- TODO: error de la contraseña (el campo nunca se rellena con lo escrito) -->
        </p>
        <button type="submit">Entrar</button>
    </form>
</main>
</body>
</html>
