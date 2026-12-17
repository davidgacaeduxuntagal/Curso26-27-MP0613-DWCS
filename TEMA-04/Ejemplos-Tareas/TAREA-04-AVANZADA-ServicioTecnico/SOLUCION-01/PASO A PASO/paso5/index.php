<?php
/*
 * >>> PASO 5 de 7: el autómata en la base de datos: la tabla, transitar() con transacción, FOR UPDATE, versión (PL0) e historial; T5, T6 y T7 <<<
 *
 * TAREA-04 AVANZADA: Servicio técnico
 *  index.php — El listado de reparaciones (con un contador por estado y filtro) y el alta (T1 del autómata).
 */
// incluir bd.php, automata.php (los nombres de los estados) y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/automata.php';
require_once __DIR__ . '/plantilla.php';

// T1 (ST0 + Alta): leer y validar los datos (PL1); si son válidos, alta() y redirigir a la ficha de la reparación nueva
$datos = ['cliente' => '', 'telefono' => '', 'equipo' => '', 'averia' => ''];
$errores = [];
if (isset($_POST['alta'])) {
    [$datos, $errores] = validarAlta($_POST);
    if ($errores === []) {
        redirigir('reparacion.php?id=' . alta($datos));       // POST - redirección - GET: recargar no repite el alta
    }
}

// el filtro (?estado=n, 0 = todas) y las consultas del listado
$filtro = filter_var($_GET['estado'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => ST1, 'max_range' => ST7]]) ?: 0;
$contadores = contadores();
$reparaciones = reparaciones($filtro);

// la página: los contadores (cada uno enlaza con su filtro) y la tabla de reparaciones
cabecera('Reparaciones');
?>
<p class="contadores">
    <a href="index.php"<?= $filtro === 0 ? ' class="activo"' : '' ?>>Todas (<?= array_sum($contadores) ?>)</a>
    <?php foreach (ESTADOS as $estado => $nombre): ?>
        <?php if ($estado !== ST0): ?>
            <a href="index.php?estado=<?= $estado ?>"<?= $filtro === $estado ? ' class="activo"' : '' ?>><?= e($nombre) ?> (<?= $contadores[$estado] ?? 0 ?>)</a>
        <?php endif; ?>
    <?php endforeach; ?>
</p>
<table>
    <tr><th>N.º</th><th>Cliente</th><th>Equipo</th><th>Entrada</th><th>Estado</th></tr>
    <?php foreach ($reparaciones as $fila): ?>
        <tr>
            <td><a href="reparacion.php?id=<?= e($fila['id']) ?>"><?= e($fila['id']) ?></a></td>
            <td><?= e($fila['cliente']) ?></td>
            <td><?= e($fila['equipo']) ?></td>
            <td><?= e(fecha($fila['entrada'])) ?></td>
            <td><span class="estado st<?= e($fila['estado']) ?>"><?= e(ESTADOS[$fila['estado']]) ?></span></td>
        </tr>
    <?php endforeach; ?>
    <?php if ($reparaciones === []): ?>
        <tr><td colspan="5">No hay reparaciones en ese estado.</td></tr>
    <?php endif; ?>
</table>
<?php
?>

<!-- formulario de alta (pegajoso y con los errores de cada campo) -->
<h2>Nueva reparación</h2>
<form method="post" action="index.php" class="ficha">
    <label>Cliente <input name="cliente" maxlength="80" value="<?= e($datos['cliente']) ?>"></label>
    <?php errorCampo($errores, 'cliente'); ?>
    <label>Teléfono <input name="telefono" maxlength="12" value="<?= e($datos['telefono']) ?>"></label>
    <?php errorCampo($errores, 'telefono'); ?>
    <label>Equipo <input name="equipo" maxlength="80" value="<?= e($datos['equipo']) ?>"></label>
    <?php errorCampo($errores, 'equipo'); ?>
    <label>Avería <textarea name="averia" maxlength="255" rows="2"><?= e($datos['averia']) ?></textarea></label>
    <?php errorCampo($errores, 'averia'); ?>
    <button name="alta">Dar de alta</button>
</form>
<?php
pie();
