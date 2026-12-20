<?php
/*
 * public/login.php: formulario de entrada (GET) y comprobación del usuario y la contraseña (POST).
 */
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Polideportivo\Repositorio\UsuarioRepositorio;
use Polideportivo\Sesion;

// si ya hay alguien conectado, no hace falta entrar otra vez
if (Sesion::usuario() !== null) {
    irA('index.php');
}

// al enviar el formulario: comprobar el token, buscar al usuario y verificar la contraseña con password_verify()
$nombreUsuario = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Sesion::comprobarCsrf();
    $nombreUsuario = campo('usuario');
    $clave = $_POST['clave'] ?? '';                 // la contraseña no se recorta: los espacios cuentan
    $usuario = $nombreUsuario === '' ? null : UsuarioRepositorio::buscarPorNombre($nombreUsuario);
    if ($usuario !== null && is_string($clave) && $usuario->claveCorrecta($clave)) {
        Sesion::entrar($usuario);                   // session_regenerate_id(true) y su id en la sesión
        Sesion::flash('ok', "Hola, {$usuario->nombre}. Ya puedes reservar.");
        irA('index.php');                            // PRG: F5 no vuelve a enviar la contraseña
    }
    // el mismo mensaje si el usuario no existe o si la contraseña está mal: no damos pistas a quien prueba
    $error = 'Usuario o contraseña incorrectos.';
}

// mostrar el formulario (pegajoso: conserva el usuario, nunca la contraseña)
vista('login', [
    'titulo'        => 'Entrar',
    'nombreUsuario' => $nombreUsuario,
    'error'         => $error,
    'despedida'     => isset($_GET['salida']),
]);
