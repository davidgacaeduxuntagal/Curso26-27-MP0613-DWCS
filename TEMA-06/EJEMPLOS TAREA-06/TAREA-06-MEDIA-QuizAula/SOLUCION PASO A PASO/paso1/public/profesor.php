<?php
/*
 * public/profesor.php: la página del profesorado. Sin sesión de profesor, el formulario de acceso; con ella, el
 * panel, cuyos bloques (partida, respuestas, clasificación) rellena JavaScript llamando a JaxonPanelProfesor.
 */
// TODO: arranque y el profesor de la sesión (null si no ha entrado)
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
<!-- TODO: sin sesión de profesor: el formulario de acceso (lo envía js/profesor.js con Jaxon) -->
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
<!-- TODO: con sesión: el panel, con un contenedor (id) para cada bloque que se rellena por AJAX -->
<header class="cabecera">
    <h1>QuizAula · Panel</h1>
    <!-- TODO: el nombre del profesor y el botón Salir -->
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
</main>
<!-- TODO: Jaxon (su librería y las clases registradas) y nuestro JavaScript -->
</body>

</html>
