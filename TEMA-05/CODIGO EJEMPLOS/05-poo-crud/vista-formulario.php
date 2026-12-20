<?php
/* vista-formulario.php — HTML del formulario de crear.php y update.php.
   Recibe: $titulo, $boton, $errores, $d (datos del producto), $familias. */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require __DIR__ . '/cabeza-html.php'; ?>
    <title><?= e($titulo) ?></title>
</head>
<body style="background: #4dd0e1">
<?php require __DIR__ . '/cabecera.php'; ?>
<h3 class="text-center fw-bold"><?= e($titulo) ?></h3>
<div class="container mt-3">
    <?php foreach ($errores as $error): ?>
        <p class="alert alert-danger py-1"><?= e($error) ?></p>
    <?php endforeach; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="n" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="n" name="nombre" value="<?= e($d['nombre']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="nc" class="form-label">Nombre corto</label>
                <input type="text" class="form-control" id="nc" name="nombrec" value="<?= e($d['nombre_corto']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="p" class="form-label">Precio (€)</label>
                <input type="number" class="form-control" id="p" name="pvp" min="0" step="0.01" value="<?= e($d['pvp']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="f" class="form-label">Familia</label>
                <select class="form-select" id="f" name="familia">
                    <?php foreach ($familias as $fam): ?>
                        <option value="<?= e($fam->cod) ?>" <?= $fam->cod === $d['familia'] ? 'selected' : '' ?>><?= e($fam->nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-9 mb-3">
                <label for="d" class="form-label">Descripción</label>
                <textarea class="form-control" id="d" name="descripcion" rows="8"><?= e($d['descripcion']) ?></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary me-3"><?= e($boton) ?></button>
        <a href="listado.php" class="btn btn-info">Volver</a>
    </form>
</div>
</body>
</html>
