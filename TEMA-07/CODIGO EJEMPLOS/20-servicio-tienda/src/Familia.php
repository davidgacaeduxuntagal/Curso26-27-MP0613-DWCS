<?php
/*
 * src/Familia.php — Acceso a la tabla familias.
 */
declare(strict_types=1);

namespace Clases;

class Familia
{
    /** @return string[] los códigos de todas las familias, ordenados */
    public static function codigos(): array
    {
        return Conexion::get()->query('SELECT cod FROM familias ORDER BY cod')->fetchAll(\PDO::FETCH_COLUMN);
    }

    public static function existe(string $cod): bool
    {
        $consulta = Conexion::get()->prepare('SELECT 1 FROM familias WHERE cod = :cod');
        $consulta->execute([':cod' => $cod]);
        return $consulta->fetchColumn() !== false;
    }
}
