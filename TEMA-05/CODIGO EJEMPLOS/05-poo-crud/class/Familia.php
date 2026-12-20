<?php
declare(strict_types=1);

/** Familia — Tabla "familias". */
class Familia extends Conexion
{
    /** Todas las familias (objetos con cod y nombre) ordenadas por nombre, para el <select> de los formularios. */
    public function recuperarFamilias(): array
    {
        return $this->conexion->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll();
    }

    /** true si existe una familia con ese código (para validar lo que llega del <select>). */
    public function existe(string $cod): bool
    {
        $stmt = $this->conexion->prepare('SELECT COUNT(*) FROM familias WHERE cod = :c');
        $stmt->execute([':c' => $cod]);
        return $stmt->fetchColumn() > 0;
    }
}
