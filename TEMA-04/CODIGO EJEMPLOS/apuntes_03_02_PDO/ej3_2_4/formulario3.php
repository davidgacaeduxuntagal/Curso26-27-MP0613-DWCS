<?php
// formulario3.php — Formulario para elegir el producto (se rellena con los productos de la base de datos)
try {
    // Sin parámetros, prepare() + execute() equivale a query()
    $stmt = $conProyecto->prepare("SELECT id, nombre FROM productos ORDER BY nombre");
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_OBJ);   // pocos datos: los traemos todos de golpe
} catch (PDOException $e) {
    die('Error al recuperar los productos: ' . e($e->getMessage()));
}
// Cerramos la sentencia y la conexión: ya tenemos los datos en el array $productos
$stmt = null;
$conProyecto = null;
?>
<form name="f1" action="<?= e($_SERVER['PHP_SELF']) ?>" method="POST">
    <div class="mb-3">
        <label for="p" class="form-label fw-bold">Elige un producto</label>
        <select class="form-select" id="p" name="producto">
<?php foreach ($productos as $producto): ?>
            <option value="<?= e($producto->id) ?>"><?= e($producto->nombre) ?></option>
<?php endforeach; ?>
        </select>
    </div>
    <div class="mt-2">
        <input type="submit" class="btn btn-info me-3" value="Consultar stock" name="enviar">
    </div>
</form>
