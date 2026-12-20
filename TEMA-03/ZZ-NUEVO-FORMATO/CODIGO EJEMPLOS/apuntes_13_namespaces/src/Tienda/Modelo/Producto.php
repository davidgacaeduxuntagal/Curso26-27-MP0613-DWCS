<?php
namespace Tienda\Modelo;                  // la primera instrucción del fichero

class Producto
{
    public function __construct(public string $nombre, public float $precio)
    {
    }
}
