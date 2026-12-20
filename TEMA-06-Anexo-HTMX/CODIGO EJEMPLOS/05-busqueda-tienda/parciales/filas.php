<?php
/*
 * 05-busqueda-tienda/parciales/filas.php
 * Las filas <tr> de la tabla de productos. Lo incluye pintarFilas() (funciones.php), que le pasa $productos.
 *
 * @var array $productos
 */
?>
<?php if ($productos === []): ?>
    <tr><td colspan="5">No hay productos que coincidan con la búsqueda.</td></tr>
<?php endif; ?>
<?php foreach ($productos as $p): ?>
    <tr>
        <td class="numero"><?= (int) $p['id'] ?></td>
        <td><?= e($p['nombre']) ?></td>
        <td><?= e($p['nombre_corto']) ?></td>
        <td><?= e($p['familia']) ?></td>
        <td class="numero"><?= euros($p['pvp']) ?></td>
    </tr>
<?php endforeach; ?>
