<?php
/*
 * Polideportivo\Repositorio\ReservaRepositorio: todo el SQL de la tabla reservas. Devuelve objetos Reserva
 * (con el nombre de la pista y el del vecino, que salen de un JOIN) o números.
 */
declare(strict_types=1);

namespace Polideportivo\Repositorio;

use Polideportivo\Conexion;
use Polideportivo\Modelo\Reserva;

// final class ReservaRepositorio extends Conexion
final class ReservaRepositorio extends Conexion
{
    // const CONSULTA: SELECT de la reserva con el nombre de la pista, su precio y el nombre del vecino (JOIN)
    private const CONSULTA = 'SELECT r.id, r.pista_id, r.usuario_id, r.fecha, r.hora,
                                     p.nombre AS pista, p.precio_hora, u.nombre AS vecino
                              FROM reservas r
                              JOIN pistas p ON p.id = r.pista_id
                              JOIN usuarios u ON u.id = r.usuario_id';

    // public static function ocupadas(string $fecha): array -> las reservas de ese día en un array [pistaId][hora] => Reserva
    public static function ocupadas(string $fecha): array
    {
        $consulta = self::pdo()->prepare(self::CONSULTA . ' WHERE r.fecha = ?');
        $consulta->execute([$fecha]);
        $ocupadas = [];
        foreach ($consulta as $fila) {
            $reserva = Reserva::desdeFila($fila);
            $ocupadas[$reserva->pistaId][$reserva->hora] = $reserva;
        }
        return $ocupadas;
    }

    // TODO: public static function contarDelDia(int $usuarioId, string $fecha): int -> cuántas reservas tiene ese día

    // TODO: public static function reservar(int $pistaId, int $usuarioId, string $fecha, int $hora): int -> INSERT; id nuevo. Si ya está cogida (1062), ReservaException

    // TODO: public static function deUsuario(int $usuarioId): array -> sus reservas de hoy en adelante, por fecha y hora

    // TODO: public static function buscar(int $id): ?Reserva -> la reserva con ese id o null

    // TODO: public static function cancelar(int $id, ?int $usuarioId): bool -> DELETE de la reserva (solo si es de $usuarioId; null = de cualquiera)

    // TODO: public static function delDia(string $fecha): array -> todas las reservas de ese día, por hora y pista

    // TODO: public static function resumenDelDia(string $fecha): array -> por cada pista: reservas e importe (LEFT JOIN y GROUP BY)

    // TODO: public static function totalDelDia(string $fecha): float -> lo que se recaudará ese día (SUM de los precios con JOIN)
}
