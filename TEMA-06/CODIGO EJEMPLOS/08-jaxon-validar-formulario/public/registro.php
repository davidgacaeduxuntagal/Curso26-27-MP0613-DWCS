<?php
/*
 * 08-jaxon-validar-formulario/public/registro.php
 * El formulario de registro validado en el SERVIDOR mediante AJAX con Jaxon: al pulsar "Registrar", JavaScript
 * envía los valores del formulario a la función PHP validarFormulario(), que contesta con las órdenes para
 * mostrar u ocultar los mensajes de error. La página no se recarga.
 *
 *  - Todo está en esta página: las funciones de validación, la función registrada y el HTML.
 *  - jaxon.getFormValues('miForm') (en validar.js) reúne los campos del formulario en un objeto; a PHP llega
 *    como un array asociativo: $valores['usu'], $valores['pass1']...
 *  - La función no devuelve nada (void): añade las órdenes a la respuesta de Jaxon (jaxon()->getResponse()).
 *  - assign(id, 'innerHTML', texto) pone el mensaje; clear(id, 'innerHTML') lo borra.
 *  - El botón se desactiva en validar.js mientras se espera la respuesta, y la respuesta lo vuelve a activar.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/08-jaxon-validar-formulario/public/registro.php
 */
declare(strict_types=1);

// 1.- Incluimos la librería Jaxon
require __DIR__ . '/../vendor/autoload.php';

use Jaxon\Jaxon;
use function Jaxon\jaxon;

// 2.- Las funciones de validación (las mismas reglas que en 03-validacion-servidor)
function validarNombre(string $nombre): bool
{
    return preg_match('/^[\p{L}\p{N}_]{4,20}$/u', $nombre) === 1;
}

function validarEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validarPasswords(string $pass1, string $pass2): bool
{
    return $pass1 === $pass2 && mb_strlen($pass1) > 5;
}

/** Valor de un campo como texto ('' si falta o no es un texto: los datos pueden llegar manipulados). */
function campo(array $valores, string $nombre): string
{
    return is_string($valores[$nombre] ?? null) ? $valores[$nombre] : '';
}

// 3.- La función que se llamará desde JavaScript: recibe los valores del formulario.
//     El parámetro es "mixed" porque la petición la puede fabricar cualquiera: con "array", un texto
//     provocaría un TypeError; así lo comprobamos nosotros.
function validarFormulario(mixed $valores): void
{
    $valores = is_array($valores) ? $valores : [];
    $respuesta = jaxon()->getResponse();
    $error = false;

    if (!validarNombre(trim(campo($valores, 'usu')))) {
        $respuesta->assign('errUsu', 'innerHTML', 'De 4 a 20 letras, números o "_".');
        $error = true;
    } else {
        $respuesta->clear('errUsu', 'innerHTML');
    }

    if (!validarPasswords(campo($valores, 'pass1'), campo($valores, 'pass2'))) {
        $respuesta->assign('errPass', 'innerHTML', 'Las contraseñas deben coincidir y tener más de 5 caracteres.');
        $error = true;
    } else {
        $respuesta->clear('errPass', 'innerHTML');
    }

    if (!validarEmail(trim(campo($valores, 'mail')))) {
        $respuesta->assign('errMail', 'innerHTML', 'La dirección de email no es válida.');
        $error = true;
    } else {
        $respuesta->clear('errMail', 'innerHTML');
    }

    if (!$error) {
        $respuesta->alert('Todo correcto.');   // aquí se guardaría el usuario (con password_hash)
    }

    // Volvemos a dejar el botón como estaba (validar.js lo desactivó al enviar).
    // assign() solo admite textos (con strict_types, false daría un TypeError): el texto vacío '' hace que
    // el navegador ejecute enviar.disabled = '', que JavaScript considera falso.
    $respuesta->assign('enviar', 'value', 'Registrar');
    $respuesta->assign('enviar', 'disabled', '');
}

// 4.- El objeto Jaxon y sus opciones (la depuración, desactivada; actívala si algo no funciona)
$jaxon = jaxon();
$jaxon->setOption('core.debug.on', false);

// 5.- Registramos la función (las llamadas son asíncronas por defecto)
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'validarFormulario');

// 6.- processRequest procesa las peticiones AJAX: debe ir ANTES de escribir nada en la página
try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();
    }
} catch (Throwable $ex) {               // función o método que no existe, parámetro de otro tipo...
    error_log('Jaxon: ' . $ex->getMessage());   // el detalle va al log; al navegador, nada de rutas ni código
    http_response_code(400);
    exit('Petición no válida.');
}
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
    <title>Registro con Jaxon</title>
    <script src="validar.js"></script>
</head>
<body style="background:#00bfa5;">
<div class="container mt-5 d-flex justify-content-center">
    <div class="card" style="width: 24rem;">
        <div class="card-header"><h3><i class="fa-solid fa-gear me-1"></i>Registro</h3></div>
        <div class="card-body">
            <!-- onsubmit: enviarFormulario() hace la llamada AJAX y devuelve false (el formulario no se envía).
                 novalidate: sin él, el navegador comprobaría antes el type="email" y no llegaría a llamar a PHP -->
            <form name="miForm" id="miForm" onsubmit="return enviarFormulario();" novalidate>
                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="form-control" placeholder="usuario" id="usu" name="usu">
                </div>
                <div id="errUsu" class="text-danger small"></div>

                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" class="form-control" placeholder="contraseña" id="pass1" name="pass1">
                </div>
                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" class="form-control" placeholder="repite la contraseña" id="pass2" name="pass2">
                </div>
                <div id="errPass" class="text-danger small"></div>

                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" class="form-control" placeholder="email" id="mail" name="mail">
                </div>
                <div id="errMail" class="text-danger small"></div>

                <input type="submit" value="Registrar" class="btn btn-info float-end mt-3" name="enviar" id="enviar">
            </form>
        </div>
    </div>
</div>
<?php
// 7.- El JavaScript de Jaxon (librería, configuración y la función jaxon_validarFormulario)
echo $jaxon->getCss(), "\n", $jaxon->getJs(), "\n", $jaxon->getScript(), "\n";
?>
</body>
</html>
