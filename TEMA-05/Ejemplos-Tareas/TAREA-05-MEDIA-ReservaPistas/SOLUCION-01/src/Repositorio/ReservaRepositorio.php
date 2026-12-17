<?php
/*
 * Polideportivo\Repositorio\ReservaRepositorio: todo el SQL de la tabla reservas. Devuelve objetos Reserva
 * (con el nombre de la pista y el del vecino, que salen de un JOIN) o números.
 */
declare(strict_types=1);

namespace Polideportivo\Repositorio;

use Polideportivo\Conexion;
use Polideportivo\Modelo\Reserva;
use Polideportivo\ReservaException;
use PDOException;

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

    // public static function contarDelDia(int $usuarioId, string $fecha): int -> cuántas reservas tiene ese día
    public static function contarDelDia(int $usuarioId, string $fecha): int
    {
        $consulta = self::pdo()->prepare('SELECT COUNT(*) FROM reservas WHERE usuario_id = ? AND fecha = ?');
        $consulta->execute([$usuarioId, $fecha]);
        return (int) $consulta->fetchColumn();
    }

    // public static function reservar(int $pistaId, int $usuarioId, string $fecha, int $hora): int -> INSERT; id nuevo. Si ya está cogida (1062), ReservaException
    public static function reservar(int $pistaId, int $usuarioId, string $fecha, int $hora): int
    {
        $sql = 'INSERT INTO reservas (pista_id, usuario_id, fecha, hora) VALUES (?, ?, ?, ?)';
        try {
            self::pdo()->prepare($sql)->execute([$pistaId, $usuarioId, $fecha, $hora]);
        } catch (PDOException $e) {
            // el UNIQUE (pista_id, fecha, hora) impide dos reservas iguales aunque lleguen a la vez:
            // MySQL responde con el error 1062 (clave duplicada), que está en errorInfo[1]
            if (($e->errorInfo[1] ?? 0) === 1062) {
                throw new ReservaException('Esa pista ya está reservada a esa hora.', 0, $e);
            }
            throw $e;                      // cualquier otro error: al manejador de excepciones
        }
        return (int) self::pdo()->lastInsertId();
    }

    // public static function deUsuario(int $usuarioId): array -> sus reservas de hoy en adelante, por fecha y hora
    public static function deUsuario(int $usuarioId): array
    {
        $consulta = self::pdo()->prepare(self::CONSULTA . ' WHERE r.usuario_id = ? AND r.fecha >= CURDATE()
                                                            ORDER BY r.fecha, r.hora');
        $consulta->execute([$usuarioId]);
        return array_map(Reserva::desdeFila(...), $consulta->fetchAll());
    }

    // public static function buscar(int $id): ?Reserva -> la reserva con ese id o null
    public static function buscar(int $id): ?Reserva
    {
        $consulta = self::pdo()->prepare(self::CONSULTA . ' WHERE r.id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : Reserva::desdeFila($fila);
    }

    // public static function cancelar(int $id, ?int $usuarioId): bool -> DELETE de la reserva (solo si es de $usuarioId; null = de cualquiera)
    public static function cancelar(int $id, ?int $usuarioId): bool
    {
        if ($usuarioId === null) {
            $consulta = self::pdo()->prepare('DELETE FROM reservas WHERE id = ?');
            $consulta->execute([$id]);
        } else {
            $consulta = self::pdo()->prepare('DELETE FROM reservas WHERE id = ? AND usuario_id = ?');
            $consulta->execute([$id, $usuarioId]);
        }
        return $consulta->rowCount() === 1;
    }

    // public static function delDia(string $fecha): array -> todas las reservas de ese día, por hora y pista
    public static function delDia(string $fecha): array
    {
        $consulta = self::pdo()->prepare(self::CONSULTA . ' WHERE r.fecha = ? ORDER BY r.hora, r.pista_id');
        $consulta->execute([$fecha]);
        return array_map(Reserva::desdeFila(...), $consulta->fetchAll());
    }

    // public static function resumenDelDia(string $fecha): array -> por cada pista: reservas e importe (LEFT JOIN y GROUP BY)
    public static function resumenDelDia(string $fecha): array
    {
        // LEFT JOIN: también salen las pistas sin reservas (con 0). La condición de la fecha va en el ON:
        // en el WHERE, las pistas sin reservas ese día desaparecerían del resultado
        $consulta = self::pdo()->prepare(
            'SELECT p.nombre AS pista, COUNT(r.id) AS reservas, COUNT(r.id) * p.precio_hora AS importe
             FROM pistas p
             LEFT JOIN reservas r ON r.pista_id = p.id AND r.fecha = ?
             GROUP BY p.id, p.nombre, p.precio_hora
             ORDER BY p.id'
        );
        $consulta->execute([$fecha]);
        $resumen = [];
        foreach ($consulta as $fila) {
            $resumen[] = ['pista' => $fila['pista'], 'reservas' => (int) $fila['reservas'], 'importe' => (float) $fila['importe']];
        }
        return $resumen;
    }

    // public static function totalDelDia(string $fecha): float -> lo que se recaudará ese día (SUM de los precios con JOIN)
    public static function totalDelDia(string $fecha): float
    {
        $consulta = self::pdo()->prepare(
            'SELECT COALESCE(SUM(p.precio_hora), 0)
             FROM reservas r
             JOIN pistas p ON p.id = r.pista_id
             WHERE r.fecha = ?'
        );
        $consulta->execute([$fecha]);
        return (float) $consulta->fetchColumn();
    }
}
