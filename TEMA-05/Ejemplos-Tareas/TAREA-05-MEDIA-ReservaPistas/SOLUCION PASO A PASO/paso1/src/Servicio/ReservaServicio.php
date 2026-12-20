<?php
/*
 * Polideportivo\Servicio\ReservaServicio: las REGLAS de las reservas (la capa de negocio). No sabe nada de HTML
 * ni de $_POST: recibe datos ya convertidos a su tipo, pide lo que necesita a los repositorios y, si una regla no
 * se cumple, lanza una ReservaException con un mensaje para el usuario.
 */

// TODO: final class ReservaServicio
    // TODO: const MAX_RESERVAS_DIA = 2 -> reservas que puede tener un vecino el mismo día (el administrador, sin límite)
    // TODO: public static function reservar(Usuario $usuario, int $pistaId, string $fecha, int $hora): Reserva -> comprueba las reglas y guarda
    // TODO: public static function cancelar(Usuario $usuario, int $id): Reserva -> solo las propias (el administrador, todas) y si no han empezado
