<?php
/*
 * views/parciales/dias.php: selector de día (hoy y los 6 siguientes). Usa $dias, $fecha y $pagina (index.php o
 * admin.php). Cada enlace lleva id="dia-0" … id="dia-6".
 */
?>
<nav class="dias">
    <!-- un enlace por día (pagina?fecha=aaaa-mm-dd); el elegido, resaltado -->
    <?php foreach (array_keys($dias) as $i => $dia): ?>
        <a id="dia-<?= $i ?>" href="<?= e($pagina) ?>?fecha=<?= e($dia) ?>"<?= $dia === $fecha ? ' class="elegido"' : '' ?>><?= e($dias[$dia]) ?></a>
    <?php endforeach; ?>
</nav>
