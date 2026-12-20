<?php
/*
 * public/profesor.php: la página del profesorado. Sin sesión de profesor, el formulario de acceso; con ella, el
 * panel, cuyos bloques (partida, respuestas, clasificación) rellena JavaScript llamando a JaxonPanelProfesor.
 */
// arranque y el profesor de la sesión (null si no ha entrado)
require __DIR__ . '/../arranque.php';

use QuizAula\Modelo\Profesor;
use QuizAula\Sesion;

$profesorId = Sesion::id(Sesion::PROFESOR);
$profesor = $profesorId === null ? null : Profesor::buscar($profesorId);
// TODO: al cargar la página sus bloques están vacíos: el primer sondeo tiene que enviarlos todos
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizAula · Profesorado</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
<!-- sin sesión de profesor: el formulario de acceso (lo envía js/profesor.js con Jaxon) -->
<?php if ($profesor === null): ?>
<main class="estrecho">
    <h1>QuizAula · Acceso del profesorado</h1>
    <form id="fLogin" class="caja">
        <label>Usuario <input name="usuario" required maxlength="30" autocomplete="username"></label>
        <label>Contraseña <input type="password" name="clave" id="clave" required autocomplete="current-password"></label>
        <button>Entrar</button>
        <p id="error" class="error" aria-live="polite"></p>
    </form>
    <p><a href="index.php">Volver a la portada</a></p>
</main>
<!-- con sesión: el panel, con un contenedor (id) para cada bloque que se rellena por AJAX -->
<?php else: ?>
<header class="cabecera">
    <h1>QuizAula · Panel</h1>
    <!-- el nombre del profesor y el botón Salir -->
    <p><?= e($profesor->nombre) ?> <button type="button" class="secundario" data-accion="salir">Salir</button></p>
</header>
<main id="panel">
    <section id="partida" class="caja"><p>Cargando…</p></section>
    <section class="caja">
        <h2>Respuestas</h2>
        <div id="respuestas"></div>
    </section>
    <section class="caja">
        <h2>Clasificación</h2>
        <div id="clasificacion"></div>
    </section>
    <!-- TODO: el panel se actualiza solo (sondeo en js/profesor.js) -->
    <p><button type="button" class="secundario" data-accion="actualizar">Actualizar</button> (para ver quién ha entrado y las respuestas)</p>
</main>
<?php endif; ?>
<!-- Jaxon (su librería y las clases registradas) y nuestro JavaScript -->
<?= $jaxon->getJs() ?>
<?= $jaxon->getScript() ?>
<script src="js/profesor.js"></script>
</body>

</html>
