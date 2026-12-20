<?php
/*
 * Polideportivo\Modelo\Reserva: una reserva (una pista, un día, una hora). Además de las columnas de la tabla
 * reservas, guarda el nombre de la pista, el del vecino y el precio, que vienen de un JOIN.
 */

// TODO: final class Reserva
    // TODO: constructor (readonly): id, pistaId, usuarioId, fecha, hora y, del JOIN, nombrePista, nombreUsuario y precio
    // TODO: public static function desdeFila(array $fila): self -> crea la reserva con una fila de la consulta con JOIN
    // TODO: public function dia(): string -> 'mié 16/12'
    // TODO: public function franja(): string -> '18:00 a 19:00'
    // TODO: public function haEmpezado(): bool -> ¿ya ha empezado (o pasado)? Entonces no se puede cancelar
