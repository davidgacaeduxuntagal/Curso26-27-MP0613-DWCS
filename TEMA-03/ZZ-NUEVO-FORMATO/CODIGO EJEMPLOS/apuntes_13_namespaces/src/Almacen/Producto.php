<?php
namespace Almacen;

// Otra clase que también se llama Producto, en otro espacio de nombres: no hay conflicto
class Producto
{
    public function __construct(public string $referencia, public int $estanteria)
    {
    }
}
