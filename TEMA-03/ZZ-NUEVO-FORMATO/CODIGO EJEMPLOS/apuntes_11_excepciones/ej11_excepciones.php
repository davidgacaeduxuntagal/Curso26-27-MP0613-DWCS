<?php
/*
 * ej11_excepciones.php — Lanzar y capturar excepciones; excepciones propias; finally; previous
 * ENLACE: https://www.php.net/manual/es/language.exceptions.php
 * ENLACE: https://www.php.net/manual/es/spl.exceptions.php
 */
declare(strict_types=1);

// #region propia
class TiendaException extends Exception
{
}

class StockInsuficienteException extends RuntimeException
{
    public function __construct(public readonly string $producto, public readonly int $disponibles, int $pedidas)
    {
        parent::__construct("No hay $pedidas unidades de $producto (quedan $disponibles)");
    }
}
// #endregion

// #region cobrar
function cobrar(float $importe): string
{
    if ($importe <= 0) {
        throw new InvalidArgumentException("Importe no válido: $importe");
    }
    if ($importe > 1000) {
        throw new RuntimeException('La pasarela de pago no responde');
    }
    return 'OK-' . (int) round($importe * 100);
}

function procesar(float $importe): void
{
    try {
        $codigo = cobrar($importe);       // si cobrar lanza una excepción, lo que sigue no se ejecuta
        echo "Cobro: $codigo\n";
    } catch (InvalidArgumentException $e) {     // del más concreto...
        echo 'Dato incorrecto: ', $e->getMessage(), "\n";
    } catch (RuntimeException $e) {             // ...al más general
        echo 'Fallo externo: ', $e->getMessage(), "\n";
    } finally {
        echo "(se cierra la conexión con la pasarela)\n";   // pase lo que pase
    }
}
procesar(59.90);   // Cobro: OK-5990 / (se cierra la conexión con la pasarela)
procesar(-3);      // Dato incorrecto: Importe no válido: -3 / (se cierra...)
procesar(5000);    // Fallo externo: La pasarela de pago no responde / (se cierra...)
// #endregion

// #region stock
function vender(string $producto, int $unidades): void
{
    $stock = ['GALAXYA6' => 2];
    $disponibles = $stock[$producto] ?? 0;
    if ($unidades > $disponibles) {
        throw new StockInsuficienteException($producto, $disponibles, $unidades);
    }
}
try {
    vender('GALAXYA6', 5);
} catch (StockInsuficienteException $e) {
    echo $e->getMessage(), " → avisar cuando haya ", $e->producto, "\n";
    // No hay 5 unidades de GALAXYA6 (quedan 2) → avisar cuando haya GALAXYA6
}
// #endregion

// #region previous
function guardarPedido(array $pedido): void
{
    try {
        $json = json_encode($pedido, JSON_THROW_ON_ERROR);
        // ... aquí se guardaría en un fichero o en la base de datos
    } catch (JsonException | ValueError $e) {   // varios tipos en un mismo catch
        throw new TiendaException('No se pudo guardar el pedido', 500, $e);   // la causa, como "previous"
    }
}
try {
    guardarPedido(['cliente' => "Coru\xF1a"]);   // texto que no es UTF-8 válido
} catch (TiendaException $e) {
    echo $e->getMessage(), " (código ", $e->getCode(), ")\n";      // No se pudo guardar el pedido (código 500)
    echo 'Causa: ', get_class($e->getPrevious()), ': ', $e->getPrevious()->getMessage(), "\n";
    // Causa: JsonException: Malformed UTF-8 characters, possibly incorrectly encoded
    echo 'Línea: ', $e->getLine() > 0 ? 'sí' : 'no', "\n";        // getFile(), getLine(), getTrace()...
}
// #endregion

// #region error
// Los Error son fallos de programación: también son Throwable
try {
    echo intdiv(10, 0);
} catch (DivisionByZeroError $e) {
    echo get_class($e), ": ", $e->getMessage(), "\n";   // DivisionByZeroError: Division by zero
}
try {
    strlen();
} catch (ArgumentCountError $e) {
    echo get_class($e), "\n";             // ArgumentCountError
}
foreach ([new TiendaException(), new TypeError(), new ValueError()] as $t) {
    echo get_class($t), ': ', $t instanceof Exception ? 'Exception' : 'Error', "\n";
}
// TiendaException: Exception / TypeError: Error / ValueError: Error
// #endregion

// #region throwexpr
// En PHP 8, throw es una expresión: se puede usar con ?? o en una función flecha
$config = ['usuario' => 'gestor'];
try {
    $clave = $config['clave'] ?? throw new TiendaException('Falta la clave en la configuración');
} catch (TiendaException $e) {
    echo $e->getMessage(), "\n";          // Falta la clave en la configuración
}
// #endregion
