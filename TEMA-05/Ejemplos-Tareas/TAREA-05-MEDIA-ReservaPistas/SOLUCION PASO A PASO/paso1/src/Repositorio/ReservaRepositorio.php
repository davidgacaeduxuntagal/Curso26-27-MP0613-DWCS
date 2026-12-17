<?php
/*
 * Polideportivo\Repositorio\ReservaRepositorio: todo el SQL de la tabla reservas. Devuelve objetos Reserva
 * (con el nombre de la pista y el del vecino, que salen de un JOIN) o números.
 */

// TODO: final class ReservaRepositorio extends Conexion
    // TODO: const CONSULTA: SELECT de la reserva con el nombre de la pista, su precio y el nombre del vecino (JOIN)
    // TODO: public static function ocupadas(string $fecha): array -> las reservas de ese día en un array [pistaId][hora] => Reserva
    // TODO: public static function contarDelDia(int $usuarioId, string $fecha): int -> cuántas reservas tiene ese día
    // TODO: public static function reservar(int $pistaId, int $usuarioId, string $fecha, int $hora): int -> INSERT; id nuevo. Si ya está cogida (1062), ReservaException
    // TODO: public static function deUsuario(int $usuarioId): array -> sus reservas de hoy en adelante, por fecha y hora
    // TODO: public static function buscar(int $id): ?Reserva -> la reserva con ese id o null
    // TODO: public static function cancelar(int $id, ?int $usuarioId): bool -> DELETE de la reserva (solo si es de $usuarioId; null = de cualquiera)
    // TODO: public static function delDia(string $fecha): array -> todas las reservas de ese día, por hora y pista
    // TODO: public static function resumenDelDia(string $fecha): array -> por cada pista: reservas e importe (LEFT JOIN y GROUP BY)
    // TODO: public static function totalDelDia(string $fecha): float -> lo que se recaudará ese día (SUM de los precios con JOIN)
