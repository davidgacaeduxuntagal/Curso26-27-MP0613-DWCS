<?php
/*
 * >>> PASO 6 de 7: T2 (presupuesto con piezas) y T3 (aceptar): comprobar el stock dentro de la transacción y retirar las piezas <<<
 *
 * TAREA-04 AVANZADA: Servicio técnico
 *  reparacion.php?id=N — La ficha de una reparación: sus datos, su presupuesto, las operaciones que admite en su
 *  estado (salen de la tabla del autómata) y su historial. Los botones mandan por POST el evento y la versión.
 */
// incluir bd.php, automata.php y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/automata.php';
require_once __DIR__ . '/plantilla.php';

// el id llega por GET: si no es el de una reparación, se vuelve al listado
$id = idValido($_GET['id'] ?? null);
$reparacion = $id > 0 ? reparacion($id) : null;
if ($reparacion === null) {
    redirigir('index.php');
}
$aviso = '';
$errores = [];

// un evento (POST): solo los que puede mandar el navegador, y siempre con la versión de la página; transitar() hace el resto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $evento = filter_var($_POST['evento'] ?? null, FILTER_VALIDATE_INT);
    $version = filter_var($_POST['version'] ?? null, FILTER_VALIDATE_INT);
    // ni Alta ni HayPiezas (el evento interno) pueden llegar de un formulario
    if (!in_array($evento, [EE2, EE3, EE5, EE6, EE7], true) || $version === false) {
        $aviso = 'Operación no válida.';
    } else {
        $resultado = transitar($id, $evento, $_POST, $version);
        $aviso = $resultado['aviso'];
        $errores = $resultado['errores'];
    }
    $reparacion = reparacion($id);                            // la ficha se dibuja con lo que hay AHORA en la base de datos
}

// las consultas de la ficha: las piezas del presupuesto y el historial
$estado = (int) $reparacion['estado'];
$piezas = piezasDeReparacion($id);
$historial = historial($id);
// los eventos que admite el estado: las celdas de su fila de la tabla que no son ---
$admite = array_keys(array_filter(AUTOMATA[$estado]));

// la página: los datos de la reparación y su estado
cabecera('Reparación n.º ' . $id);
?>
<?php if ($aviso !== ''): ?>
    <p class="aviso"><?= e($aviso) ?></p>
<?php endif; ?>
<dl class="datos">
    <dt>Estado</dt><dd><span class="estado st<?= $estado ?>"><?= e(ESTADOS[$estado]) ?></span></dd>
    <dt>Cliente</dt><dd><?= e($reparacion['cliente']) ?> (<?= e($reparacion['telefono']) ?>)</dd>
    <dt>Equipo</dt><dd><?= e($reparacion['equipo']) ?></dd>
    <dt>Avería</dt><dd><?= e($reparacion['averia']) ?></dd>
    <dt>Entrada</dt><dd><?= e(fecha($reparacion['entrada'])) ?></dd>
</dl>
<?php
?>

<!-- el presupuesto (si lo tiene): diagnóstico, piezas, mano de obra y total -->
<?php if ($reparacion['total'] !== null): ?>
    <h2>Presupuesto</h2>
    <p><?= e($reparacion['diagnostico']) ?></p>
    <table>
        <tr><th>Concepto</th><th>Cantidad</th><th>Precio</th><th>Importe</th></tr>
        <?php foreach ($piezas as $pieza): ?>
            <tr>
                <td><?= e($pieza['nombre']) ?></td>
                <td><?= e($pieza['cantidad']) ?></td>
                <td><?= e(euros($pieza['precio'])) ?></td>
                <td><?= e(euros($pieza['cantidad'] * $pieza['precio'])) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr><td colspan="3">Mano de obra</td><td><?= e(euros($reparacion['mano_obra'])) ?></td></tr>
        <tr><th colspan="3">Total</th><th><?= e(euros($reparacion['total'])) ?></th></tr>
    </table>
<?php endif; ?>

<!-- las operaciones: un formulario por cada evento que admite el estado (evento y versión viajan con el botón y en un campo oculto) -->
<?php if ($admite !== []): ?>
    <h2>Operaciones</h2>
