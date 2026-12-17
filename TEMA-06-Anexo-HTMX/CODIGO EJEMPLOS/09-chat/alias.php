<?php
/*
 * 09-chat/alias.php
 * POST alias=...: valida el alias y lo guarda en la sesión.
 *   - con htmx: devuelve el chat (va a #app, el hx-target del formulario) o el formulario con el error;
 *   - sin JavaScript: PRG (303 a index.php) o la página con el formulario y el error.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas.php';

exigirPost();
comprobarCsrf();

$alias = limpiarTexto($_POST['alias'] ?? '');
// De 2 a 20 letras, números, espacios, guiones o guiones bajos (\p{L}: letras de cualquier idioma: Uxía, Noé)
if (preg_match('/^[\p{L}\p{N} _-]{2,20}$/u', $alias) !== 1) {
    $html = vistaAlias($alias, 'El alias debe tener de 2 a 20 letras, números, espacios o guiones.');
    echo esPeticionHtmx() ? $html : vistaPagina($html);
    exit;
}

session_regenerate_id(true);            // cambia de sesión al "entrar" (evita la fijación de sesión)
$_SESSION['alias'] = $alias;

if (esPeticionHtmx()) {
    echo vistaChat($alias, leerChat());
} else {
    header('Location: index.php', true, 303);
}
