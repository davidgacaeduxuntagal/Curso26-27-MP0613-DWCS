<?php
/*
 * Polideportivo\Calendario: qué días y qué horas se pueden reservar. Solo tiene constantes y métodos static
 * (no se crean objetos Calendario).
 */
declare(strict_types=1);

namespace Polideportivo;

use DateTimeImmutable;

// final class Calendario
final class Calendario
{
    // constantes: APERTURA = 9, CIERRE = 21 (la última franja empieza a las 20) y DIAS = 7 (de hoy a hoy + 6)
    public const APERTURA = 9;
    public const CIERRE = 21;
    public const DIAS = 7;
    private const DIAS_SEMANA = [1 => 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb', 'dom'];

    // public static function hoy(): DateTimeImmutable -> hoy a las 00:00
    public static function hoy(): DateTimeImmutable
    {
        return new DateTimeImmutable('today');
    }

    // public static function dias(): array -> ['2026-12-15' => 'mar 15/12', ...] de hoy a hoy + 6
    public static function dias(): array
    {
        $dias = [];
        for ($i = 0; $i < self::DIAS; $i++) {
            $fecha = self::hoy()->modify("+$i day")->format('Y-m-d');
            $dias[$fecha] = self::nombreDia($fecha);
        }
        return $dias;
    }

    // public static function fechaValida(mixed $valor): ?string -> la fecha 'aaaa-mm-dd' si es de hoy a hoy + 6; si no, null
    public static function fechaValida(mixed $valor): ?string
    {
        // llega de la URL o de un campo oculto: puede ser cualquier cosa (null, un array, 'abc', '2026-02-30'...)
        if (!is_string($valor)) {
            return null;
        }
        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
        if ($fecha === false || $fecha->format('Y-m-d') !== $valor) {
            return null;                                  // formato incorrecto o fecha imposible
        }
        return array_key_exists($valor, self::dias()) ? $valor : null;
    }

    // public static function horas(): array -> [9, 10, ..., 20]: la hora a la que empieza cada franja
    public static function horas(): array
    {
        return range(self::APERTURA, self::CIERRE - 1);
    }

    // public static function yaEmpezada(string $fecha, int $hora): bool -> ¿esa franja ya ha empezado?
    public static function yaEmpezada(string $fecha, int $hora): bool
    {
        return new DateTimeImmutable(sprintf('%s %02d:00', $fecha, $hora)) <= new DateTimeImmutable();
    }

    // public static function nombreDia(string $fecha): string -> '2026-12-16' => 'mié 16/12'
    public static function nombreDia(string $fecha): string
    {
        $dia = new DateTimeImmutable($fecha);
        return self::DIAS_SEMANA[(int) $dia->format('N')] . ' ' . $dia->format('d/m');
    }

    // public static function franja(int $hora): string -> 18 => '18:00 a 19:00'
    public static function franja(int $hora): string
    {
        return sprintf('%d:00 a %d:00', $hora, $hora + 1);
    }
}