<?php endif; ?>
<!-- Presupuestar: diagnóstico, mano de obra y cuántas unidades de cada pieza del catálogo -->
<?php if (in_array(EE2, $admite, true)): ?>
    <?php $enviado = isset($errores['diagnostico']) || isset($errores['mano_obra']) || isset($errores['piezas']); ?>
    <form method="post" class="ficha">
        <h3><?= $estado === ST2 ? 'Rehacer el presupuesto' : 'Presupuestar' ?></h3>
        <label>Diagnóstico <textarea name="diagnostico" maxlength="255" rows="2"><?= e($enviado ? entrada($_POST, 'diagnostico') : $reparacion['diagnostico']) ?></textarea></label>
        <?php errorCampo($errores, 'diagnostico'); ?>
        <label>Mano de obra (€) <input name="mano_obra" maxlength="7" value="<?= e($enviado ? entrada($_POST, 'mano_obra') : $reparacion['mano_obra']) ?>"></label>
        <?php errorCampo($errores, 'mano_obra'); ?>
        <table>
            <tr><th>Pieza</th><th>Precio</th><th>En el almacén</th><th>Unidades</th></tr>
            <?php $usadas = array_column($piezas, 'cantidad', 'id'); ?>
            <?php foreach (catalogo() as $pieza): ?>
                <tr>
                    <td><?= e($pieza['nombre']) ?></td>
                    <td><?= e(euros($pieza['precio'])) ?></td>
                    <td><?= e($pieza['stock']) ?></td>
                    <td><input type="number" name="piezas[<?= e($pieza['id']) ?>]" min="0" max="<?= UNIDADES_MAX ?>" value="<?= e($usadas[$pieza['id']] ?? 0) ?>"></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php errorCampo($errores, 'piezas'); ?>
        <input type="hidden" name="version" value="<?= e($reparacion['version']) ?>">
        <button name="evento" value="<?= EE2 ?>">Guardar el presupuesto</button>
    </form>
<?php endif; ?>
<!-- un formulario por evento: al pulsar Intro en un campo de texto se envía el PRIMER botón de su formulario -->
<?php if (in_array(EE3, $admite, true)): ?>
    <form method="post" class="ficha">
        <input type="hidden" name="version" value="<?= e($reparacion['version']) ?>">
        <button name="evento" value="<?= EE3 ?>">El cliente acepta el presupuesto</button>
    </form>
<?php endif; ?>
<?php if (in_array(EE5, $admite, true)): ?>
    <form method="post" class="ficha">
        <input type="hidden" name="version" value="<?= e($reparacion['version']) ?>">
        <button name="evento" value="<?= EE5 ?>">Reparación terminada</button>
    </form>
<?php endif; ?>
<?php if (in_array(EE6, $admite, true)): ?>
    <form method="post" class="ficha">
        <input type="hidden" name="version" value="<?= e($reparacion['version']) ?>">
        <label>Importe cobrado (€) <input name="cobrado" maxlength="8"></label>
        <?php errorCampo($errores, 'cobrado'); ?>
        <button name="evento" value="<?= EE6 ?>">Entregar el equipo</button>
    </form>
<?php endif; ?>
<?php if (in_array(EE7, $admite, true)): ?>
    <form method="post" class="ficha">
        <input type="hidden" name="version" value="<?= e($reparacion['version']) ?>">
        <label>Motivo de la anulación <input name="motivo" maxlength="200"></label>
        <?php errorCampo($errores, 'motivo'); ?>
        <button name="evento" value="<?= EE7 ?>" class="peligro">Anular la reparación</button>
    </form>
<?php endif; ?>

<!-- el historial: una fila por transición (de qué estado a cuál, con qué evento) -->
<h2>Historial</h2>
<table>
    <tr><th>Fecha</th><th>Evento</th><th>Transición</th><th>Nota</th></tr>
    <?php foreach ($historial as $fila): ?>
        <tr>
            <td><?= e(fecha($fila['fecha'])) ?></td>
            <td><?= e($fila['evento']) ?></td>
            <td><?= e(ESTADOS[$fila['de']]) ?> → <?= e(ESTADOS[$fila['a']]) ?></td>
            <td><?= e($fila['nota']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<p><a href="index.php">Volver al listado</a></p>
<?php
pie();
