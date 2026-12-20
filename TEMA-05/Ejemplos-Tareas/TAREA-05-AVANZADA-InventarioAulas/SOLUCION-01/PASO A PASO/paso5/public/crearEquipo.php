<?php
/*
 * >>> PASO 5 de 6: alta con validación (errores y valores en la sesión), número de serie repetido y código único <<<
 *
 * public/crearEquipo.php: "action" del formulario de alta. No muestra nada: valida, guarda y redirige
 * (a fcrear.php si hay errores, al listado si todo va bien).
 */
require __DIR__ . '/../arranque.php';

use Clases\Equipo;
use Clases\Mensaje;

// solo por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irA('fcrear.php');
}

// recoger los datos (el número de serie, en mayúsculas)
$datos = [
    'tipo'         => campo($_POST, 'tipo'),
    'marca'        => campo($_POST, 'marca'),
    'modelo'       => campo($_POST, 'modelo'),
    'aula'         => campo($_POST, 'aula'),
    'fecha_alta'   => campo($_POST, 'fecha_alta'),
    'numero_serie' => strtoupper(campo($_POST, 'numero_serie')),
];

// validar los datos y comprobar que el número de serie no está repetido
$equipo = new Equipo();
$errores = Equipo::validar($datos);
if (!isset($errores['numero_serie']) && $datos['numero_serie'] !== '' && $equipo->existe('numero_serie', $datos['numero_serie'])) {
    $errores['numero_serie'] = 'Ya hay un equipo con ese número de serie.';
}

// con errores: dejarlos en la sesión con lo escrito y volver al formulario
if ($errores) {
    $_SESSION['errores'] = $errores;
    $_SESSION['viejos'] = $datos;
    irA('fcrear.php');
}

// sin errores: generar el código del inventario, guardar y volver al listado de su aula
$datos['codigo'] = $equipo->nuevoCodigo();
$equipo->insertar($datos);
Mensaje::guardar('success', "Equipo dado de alta con el código {$datos['codigo']}.");
irA('equipos.php?aula=' . urlencode($datos['aula']));
