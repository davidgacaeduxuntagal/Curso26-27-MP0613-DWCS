<?php
/*
 * Prestamos\Datos\PrestamoRepositorio: todo el SQL de la tabla prestamos. Cada préstamo se devuelve con el código
 * del portátil y el nombre del profesor (JOIN) y el horario de su franja.
 * Que un portátil no se preste dos veces en la misma franja lo garantiza la base de datos con
 * UNIQUE (portatil_id, fecha, franja), también si llegan dos peticiones a la vez.
 */

// TODO: final class PrestamoRepositorio: recibe la conexión PDO en el constructor
    // TODO: public function listar(?int $usuarioId, ?string $fecha, int $limite, int $desde): array -> una página de préstamos (de un profesor o de todos si es null; de una fecha si se indica), por fecha y franja
    // TODO: public function contar(?int $usuarioId, ?string $fecha): int -> cuántos préstamos cumplen los filtros
    // TODO: public function buscar(int $id): ?array -> el préstamo con ese id o null
    // TODO: public function crear(array $datos, int $usuarioId): ?int -> INSERT; el id nuevo, o null si el UNIQUE lo rechaza (el portátil ya está prestado en esa franja)
    // TODO: public function actualizar(int $id, array $datos): bool -> UPDATE; false si el UNIQUE lo rechaza
    // TODO: public function borrar(int $id): void -> DELETE del préstamo
    // TODO: public function enExclusiva(callable $operacion): mixed -> ejecuta la operación en una transacción BEGIN IMMEDIATE: nadie puede cambiar el préstamo entre la comprobación del ETag y el UPDATE o el DELETE
    // TODO: private static function where(?int $usuarioId, ?string $fecha): array -> [" WHERE p.usuario_id = ? AND p.fecha = ?", valores]
    // TODO: private static function completar(array $fila): array -> añade el horario de la franja (08:45-09:35) detrás de la franja
    // TODO: private static function esDuplicado(PDOException $e): bool -> si el error es del UNIQUE (en SQLite, código 19 "UNIQUE constraint failed"; en MySQL sería el 1062)
