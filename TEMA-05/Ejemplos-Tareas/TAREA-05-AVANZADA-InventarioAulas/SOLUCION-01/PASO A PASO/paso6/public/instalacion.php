<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * public/instalacion.php: carga la vista vinstalacion (un botón que envía por POST a crearDatos.php).
 */
require __DIR__ . '/../arranque.php';

use Clases\Vista;

// mostrar la vista con su título
(new Vista())->mostrar('vinstalacion', ['titulo' => 'Instalación']);
