<?php
/*
 * >>> PASO 3 de 6: el motor: la clase Automata ejecuta una tabla de eventos-estados y una tabla de transiciones que recibe como datos (todavía sin juego) <<<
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

// la sesión y la partida: la que haya en la sesión o, si no hay ninguna, una nueva (en la portada)
session_start();                               // después del autoload: PHP necesita la clase Partida para reconstruir el objeto
$partida = $_SESSION['partida'] ?? null;
if (!$partida instanceof Partida) {
    $partida = new Partida();
}

// TODO: un evento (POST): el motor lo atiende; la partida y la salida se guardan en la sesión y se redirige (POST - redirección - GET)

// TODO: el mensaje flash (la salida de la última transición) y los botones: los eventos que admite el estado, con su texto
$mensaje = '';

// TODO: qué vista corresponde al estado
$nombreVista = 'portada';

// pintar la vista con sus datos
echo (new Vista())->pintar($nombreVista, [
    'mensaje' => $mensaje,
]);
