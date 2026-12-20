<?php
declare(strict_types=1);

namespace Clases;

/** Tabla "familias". */
class Familia extends Conexion
{
    /** @return object[] familias (cod, nombre) ordenadas por nombre */
    public function recuperarFamilias(): array
    {
        return $this->conexion->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll();
    }
}
