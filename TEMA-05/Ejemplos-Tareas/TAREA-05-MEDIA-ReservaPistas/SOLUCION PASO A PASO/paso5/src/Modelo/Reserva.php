<?php
/*
 * Polideportivo\Modelo\Reserva: una reserva (una pista, un día, una hora). Además de las columnas de la tabla
 * reservas, guarda el nombre de la pista, el del vecino y el precio, que vienen de un JOIN.
 */
declare(strict_types=1);

namespace Polideportivo\Modelo;

use Polideportivo\Calendario;

// final class Reserva
final class Reserva
{
    // constructor (readonly): id, pistaId, usuarioId, fecha, hora y, del JOIN, nombrePista, nombreUsuario y precio
    public function __construct(
        public readonly int $id,
        public readonly int $pistaId,
        public readonly int $usuarioId,
        public readonly string $fecha,
        public readonly int $hora,
        public readonly string $nombrePista,
        public readonly string $nombreUsuario,
        public readonly float $precio,
    ) {
    }

    // public static function desdeFila(array $fila): self -> crea la reserva con una fila de la consulta con JOIN
    public static function desdeFila(array $fila): self
    {
        return new self(
            (int) $fila['id'],
            (int) $fila['pista_id'],
            (int) $fila['usuario_id'],
            $fila['fecha'],
            (int) $fila['hora'],
            $fila['pista'],
            $fila['vecino'],
            (float) $fila['precio_hora'],
        );
    }

    // public function dia(): string -> 'mié 16/12'
    public function dia(): string
    {
        return Calendario::nombreDia($this->fecha);
    }

    // public function franja(): string -> '18:00 a 19:00'
    public function franja(): string
    {
        return Calendario::franja($this->hora);
    }

    // public function haEmpezado(): bool -> ¿ya ha empezado (o pasado)? Entonces no se puede cancelar
    public function haEmpezado(): bool
    {
        return Calendario::yaEmpezada($this->fecha, $this->hora);
    }
}
