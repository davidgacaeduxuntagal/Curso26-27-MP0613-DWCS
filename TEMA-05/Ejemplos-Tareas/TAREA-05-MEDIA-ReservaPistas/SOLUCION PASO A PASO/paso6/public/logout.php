<?php
/*
 * public/logout.php: cierra la sesión. No muestra nada: hace la acción y redirige.
 */
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Polideportivo\Sesion;

// solo por POST y con el token CSRF (así un enlace o una imagen de otra web no pueden cerrarte la sesión)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irA('index.php');
}
Sesion::comprobarCsrf();

// cerrar la sesión del todo y volver a la página de entrada con un mensaje de despedida
Sesion::salir();
irA('login.php?salida=1');
