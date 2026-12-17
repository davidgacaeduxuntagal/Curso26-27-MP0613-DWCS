<?php
/*
 * 09-jaxon-login-tienda/defs.php
 * Lo que comparten login.php y ajax.php: autoload, sesión, configuración de Jaxon y la función vUsuario().
 * Está fuera de public/: no se puede pedir desde el navegador, solo incluir.
 *
 *  - core.request.uri = 'ajax.php': las peticiones AJAX no van a login.php sino a ajax.php, que solo procesa
 *    peticiones de Jaxon. Por eso las funciones se registran en los dos (los dos incluyen este fichero):
 *    login.php necesita el registro para generar jaxon_vUsuario() y ajax.php para poder ejecutarla.
 *  - session_start() va aquí, al principio, antes de cualquier salida (y no dentro de la función).
 */
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Clases\Usuario;
use Jaxon\Jaxon;
use function Jaxon\jaxon;

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

/**
 * Comprueba usuario y contraseña en la base de datos. Si son correctos, guarda el usuario en la sesión.
 * No "devuelve" true o false a JavaScript (la llamada es asíncrona): responde llamando a la función JavaScript
 * validado() o noValidado() de validar.js. La función no devuelve nada (void): las órdenes van a la respuesta
 * de Jaxon (jaxon()->getResponse()), y "return;" solo sirve para terminar antes.
 * Parámetros sin tipo (mixed): llegan del navegador y pueden venir manipulados; se comprueban aquí.
 */
function vUsuario(mixed $u, mixed $p): void
{
    $resp = jaxon()->getResponse();
    $u = is_string($u) ? trim($u) : '';
    $p = is_string($p) ? $p : '';

    if ($u === '' || $p === '') {
        $resp->call('noValidado');
        return;
    }
    try {
        $valido = (new Usuario())->isValido($u, $p);
    } catch (PDOException $ex) {
        error_log('vUsuario: ' . $ex->getMessage());       // el detalle, al log; al usuario, un mensaje claro
        $resp->alert('No se puede conectar con la base de datos. Inténtalo más tarde.');
        return;
    }
    if (!$valido) {
        $resp->call('noValidado');
        return;
    }
    session_regenerate_id(true);           // nuevo identificador de sesión al iniciarla (evita robos de sesión)
    $_SESSION['usu'] = $u;
    $resp->call('validado');               // también valdría $resp->redirect('listado.php');
}

$jaxon = jaxon();
$jaxon->setOption('core.request.uri', 'ajax.php');
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'vUsuario');

return $jaxon;
