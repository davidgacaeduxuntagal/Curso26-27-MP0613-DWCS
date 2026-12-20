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

// TODO: class SaldoInsuficienteException extends CantinaException -> guarda lo que falta; mensaje "Saldo insuficiente: te faltan 1,25 €"

// TODO: class SinStockException extends CantinaException -> guarda el producto y lo que queda; "Solo quedan 2 unidades de Zumo"
