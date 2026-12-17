<?php
/*
 * src/Stock.php: todo el SQL de las tiendas, las familias, los productos y sus unidades (tabla stocks).
 * Un producto que no tiene fila en stocks para una tienda tiene 0 unidades en esa tienda (LEFT JOIN + COALESCE).
 */
// TODO: final class Stock extends Conexion con métodos static (consultas preparadas)
    // TODO: public static tiendas(): array -> id y nombre de todas las tiendas
    // TODO: public static familias(): array -> código y nombre de todas las familias, por nombre
    // TODO: public static tienda(int $id): ?array -> la tienda o null si no existe
    // TODO: public static familia(string $cod): ?array -> la familia o null si no existe
    // TODO: public static productos(int $tienda, string $familia): array -> todos los productos (de una familia o de todas: '') con sus unidades en esa tienda
    // TODO: public static producto(int $producto, int $tienda): ?array -> una fila de la tabla (null si no existe el producto o la tienda)
    // TODO: public static guardar(int $producto, int $tienda, int $unidades): void -> crea la fila de stocks o cambia sus unidades
    // TODO: public static resumen(int $tienda): array -> productos del catálogo, unidades en total y productos agotados (0 unidades) en la tienda
