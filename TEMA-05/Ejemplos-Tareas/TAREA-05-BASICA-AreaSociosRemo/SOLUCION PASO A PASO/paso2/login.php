<?php
/*
 * >>> PASO 2 de 4: usuarios con sus hashes, configuración, funciones auxiliares, sesión con opciones seguras y formulario de acceso con validación de vacíos <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - login.php: formulario de acceso. Comprueba la contraseña con password_verify(); si es correcta, regenera
 *    el identificador de sesión, guarda al socio en $_SESSION y redirige a index.php (patrón PRG).
 */
declare(strict_types=1);
// cargar arranque.php (configuración, usuarios, funciones y sesión) antes de escribir nada
require __DIR__ . '/arranque.php';

// TODO: si ya ha entrado, no tiene sentido volver a identificarse: a index.php

// valores iniciales: usuario escrito (formulario pegajoso), errores y mensaje informativo
$usuario = '';
$errores = [];
$info = '';

// TODO: mensaje después de cerrar la sesión (llega por la URL: la sesión ya se ha destruido)
// TODO: mensaje si la sesión ha caducado por inactividad (también por la URL)

// si se ha enviado el formulario: recoger los datos y comprobar que no están vacíos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim(campo('usuario'));
    $clave = campo('clave');                      // la contraseña no se recorta: un espacio puede ser parte de ella

    if ($usuario === '') {
        $errores['usuario'] = 'Escribe tu usuario.';
    }
    if (trim($clave) === '') {
        $errores['clave'] = 'Escribe tu contraseña.';
    }

    // TODO: si están los dos: comprobar el usuario y la contraseña con autenticar()
            // TODO: incorrectos: el MISMO mensaje si no existe el usuario o si falla la contraseña
            // TODO: incorrectos: contar el intento fallido en la sesión
            // TODO: correctos: olvidar los intentos fallidos
            // TODO: correctos: identificador de sesión nuevo, guardar al socio y la hora, y a index.php (PRG)
    if (!$errores) {
        $info = 'Datos completos: falta comprobar la contraseña.';    // provisional
    }
}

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

    <!-- mensaje informativo (si lo hay) -->
    <?php if ($info !== ''): ?>
        <p class="info"><?= e($info) ?></p>
    <?php endif; ?>
    <!-- TODO: error general de acceso (si lo hay) -->
    <!-- TODO: aviso de intentos fallidos -->

    <form method="post" action="login.php" class="tarjeta" novalidate>
        <h2>Iniciar sesión</h2>
        <p>
            <label for="usuario">Usuario</label>
            <!-- campo usuario pegajoso (con lo escrito, escapado) y su error -->
            <input type="text" id="usuario" name="usuario" value="<?= e($usuario) ?>" autocomplete="username" autofocus>
            <?php if (isset($errores['usuario'])): ?>
                <span class="error-campo"><?= e($errores['usuario']) ?></span>
            <?php endif; ?>
        </p>
        <p>
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" autocomplete="current-password">
            <!-- error de la contraseña (el campo nunca se rellena con lo escrito) -->
            <?php if (isset($errores['clave'])): ?>
                <span class="error-campo"><?= e($errores['clave']) ?></span>
            <?php endif; ?>
        </p>
        <button type="submit">Entrar</button>
    </form>
</main>
</body>
</html>
