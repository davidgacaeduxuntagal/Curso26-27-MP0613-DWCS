<?php
/*
 * ej10_tipos.php — Declaraciones de tipos en propiedades, parámetros y valores devueltos
 * ENLACE: https://www.php.net/manual/es/language.types.declarations.php
 */
declare(strict_types=1);                  // primera sentencia: tipos escalares estrictos en ESTE fichero

// #region tipos
interface Medible
{
    public function medida(): float;
}

final class Caja implements Countable, Medible, Stringable
{
    private array $contenido = [];

    public function __construct(private float $volumen, private ?string $etiqueta = null)   // ?string: string o null
    {
    }

    public function meter(string|int $objeto): static      // unión (PHP 8.0) y static como retorno
    {
        $this->contenido[] = (string) $objeto;
        return $this;
    }

    public function count(): int
    {
        return count($this->contenido);
    }

    public function medida(): float
    {
        return $this->volumen;
    }

    public function __toString(): string
    {
        return ($this->etiqueta ?? 'Caja') . " con " . count($this) . " objetos";
    }
}

// Intersección (PHP 8.1): el objeto debe implementar las dos interfaces
function describir(Countable&Medible $algo): string
{
    return count($algo) . " objetos en " . $algo->medida() . " litros";
}

function fallar(string $mensaje): never   // never (PHP 8.1): nunca termina normalmente
{
    throw new RuntimeException($mensaje);
}

$caja = (new Caja(30.5, 'Mudanza'))->meter('libros')->meter(42);   // las llamadas se encadenan
echo $caja, "\n";                         // Mudanza con 2 objetos
echo describir($caja), "\n";              // 2 objetos en 30.5 litros
// #endregion

// #region estricto
try {
    new Caja("30");                       // con strict_types=1: TypeError (sin él, "30" pasaría a 30.0)
} catch (TypeError $e) {
    echo strstr($e->getMessage(), ',', true), "\n";
    // Caja::__construct(): Argument #1 ($volumen) must be of type float  (, string given, called in...)
}
$entero = new Caja(30);                   // int → float sí se permite también en modo estricto
echo $entero->medida(), "\n";             // 30
try {
    fallar('Esto no se puede hacer');
} catch (RuntimeException $e) {
    echo $e->getMessage(), "\n";          // Esto no se puede hacer
}
// #endregion

// #region propiedad
class Precio
{
    public float $importe = 0.0;          // propiedad tipada (PHP 7.4)
}
$p = new Precio();
try {
    $p->importe = "mucho";
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";          // Cannot assign string to property Precio::$importe of type float
}
// #endregion
