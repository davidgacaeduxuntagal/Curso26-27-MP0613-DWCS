<?php
/*
 * src/Stock.php: todo el SQL de las tiendas, las familias, los productos y sus unidades (tabla stocks).
 * Un producto que no tiene fila en stocks para una tienda tiene 0 unidades en esa tienda (LEFT JOIN + COALESCE).
 */
// final class Stock extends Conexion con métodos static (consultas preparadas)
declare(strict_types=1);

final class Stock extends Conexion
{
    // Las columnas de una fila de la tabla de stock (las usan productos() y producto())
    private const COLUMNAS = 'p.id, p.nombre_corto, p.nombre, p.pvp, f.nombre AS familia, COALESCE(s.unidades, 0) AS unidades';

    // public static tiendas(): array -> id y nombre de todas las tiendas
    public static function tiendas(): array
    {
        return self::pdo()->query('SELECT id, nombre FROM tiendas ORDER BY id')->fetchAll();
    }

    // public static familias(): array -> código y nombre de todas las familias, por nombre
    public static function familias(): array
    {
        return self::pdo()->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll();
    }

    // public static tienda(int $id): ?array -> la tienda o null si no existe
    public static function tienda(int $id): ?array
    {
        $consulta = self::pdo()->prepare('SELECT id, nombre FROM tiendas WHERE id = ?');
        $consulta->execute([$id]);
        return $consulta->fetch() ?: null;
    }

    // public static familia(string $cod): ?array -> la familia o null si no existe
    public static function familia(string $cod): ?array
    {
        $consulta = self::pdo()->prepare('SELECT cod, nombre FROM familias WHERE cod = ?');
        $consulta->execute([$cod]);
        return $consulta->fetch() ?: null;
    }

    // public static productos(int $tienda, string $familia): array -> todos los productos (de una familia o de todas: '') con sus unidades en esa tienda
    public static function productos(int $tienda, string $familia): array
    {
        $sql = 'SELECT ' . self::COLUMNAS . '
                FROM productos p
                JOIN familias f ON f.cod = p.familia
                LEFT JOIN stocks s ON s.producto = p.id AND s.tienda = ?';
        $parametros = [$tienda];
        if ($familia !== '') {
            $sql .= ' WHERE p.familia = ?';
            $parametros[] = $familia;
        }
        $consulta = self::pdo()->prepare($sql . ' ORDER BY f.nombre, p.nombre');
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    // public static producto(int $producto, int $tienda): ?array -> una fila de la tabla (null si no existe el producto o la tienda)
    public static function producto(int $producto, int $tienda): ?array
    {
        // JOIN tiendas: si la tienda no existe no sale ninguna fila
        $consulta = self::pdo()->prepare('SELECT ' . self::COLUMNAS . '
                FROM productos p
                JOIN familias f ON f.cod = p.familia
                JOIN tiendas t ON t.id = ?
                LEFT JOIN stocks s ON s.producto = p.id AND s.tienda = t.id
                WHERE p.id = ?');
        $consulta->execute([$tienda, $producto]);
        return $consulta->fetch() ?: null;
    }

    // public static guardar(int $producto, int $tienda, int $unidades): void -> crea la fila de stocks o cambia sus unidades
    public static function guardar(int $producto, int $tienda, int $unidades): void
    {
        // Una sola sentencia (atómica): si ya hay fila (clave primaria producto + tienda) se cambian las unidades;
        // si no, se crea. Con un UPDATE solo, un producto que nunca ha estado en esa tienda no se guardaría.
        $consulta = self::pdo()->prepare('INSERT INTO stocks (producto, tienda, unidades) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE unidades = ?');
        $consulta->execute([$producto, $tienda, $unidades, $unidades]);
    }

    // public static resumen(int $tienda): array -> productos del catálogo, unidades en total y productos agotados (0 unidades) en la tienda
    public static function resumen(int $tienda): array
    {
        $consulta = self::pdo()->prepare('SELECT COUNT(*) AS productos,
                       COALESCE(SUM(s.unidades), 0) AS unidades,
                       COALESCE(SUM(COALESCE(s.unidades, 0) = 0), 0) AS agotados
                FROM productos p
                LEFT JOIN stocks s ON s.producto = p.id AND s.tienda = ?');
        $consulta->execute([$tienda]);
        $fila = $consulta->fetch();
        // SUM devuelve un DECIMAL (en PHP, un string): se pasan a enteros
        return ['productos' => (int) $fila['productos'], 'unidades' => (int) $fila['unidades'], 'agotados' => (int) $fila['agotados']];
    }
}
