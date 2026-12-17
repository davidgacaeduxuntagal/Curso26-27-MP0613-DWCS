<?php
/*
 * public/login.php: identificación de los conserjes (usuario y contraseña contra la tabla conserjes).
 * Si es correcta: nuevo id de sesión, el conserje en la sesión y al listado con un saludo.
 */
// tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Perdidos\Conexion;
use Perdidos\Conserje;
use Perdidos\Plantillas;
use Perdidos\Sesion;

// si ya hay un conserje identificado, no hace falta entrar otra vez
if (Sesion::conserje() !== null) {
    irA('index.php');
}

// valores iniciales del formulario
$usuario = '';
$error = '';

// al enviar el formulario: comprobar el token CSRF y la contraseña con password_verify (en Conserje::login)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = campo($_POST, 'usuario');
    $clave = $_POST['clave'] ?? '';                 // la contraseña no se recorta: los espacios también cuentan
    if (!Sesion::tokenValido($_POST['token'] ?? null)) {
        $error = 'El formulario ha caducado. Vuelve a intentarlo.';
    } else {
        $conserje = is_string($clave) ? Conserje::login(Conexion::pdo(), $usuario, $clave) : null;
        if ($conserje === null) {
            $error = 'Usuario o contraseña incorrectos.';
        } else {
            Sesion::entrar($conserje);
            Sesion::mensaje('ok', "Hola, {$conserje->nombre}. Ya puedes registrar y entregar objetos.");
            irA('index.php');
        }
    }
}

// mostrar el formulario (pegajoso: el usuario, nunca la contraseña) y, si se viene de cerrar la sesión, la despedida
(new Plantillas())->mostrar('login', [
    'usuario' => $usuario,
    'error'   => $error,
    'salida'  => campo($_GET, 'salida') === '1',
]);
