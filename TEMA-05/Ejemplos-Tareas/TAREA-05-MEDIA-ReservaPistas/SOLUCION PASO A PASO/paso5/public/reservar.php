<?php
/*
 * public/reservar.php: recibe por POST la pista, el día y la hora, intenta la reserva y vuelve al cuadrante
 * (patrón PRG) con un mensaje flash. No muestra nada.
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

// leer los datos (vienen de campos ocultos: el usuario los puede cambiar). pista y hora, enteros
$pistaId = filter_input(INPUT_POST, 'pista', FILTER_VALIDATE_INT);     // null si no llega, false si no es un entero
$hora = filter_input(INPUT_POST, 'hora', FILTER_VALIDATE_INT);
$fecha = campo('fecha');                                                // la comprueba el servicio

// intentar la reserva: el servicio comprueba las reglas y, si alguna falla, lanza ReservaException
if (!is_int($pistaId) || !is_int($hora)) {
    Sesion::flash('error', 'Los datos de la reserva no son válidos.');
} else {
    try {
        $reserva = ReservaServicio::reservar($usuario, $pistaId, $fecha, $hora);
        Sesion::flash('ok', sprintf('Reserva confirmada: %s, %s de %s (%s).',
            $reserva->nombrePista, $reserva->dia(), $reserva->franja(), euros($reserva->precio)));
    } catch (ReservaException $e) {
        Sesion::flash('error', $e->getMessage());
    }
}

// PRG: volver al cuadrante de ese día (solo si es un día válido)
$dia = Calendario::fechaValida($fecha);
irA($dia === null ? 'index.php' : "index.php?fecha=$dia");
