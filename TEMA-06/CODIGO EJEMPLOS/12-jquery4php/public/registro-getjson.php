<?php
/*
 * 12-jquery4php/public/registro-getjson.php
 * jQuery4PHP con AJAX: al pulsar "Registrar", el jQuery generado envía los campos del formulario a validar.php con
 * jQuery.getJSON (una petición GET que espera JSON) y muestra con alert() los errores que devuelve.
 *
 * El código PHP de abajo genera:
 *     jQuery('#enviar').click(function(){
 *         jQuery.getJSON('validar.php', jQuery('#miForm input').toArray(), function(msg){ ... })
 *     })
 *  - YsJQuery::toArray()->in('#miForm input'): los <input> del formulario; jQuery los envía como
 *    usu=...&pass1=...&pass2=...&mail=... (por GET: en una aplicación real, los datos de un registro con
 *    contraseñas se enviarían por POST).
 *  - new YsJsFunction('código', 'msg'): una función JavaScript con el parámetro msg (el JSON ya convertido).
 *
 * Avisos Deprecated de la librería: ver el comentario de primer-ejemplo.php.
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/12-jquery4php/public/registro-getjson.php  (F12 > Red: la petición a validar.php).
 */
declare(strict_types=1);

error_reporting(E_ALL & ~E_DEPRECATED);      // la librería está abandonada: ver primer-ejemplo.php

require __DIR__ . '/../vendor/autoload.php';
YsJQueryAutoloader::register();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
          integrity="sha384-nRgPTkuX86pH8yjPJUAFuASXQSSl2/bBUiNV47vSYpKFxHJhbcrGnmlYpYJMeD7a" crossorigin="anonymous">
    <title>Registro con jQuery4PHP (getJSON)</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs"
            crossorigin="anonymous"></script>
</head>
<body style="background:#00bfa5;">
<div class="container mt-5 d-flex justify-content-center">
    <div class="card" style="width: 24rem;">
        <div class="card-header"><h3><i class="fa-solid fa-gear me-1"></i>Registro</h3></div>
        <div class="card-body">
            <!-- onsubmit="return false": el formulario nunca se envía de la forma normal; lo gestiona jQuery.
                 novalidate: desactiva la validación propia del navegador (type="email") -->
            <form name="miForm" id="miForm" onsubmit="return false;" novalidate>
                <div class="input-group mt-2">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="form-control" placeholder="usuario" id="usu" name="usu">
                </div>
                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" class="form-control" placeholder="contraseña" id="pass1" name="pass1">
                </div>
                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" class="form-control" placeholder="repite la contraseña" id="pass2" name="pass2">
                </div>
                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" class="form-control" placeholder="email" id="mail" name="mail">
                </div>
                <input type="submit" value="Registrar" class="btn btn-info float-end mt-3" name="enviar" id="enviar">
            </form>
        </div>
    </div>
</div>
<?php
echo YsJQuery::newInstance()
    ->onClick()
    ->in('#enviar')
    ->execute(
        YsJQuery::getJSON(
            'validar.php',
            YsJQuery::toArray()->in('#miForm input'),
            new YsJsFunction('
                if (msg.errUsu) alert(msg.errUsu);
                if (msg.errPass) alert(msg.errPass);
                if (msg.errMail) alert(msg.errMail);
                if (jQuery.isEmptyObject(msg)) alert("Todo correcto.");', 'msg'
            )
        )
    );
?>
</body>
</html>
