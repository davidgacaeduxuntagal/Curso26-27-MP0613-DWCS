<?php
/*
 * >>> PASO 5 de 6: alta con validación (errores y valores en la sesión), número de serie repetido y código único <<<
 *
 * public/equipos.php: listado de los equipos, de todas las aulas o de la que llega en ?aula=.
 */
require __DIR__ . '/../arranque.php';

use Clases\Equipo;
use Clases\Vista;

// leer el filtro ?aula= (si no es un aula de la lista, se muestran todas)
$aula = campo($_GET, 'aula');
if (!in_array($aula, Equipo::AULAS, true)) {
    $aula = '';
}

// pedir los equipos y el número de equipos de cada aula (para el desplegable del filtro)
$equipo = new Equipo();
$equipos = $equipo->listar($aula === '' ? null : $aula);
$porAula = $equipo->contarPorAula();
$aulas = Equipo::AULAS;

// datos para la vista
$datos = ['titulo' => 'Equipos', 'equipos' => $equipos, 'aula' => $aula, 'aulas' => $aulas, 'porAula' => $porAula];
// TODO: objeto para dibujar los códigos de barras

// mostrar la vista
(new Vista())->mostrar('vequipos', $datos);
