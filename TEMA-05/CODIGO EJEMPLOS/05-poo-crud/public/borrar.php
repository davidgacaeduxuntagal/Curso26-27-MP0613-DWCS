<?php
/* borrar.php — Borra un producto. Solo por POST, con usuario validado y token CSRF.
   ¡Ojo! Después de header('Location: ...') hay que terminar con exit: si no, el borrado se haría igualmente. */
declare(strict_types=1);
require __DIR__ . '/../comun.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || usuarioActual() === null) {
    redirigir('listado.php');
}
comprobarCsrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirigir('listado.php');
}
$producto = new Producto();
$producto->setId($id);
flash($producto->delete() ? 'Artículo borrado correctamente' : 'El artículo no existe');
redirigir('listado.php');
