<?php
/*
 * >>> PASO 2 de 4: catálogo en config.php, e(), session_start(), mensajes flash y cabecera común <<<
 *
 * TAREA-05 BÁSICA: Cesta de la compra de la Praza de Abastos
 *  - cabecera.php: trozo de página común a index.php y cesta.php (se incluye con require, después de
 *    session_start()): nombre del puesto, menú, resumen de la cesta y mensajes flash.
 */
// este fichero no es una página: si se pide directamente (es el primer fichero del script), 404
if (get_included_files()[0] === __FILE__) {
    http_response_code(404);
    exit;
}

// TODO: resumen de la cesta: número de productos distintos (líneas) y total, o "vacía"
?>
<header class="cabecera">
    <div>
        <h1>Froitería Rosa</h1>
        <p>Praza de Abastos de Cangas · fruta, verdura, huevos y pan del Morrazo</p>
    </div>
    <nav>
        <a href="index.php">Productos</a>
        <a href="cesta.php">Ver la cesta</a>
        <!-- TODO: resumen de la cesta -->
    </nav>
</header>
<!-- mensajes flash: se leen de la sesión, se muestran una vez y se borran -->
<?php foreach (leerFlash() as $mensaje): ?>
    <p class="flash <?= e($mensaje['tipo']) ?>"><?= e($mensaje['texto']) ?></p>
<?php endforeach; ?>
