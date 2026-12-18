<?php
/*
 * ej5_4_polimorfismo.php — Clase abstracta, redefinición y polimorfismo: productos de una tienda
 * ENLACE: https://www.php.net/manual/es/language.oop5.abstract.php
 * ENLACE: https://www.php.net/manual/es/class.override.php
 *
 * ENUNCIADO EJEMPLO: en la tienda hay libros (IVA del 4 % y sin portes), alimentos (10 %) y aparatos
 * electrónicos (21 %, portes gratis desde 100 €). Todos calculan su precio final con la misma fórmula.
 */
// #region tienda
abstract class Producto
{
    public function __construct(protected string $nombre, protected float $precioBase)
    {
    }

    abstract public function tipoIva(): float;             // cada hija dice su IVA

    public function portes(): float                         // comportamiento por defecto
    {
        return 3.95;
    }

    final public function precioFinal(): float              // nadie puede cambiar la fórmula
    {
        return round($this->precioBase * (1 + $this->tipoIva()) + $this->portes(), 2);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}

class Libro extends Producto
{
    public function __construct(string $nombre, float $precioBase, private string $isbn)
    {
        parent::__construct($nombre, $precioBase);
    }

    public function tipoIva(): float
    {
        return 0.04;
    }

    #[\Override]                                            // PHP 8.3 comprueba que redefine un método del padre
    public function portes(): float
    {
        return 0.0;
    }
}

class Alimento extends Producto
{
    public function tipoIva(): float
    {
        return 0.10;
    }
}

class Electronico extends Producto
{
    public function tipoIva(): float
    {
        return 0.21;
    }

    #[\Override]
    public function portes(): float
    {
        return $this->precioBase >= 100 ? 0.0 : parent::portes();
    }
}
// #endregion

// #region uso
$productos = [
    new Libro('Memorias dun neno labrego', 15.00, '978-84-9914-001-1'),
    new Alimento('Queso de tetilla', 9.50),
    new Electronico('Televisor 43"', 349.00),
    new Electronico('Cable HDMI', 8.00),
];
$total = 0;
foreach ($productos as $producto) {       // el código solo sabe que son Producto
    printf("%-26s %7.2f €\n", $producto->getNombre(), $producto->precioFinal());
    $total += $producto->precioFinal();
}
printf("%-26s %7.2f €\n", 'TOTAL', $total);
// Memorias dun neno labrego    15.60 €
// Queso de tetilla             14.40 €
// Televisor 43"               422.29 €
// Cable HDMI                   13.63 €
// TOTAL                       465.92 €
// #endregion
