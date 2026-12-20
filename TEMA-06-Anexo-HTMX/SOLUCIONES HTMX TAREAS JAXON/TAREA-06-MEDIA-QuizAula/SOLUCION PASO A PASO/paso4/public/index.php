<?php
/*
 * >>> PASO 4 de 6: el alumnado: unirse con el código y un alias único (error 1062), su pantalla y responder con hx-post (hx-vals heredado y hx-disabled-elt) una sola vez mientras la pregunta está abierta; pantalla.php con las mismas comprobaciones <<<
 *
 * TAREA-06 MEDIA: QuizAula, cuestionarios en directo en clase (con htmx, sin Jaxon)
 *  - public/index.php: la portada. El alumnado se une a una partida con su código y un alias (el formulario se
 *    envía a esta misma página: con htmx sin recargar; sin JavaScript, como un formulario normal); el
 *    profesorado entra por profesor.php.
 *  - Lo que pasa en clase (partidas, jugadores, respuestas) está en la base de datos t06_quiz; en la sesión, solo
 *    quién es cada navegador (rol e id) y su token CSRF. Las páginas dibujan sus bloques con PHP al cargar; después,
 *    los botones hacen peticiones de htmx a panel.php (profesor) o pantalla.php (alumno), que contestan con HTML:
 *    cada bloque con su id y hx-swap-oob. Cada petición comprueba la sesión, el rol, el token y los datos.
 *  - Las pantallas se actualizan solas: un formulario oculto con hx-trigger="every 2s" (sondeo) envía la firma del
 *    HTML que tiene cada bloque y el servidor contesta solo los que han cambiado (o 204 si ninguno).
 */
// arranque (sesión y funciones)
require __DIR__ . '/../arranque.php';

use QuizAula\Modelo\Jugador;
use QuizAula\Modelo\Partida;
use QuizAula\QuizException;
use QuizAula\Sesion;

// unirse (POST del formulario): token, código de 6 cifras, alias, partida en marcha y alias libre (error 1062); bien: a alumno.php; mal: el error
$error = '';
$codigo = '';
$alias = '';
header('Vary: HX-Request');                 // esta página contesta dos cosas distintas: un fragmento o la página
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $codigo = trim(campo('codigo'));
    $alias = trim(campo('alias'));
    $partida = null;
    if (!Sesion::tokenValido(campo('csrf'))) {
        $error = 'La página ha caducado: recárgala y vuelve a intentarlo.';
    } elseif (preg_match('/^\d{6}$/', $codigo) !== 1) {
        $error = 'El código de la partida tiene 6 cifras.';
    } elseif (preg_match('/^[\p{L}\p{N} ]{3,15}$/u', $alias) !== 1) {
        $error = 'El alias debe tener de 3 a 15 letras, números o espacios.';
    } else {
        $partida = Partida::porCodigo($codigo);
        if ($partida === null || !$partida->enCurso()) {
            $error = 'No hay ninguna partida en marcha con ese código.';
        }
    }
    if ($error === '' && $partida !== null) {
        try {
            $jugador = Jugador::unirse($partida, $alias);
            Sesion::entrar(Sesion::ALUMNO, $jugador->id);
            irA('alumno.php');              // con htmx, HX-Redirect; sin JavaScript, Location (PRG)
        } catch (QuizException $e) {
            $error = $e->getMessage();      // el alias ya está en uso en esta partida (1062)
        }
    }
    if (esPeticionHtmx()) {
        echo e($error);                     // a htmx, solo el error: el formulario tiene hx-target="#error"
        exit;
    }
    // sin JavaScript: la página entera otra vez, con el error y lo escrito
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizAula</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD): nuestra copia, sin CDN -->
    <script src="js/htmx.min.js"></script>
</head>

<body>
<main class="estrecho">
    <h1>QuizAula</h1>
    <p>Cuestionarios en directo del IES de Rodeira. Escribe el código que ves en la pantalla de clase y elige un alias.</p>
    <!-- el aviso con el que se llega (?aviso=fuera, cuando una petición no tenía la sesión de un alumno) -->
    <?php if (avisoDeLaUrl() !== ''): ?>
        <p class="aviso"><?= e(avisoDeLaUrl()) ?></p>
    <?php endif; ?>
    <!-- el formulario: sin JavaScript, un POST normal; con htmx, hx-post y el error (texto) dentro de #error. Antes de enviarlo, el navegador comprueba required, pattern, minlength... -->
    <form id="fUnirse" class="caja" method="post" action="index.php" hx-post="index.php" hx-target="#error">
        <input type="hidden" name="csrf" value="<?= e(Sesion::token()) ?>">
        <label>Código de la partida
            <input name="codigo" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="off"
                   value="<?= e($codigo) ?>">
        </label>
        <label>Tu alias
            <input name="alias" minlength="3" maxlength="15" required autocomplete="off" value="<?= e($alias) ?>">
        </label>
        <button>Entrar en la partida</button>
        <p id="error" class="error" aria-live="polite"><?= e($error) ?></p>
    </form>
    <p><a href="profesor.php">Acceso del profesorado</a></p>
</main>
</body>

</html>
