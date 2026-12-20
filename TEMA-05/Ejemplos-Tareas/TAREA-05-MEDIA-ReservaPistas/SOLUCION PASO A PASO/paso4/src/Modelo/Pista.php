<?php
/*
 * Polideportivo\Modelo\Pista: una pista del polideportivo. Es un objeto de datos: sus propiedades son readonly
 * (se dan valor en el constructor y ya no cambian).
 */
declare(strict_types=1);

namespace Polideportivo\Modelo;

// final class Pista
final class Pista
{
    // constructor con promoción de propiedades readonly: id, nombre, deporte y precioHora
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $deporte,
        public readonly float $precioHora,
    ) {
    }

    // public static function desdeFila(array $fila): self -> crea la pista con una fila de la tabla pistas
    public static function desdeFila(array $fila): self
    {
        // DECIMAL llega de MySQL como texto ('8.00'): se convierte a float
        return new self((int) $fila['id'], $fila['nombre'], $fila['deporte'], (float) $fila['precio_hora']);
    }
}
