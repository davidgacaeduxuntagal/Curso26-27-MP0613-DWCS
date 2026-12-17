<?php
/*
 * public/profesor.php: la página del profesorado. Sin sesión de profesor, el formulario de acceso (que se envía a
 * esta misma página: con htmx sin recargar; sin JavaScript, como un formulario normal); con ella, el panel, cuyos
 * bloques (partida, respuestas, clasificación) dibuja ya el PHP al cargar la página. Después, cada botón del panel
 * hace un POST de htmx a panel.php, que contesta con los bloques nuevos.
 */
// arranque y el profesor de la sesión (null si no ha entrado)
require __DIR__ . '/../arranque.php';

use QuizAula\Modelo\Profesor;
use QuizAula\Sesion;

$profesorId = Sesion::id(Sesion::PROFESOR);
$profesor = $profesorId === null ? null : Profesor::buscar($profesorId);
use QuizAula\Pantalla;

// acceso (POST del formulario): token CSRF, campos, usuario y contraseña (password_verify); bien: a profesor.php; mal: el error
$error = '';
$usuario = '';
header('Vary: HX-Request');                 // esta página contesta dos cosas distintas: un fragmento o la página
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $usuario = trim(campo('usuario'));
    $clave = campo('clave');
    $elegido = null;
    if (!Sesion::tokenValido(campo('csrf'))) {
        $error = 'La página ha caducado: recárgala y vuelve a intentarlo.';
    } elseif ($usuario === '' || $clave === '') {
        $error = 'Escribe el usuario y la contraseña.';
    } else {
        $elegido = Profesor::buscarPorUsuario($usuario);
        if ($elegido === null || !$elegido->claveCorrecta($clave)) {
            $error = 'Usuario o contraseña incorrectos.';      // sin decir cuál de los dos falla
        }
    }
    if ($error === '' && $elegido !== null) {
        Sesion::entrar(Sesion::PROFESOR, $elegido->id);
        irA('profesor.php');                // con htmx, HX-Redirect; sin JavaScript, Location (PRG)
    }
    if (esPeticionHtmx()) {
        // a htmx, solo el error (el formulario tiene hx-target="#error") y el campo de la contraseña vacío, que
        // sustituye al de la página por su id (hx-swap-oob): lo que con Jaxon era assign('clave', 'value', '')
        echo e($error), "\n", '<input type="password" name="clave" id="clave" required autocomplete="current-password" hx-swap-oob="true">';
        exit;
    }
    // sin JavaScript: la página entera otra vez, con el error y el usuario escrito
}

// con sesión: los bloques del panel, dibujados con el mismo código que usa panel.php para responder a htmx
if ($profesor !== null) {
    $bloques = Pantalla::panel($profesor->id);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizAula · Profesorado</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD): nuestra copia, sin CDN -->
    <script src="js/htmx.min.js"></script>
</head>

<!-- el token CSRF viaja en la cabecera X-CSRF-Token de TODAS las peticiones de htmx de la página (hx-headers se hereda) -->
<body hx-headers='<?= e(json_encode(['X-CSRF-Token' => Sesion::token()])) ?>'>
<!-- sin sesión de profesor: el formulario de acceso (con htmx, hx-post a esta página y el error en #error) -->
<?php if ($profesor === null): ?>
<main class="estrecho">
    <h1>QuizAula · Acceso del profesorado</h1>
    <!-- el aviso con el que se llega (?aviso=permiso, cuando una petición no tenía la sesión que hacía falta) -->
    <?php if (avisoDeLaUrl() !== ''): ?>
        <p class="aviso"><?= e(avisoDeLaUrl()) ?></p>
    <?php endif; ?>
    <!-- el formulario: sin JavaScript, un POST normal a esta página; con htmx, hx-post y el error (texto) dentro de #error -->
    <form id="fLogin" class="caja" method="post" action="profesor.php" hx-post="profesor.php" hx-target="#error">
        <input type="hidden" name="csrf" value="<?= e(Sesion::token()) ?>">
        <label>Usuario <input name="usuario" required maxlength="30" autocomplete="username" value="<?= e($usuario) ?>"></label>
        <label>Contraseña <input type="password" name="clave" id="clave" required autocomplete="current-password"></label>
        <button>Entrar</button>
        <p id="error" class="error" aria-live="polite"><?= e($error) ?></p>
    </form>
    <p><a href="index.php">Volver a la portada</a></p>
</main>
<!-- con sesión: el panel -->
<?php else: ?>
<header class="cabecera">
    <h1>QuizAula · Panel</h1>
    <!-- el nombre del profesor y el botón Salir (POST de htmx a panel.php con accion=salir; responde con HX-Redirect) -->
    <p><?= e($profesor->nombre) ?>
        <button type="button" class="secundario" hx-post="panel.php" name="accion" value="salir">Salir</button></p>
</header>
<!-- hx-swap="none" (se hereda): las respuestas de panel.php no van al botón pulsado; cada bloque llega fuera de banda a su id -->
<main id="panel" hx-swap="none">
    <!-- el aviso (lo que con Jaxon era un alert): vacío no se ve; panel.php lo cambia fuera de banda -->
    <?= Pantalla::aviso() ?>
    <section id="partida" class="caja">
        <!-- el bloque de la partida (o los cuestionarios), dibujado por Pantalla::panel() -->
        <?= $bloques['partida'] ?>
    </section>
    <section class="caja">
        <h2>Respuestas</h2>
        <div id="respuestas">
            <?= $bloques['respuestas'] ?>
        </div>
    </section>
    <section class="caja">
        <h2>Clasificación</h2>
        <div id="clasificacion">
            <?= $bloques['clasificacion'] ?>
        </div>
    </section>
    <!-- el sondeo: cada 2 s, POST de htmx a panel.php con accion=estado y la firma (md5) del HTML de cada bloque; contesta solo los que han cambiado, o 204 si no ha cambiado nada -->
    <form id="sondeo" hx-post="panel.php" hx-trigger="every 2s">
        <input type="hidden" name="accion" value="estado">
        <?php foreach ($bloques as $id => $html): ?>
            <?= Pantalla::firma($id, $html) ?>
        <?php endforeach; ?>
    </form>
</main>
<?php endif; ?>
</body>

</html>
