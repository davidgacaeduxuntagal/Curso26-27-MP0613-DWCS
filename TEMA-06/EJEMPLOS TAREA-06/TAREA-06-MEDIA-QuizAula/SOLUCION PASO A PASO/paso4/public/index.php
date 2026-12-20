<?php
/*
 * >>> PASO 4 de 6: el alumnado: unirse con el código y un alias único en la partida (error 1062), su pantalla y responder una sola vez mientras la pregunta está abierta (puntos por acierto y rapidez) <<<
 *
 * TAREA-06 MEDIA: QuizAula, cuestionarios en directo en clase
 *  - public/index.php: la portada. El alumnado se une a una partida con su código y un alias
 *    (JaxonPantallaAlumno.entrar); el profesorado entra por profesor.php.
 *  - Lo que pasa en clase (partidas, jugadores, respuestas) está en la base de datos t06_quiz; en la sesión, solo
 *    quién es cada navegador (rol e id). Todas las llamadas de Jaxon van a ajax.php y las clases que puede usar el
 *    navegador son PanelProfesor y PantallaAlumno (src/Ajax): cada método comprueba la sesión y el rol.
 *  - Las pantallas se actualizan solas: un setInterval llama cada 2 segundos a estado() (sondeo) y el servidor
 *    solo envía los bloques que han cambiado.
 */
// arranque (sesión y Jaxon)
require __DIR__ . '/../arranque.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizAula</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
<main class="estrecho">
    <h1>QuizAula</h1>
    <p>Cuestionarios en directo del IES de Rodeira. Escribe el código que ves en la pantalla de clase y elige un alias.</p>
    <!-- el formulario no se envía: lo manda js/portada.js con Jaxon (el navegador comprueba antes required, pattern...) -->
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
<!-- Jaxon (su librería y las clases registradas) y el JavaScript de la portada -->
<?= $jaxon->getJs() ?>
<?= $jaxon->getScript() ?>
<script src="js/portada.js"></script>
</body>

</html>
