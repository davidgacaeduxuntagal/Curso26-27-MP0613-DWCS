<?php
// borrar.php — Baja de un producto. Solo por POST (un enlace GET podría dispararlo un buscador o un precargador)
require_once 'conexion.php';

$cod = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$cod) {
    // si no llega el código del producto a borrar, volvemos al listado
    irA('listado.php');
}

try {
    $stmt = $conProyecto->prepare('DELETE FROM productos WHERE id = :i');
    $stmt->execute([':i' => $cod]);
    $borrados = $stmt->rowCount();      // 0 si el producto ya no existía
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    die("Ocurrió un error al borrar el producto. <a href='listado.php'>Volver</a>");
}
$stmt = null;
$conProyecto = null;

// Las filas de stocks de ese producto se borran solas: la clave ajena tiene ON DELETE CASCADE
irA($borrados === 1 ? 'listado.php?msg=borrado' : 'listado.php?msg=noexiste');
