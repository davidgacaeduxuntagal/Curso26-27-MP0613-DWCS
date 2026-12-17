<?php
/*
 * 04-formularios-validacion/boletin.php
 * Apuntarse al boletín del Bar Baio: un formulario pequeño que se VACÍA solo cuando el alta ha ido bien,
 * con el atributo hx-on::after-request (código JavaScript que se ejecuta al terminar la petición de htmx;
 * "::" es la abreviatura de "htmx:", así que es el evento htmx:after-request).
 *
 *  - Sin novalidate: el navegador comprueba required y type="email" antes de enviar. Pero «a@b» le parece bien
 *    al navegador y no a filter_var(): el servidor responde 422 con el aviso (y el <meta> hace que se vea).
 *  - ¡Trampa! La idea habitual es hx-on::after-request="if (event.detail.successful) this.reset()", pero con
 *    esta configuración de responseHandling (422 → swap: true, sin "error": true) htmx considera "successful"
 *    también el 422, y se vaciaría el formulario con el error. Por eso se mira el código: status === 200.
 *  - Sin JavaScript: página completa con el aviso; si va bien, PRG + flash.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/04-formularios-validacion/boletin.php
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();
header('Vary: HX-Request');

$aviso = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mb_substr(trim(campoPost('email')), 0, 100);
    if (!validarEmail($email)) {
        http_response_code(422);
        $aviso = '<p class="aviso-error">«' . e($email) . '» no es un email válido.</p>';
    } else {
        // Aquí se guardaría el email en la base de datos
        $aviso = '<p class="ok aparece">Apuntado ' . e($email) . ' al boletín del Bar Baio.</p>';
        if (!esPeticionHtmx()) {
            $_SESSION['flash'] = 'Apuntado ' . $email . ' al boletín del Bar Baio.';
            header('Location: boletin.php', true, 303);
            exit;
        }
    }
    if (esPeticionHtmx()) {
        echo $aviso;                     // solo el aviso: va a #aviso-boletin
        exit;
    }
} else {
    $flash = leerFlash();
    $aviso = $flash === '' ? '' : '<p class="ok">' . e($flash) . '</p>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="htmx-config" content='{"responseHandling":[{"code":"204","swap":false},{"code":"[23]..","swap":true},{"code":"422","swap":true},{"code":"[45]..","swap":false,"error":true}]}'>
    <title>Boletín del Bar Baio</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body>
<header class="cabecera"><strong>Boletín del Bar Baio</strong><a href="./">Volver</a></header>
<main>
    <h1>Apúntate al boletín</h1>
    <section>
        <form action="boletin.php" method="post" hx-post="boletin.php" hx-target="#aviso-boletin"
              hx-on::after-request="if (event.detail.xhr.status === 200) this.reset()">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required maxlength="100" placeholder="ana@example.com">
            <button>Apuntarme</button>
        </form>
        <div id="aviso-boletin"><?= $aviso ?></div>
    </section>
</main>
</body>
</html>
