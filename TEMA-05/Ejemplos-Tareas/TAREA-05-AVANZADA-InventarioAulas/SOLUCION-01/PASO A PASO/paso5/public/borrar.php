<?php
/*
 * >>> PASO 5 de 6: alta con validación (errores y valores en la sesión), número de serie repetido y código único <<<
 *
 * public/borrar.php: da de baja (borra) el equipo cuyo id llega por POST y vuelve al listado.
 */
require __DIR__ . '/../arranque.php';

use Clases\Equipo;
use Clases\Mensaje;

// leer y validar el id (solo por POST)
$id = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? filter_var(campo($_POST, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : false;

// buscar el equipo; si existe, borrarlo
$equipo = new Equipo();
$encontrado = $id === false ? null : $equipo->buscar($id);
if ($encontrado === null) {
    Mensaje::guardar('warning', 'Ese equipo no existe.');
} else {
    $equipo->borrar($id);
    Mensaje::guardar('success', "Equipo {$encontrado->codigo} dado de baja.");
}
irA('equipos.php');
