<?php
/*
 * >>> PASO 4 de 6: datos de prueba con Faker y baja de un equipo por POST <<<
 *
 * public/instalacion.php: carga la vista vinstalacion (un botón que envía por POST a crearDatos.php).
 */
require __DIR__ . '/../arranque.php';

use Clases\Vista;

// mostrar la vista con su título
(new Vista())->mostrar('vinstalacion', ['titulo' => 'Instalación']);
