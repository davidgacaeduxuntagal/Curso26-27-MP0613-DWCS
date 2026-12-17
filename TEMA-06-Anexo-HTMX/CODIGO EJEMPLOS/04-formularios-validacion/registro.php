<?php
/*
 * 04-formularios-validacion/registro.php
 * El formulario de registro de los apuntes (el de la validación en el servidor y el de Jaxon) con htmx.
 * Errores con el código 422 (Unprocessable Content), que htmx 2 NO intercambia por defecto (no intercambia
 * ningún 4xx/5xx): por eso la página lleva <meta name="htmx-config"> con responseHandling, que añade la regla
 * "422 → intercambiar". (En registro-200.php, la alternativa sencilla: responder 200 con los errores.)
 *
 *  - Con htmx: el PHP devuelve SOLO el formulario (fragmento): con errores (422) o vacío con el mensaje (200).
 *  - Sin JavaScript (desactívalo en el navegador y prueba): el mismo PHP devuelve la página completa con los
 *    errores; si todo está bien, guarda el mensaje en la sesión y redirige (PRG + flash).
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/04-formularios-validacion/registro.php
 * F12 > Red: al salir de cada campo, un POST a validar.php?campo=...; al registrar, un POST a registro.php que
 * contesta 422 con el formulario y sus errores (o 200 si todo está bien).
 *
 * Con Jaxon: 08-jaxon-validar-formulario/public/registro.php (jaxon.getFormValues + una orden assign por error).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();
header('Vary: HX-Request');          // la misma URL devuelve una página o un fragmento según esa cabecera

$vacios = ['usu' => '', 'mail' => ''];
$datos = $vacios;
$errores = [];
$mensajeOk = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = ['usu' => trim(campoPost('usu')), 'mail' => trim(campoPost('mail'))];
    $errores = erroresRegistro($datos['usu'], campoPost('pass1'), campoPost('pass2'), $datos['mail']);

    if ($errores === []) {
        // Aquí se guardaría el usuario en la base de datos, con password_hash(campoPost('pass1'), PASSWORD_DEFAULT)
        $mensajeOk = 'Usuario ' . $datos['usu'] . ' registrado.';
        if (esPeticionHtmx()) {
            echo pintarFormulario($vacios, [], $mensajeOk, 'registro.php');   // 200: formulario vacío + mensaje
            exit;
        }
        $_SESSION['flash'] = $mensajeOk;          // PRG: Post → Redirect → Get
        header('Location: registro.php', true, 303);
        exit;
    }

    http_response_code(422);
    if (esPeticionHtmx()) {
        echo pintarFormulario($datos, $errores, '', 'registro.php');          // 422: formulario con errores
        exit;
    }
    // Sin JavaScript: se sigue y se escribe la página completa con los errores (también con 422)
} else {
    $mensajeOk = leerFlash();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Configuración de htmx: cómo tratar cada código de respuesta (se mira en orden; gana la primera que encaja).
         Es la de htmx 2 por defecto más la regla del 422. -->
    <meta name="htmx-config" content='{"responseHandling":[{"code":"204","swap":false},{"code":"[23]..","swap":true},{"code":"422","swap":true},{"code":"[45]..","swap":false,"error":true}]}'>
    <title>Registro con htmx (422)</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body>
<header class="cabecera"><strong>Registro (errores con 422)</strong><a href="./">Volver</a></header>
<main>
    <h1>Registro</h1>
    <section>
        <?= pintarFormulario($datos, $errores, $mensajeOk, 'registro.php') ?>
    </section>
    <p class="pequeno">Prueba con «Noé», «1000000» / «1e6» y «x@»: los tres errores. Con «Uxía_2», «abc 123» dos
        veces y «uxia+boletin@example.com»: registrado.</p>
</main>
</body>
</html>
