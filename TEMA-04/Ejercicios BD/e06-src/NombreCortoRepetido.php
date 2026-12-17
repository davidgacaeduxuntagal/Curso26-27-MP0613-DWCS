<?php
/*
 * NombreCortoRepetido.php (e06-src)
 *  Excepción propia: se intenta guardar un producto con un nombre corto que ya usa otro. Así las páginas
 *  no tienen que saber que, para MariaDB, eso es el error 1062.
 */

final class NombreCortoRepetido extends RuntimeException
{
    public function __construct(public readonly string $nombreCorto, ?Throwable $anterior = null)
    {
        parent::__construct("Ya existe un producto con el nombre corto $nombreCorto", 0, $anterior);
    }
}
