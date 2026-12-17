<?php
/*
 * >>> PASO 5 de 6: el resto del mapa y los finales (T4 a T12 y T14): solo se añaden filas a las tablas y una vista, sin tocar el motor <<<
 *
 * TAREA-05 AVANZADA: Escape del instituto
 *  public/index.php — La única página. Con POST recibe un evento, se lo pasa al motor y redirige; con GET pinta
 *  la vista del estado en el que está la partida. Aquí no hay reglas del juego: están en Escape\Aventura.
 */
// avisos de PHP, autoload de Composer y use de las clases que se usan aquí
error_reporting(E_ALL & ~E_DEPRECATED);        // las librerías que usa Blade son antiguas y avisan en PHP 8.2
require __DIR__ . '/../vendor/autoload.php';

use Escape\Partida;
use Escape\Vista;
use Escape\Automata;
use Escape\Aventura;

// la sesión y la partida: la que haya en la sesión o, si no hay ninguna, una nueva (en la portada)
session_start();                               // después del autoload: PHP necesita la clase Partida para reconstruir el objeto
$partida = $_SESSION['partida'] ?? null;
if (!$partida instanceof Partida) {
    $partida = new Partida();
}

// un evento (POST): el motor lo atiende; la partida y la salida se guardan en la sesión y se redirige (POST - redirección - GET)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $evento = filter_var($_POST['evento'] ?? null, FILTER_VALIDATE_INT);
    // solo los eventos que tienen botón: ni un valor raro ni el evento interno pueden llegar de un formulario
    $mensaje = $evento !== false && isset(Aventura::BOTONES[$evento])
        ? Aventura::automata()->recibir($partida, $evento, $_POST)
        : Automata::NO_ESPERADO;
    $_SESSION['partida'] = $partida;
    $_SESSION['mensaje'] = $mensaje;
    header('Location: index.php');
    exit;
}

// el mensaje flash (la salida de la última transición) y los botones: los eventos que admite el estado, con su texto
$mensaje = $_SESSION['mensaje'] ?? '';
unset($_SESSION['mensaje']);
$botones = [];
foreach (Aventura::automata()->eventosDe($partida->estado) as $evento) {
    $botones[$evento] = Aventura::BOTONES[$evento];
}

// qué vista corresponde al estado
$nombreVista = match (true) {
    $partida->estado === Aventura::PORTADA => 'portada',
    in_array($partida->estado, [Aventura::LIBRE, Aventura::PILLADO], true) => 'final',
    default => 'sala',
};

// pintar la vista con sus datos
echo (new Vista())->pintar($nombreVista, [
    'mensaje' => $mensaje,
    'partida' => $partida,
    'botones' => $botones,
    'sala' => Aventura::SALAS[$partida->estado] ?? null,
    'teclear' => Aventura::TECLEAR,
    'libre' => $partida->estado === Aventura::LIBRE,
]);
