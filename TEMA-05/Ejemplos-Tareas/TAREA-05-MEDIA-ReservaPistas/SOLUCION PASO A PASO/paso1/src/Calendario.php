<?php
/*
 * Polideportivo\Calendario: qué días y qué horas se pueden reservar. Solo tiene constantes y métodos static
 * (no se crean objetos Calendario).
 */

// TODO: final class Calendario
    // TODO: constantes: APERTURA = 9, CIERRE = 21 (la última franja empieza a las 20) y DIAS = 7 (de hoy a hoy + 6)
    // TODO: public static function hoy(): DateTimeImmutable -> hoy a las 00:00
    // TODO: public static function dias(): array -> ['2026-12-15' => 'mar 15/12', ...] de hoy a hoy + 6
    // TODO: public static function fechaValida(mixed $valor): ?string -> la fecha 'aaaa-mm-dd' si es de hoy a hoy + 6; si no, null
    // TODO: public static function horas(): array -> [9, 10, ..., 20]: la hora a la que empieza cada franja
    // TODO: public static function yaEmpezada(string $fecha, int $hora): bool -> ¿esa franja ya ha empezado?
    // TODO: public static function nombreDia(string $fecha): string -> '2026-12-16' => 'mié 16/12'
    // TODO: public static function franja(int $hora): string -> 18 => '18:00 a 19:00'
