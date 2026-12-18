<?php
/*
 * ej2_2_sintaxis_alternativa.php — Sintaxis alternativa (if: ... endif;, foreach: ... endforeach;)
 * ENLACE: https://www.php.net/manual/es/control-structures.alternative-syntax.php
 *
 * Muy cómoda cuando se mezcla PHP con mucho HTML: se ve dónde termina cada bloque.
 */
$productos = ['Teclado' => 25.5, 'Ratón' => 12, 'Monitor' => 189.99];
$mostrarPrecios = true;
?>
<ul>
<?php foreach ($productos as $nombre => $precio): ?>
    <li><?= htmlspecialchars($nombre) ?>
        <?php if ($mostrarPrecios): ?>
            (<?= number_format($precio, 2, ',', '.') ?> €)
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
<?php for ($i = 1; $i <= 3; $i++): ?>
<p>Párrafo <?= $i ?></p>
<?php endfor; ?>
