<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs y el esqueleto HTML, sin código PHP) <<<
 *
 * TAREA-06 MEDIA: Stock de la tienda con htmx
 *  public/login.php: el formulario de entrada. Sin JavaScript es un formulario normal (POST + PRG). Con htmx, el
 *  mismo formulario se envía con hx-post: si falla, la respuesta es SOLO el formulario con el error (se cambia en
 *  su sitio, sin recargar); si es correcto, la cabecera HX-Redirect hace que el navegador vaya al panel.
 */
// TODO: arranque: configuración, clases y sesión

// TODO: si ya ha entrado, al panel
    // TODO: si lo pide htmx (otra pestaña con el login abierto), HX-Redirect: un Location lo seguiría el XHR

// TODO: el aviso que llega en la URL (?aviso=salida): solo los de esta lista, nunca se escribe lo que llega

// TODO: formulario enviado: buscar el usuario y comprobar la contraseña con password_verify (el mismo mensaje si falla cualquiera de los dos)
        // TODO: con htmx, un Location no sirve (el XHR seguiría la redirección y metería el panel dentro del formulario): HX-Redirect

// TODO: petición de htmx: solo el formulario (con el error y el usuario escrito), que sustituye al que hay en la página
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar · Stock de la tienda</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- TODO: cargar htmx desde la copia local de js/ (sin CDN) -->
</head>

<body>
<main class="caja">
    <h1>Stock de la tienda</h1>
    <!-- TODO: el aviso de la URL (has cerrado la sesión...) -->
    <!-- TODO: el formulario (pegajoso: con el error y el usuario escrito si ha fallado) -->
    <form id="form-login" method="post" action="login.php">
        <label>Usuario <input name="usuario"></label>
        <label>Contraseña <input type="password" name="clave"></label>
        <button>Entrar</button>
    </form>
</main>
</body>

</html>
