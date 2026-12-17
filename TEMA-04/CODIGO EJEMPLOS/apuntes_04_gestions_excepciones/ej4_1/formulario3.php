<?php
// formulario3.php — Formulario para elegir el producto; si hay errores se desactiva el botón
$productos = [];
if (!$error) {
    try {
        $stmt = $conProyecto->prepare("SELECT id, nombre FROM productos ORDER BY nombre");
        $stmt->execute();
        $productos = $stmt->fetchAll(PDO::FETCH_OBJ);
    } catch (PDOException $ex) {
        $error   = true;
        $mensaje = 'Error al recuperar los productos: ' . $ex->getMessage();
    } finally {
        $stmt = null;
        $conProyecto = null;
    }
}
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
        <!-- si hay errores, desactivamos el botón de enviar -->
        <input type="submit" class="btn btn-info me-3" value="Consultar stock" name="enviar"<?= $error ? ' disabled' : '' ?>>
    </div>
</form>
