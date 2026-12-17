<?php
/*
 * Prestamos\Datos\PrestamoRepositorio: todo el SQL de la tabla prestamos. Cada préstamo se devuelve con el código
 * del portátil y el nombre del profesor (JOIN) y el horario de su franja.
 * Que un portátil no se preste dos veces en la misma franja lo garantiza la base de datos con
 * UNIQUE (portatil_id, fecha, franja), también si llegan dos peticiones a la vez.
 */
declare(strict_types=1);

namespace Prestamos\Datos;

use PDO;
use PDOException;

// final class PrestamoRepositorio: recibe la conexión PDO en el constructor
final class PrestamoRepositorio
{
    private const CONSULTA = 'SELECT p.id, p.portatil_id, t.codigo AS portatil, p.usuario_id, u.nombre AS profesor,
                                     p.fecha, p.franja, p.grupo, p.observaciones
                              FROM prestamos p
                              JOIN portatiles t ON t.id = p.portatil_id
                              JOIN usuarios u ON u.id = p.usuario_id';

    public function __construct(private readonly PDO $bd)
    {
    }

    // public function listar(?int $usuarioId, ?string $fecha, int $limite, int $desde): array -> una página de préstamos (de un profesor o de todos si es null; de una fecha si se indica), por fecha y franja
    public function listar(?int $usuarioId, ?string $fecha, int $limite, int $desde): array
    {
        [$where, $valores] = self::where($usuarioId, $fecha);
        $consulta = $this->bd->prepare(self::CONSULTA . "$where ORDER BY p.fecha, p.franja, t.codigo LIMIT ? OFFSET ?");
        $consulta->execute([...$valores, $limite, $desde]);
        return array_map(self::completar(...), $consulta->fetchAll());
    }

    // public function contar(?int $usuarioId, ?string $fecha): int -> cuántos préstamos cumplen los filtros
    public function contar(?int $usuarioId, ?string $fecha): int
    {
        [$where, $valores] = self::where($usuarioId, $fecha);
        $consulta = $this->bd->prepare("SELECT COUNT(*) FROM prestamos p$where");
        $consulta->execute($valores);
        return (int) $consulta->fetchColumn();
    }

    // public function buscar(int $id): ?array -> el préstamo con ese id o null
    public function buscar(int $id): ?array
    {
        $consulta = $this->bd->prepare(self::CONSULTA . ' WHERE p.id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : self::completar($fila);
    }

    // public function crear(array $datos, int $usuarioId): ?int -> INSERT; el id nuevo, o null si el UNIQUE lo rechaza (el portátil ya está prestado en esa franja)
    public function crear(array $datos, int $usuarioId): ?int
    {
        $sql = 'INSERT INTO prestamos (portatil_id, usuario_id, fecha, franja, grupo, observaciones)
                VALUES (:portatil_id, :usuario_id, :fecha, :franja, :grupo, :observaciones)';
        try {
            $this->bd->prepare($sql)->execute(['usuario_id' => $usuarioId] + $datos);
        } catch (PDOException $e) {
            if (self::esDuplicado($e)) {
                return null;
            }
            throw $e;
        }
        return (int) $this->bd->lastInsertId();
    }

    // public function actualizar(int $id, array $datos): bool -> UPDATE; false si el UNIQUE lo rechaza
    public function actualizar(int $id, array $datos): bool
    {
        $sql = 'UPDATE prestamos SET portatil_id = :portatil_id, fecha = :fecha, franja = :franja, grupo = :grupo,
                                     observaciones = :observaciones
                WHERE id = :id';
        try {
            $this->bd->prepare($sql)->execute(['id' => $id] + $datos);
        } catch (PDOException $e) {
            if (self::esDuplicado($e)) {
                return false;
            }
            throw $e;
        }
        return true;
    }

    // public function borrar(int $id): void -> DELETE del préstamo
    public function borrar(int $id): void
    {
        $this->bd->prepare('DELETE FROM prestamos WHERE id = ?')->execute([$id]);
    }

    // public function enExclusiva(callable $operacion): mixed -> ejecuta la operación en una transacción BEGIN IMMEDIATE: nadie puede cambiar el préstamo entre la comprobación del ETag y el UPDATE o el DELETE
    public function enExclusiva(callable $operacion): mixed
    {
        // IMMEDIATE: SQLite reserva la escritura desde el principio; otra petición que quiera escribir espera
        // (PDO::ATTR_TIMEOUT) y, cuando entra, ya ve los datos nuevos (y su If-Match ya no coincide: 412).
        $this->bd->exec('BEGIN IMMEDIATE');
        try {
            $resultado = $operacion();
            $this->bd->exec('COMMIT');
            return $resultado;
        } catch (\Throwable $e) {
            $this->bd->exec('ROLLBACK');
            throw $e;
        }
    }

    // private static function where(?int $usuarioId, ?string $fecha): array -> [" WHERE p.usuario_id = ? AND p.fecha = ?", valores]
    private static function where(?int $usuarioId, ?string $fecha): array
    {
        $condiciones = [];
        $valores = [];
        if ($usuarioId !== null) {
            $condiciones[] = 'p.usuario_id = ?';
            $valores[] = $usuarioId;
        }
        if ($fecha !== null) {
            $condiciones[] = 'p.fecha = ?';
            $valores[] = $fecha;
        }
        return [$condiciones === [] ? '' : ' WHERE ' . implode(' AND ', $condiciones), $valores];
    }

    // private static function completar(array $fila): array -> añade el horario de la franja (08:45-09:35) detrás de la franja
    private static function completar(array $fila): array
    {
        $antes = array_slice($fila, 0, 7, true);       // id ... franja
        return $antes + ['horario' => FRANJAS[$fila['franja']] ?? ''] + $fila;
    }

    // private static function esDuplicado(PDOException $e): bool -> si el error es del UNIQUE (en SQLite, código 19 "UNIQUE constraint failed"; en MySQL sería el 1062)
    private static function esDuplicado(PDOException $e): bool
    {
        return ($e->errorInfo[1] ?? 0) === 19 && str_contains($e->getMessage(), 'UNIQUE');
    }
}
