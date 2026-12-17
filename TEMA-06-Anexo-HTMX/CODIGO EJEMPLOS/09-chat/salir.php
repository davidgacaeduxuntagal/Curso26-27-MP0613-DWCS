<?php
/*
 * 09-chat/salir.php
 * POST: olvida el alias (cierra la sesión) y vuelve a index.php.
 *   - con htmx: HX-Redirect: index.php (htmx hace una navegación completa a esa página);
 *   - sin JavaScript: 303 a index.php.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirPost();
comprobarCsrf();

$_SESSION = [];
session_destroy();

if (esPeticionHtmx()) {
    header('HX-Redirect: index.php');
} else {
    header('Location: index.php', true, 303);
}
