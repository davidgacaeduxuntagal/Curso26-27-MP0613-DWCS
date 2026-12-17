<?php
/*
 * 03-disparadores/buscar.php?q=...
 * Platos que contienen el texto buscado (sin distinguir mayúsculas). Lo pide el <input> con
 * hx-trigger="keyup changed delay:500ms": una sola petición cuando dejas de escribir medio segundo.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

$q = mb_substr(parametro('q'), 0, 30);
if ($q === '') {
    echo '<p class="pequeno">Escribe parte del nombre de un plato.</p>';
    exit;
}
$encontrados = array_filter(PLATOS, fn(string $plato): bool => mb_stripos($plato, $q) !== false);
?>
<p class="pequeno">Búsqueda «<?= e($q) ?>» a las <?= hora() ?>: <?= count($encontrados) ?> resultado(s).</p>
<ul>
    <?php foreach ($encontrados as $plato): ?>
        <li><?= e($plato) ?></li>
    <?php endforeach; ?>
</ul>
