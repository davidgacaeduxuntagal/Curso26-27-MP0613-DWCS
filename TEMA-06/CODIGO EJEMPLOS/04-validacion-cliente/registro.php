<?php
/*
 * 04-validacion-cliente/registro.php
 * El mismo formulario de 03-validacion-servidor, ahora validado TAMBIÉN en el navegador con JavaScript y jQuery
 * (validar.js): si hay errores, el formulario no se envía y los mensajes aparecen al momento.
 *
 *  - Escenario dual: la validación de JavaScript es una comodidad para el usuario, pero el servidor sigue
 *    validando con las funciones de validar.php, porque el JavaScript se puede desactivar o saltar (basta
 *    con enviar la petición con curl). Prueba a desactivar JavaScript en el navegador: los errores los
 *    mostrará PHP.
 *  - Los textos de error son los mismos <div> que usa PHP: JavaScript solo les quita o pone la clase "d-none".
 *  - novalidate desactiva la validación propia del navegador (required, type="email"), que si no actuaría
 *    antes que validar.js.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/04-validacion-cliente/registro.php
 * jQuery, Bootstrap y Font Awesome se cargan desde un CDN (hace falta Internet).
 */
declare(strict_types=1);

require __DIR__ . '/validar.php';

$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$usu = trim(campoPost('usu'));
$mail = trim(campoPost('mail'));
$pass1 = campoPost('pass1');                       // las contraseñas no se recortan: el espacio puede ser parte de ella
$pass2 = campoPost('pass2');

// Si todo es correcto, aquí se guardaría el usuario en la base de datos, con password_hash($pass1, PASSWORD_DEFAULT)
$todoCorrecto = $enviado && validarNombre($usu) && validarPasswords($pass1, $pass2) && validarEmail($mail);

/** Escapa un texto para escribirlo en HTML (contenido o atributo). */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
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
    <title>Registro (validación en el cliente y en el servidor)</title>
</head>
<body style="background:#00bfa5;">
<div class="container mt-5 d-flex justify-content-center">
    <div class="card" style="width: 24rem;">
        <div class="card-header"><h3><i class="fa-solid fa-gear me-1"></i>Registro</h3></div>
        <div class="card-body">
            <?php if ($todoCorrecto): ?>
                <div class="alert alert-success">Usuario <strong><?= e($usu) ?></strong> registrado.</div>
            <?php endif; ?>
            <form name="registro" id="registro" method="post" action="" novalidate>
                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="form-control" placeholder="usuario" id="usu" name="usu"
                           value="<?= e($usu) ?>" required>
                </div>
                <div id="errUsu" class="<?= (!$enviado || validarNombre($usu)) ? 'd-none' : 'text-danger small' ?>">
                    De 4 a 20 letras, números o "_".
                </div>

                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" class="form-control" placeholder="contraseña" id="pass1" name="pass1" required>
                </div>
                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" class="form-control" placeholder="repite la contraseña" id="pass2" name="pass2" required>
                </div>
                <div id="errPass" class="<?= (!$enviado || validarPasswords($pass1, $pass2)) ? 'd-none' : 'text-danger small' ?>">
                    Deben coincidir y tener más de 5 caracteres.
                </div>

                <div class="input-group mt-3">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" class="form-control" placeholder="email" id="mail" name="mail"
                           value="<?= e($mail) ?>" required>
                </div>
                <div id="errMail" class="<?= (!$enviado || validarEmail($mail)) ? 'd-none' : 'text-danger small' ?>">
                    La dirección de email no es válida.
                </div>

                <input type="submit" value="Registrar" class="btn btn-info float-end mt-3" name="enviar" id="enviar">
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs" crossorigin="anonymous"></script>
<script src="validar.js"></script>
</body>
</html>
