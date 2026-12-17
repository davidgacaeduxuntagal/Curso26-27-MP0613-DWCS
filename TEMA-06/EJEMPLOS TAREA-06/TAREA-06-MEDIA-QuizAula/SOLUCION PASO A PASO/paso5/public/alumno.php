<?php
/*
 * public/alumno.php: la pantalla del alumno durante la partida. Sus bloques (pregunta y marcador) los rellena
 * JavaScript llamando a JaxonPantallaAlumno.estado(); las respuestas se envían con JaxonPantallaAlumno.responder().
 */
// arranque; sin sesión de alumno (o si su jugador ya no existe), a la portada
require __DIR__ . '/../arranque.php';

use QuizAula\Modelo\Jugador;
use QuizAula\Sesion;

$jugadorId = Sesion::id(Sesion::ALUMNO);
$jugador = $jugadorId === null ? null : Jugador::buscar($jugadorId);
if ($jugador === null) {
    header('Location: index.php');
    exit;
}
$partida = $jugador->partida();
// TODO: al cargar la página sus bloques están vacíos: el primer sondeo tiene que enviarlos todos
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizAula · Partida</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
<header class="cabecera">
    <h1>QuizAula</h1>
    <!-- el código de la partida, el alias y el botón Salir -->
    <p>Partida <?= e($partida->codigo) ?> · <strong><?= e($jugador->alias) ?></strong>
        <button type="button" class="secundario" id="salir">Salir</button></p>
</header>
<main class="estrecho" id="pantalla">
    <section id="pregunta" class="caja"><p>Cargando…</p></section>
    <!-- TODO: la pantalla se actualiza sola (sondeo en js/alumno.js) -->
    <p><button type="button" class="secundario" id="actualizar">Actualizar</button> (para ver si se ha abierto o cerrado la pregunta)</p>
    <section class="caja">
        <h2>Marcador</h2>
        <div id="marcador"></div>
    </section>
</main>
<!-- Jaxon (su librería y las clases registradas) y el JavaScript de la pantalla -->
<?= $jaxon->getJs() ?>
<?= $jaxon->getScript() ?>
<script src="js/alumno.js"></script>
</body>

</html>
