<?php
/*
 * views/error.php: página de error (400, 403, 500...). Usa $titulo y $mensaje: nunca detalles técnicos.
 */
?>
<?php require __DIR__ . '/parciales/cabecera.php'; ?>
<section class="error-grave">
    <!-- título y mensaje del error -->
    <h2><?= e($titulo) ?></h2>
    <p><?= e($mensaje) ?></p>
    <p><a href="index.php">Volver al cuadrante</a></p>
</section>
<?php require __DIR__ . '/parciales/pie.php'; ?>
