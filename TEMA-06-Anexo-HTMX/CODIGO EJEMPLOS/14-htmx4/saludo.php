<?php
/*
 * 14-htmx4/saludo.php
 * GET o POST (nombre): devuelve el saludo y las cabeceras HX-* que ha recibido, para compararlas con las de
 * htmx 2 (01-primeros-pasos/cabeceras.php).
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

date_default_timezone_set('Europe/Madrid');
$nombre = is_string($_POST['nombre'] ?? null) ? trim($_POST['nombre']) : '';
$nombre = $nombre === '' ? 'mundo' : mb_substr($nombre, 0, 40);

$cabeceras = [
    'HX-Request' => 'HTTP_HX_REQUEST',
    'HX-Source (nueva en htmx 4)' => 'HTTP_HX_SOURCE',
    'HX-Target' => 'HTTP_HX_TARGET',
    'HX-Request-Type (nueva en htmx 4)' => 'HTTP_HX_REQUEST_TYPE',
    'HX-Current-URL' => 'HTTP_HX_CURRENT_URL',
    'HX-Trigger (solo htmx 2)' => 'HTTP_HX_TRIGGER',
    'HX-Trigger-Name (solo htmx 2)' => 'HTTP_HX_TRIGGER_NAME',
];
?>
<p><strong>¡Hola, <?= e($nombre) ?>!</strong> Son las <?= date('H:i:s') ?> en el servidor.</p>
<table>
    <thead><tr><th>Cabecera</th><th>Valor recibido</th></tr></thead>
    <tbody>
    <?php foreach ($cabeceras as $texto => $clave): ?>
        <tr><td><?= e($texto) ?></td><td><?= isset($_SERVER[$clave]) ? e($_SERVER[$clave]) : '<em>(no llega)</em>' ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
