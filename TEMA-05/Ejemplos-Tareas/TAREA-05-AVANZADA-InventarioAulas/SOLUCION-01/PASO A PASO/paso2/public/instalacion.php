<?php
/*
 * >>> PASO 2 de 6: estructura del proyecto: arranque con Composer, clase abstracta Conexion, Equipo, Mensaje, Vista con Blade, plantilla común e inicio -> instalación <<<
 *
 * public/instalacion.php: carga la vista vinstalacion (un botón que envía por POST a crearDatos.php).
 */
require __DIR__ . '/../arranque.php';

use Clases\Vista;

// mostrar la vista con su título
(new Vista())->mostrar('vinstalacion', ['titulo' => 'Instalación']);
