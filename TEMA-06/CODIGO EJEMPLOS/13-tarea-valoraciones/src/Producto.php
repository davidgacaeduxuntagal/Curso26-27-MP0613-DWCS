<?php
declare(strict_types=1);

namespace Clases;

/** Tabla "productos". */
class Producto extends Conexion
{
    /** @return object[] id y nombre de todos los productos, ordenados por id */
    public function listadoProductos(): array
    {
        return $this->conexion->query('SELECT id, nombre FROM productos ORDER BY id')->fetchAll();
    }

    public function existe(int $id): bool
    {
        $stmt = $this->conexion->prepare('SELECT COUNT(*) FROM productos WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
