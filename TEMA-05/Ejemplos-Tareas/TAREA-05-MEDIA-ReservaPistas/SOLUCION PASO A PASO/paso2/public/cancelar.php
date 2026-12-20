<?php
/*
 * public/cancelar.php: recibe por POST el id de una reserva, la cancela si se puede y vuelve a la página desde
 * la que se pidió (patrón PRG) con un mensaje flash. No muestra nada.
 */

// TODO: control de acceso: solo por POST, con la sesión iniciada y con un token CSRF correcto

// TODO: leer el id y cancelar (el servicio comprueba que sea tuya, o que seas el administrador, y que no haya empezado)

// TODO: PRG: volver a "Mis reservas" o al cuadrante del día (lista blanca: nunca una URL que mande el usuario)
