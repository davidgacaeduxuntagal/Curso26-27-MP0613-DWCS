<?php
/*
 * 12-valoraciones/cerrar.php
 * POST: cierra la sesión y vuelve al login (htmx: HX-Redirect; sin JavaScript: 303).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirPost();
comprobarCsrf();

$_SESSION = [];
session_destroy();
if (esPeticionHtmx()) {
    header('HX-Redirect: login.php');
} else {
    header('Location: login.php', true, 303);
}
