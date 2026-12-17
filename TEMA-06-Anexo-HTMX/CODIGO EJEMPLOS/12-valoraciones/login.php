<?php
/*
 * 12-valoraciones/login.php
 * Login de la tienda con htmx (el del ejemplo de valoraciones de Jaxon, 13-tarea-valoraciones/public/login.php).
 *
 *  - El formulario tiene action/method (funciona sin JavaScript: PRG) y hx-post (con htmx).
 *  - Credenciales mal: con htmx, 200 con el mensaje, que va a #mensaje-login (hx-target).
 *    Credenciales bien: HX-Redirect: listado.php (htmx navega a esa página). Con Jaxon se respondía
 *    $resp->call('validado') y validar.js hacía window.location; aquí no hay JavaScript propio.
 *  - password_verify() y session_regenerate_id(true) al entrar.
 *
 * Necesita la BD "proyecto" (../datos: proyecto.sql, datosProyecto.sql, usuarios.sql) y sql/votos.sql.
 * Usuarios: admin / secreto y gestor / pass.
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/12-valoraciones/login.php
 * F12 → Red: POST login.php con HX-Request: true; si es correcto, la respuesta lleva la cabecera HX-Redirect.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/modelo.php';
require __DIR__ . '/vistas.php';

if (isset($_SESSION['usu'])) {
    header('Location: listado.php', true, 303);
    exit;
}

$error = '';
$usuario = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $usuario = is_string($_POST['usu'] ?? null) ? trim($_POST['usu']) : '';
    $pass = is_string($_POST['pass'] ?? null) ? $_POST['pass'] : '';
    try {
        $valido = $usuario !== '' && $pass !== '' && usuarioValido($usuario, $pass);
        $error = $valido ? '' : 'Usuario o contraseña incorrectos.';
    } catch (PDOException $ex) {
        error_log('login.php: ' . $ex->getMessage());
        $valido = false;
        $error = 'No se puede conectar con la base de datos. Inténtalo más tarde.';
    }
    if ($valido) {
        session_regenerate_id(true);
        $_SESSION['usu'] = $usuario;
        if (esPeticionHtmx()) {
            header('HX-Redirect: listado.php');
        } else {
            header('Location: listado.php', true, 303);
        }
        exit;
    }
    if (esPeticionHtmx()) {
        echo '<p class="error">' . e($error) . '</p>';    // va a #mensaje-login
        exit;
    }
}

echo vistaInicioPagina('Login: valoraciones con htmx');
?>
<h1>Valoraciones de productos: iniciar sesión</h1>
<form class="caja" action="login.php" method="post" hx-post="login.php" hx-target="#mensaje-login"
      hx-disabled-elt="find button">
    <input type="hidden" name="_csrf" value="<?= e(tokenCsrf()) ?>">
    <p><label>Usuario: <input name="usu" value="<?= e($usuario) ?>" required autocomplete="username" autofocus></label></p>
    <p><label>Contraseña: <input type="password" name="pass" required autocomplete="current-password"></label></p>
    <button>Entrar</button>
    <div id="mensaje-login"><?= $error !== '' ? '<p class="error">' . e($error) . '</p>' : '' ?></div>
</form>
<p class="nota">Usuarios de prueba: admin / secreto y gestor / pass.</p>
</body>
</html>
