<?php
/*
 * 04-formularios-validacion/registro-200.php
 * La alternativa sencilla a registro.php: los errores se devuelven con el código 200, así que htmx los
 * intercambia sin configurar nada (no hace falta <meta name="htmx-config">). Compara los dos ficheros: solo
 * cambian el código de error y el <meta>.
 *
 * Y si aquí respondiésemos 422 SIN el <meta>: htmx no intercambiaría la respuesta (se quedaría el formulario
 * como estaba, sin mensajes) y lanzaría el evento htmx:responseError (en la consola: "Response Status Error
 * Code 422 from registro-200.php, ...").
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/04-formularios-validacion/registro-200.php
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

iniciarSesion();
header('Vary: HX-Request');

$vacios = ['usu' => '', 'mail' => ''];
$datos = $vacios;
$errores = [];
$mensajeOk = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = ['usu' => trim(campoPost('usu')), 'mail' => trim(campoPost('mail'))];
    $errores = erroresRegistro($datos['usu'], campoPost('pass1'), campoPost('pass2'), $datos['mail']);

    if ($errores === []) {
        $mensajeOk = 'Usuario ' . $datos['usu'] . ' registrado.';
        if (esPeticionHtmx()) {
            echo pintarFormulario($vacios, [], $mensajeOk, 'registro-200.php');
            exit;
        }
        $_SESSION['flash'] = $mensajeOk;
        header('Location: registro-200.php', true, 303);
        exit;
    }
    // Con errores: código 200 (el que hay por defecto), con htmx y sin él
    if (esPeticionHtmx()) {
        echo pintarFormulario($datos, $errores, '', 'registro-200.php');
        exit;
    }
} else {
    $mensajeOk = leerFlash();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro con htmx (200)</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- htmx 2.0.11 (https://htmx.org, licencia 0BSD) -->
    <script src="js/htmx.min.js"></script>
</head>
<body>
<header class="cabecera"><strong>Registro (errores con 200)</strong><a href="./">Volver</a></header>
<main>
    <h1>Registro</h1>
    <section>
        <?= pintarFormulario($datos, $errores, $mensajeOk, 'registro-200.php') ?>
    </section>
</main>
</body>
</html>
