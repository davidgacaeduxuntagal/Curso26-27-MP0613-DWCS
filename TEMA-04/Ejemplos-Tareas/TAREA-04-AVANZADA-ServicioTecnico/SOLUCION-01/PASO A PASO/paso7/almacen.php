<?php
/*
 * >>> PASO 7 de 7 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-04 AVANZADA: Servicio técnico
 *  almacen.php — El stock de piezas y la entrada de mercancía. Cuando entra stock, el programa genera el evento
 *  INTERNO HayPiezas para las reparaciones que esperaban: nadie tiene que acordarse de pulsar nada.
 */
// incluir bd.php, automata.php y plantilla.php
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/automata.php';
require_once __DIR__ . '/plantilla.php';

// entrada de mercancía (POST): validar pieza y cantidad, reponer(), avisarEsperando() (evento interno) y redirigir con el resultado
$aviso = '';
if (isset($_POST['reponer'])) {
    $pieza = idValido($_POST['pieza'] ?? null);
    $cantidad = filter_var($_POST['cantidad'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => REPOSICION_MAX]]);
    if ($cantidad === false) {
        $aviso = 'La cantidad debe ser un número entero entre 1 y ' . REPOSICION_MAX . '.';
    } elseif (!reponer($pieza, $cantidad)) {
        $aviso = 'Esa pieza no existe.';
    } else {
        redirigir('almacen.php?pasan=' . avisarEsperando());   // POST - redirección - GET: recargar no repite la entrada
    }
}

// el aviso después de redirigir: ?pasan=n dice cuántas reparaciones han dejado de esperar (n es un entero, no un texto libre)
if (isset($_GET['pasan'])) {
    $pasan = filter_var($_GET['pasan'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
    $aviso = 'Stock actualizado. ' . match ($pasan) {
        0 => 'Ninguna reparación ha dejado de esperar.',
        1 => 'Una reparación que esperaba piezas ha pasado a «' . ESTADOS[ST3] . '».',
        default => "$pasan reparaciones que esperaban piezas han pasado a «" . ESTADOS[ST3] . '».',
    };
}

// la página: el catálogo con el stock y las unidades que esperan las reparaciones, y el formulario de entrada
$catalogo = catalogo();
cabecera('Almacén');
?>
<?php if ($aviso !== ''): ?>
    <p class="aviso"><?= e($aviso) ?></p>
<?php endif; ?>
<table>
    <tr><th>Pieza</th><th>Precio</th><th>Stock</th><th>Esperan</th></tr>
    <?php foreach ($catalogo as $pieza): ?>
        <tr>
            <td><?= e($pieza['nombre']) ?></td><td><?= e(euros($pieza['precio'])) ?></td><td><?= e($pieza['stock']) ?></td>
            <td<?= $pieza['esperan'] > $pieza['stock'] ? ' class="falta"' : '' ?>><?= e($pieza['esperan']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<h2>Entrada de mercancía</h2>
<form method="post" action="almacen.php" class="ficha">
    <label>Pieza
        <select name="pieza">
            <?php foreach ($catalogo as $pieza): ?>
                <option value="<?= e($pieza['id']) ?>"><?= e($pieza['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Unidades <input type="number" name="cantidad" min="1" max="<?= REPOSICION_MAX ?>" value="1"></label>
    <button name="reponer">Añadir al stock</button>
</form>
<?php
pie();
