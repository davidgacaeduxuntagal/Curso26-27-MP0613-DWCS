<?php
// formulario2.php — Formulario para elegir el producto (se rellena con los productos de la base de datos)
$consulta = "SELECT id, nombre FROM productos ORDER BY nombre";
try {
    $resultado = $conProyecto->query($consulta);
} catch (mysqli_sql_exception $e) {
    die('Error al recuperar los productos: ' . e($e->getMessage()));
}
?>
<form name="f1" action="<?= e($_SERVER['PHP_SELF']) ?>" method="POST">
    <div class="mb-3">
        <label for="p" class="form-label fw-bold">Elige un producto</label>
        <select class="form-select" id="p" name="producto">
<?php
while ($fila = $resultado->fetch_assoc()) {
    echo "<option value='" . e($fila['id']) . "'>" . e($fila['nombre']) . "</option>\n";
}
$resultado->free();
cerrarConexion($conProyecto);
?>
        </select>
    </div>
    <div class="mt-2">
        <input type="submit" class="btn btn-info me-3" value="Consultar stock" name="enviar">
    </div>
</form>
