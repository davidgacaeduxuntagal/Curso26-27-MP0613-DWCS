<?php
/*
 * public/login.php: entrar en el tablón. Es un formulario "clásico" (POST y redirección), sin htmx: así se hace
 * siempre el login, y cambiar el id de la sesión y redirigir es más sencillo en una petición normal.
 * Cuando una petición de htmx llega sin sesión, el endpoint responde con HX-Redirect a login.php?sesion=caducada.
 */
// arranque y, si ya ha entrado, al tablón
require __DIR__ . '/../arranque.php';

use Tic\Modelo\Sesion;
use Tic\Modelo\Usuario;

if (Sesion::usuario() !== null) {
    header('Location: index.php');
    exit;
}

// formulario enviado: buscar el usuario y comprobar la contraseña (password_verify); si es correcto, entrar y al tablón
$error = '';
$nombre = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
    $clave = is_string($_POST['clave'] ?? null) ? $_POST['clave'] : '';
    $usuario = $nombre === '' ? null : Usuario::buscarPorNombre($nombre);
    if ($usuario === null || !$usuario->claveCorrecta($clave)) {
        $error = 'Usuario o contraseña incorrectos.';             // el mismo mensaje en los dos casos
    } else {
        Sesion::entrar($usuario);                                 // session_regenerate_id(true) dentro
        header('Location: index.php');
        exit;
    }
}
$despedida = ($_GET['salida'] ?? '') === '1';
// ¿llega desde una petición de htmx sin sesión? (Peticion::usuario() responde con HX-Redirect a login.php?sesion=caducada)
$caducada = ($_GET['sesion'] ?? '') === 'caducada';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar · Incidencias TIC</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
<header>
    <h1>Incidencias TIC · IES de Rodeira</h1>
</header>
<main>
    <form method="post" class="formulario login">
        <h2>Entrar</h2>
        <!-- el mensaje de error (o el de despedida al salir) -->
        <?php if ($error !== ''): ?>
            <p class="error"><?= e($error) ?></p>
        <?php elseif ($despedida): ?>
            <p class="ok">Has cerrado la sesión. ¡Hasta pronto!</p>
        <?php endif; ?>
        <!-- el aviso de la sesión caducada (lo que con Jaxon era el alert antes de la redirección) -->
        <?php if ($caducada && $error === ''): ?>
            <p class="error">Tu sesión ha terminado. Vuelve a entrar.</p>
        <?php endif; ?>
        <!-- el campo usuario conserva lo escrito (escapado); la contraseña, nunca -->
        <label>Usuario <input name="usuario" value="<?= e($nombre) ?>" required autocomplete="username"></label>
        <label>Contraseña <input type="password" name="clave" required autocomplete="current-password"></label>
        <p><button>Entrar</button></p>
    </form>
</main>
</body>

</html>
