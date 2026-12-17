<?php
/*
 * public/cancelar.php: recibe por POST el id de una reserva, la cancela si se puede y vuelve a la página desde
 * la que se pidió (patrón PRG) con un mensaje flash. No muestra nada.
 */
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Polideportivo\Calendario;
use Polideportivo\ReservaException;
use Polideportivo\Servicio\ReservaServicio;
use Polideportivo\Sesion;

// control de acceso: solo por POST, con la sesión iniciada y con un token CSRF correcto
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irA('index.php');
}
$usuario = Sesion::exigirLogin();
Sesion::comprobarCsrf();

// leer el id y cancelar (el servicio comprueba que sea tuya, o que seas el administrador, y que no haya empezado)
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!is_int($id)) {
    Sesion::flash('error', 'Esa reserva no existe.');
} else {
    try {
        $reserva = ReservaServicio::cancelar($usuario, $id);
        Sesion::flash('ok', sprintf('Reserva cancelada: %s, %s de %s.',
            $reserva->nombrePista, $reserva->dia(), $reserva->franja()));
    } catch (ReservaException $e) {
        Sesion::flash('error', $e->getMessage());
    }
}

// PRG: volver a "Mis reservas" o al cuadrante del día (lista blanca: nunca una URL que mande el usuario)
$dia = Calendario::fechaValida(campo('fecha'));
irA(match (true) {
    campo('volver') === 'mis-reservas' => 'mis-reservas.php',
    $dia !== null                      => "index.php?fecha=$dia",
    default                            => 'index.php',
});
