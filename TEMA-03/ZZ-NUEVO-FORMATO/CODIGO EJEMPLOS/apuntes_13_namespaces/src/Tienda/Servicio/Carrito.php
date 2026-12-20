<?php
namespace Tienda\Servicio;

use Tienda\Modelo\Cliente;                // importar nombres de otros espacios de nombres
use Tienda\Modelo\Producto;
use Almacen\Producto as ProductoAlmacen;  // alias para evitar el choque de nombres

class Carrito implements \Countable       // \ = espacio de nombres global (las clases de PHP)
{
    private array $lineas = [];

    public function __construct(private Cliente $cliente)
    {
    }

    public function anadir(Producto $producto, ProductoAlmacen $ubicacion): void
    {
        $this->lineas[] = [$producto, $ubicacion];
    }

    public function count(): int
    {
        return count($this->lineas);      // las funciones de PHP no necesitan \: se buscan también en el global
    }

    public function resumen(): string
    {
        $total = array_sum(array_map(fn(array $l) => $l[0]->precio, $this->lineas));
        $fecha = new \DateTimeImmutable('2026-12-18');   // con \ (o con use DateTimeImmutable;)
        return "{$this->cliente->nombre}: " . count($this) . " productos, $total € ({$fecha->format('d/m/Y')})";
    }
}
