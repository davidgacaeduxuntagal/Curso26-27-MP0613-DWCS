<?php
/*
 * Polideportivo\ReservaException: excepción PROPIA. La lanza el servicio (o el repositorio) cuando una regla de
 * las reservas no se cumple; su mensaje está pensado para enseñárselo al vecino tal cual.
 */
declare(strict_types=1);

namespace Polideportivo;

use RuntimeException;

// final class ReservaException extends RuntimeException (no necesita nada más: hereda mensaje, código y excepción anterior)
final class ReservaException extends RuntimeException
{
}
