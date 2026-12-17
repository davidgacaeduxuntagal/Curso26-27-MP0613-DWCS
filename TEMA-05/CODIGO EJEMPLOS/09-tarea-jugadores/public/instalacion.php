<?php
/* instalacion.php — Vista con el botón para crear los datos de ejemplo. */
declare(strict_types=1);
$blade = require __DIR__ . '/../arranque.php';

echo $blade->run('vinstalacion', ['titulo' => 'Instalación', 'encabezado' => 'Instalación']);
