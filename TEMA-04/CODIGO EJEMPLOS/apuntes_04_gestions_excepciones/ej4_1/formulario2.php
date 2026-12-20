<?php
// formulario2.php — Actualiza las unidades de un producto en una tienda, con control de excepciones

// Los tres valores llegan del navegador (los ocultos también se pueden manipular): los validamos todos
$codTienda   = filter_input(INPUT_POST, 'ct', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$codProducto = filter_input(INPUT_POST, 'cp', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$unidades    = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

if (!$codTienda || !$codProducto || $unidades === false || $unidades === null) {
    echo "<p class='fw-bold text-danger mt-3'>Los datos recibidos no son válidos (las unidades deben ser un entero mayor o igual que 0).</p>";
} else {
    $update = "UPDATE stocks SET unidades = :u WHERE producto = :p AND tienda = :t";
    try {
        $stmt = $conProyecto->prepare($update);
        $stmt->execute([':u' => $unidades, ':p' => $codProducto, ':t' => $codTienda]);
        // rowCount(): filas que han CAMBIADO (0 si no existe la fila... o si ya tenía esas unidades)
        if ($stmt->rowCount() === 0) {
            echo "<p class='fw-bold text-warning mt-3'>No existe stock de ese producto en esa tienda o ya tenía esas unidades.</p>";
        } else {
            echo "<p class='fw-bold text-success mt-3'>Unidades actualizadas correctamente.</p>";
        }
    } catch (PDOException $ex) {
        $error   = true;
        $mensaje = 'Error al actualizar las unidades: ' . $ex->getMessage();
    } finally {
        $stmt = null;
        $conProyecto = null;
    }
}
pintarBoton();
