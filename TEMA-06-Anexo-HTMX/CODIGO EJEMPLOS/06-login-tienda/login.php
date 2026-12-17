<?php
/*
 * 06-login-tienda/login.php
 * El login de la tienda (el ejercicio resuelto de Jaxon) con htmx. El formulario se envía con hx-post a esta
 * misma página:
 *   - credenciales incorrectas: el PHP devuelve solo el mensaje de error, que se coloca en #error-login
 *     (sin recargar y sin perder lo escrito en el usuario);
 *   - correctas: session_regenerate_id(true), el usuario a la sesión y la cabecera HX-Redirect: listado.php
 *     (htmx hace entonces una navegación normal a esa página).
 * Sin JavaScript funciona igual: el formulario lleva action y method, y el PHP contesta con la página completa
 * o con Location: listado.php.
 *
 * Necesita la base de datos "proyecto" (scripts de ../datos). Usuarios: admin / secreto y gestor / pass.
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/06-login-tienda/login.php
 * F12 > Red: el POST a login.php; si va bien, en la respuesta (vacía, 204) está la cabecera HX-Redirect y,
 * a continuación, el navegador pide listado.php.
 *
 * Con Jaxon: 09-jaxon-login-tienda (vUsuario() respondía llamando a las funciones JavaScript validado() o
 * noValidado() de validar.js; aquí no hace falta JavaScript propio).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();
header('Vary: HX-Request');

// Con la sesión ya iniciada, no tiene sentido volver a identificarse
if (is_string($_SESSION['usu'] ?? null)) {
    header(esPeticionHtmx() ? 'HX-Redirect: listado.php' : 'Location: listado.php');
    exit;
}

$usu = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usu = mb_substr(trim(campoPost('usu')), 0, 20);
    $pass = campoPost('pass');
    try {
        $valido = $usu !== '' && $pass !== '' && usuarioValido($usu, $pass);
    } catch (PDOException $ex) {
        error_log('login.php: ' . $ex->getMessage());        // el detalle, al log; al usuario, un mensaje claro
        $valido = false;
        $error = 'No se puede conectar con la base de datos. Inténtalo más tarde.';
    }
    if ($valido) {
        session_regenerate_id(true);       // identificador de sesión nuevo al entrar (evita la fijación de sesión)
        $_SESSION['usu'] = $usu;
        if (esPeticionHtmx()) {
            http_response_code(204);       // sin contenido: solo la orden de ir a otra página
            header('HX-Redirect: listado.php');
        } else {
            header('Location: listado.php', true, 303);
        }
        exit;
    }
    if ($error === '') {
        $error = 'Usuario o contraseña incorrectos.';
    }
    if (esPeticionHtmx()) {
        echo '<p class="aviso-error aparece">', e($error), '</p>';    // solo el mensaje: va a #error-login
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Tienda</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body>
<header class="cabecera"><strong>Tienda · iniciar sesión</strong></header>
<main>
    <section style="max-width: 24rem;">
        <h1>Iniciar sesión</h1>
        <!-- hx-post: envía usu y pass a login.php. hx-target: el error va a #error-login.
             hx-disabled-elt: desactiva el botón mientras se espera (no se envía dos veces).
             hx-indicator: muestra "Comprobando…" mientras se espera. -->
        <form action="login.php" method="post" hx-post="login.php" hx-target="#error-login"
              hx-disabled-elt="#entrar" hx-indicator="#comprobando">
            <div class="campo">
                <label for="usu">Usuario</label>
                <input type="text" id="usu" name="usu" value="<?= e($usu) ?>" required maxlength="20"
                       autocomplete="username">
            </div>
            <div class="campo">
                <label for="pass">Contraseña</label>
                <input type="password" id="pass" name="pass" required autocomplete="current-password">
            </div>
            <input type="submit" id="entrar" value="Entrar">
            <span id="comprobando" class="htmx-indicator cargando">Comprobando…</span>
        </form>
        <div id="error-login"><?php if ($error !== ''): ?><p class="aviso-error"><?= e($error) ?></p><?php endif; ?></div>
    </section>
</main>
</body>
</html>
