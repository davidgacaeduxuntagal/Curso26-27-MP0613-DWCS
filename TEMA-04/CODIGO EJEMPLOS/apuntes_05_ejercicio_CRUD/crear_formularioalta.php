<?php
// crear_formularioalta.php — Formulario de alta (pegajoso: si hubo errores, conserva lo escrito)
?>
<form name="crear" method="POST" action="crear.php">
    <div class="row">
        <div class="mb-3 col-md-6">
            <label for="n" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="n" placeholder="Nombre" name="nombre" maxlength="200" required
                   value="<?= e($datos['nombre']) ?>">
        </div>
        <div class="mb-3 col-md-6">
            <label for="nc" class="form-label">Nombre corto</label>
            <input type="text" class="form-control" id="nc" placeholder="Nombre corto" name="nombrec" maxlength="50" required
                   value="<?= e($datos['nombre_corto']) ?>">
        </div>
    </div>
    <div class="row">
        <div class="mb-3 col-md-6">
            <label for="p" class="form-label">Precio (€)</label>
            <input type="number" class="form-control" id="p" placeholder="Precio (€)" name="pvp" min="0" step="0.01" required
                   value="<?= e($datos['pvp']) ?>">
        </div>
        <div class="mb-3 col-md-6">
            <label for="f" class="form-label">Familia</label>
            <select class="form-select" id="f" name="familia">
                <?= opcionesFamilias($conProyecto, $datos['familia']) ?>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="mb-3 col-md-9">
            <label for="d" class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion" id="d" rows="12"><?= e($datos['descripcion']) ?></textarea>
        </div>
    </div>
    <button type="submit" class="btn btn-primary me-3" name="enviar">Crear</button>
    <input type="reset" value="Limpiar" class="btn btn-success me-3">
    <a href="listado.php" class="btn btn-info">Volver</a>
</form>
