<?php
/*
 * listado.php — Gestión de productos (CRUD con PDO): página principal
 *
 * Navegación (ver diagramaNavegacion.png):
 *   listado.php ─► detalle.php?id=N         (ver un producto)
 *               ─► crear.php                (alta: formulario + guardar)
 *               ─► update.php?id=N          (modificación: formulario + guardar)
 *               ─► borrar.php  (POST id)    (baja)
 * Después de crear, modificar o borrar se vuelve aquí con un mensaje: listado.php?msg=...
 */
require_once 'conexion.php';

// Mensajes que llegan tras una operación (solo aceptamos los que conocemos)
$mensajes = [
    'creado'     => 'Producto creado con éxito.',
    'modificado' => 'Producto modificado con éxito.',
    'borrado'    => 'Producto borrado correctamente.',
    'noexiste'   => 'El producto indicado no existe.',
];
$msg = $mensajes[$_GET['msg'] ?? ''] ?? '';

try {
    $productos = $conProyecto->query('SELECT id, nombre FROM productos ORDER BY nombre')->fetchAll();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    die('Error al recuperar los productos.');
}
$conProyecto = null;

$titulo = 'Gestión de productos';
require 'cabecera.php';
?>
    <?php if ($msg !== ''): ?>
        <div class="alert alert-info"><?= e($msg) ?></div>
    <?php endif; ?>
    <a href="crear.php" class="btn btn-success mt-2 mb-2">Crear</a>
    <table class="table table-striped table-dark">
        <thead>
        <tr class="text-center">
            <th scope="col">Detalle</th>
            <th scope="col">Código</th>
            <th scope="col">Nombre</th>
            <th scope="col">Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
            <tr class="text-center">
                <th scope="row"><a href="detalle.php?id=<?= e($p->id) ?>" class="btn btn-info">Detalle</a></th>
                <td><?= e($p->id) ?></td>
                <td><?= e($p->nombre) ?></td>
                <td>
                    <a href="update.php?id=<?= e($p->id) ?>" class="btn btn-warning me-2">Actualizar</a>
                    <!-- borrar modifica datos: se hace con POST, nunca con un enlace (GET) -->
                    <form action="borrar.php" method="POST" style="display:inline">
                        <input type="hidden" name="id" value="<?= e($p->id) ?>">
                        <input type="submit" onclick="return confirm('¿Borrar el producto?')" class="btn btn-danger" value="Borrar">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
