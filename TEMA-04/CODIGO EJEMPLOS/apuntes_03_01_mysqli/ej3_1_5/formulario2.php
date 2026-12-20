<?php
// formulario2.php — Actualiza las unidades de un producto en una tienda con una consulta preparada

// Los tres valores llegan del navegador (los ocultos también se pueden manipular): los validamos todos
$codTienda   = filter_input(INPUT_POST, 'ct', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$codProducto = filter_input(INPUT_POST, 'cp', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$unidades    = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

if (!$codTienda || !$codProducto || $unidades === false || $unidades === null) {
    echo "<p class='fw-bold text-danger mt-3'>Los datos recibidos no son válidos (las unidades deben ser un entero mayor o igual que 0).</p>";
} else {
    $update = "UPDATE stocks SET unidades = ? WHERE producto = ? AND tienda = ?";
    try {
        $stmt = $conProyecto->prepare($update);
        $stmt->bind_param('iii', $unidades, $codProducto, $codTienda);   // bind_param recibe VARIABLES (por referencia)
        $stmt->execute();
        // affected_rows: filas que han CAMBIADO (0 si no existe la fila... o si ya tenía esas unidades)
        if ($stmt->affected_rows === 0) {
            echo "<p class='fw-bold text-warning mt-3'>No existe stock de ese producto en esa tienda o ya tenía esas unidades.</p>";
        } else {
            echo "<p class='fw-bold text-success mt-3'>Unidades actualizadas correctamente.</p>";
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        echo "<p class='fw-bold text-danger mt-3'>Error al actualizar las unidades: " . e($e->getMessage()) . "</p>";
    }
}
cerrarConexion($conProyecto);
pintarBoton();
