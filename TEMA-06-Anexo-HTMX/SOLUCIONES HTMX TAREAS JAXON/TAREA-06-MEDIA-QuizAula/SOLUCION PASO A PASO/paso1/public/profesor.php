<?php
/*
 * public/profesor.php: la página del profesorado. Sin sesión de profesor, el formulario de acceso (que se envía a
 * esta misma página: con htmx sin recargar; sin JavaScript, como un formulario normal); con ella, el panel, cuyos
 * bloques (partida, respuestas, clasificación) dibuja ya el PHP al cargar la página. Después, cada botón del panel
 * hace un POST de htmx a panel.php, que contesta con los bloques nuevos.
 */
// TODO: arranque y el profesor de la sesión (null si no ha entrado)

// TODO: acceso (POST del formulario): token CSRF, campos, usuario y contraseña (password_verify); bien: a profesor.php; mal: el error

// TODO: con sesión: los bloques del panel, dibujados con el mismo código que usa panel.php para responder a htmx
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizAula · Profesorado</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- TODO: htmx 2.0.11 (https://htmx.org, licencia 0BSD): nuestra copia, sin CDN -->
</head>

<!-- TODO: el token CSRF viaja en la cabecera X-CSRF-Token de TODAS las peticiones de htmx de la página (hx-headers se hereda) -->
<body>
<!-- TODO: sin sesión de profesor: el formulario de acceso (con htmx, hx-post a esta página y el error en #error) -->
<main class="estrecho">
    <h1>QuizAula · Acceso del profesorado</h1>
    <!-- TODO: el aviso con el que se llega (?aviso=permiso, cuando una petición no tenía la sesión que hacía falta) -->
    <!-- TODO: el formulario: sin JavaScript, un POST normal a esta página; con htmx, hx-post y el error (texto) dentro de #error -->
    <form id="fLogin" class="caja">
        <label>Usuario <input name="usuario" required maxlength="30" autocomplete="username"></label>
        <label>Contraseña <input type="password" name="clave" id="clave" required autocomplete="current-password"></label>
        <button>Entrar</button>
        <p id="error" class="error" aria-live="polite"></p>
    </form>
    <p><a href="index.php">Volver a la portada</a></p>
</main>
<!-- TODO: con sesión: el panel -->
<header class="cabecera">
    <h1>QuizAula · Panel</h1>
    <!-- TODO: el nombre del profesor y el botón Salir (POST de htmx a panel.php con accion=salir; responde con HX-Redirect) -->
    <p>Nombre del profesor <button type="button" class="secundario">Salir</button></p>
</header>
<!-- TODO: hx-swap="none" (se hereda): las respuestas de panel.php no van al botón pulsado; cada bloque llega fuera de banda a su id -->
<main id="panel">
    <!-- TODO: el aviso (lo que con Jaxon era un alert): vacío no se ve; panel.php lo cambia fuera de banda -->
    <section id="partida" class="caja">
        <!-- TODO: el bloque de la partida (o los cuestionarios), dibujado por Pantalla::panel() -->
    </section>
    <section class="caja">
        <h2>Respuestas</h2>
        <div id="respuestas">
        </div>
    </section>
    <section class="caja">
        <h2>Clasificación</h2>
        <div id="clasificacion">
        </div>
    </section>
    <!-- TODO: el sondeo: cada 2 s, POST de htmx a panel.php con accion=estado y la firma (md5) del HTML de cada bloque; contesta solo los que han cambiado, o 204 si no ha cambiado nada -->
</main>
</body>

</html>
