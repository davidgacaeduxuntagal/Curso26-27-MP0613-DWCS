<?php
/*
 * public/logout.php: cierra la sesión del conserje. Solo por POST y con el token CSRF: un enlace (GET) a esta
 * página en otra web no podría cerrar la sesión de nadie.
 */
// tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Perdidos\Sesion;

// solo por POST y con el token de la sesión; si no, se vuelve al listado sin hacer nada
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Sesion::tokenValido($_POST['token'] ?? null)) {
    irA('index.php');
}

// cerrar la sesión y despedirse (la sesión ya no existe: la despedida va en la URL)
Sesion::salir();
irA('login.php?salida=1');
