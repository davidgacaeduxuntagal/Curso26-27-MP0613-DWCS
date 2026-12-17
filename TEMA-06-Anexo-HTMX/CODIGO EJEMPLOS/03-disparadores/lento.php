<?php
/*
 * 03-disparadores/lento.php?ms=1500[&q=...]
 * Tarda en contestar (usleep) para poder ver el indicador de carga, hx-disabled-elt y hx-sync.
 * ms se limita a 0-3000: un parámetro de la URL no debe poder dejar el servidor esperando lo que quiera.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

$ms = filter_input(INPUT_GET, 'ms', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 3000]]);
if (!is_int($ms)) {
    $ms = 1000;
}
$inicio = hora();
usleep($ms * 1000);
$q = mb_substr(parametro('q'), 0, 30);
?>
<p>Respuesta pedida a las <?= $inicio ?> y enviada <?= number_format($ms / 1000, 1, ',', '') ?> s después
    (<?= hora() ?>)<?= $q !== '' ? ' para «' . e($q) . '»' : '' ?>.</p>
