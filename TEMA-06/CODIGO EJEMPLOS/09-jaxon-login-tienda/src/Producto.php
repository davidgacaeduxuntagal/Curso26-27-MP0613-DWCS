<?php
declare(strict_types=1);

namespace Clases;

/** Tabla "productos" (solo lo que necesita el listado). */
class Producto extends Conexion
{
    /** @return object[] productos con el nombre de su familia, ordenados por id */
    public function listadoProductos(): array
    {
        return $this->conexion->query(
            'SELECT p.id, p.nombre, p.nombre_corto, p.pvp, f.nombre AS familia
               FROM productos p JOIN familias f ON f.cod = p.familia
              ORDER BY p.id'
        )->fetchAll();
    }
}
