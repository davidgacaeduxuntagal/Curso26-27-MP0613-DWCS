<?php
/*
 * public/reservar.php: recibe por POST la pista, el día y la hora, intenta la reserva y vuelve al cuadrante
 * (patrón PRG) con un mensaje flash. No muestra nada.
 */

// TODO: control de acceso: solo por POST, con la sesión iniciada y con un token CSRF correcto

// TODO: leer los datos (vienen de campos ocultos: el usuario los puede cambiar). pista y hora, enteros

// TODO: intentar la reserva: el servicio comprueba las reglas y, si alguna falla, lanza ReservaException

// TODO: PRG: volver al cuadrante de ese día (solo si es un día válido)
