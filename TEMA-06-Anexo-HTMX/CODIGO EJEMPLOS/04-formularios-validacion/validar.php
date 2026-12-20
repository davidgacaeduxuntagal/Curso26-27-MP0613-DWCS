<?php
/*
 * 04-formularios-validacion/validar.php?campo=usu|pass|mail
 * Valida UN campo del registro cuando el usuario sale de él (hx-post + hx-trigger="change" en el <input>).
 * Llegan todos los campos del formulario por POST (el campo está dentro del <form>), y el nombre del campo
 * en la URL. Devuelve el mensaje de error o nada (200 en los dos casos: el texto vacío borra el mensaje).
 * htmx también dice qué campo es en la cabecera HX-Trigger-Name ("usu", "pass2", "mail"); aquí se usa
 * ?campo=... porque se ve mejor en F12 > Red.
 *
 * Con Jaxon: una función registrada por campo (o una con el nombre como parámetro) y una orden assign.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Solo POST.');
}

$campo = $_GET['campo'] ?? '';
$correcto = match ($campo) {
    'usu' => validarNombre(trim(campoPost('usu'))),
    'pass' => validarPasswords(campoPost('pass1'), campoPost('pass2')),
    'mail' => validarEmail(trim(campoPost('mail'))),
    default => null,
};
if ($correcto === null) {                     // campo que no existe (o campo[]=...): petición fabricada
    http_response_code(400);
    exit('Campo no válido.');
}
echo $correcto ? '' : e(MENSAJES[$campo]);
