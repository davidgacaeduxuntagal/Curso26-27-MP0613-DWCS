<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * public/fcrear.php: formulario para dar de alta un equipo (vista vcrear). Si crearEquipo.php ha
 * encontrado errores, los ha dejado en la sesión junto con lo que se había escrito.
 */
require __DIR__ . '/../arranque.php';

use Clases\Equipo;
use Clases\Vista;

// recuperar de la sesión los errores y los valores escritos (y borrarlos: solo valen una vez)
$errores = $_SESSION['errores'] ?? [];
$viejos = $_SESSION['viejos'] ?? [
    'tipo' => 'Portátil', 'marca' => '', 'modelo' => '', 'aula' => '', 'fecha_alta' => date('Y-m-d'), 'numero_serie' => '',
];
unset($_SESSION['errores'], $_SESSION['viejos']);

// mostrar la vista con las listas de tipos y aulas
(new Vista())->mostrar('vcrear', [
    'titulo'  => 'Nuevo equipo',
    'tipos'   => Equipo::TIPOS,
    'aulas'   => Equipo::AULAS,
    'errores' => $errores,
    'viejos'  => $viejos,
]);
