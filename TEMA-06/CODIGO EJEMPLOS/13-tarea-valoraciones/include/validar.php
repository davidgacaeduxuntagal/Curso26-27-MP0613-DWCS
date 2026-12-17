<?php
/*
 * 13-tarea-valoraciones/include/validar.php
 * Jaxon del login: la función vUsuario() comprueba las credenciales (password_verify) y responde llamando a
 * validado() o noValidado() de public/validar.js (órdenes call en la respuesta de Jaxon). Lo incluye login.php.
 */
declare(strict_types=1);

require __DIR__ . '/arranque.php';

use Clases\Usuario;
use Jaxon\Jaxon;
use function Jaxon\jaxon;

function vUsuario(mixed $u, mixed $p): void
{
    $resp = jaxon()->getResponse();
    $u = is_string($u) ? trim($u) : '';
    $p = is_string($p) ? $p : '';
    try {
        $valido = $u !== '' && $p !== '' && (new Usuario())->isValido($u, $p);
    } catch (PDOException $ex) {
        error_log('vUsuario: ' . $ex->getMessage());
        $resp->alert('No se puede conectar con la base de datos. Inténtalo más tarde.');
        return;
    }
    if (!$valido) {
        $resp->call('noValidado');
        return;
    }
    session_regenerate_id(true);
    $_SESSION['usu'] = $u;
    $resp->call('validado');
}

$jaxon = jaxon();
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'vUsuario');

return $jaxon;
