<?php
/*
 * formulario.php — El formulario de un libro, compartido por crear.php y editar.php
 *  Usa las variables de la página que lo incluye: $datos (lo escrito, para que sea pegajoso), $errores
 *  (campo => mensaje), $generos (código => nombre) y $boton (texto del botón).
 */
?>
<!-- error general (por ejemplo, de la base de datos) -->
<?php alerta($errores['general'] ?? null, 'danger') ?>

<!-- formulario POST con ISBN, título, autor, select de géneros (se ve el nombre, se envía el código), año y ejemplares; cada campo con su error -->
<form method="post" class="row g-3" novalidate>
    <div class="col-md-4">
        <label for="isbn" class="form-label">ISBN</label>
        <input id="isbn" name="isbn" class="form-control<?= invalido($errores, 'isbn') ?>" value="<?= e($datos['isbn']) ?>"
            placeholder="978-84-...">
        <?= errorCampo($errores, 'isbn') ?>
    </div>
    <div class="col-md-8">
        <label for="titulo" class="form-label">Título</label>
        <input id="titulo" name="titulo" class="form-control<?= invalido($errores, 'titulo') ?>" value="<?= e($datos['titulo']) ?>">
        <?= errorCampo($errores, 'titulo') ?>
    </div>
    <div class="col-md-6">
        <label for="autor" class="form-label">Autor</label>
        <input id="autor" name="autor" class="form-control<?= invalido($errores, 'autor') ?>" value="<?= e($datos['autor']) ?>">
        <?= errorCampo($errores, 'autor') ?>
    </div>
    <div class="col-md-6">
        <label for="genero" class="form-label">Género</label>
        <select id="genero" name="genero" class="form-select<?= invalido($errores, 'genero') ?>">
            <option value="">Elige un género</option>
            <?php foreach ($generos as $cod => $nombre): ?>
                <option value="<?= e($cod) ?>" <?= $cod === $datos['genero'] ? 'selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
        </select>
        <?= errorCampo($errores, 'genero') ?>
    </div>
    <div class="col-md-3">
        <label for="anio" class="form-label">Año (opcional)</label>
        <input id="anio" name="anio" class="form-control<?= invalido($errores, 'anio') ?>" value="<?= e($datos['anio']) ?>">
        <?= errorCampo($errores, 'anio') ?>
    </div>
    <div class="col-md-3">
        <label for="ejemplares" class="form-label">Ejemplares</label>
        <input id="ejemplares" name="ejemplares" class="form-control<?= invalido($errores, 'ejemplares') ?>"
            value="<?= e($datos['ejemplares']) ?>">
        <?= errorCampo($errores, 'ejemplares') ?>
    </div>
    <div class="col-12">
        <button name="guardar" class="btn btn-primary"><?= e($boton) ?></button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
