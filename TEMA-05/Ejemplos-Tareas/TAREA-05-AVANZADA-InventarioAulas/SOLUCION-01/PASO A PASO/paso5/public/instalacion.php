<?php
/*
 * >>> PASO 5 de 6: alta con validación (errores y valores en la sesión), número de serie repetido y código único <<<
 *
 * public/instalacion.php: carga la vista vinstalacion (un botón que envía por POST a crearDatos.php).
 */
require __DIR__ . '/../arranque.php';

use Clases\Vista;

// mostrar la vista con su título
(new Vista())->mostrar('vinstalacion', ['titulo' => 'Instalación']);
