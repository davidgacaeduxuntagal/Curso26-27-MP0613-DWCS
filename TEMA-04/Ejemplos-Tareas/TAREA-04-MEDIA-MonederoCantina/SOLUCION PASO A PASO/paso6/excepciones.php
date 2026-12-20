<?php
/*
 * excepciones.php — Excepciones propias del monedero
 *  Son los errores "de negocio": su mensaje está pensado para el usuario y la página lo puede mostrar tal cual.
 *  Una PDOException, en cambio, es un error técnico: su mensaje NO se enseña al usuario.
 *
 *      Exception
 *        └── CantinaException                 (alumno o producto que no existe...)
 *              ├── SaldoInsuficienteException (cuánto le falta)
 *              └── SinStockException          (cuántas unidades quedan)
 *
 *  Como las dos últimas heredan de CantinaException, un solo catch (CantinaException $e) las captura todas.
 */
declare(strict_types=1);

// class CantinaException extends Exception -> error que se puede explicar al usuario con getMessage()
class CantinaException extends Exception
{
}

// class SaldoInsuficienteException extends CantinaException -> guarda lo que falta; mensaje "Saldo insuficiente: te faltan 1,25 €"
class SaldoInsuficienteException extends CantinaException
{
    // promoción de propiedades del constructor: crea la propiedad $faltan y le asigna el parámetro
    public function __construct(public readonly float $faltan)
    {
        parent::__construct('Saldo insuficiente: te faltan ' . number_format($faltan, 2, ',', '.') . ' €');
    }
}

// class SinStockException extends CantinaException -> guarda el producto y lo que queda; "Solo quedan 2 unidades de Zumo"
class SinStockException extends CantinaException
{
    public function __construct(public readonly string $producto, public readonly int $quedan)
    {
        $mensaje = match ($quedan) {
            0 => "No quedan unidades de $producto",
            1 => "Solo queda 1 unidad de $producto",
            default => "Solo quedan $quedan unidades de $producto",
        };
        parent::__construct($mensaje);
    }
}
