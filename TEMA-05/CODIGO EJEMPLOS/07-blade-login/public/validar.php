<?php
/* validar.php — Action del formulario de login: comprueba las credenciales y redirige (no muestra nada). */
declare(strict_types=1);
$blade = require __DIR__ . '/../arranque.php';

use Clases\Usuario;

function error(string $mensaje): never
{
    $_SESSION['error'] = $mensaje;
    redirigir('login.php');
}

if (!isset($_POST['login'])) {
    redirigir('login.php');
}
$nombre = trim((string) ($_POST['usuario'] ?? ''));
$pass = trim((string) ($_POST['pass'] ?? ''));
if ($nombre === '' || $pass === '') {
    error('El nombre y la contraseña no pueden estar vacíos ni contener solo espacios.');
}
if (!(new Usuario())->isValido($nombre, $pass)) {
    error('Credenciales inválidas');
}
session_regenerate_id(true);
$_SESSION['nombre'] = $nombre;
redirigir('portada.php');
