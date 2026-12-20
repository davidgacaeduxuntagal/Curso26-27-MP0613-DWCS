<?php
/*
 * 12-jquery4php/public/registro-validate.php
 * jQuery4PHP con una extensión: JqValidate, que usa el plugin jQuery Validation. No se programa ninguna
 * validación: se indican en PHP las REGLAS de cada campo (por su atributo name) con _rules(), y la librería genera
 *     jQuery('#enviar').click(function(){
 *         jQuery('#miForm').validate({"rules": {"usu": {"required": true, "minlength": 4}, ...}, ...})
 *     })
 * Toda la validación se hace en el navegador, sin peticiones al servidor (que, en una aplicación real, volvería
 * a validar al recibir los datos).
 *
 *  - YsJQuery::usePlugin(YsJQueryConstant::PLUGIN_JQVALIDATE): activa la extensión en PHP.
 *  - En <head>: jQuery y el plugin jquery.validate (JavaScript), desde un CDN.
 *  - YsJQueryAssets::loadScripts(...): carga los mensajes en castellano del plugin (messages_es), también del CDN.
 *  - _submitHandler: lo que se hace cuando todo es correcto (aquí, un aviso; en una aplicación real,
 *    form.submit() para enviarlo).
 *  - pass2 tiene la regla equalTo: '#pass1' (debe ser igual que el campo con id="pass1").
 *
 * Avisos Deprecated de la librería: ver el comentario de primer-ejemplo.php.
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/12-jquery4php/public/registro-validate.php
 */
declare(strict_types=1);

error_reporting(E_ALL & ~E_DEPRECATED);      // la librería está abandonada: ver primer-ejemplo.php

require __DIR__ . '/../vendor/autoload.php';
YsJQueryAutoloader::register();
YsJQuery::usePlugin(YsJQueryConstant::PLUGIN_JQVALIDATE);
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
    <title>Registro con jQuery4PHP (JqValidate)</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs"
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.22.1/dist/jquery.validate.min.js"
            integrity="sha384-DIFfDxcYkhbAXYdxOYFZshXsis24zK4HtbU7qI30u9/eP7JtiRIGuOaLsoYL5QTs"
            crossorigin="anonymous"></script>
    <style>label.error { color: #b00020; display: block; width: 100%; font-size: .875em; }</style>
</head>
<body style="background:#00bfa5;">
<?php
// Mensajes del plugin en castellano (si no se cargan, salen en inglés)
echo YsJQueryAssets::loadScripts('https://cdn.jsdelivr.net/npm/jquery-validation@1.22.1/dist/localization/messages_es.min.js')
    ->execute();
?>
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
        YsJQValidate::build()->in('#miForm')
            ->_rules([
                'usu' => ['required' => true, 'minlength' => 4],
                'pass1' => ['required' => true, 'minlength' => 6],
                'pass2' => ['required' => true, 'minlength' => 6, 'equalTo' => '#pass1'],
                'mail' => ['required' => true, 'email' => true],
            ])
            ->_submitHandler(new YsJsFunction('alert("Todo correcto.");', 'form'))
    );
?>
</body>
</html>
