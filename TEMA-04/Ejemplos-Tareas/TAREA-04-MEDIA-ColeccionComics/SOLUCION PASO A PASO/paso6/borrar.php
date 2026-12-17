<?php
declare(strict_types=1);
/*
 * borrar.php — Borrado de un cómic (solo por POST, desde el botón Borrar del listado)
 *  No tiene HTML: borra y vuelve al listado con el mensaje del resultado (PRG).
 */
// incluir la conexión, el repositorio y las funciones de ayuda
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/ComicRepositorio.php';
require_once __DIR__ . '/funciones.php';

// solo por POST: si se abre con GET (un enlace, la barra de direcciones...), volver al listado SIN borrar nada
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index.php');
}

// validar el id del campo oculto (el usuario puede cambiarlo), borrar y volver con el mensaje: rowCount() dice si existía
$id = enteroPositivo($_POST['id'] ?? null);
$borrado = false;
if ($id !== null) {
    $repo = new ComicRepositorio(conectar());
    $borrado = $repo->borrar($id);
}
redirigir('index.php?msg=' . ($borrado ? 'borrado' : 'no-existe'));
