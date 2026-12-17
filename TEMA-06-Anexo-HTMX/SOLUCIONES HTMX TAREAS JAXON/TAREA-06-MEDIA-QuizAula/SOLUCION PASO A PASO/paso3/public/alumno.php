<?php
/*
 * public/alumno.php: la pantalla del alumno durante la partida. Sus bloques (pregunta y marcador) los dibuja el PHP
 * al cargar la página, con el mismo código que usa pantalla.php para responder a htmx; las respuestas se envían con
 * un POST de htmx a pantalla.php (los botones de las opciones).
 */
// TODO: arranque; sin sesión de alumno (o si su jugador ya no existe), a la portada
// TODO: los bloques de su pantalla (pregunta y, desde el paso 5, marcador)
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizAula · Partida</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- TODO: htmx 2.0.11 (https://htmx.org, licencia 0BSD): nuestra copia, sin CDN -->
</head>

<!-- TODO: el token CSRF en la cabecera X-CSRF-Token de todas las peticiones de htmx de la página -->
<body>
<header class="cabecera">
    <h1>QuizAula</h1>
    <!-- TODO: el código de la partida, el alias y el botón Salir (POST de htmx a pantalla.php con accion=salir) -->
    <p>Partida 000000 · <strong>Alias</strong> <button type="button" class="secundario">Salir</button></p>
</header>
<!-- TODO: hx-swap="none" (se hereda): las respuestas de pantalla.php llegan fuera de banda, cada bloque a su id -->
<main class="estrecho" id="pantalla">
    <section id="pregunta" class="caja">
    </section>
    <!-- TODO: el sondeo: cada 2 s, POST de htmx a pantalla.php con accion=estado y las firmas de sus bloques; 204 si no ha cambiado nada y 286 (deja de preguntar) cuando la partida ha terminado -->
    <section class="caja">
        <h2>Marcador</h2>
        <div id="marcador">
        </div>
    </section>
</main>
</body>

</html>
