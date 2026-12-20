<?php
/*
 * src/Stock.php — Acceso a las tablas stocks y tiendas.
 */
declare(strict_types=1);

namespace Clases;

class Stock
{
    /** Unidades de un producto en una tienda (0 si no hay fila en stocks). */
    public static function unidades(int $producto, int $tienda): int
    {
        $consulta = Conexion::get()->prepare('SELECT unidades FROM stocks WHERE producto = :p AND tienda = :t');
        $consulta->execute([':p' => $producto, ':t' => $tienda]);
        return (int) $consulta->fetchColumn();               // fetchColumn() da false si no hay fila: (int) false = 0
    }

    public static function existeTienda(int $tienda): bool
    {
        $consulta = Conexion::get()->prepare('SELECT 1 FROM tiendas WHERE id = :id');
        $consulta->execute([':id' => $tienda]);
        return $consulta->fetchColumn() !== false;
    }
}
