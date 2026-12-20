<?php
/*
 * public/login.php: entrar en el tablón. Es un formulario "clásico" (POST y redirección), sin htmx: así se hace
 * siempre el login, y cambiar el id de la sesión y redirigir es más sencillo en una petición normal.
 * Cuando una petición de htmx llega sin sesión, el endpoint responde con HX-Redirect a login.php?sesion=caducada.
 */
// TODO: arranque y, si ya ha entrado, al tablón

// TODO: formulario enviado: buscar el usuario y comprobar la contraseña (password_verify); si es correcto, entrar y al tablón
// TODO: ¿llega desde una petición de htmx sin sesión? (Peticion::usuario() responde con HX-Redirect a login.php?sesion=caducada)
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar · Incidencias TIC</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
<header>
    <h1>Incidencias TIC · IES de Rodeira</h1>
</header>
<main>
    <form method="post" class="formulario login">
        <h2>Entrar</h2>
        <!-- TODO: el mensaje de error (o el de despedida al salir) -->
        <!-- TODO: el aviso de la sesión caducada (lo que con Jaxon era el alert antes de la redirección) -->
        <!-- TODO: el campo usuario conserva lo escrito (escapado); la contraseña, nunca -->
        <label>Usuario <input name="usuario" required autocomplete="username"></label>
        <label>Contraseña <input type="password" name="clave" required autocomplete="current-password"></label>
        <p><button>Entrar</button></p>
    </form>
</main>
</body>

</html>
