<?php
/* crearJugador.php — Action del formulario: valida, inserta y redirige (no muestra nada). */
declare(strict_types=1);
require __DIR__ . '/../arranque.php';

use Clases\Jugadores;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('fcrear.php');
}
$texto = fn(string $c): string => is_string($_POST[$c] ?? null) ? trim($_POST[$c]) : '';
$form = ['nombre' => $texto('nombre'), 'apellidos' => $texto('apellidos'),
         'dorsal' => $texto('dorsal'), 'posicion' => $texto('posicion')];
$codigo = $_SESSION['codigo'] ?? '';             // el código lo generó el servidor: no se fía del formulario

$jugador = new Jugadores();
$errores = [];
if ($form['nombre'] === '' || $form['apellidos'] === '') {
    $errores[] = 'Nombre y apellidos deben contener algún carácter válido.';
}
$dorsal = null;                                   // vacío = sin asignar
if ($form['dorsal'] !== '') {
    $dorsal = filter_var($form['dorsal'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 40]]);
    if ($dorsal === false) {
        $errores[] = 'El dorsal debe ser un número entre 1 y 40.';
    } elseif ($jugador->existeDorsal($dorsal)) {
        $errores[] = 'Ese dorsal ya está elegido.';
    }
}
if (!in_array($form['posicion'], Jugadores::POSICIONES, true)) {
    $errores[] = 'Elige una posición de la lista.';
}
if (!Jugadores::eanValido($codigo) || $jugador->existeBarcode($codigo)) {
    $errores[] = 'Genera un código de barras antes de crear el jugador.';
}
if ($errores !== []) {
    $_SESSION['errores'] = $errores;
    $_SESSION['form'] = $form;
    redirigir('fcrear.php');
}

$jugador->setNombre(mb_convert_case($form['nombre'], MB_CASE_TITLE, 'UTF-8'));
$jugador->setApellidos(mb_convert_case($form['apellidos'], MB_CASE_TITLE, 'UTF-8'));
$jugador->setDorsal($dorsal === false ? null : $dorsal);
$jugador->setPosicion($form['posicion']);
$jugador->setBarcode($codigo);
$jugador->create();
unset($_SESSION['codigo']);
flash('Jugador creado con éxito');
redirigir('jugadores.php');
