<?php
/*
 * >>> PASO 2 de 6: htmx, la sesión y el acceso del profesorado: arranque (autoload propio, sesión, token CSRF), conexión PDO, el formulario de acceso con hx-post (error en #error, contraseña vacía por OOB, HX-Redirect) y el punto de entrada panel.php con sus comprobaciones (400, 403 + HX-Redirect, token) y Salir <<<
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
// TODO: arranque (sesión y funciones)

// TODO: unirse (POST del formulario): token, código de 6 cifras, alias, partida en marcha y alias libre (error 1062); bien: a alumno.php; mal: el error
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizAula</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- TODO: htmx 2.0.11 (https://htmx.org, licencia 0BSD): nuestra copia, sin CDN -->
</head>

<body>
<main class="estrecho">
    <h1>QuizAula</h1>
    <p>Cuestionarios en directo del IES de Rodeira. Escribe el código que ves en la pantalla de clase y elige un alias.</p>
    <!-- TODO: el aviso con el que se llega (?aviso=fuera, cuando una petición no tenía la sesión de un alumno) -->
    <!-- TODO: el formulario: sin JavaScript, un POST normal; con htmx, hx-post y el error (texto) dentro de #error. Antes de enviarlo, el navegador comprueba required, pattern, minlength... -->
    <form id="fUnirse" class="caja">
        <label>Código de la partida
            <input name="codigo" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="off">
        </label>
        <label>Tu alias
            <input name="alias" minlength="3" maxlength="15" required autocomplete="off">
        </label>
        <button>Entrar en la partida</button>
        <p id="error" class="error" aria-live="polite"></p>
    </form>
    <p><a href="profesor.php">Acceso del profesorado</a></p>
</main>
</body>

</html>
