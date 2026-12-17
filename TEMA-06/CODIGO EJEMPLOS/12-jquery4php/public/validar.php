<?php
/*
 * 12-jquery4php/public/validar.php
 * Recibe los campos del formulario de registro-getjson.php (por GET: los envía jQuery.getJSON) y responde con un
 * objeto JSON con los mensajes de error: {"errUsu": "...", "errMail": "..."}  ({} si todo es correcto).
 * Pruébalo también en el navegador: validar.php?usu=No&pass1=a&pass2=b&mail=x
 */
declare(strict_types=1);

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

/** Valor de un campo como texto ('' si falta o no es un texto). */
function campo(array $valores, string $nombre): string
{
    return is_string($valores[$nombre] ?? null) ? $valores[$nombre] : '';
}

/** @return array<string,string> id del mensaje => texto del error */
function validarFormulario(array $valores): array
{
    $respuesta = [];
    if (!validarNombre(trim(campo($valores, 'usu')))) {
        $respuesta['errUsu'] = 'El usuario debe tener de 4 a 20 letras, números o "_".';
    }
    if (!validarPasswords(campo($valores, 'pass1'), campo($valores, 'pass2'))) {
        $respuesta['errPass'] = 'Las contraseñas deben coincidir y tener más de 5 caracteres.';
    }
    if (!validarEmail(trim(campo($valores, 'mail')))) {
        $respuesta['errMail'] = 'La dirección de email no es válida.';
    }
    return $respuesta;
}

header('Content-Type: application/json; charset=utf-8');
// (object): un array vacío se convertiría en [] en JSON; así siempre es un objeto, {} si no hay errores
echo json_encode((object) validarFormulario($_GET), JSON_UNESCAPED_UNICODE);
