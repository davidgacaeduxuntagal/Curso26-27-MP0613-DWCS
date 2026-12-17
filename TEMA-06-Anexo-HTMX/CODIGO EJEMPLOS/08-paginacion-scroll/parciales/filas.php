<?php
/*
 * 08-paginacion-scroll/parciales/filas.php
 * Plantilla parcial: las filas <tr> de unos productos. La incluye vistaFilas() (vistas.php), que le pasa:
 *   $productos       los productos (de productosPagina())
 *   $atributosUltima atributos que se añaden a la ÚLTIMA fila (para el scroll infinito), [] si ninguno
 * La usan la página completa y las respuestas a htmx: la fila se pinta siempre con el mismo código.
 */
$ultima = array_key_last($productos);
foreach ($productos as $i => $p):
    $extra = '';
    if ($i === $ultima) {
        foreach ($atributosUltima as $atributo => $valor) {
            $extra .= ' ' . $atributo . '="' . e($valor) . '"';
        }
    }
    ?>
    <tr<?= $extra ?>>
        <td class="numero"><?= e($p['id']) ?></td>
        <td><strong><?= e($p['nombre']) ?></strong><br><small><?= e($p['resumen']) ?>…</small></td>
        <td><?= e($p['familia']) ?></td>
        <td class="numero"><?= e(number_format((float) $p['pvp'], 2, ',', '.')) ?> €</td>
    </tr>
<?php endforeach; ?>
