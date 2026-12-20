<?php
declare(strict_types=1);

namespace Clases;

/** Tabla "productos" (solo lo que necesita el listado). */
class Producto extends Conexion
{
    /** @return object[] productos ordenados por nombre */
    public function recuperarProductos(): array
    {
        return $this->conexion->query('SELECT id, nombre, nombre_corto, pvp FROM productos ORDER BY nombre')->fetchAll();
    }
}
