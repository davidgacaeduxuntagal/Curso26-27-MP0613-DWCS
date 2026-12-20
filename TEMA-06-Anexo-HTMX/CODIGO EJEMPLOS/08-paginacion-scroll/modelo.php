<?php
/*
 * 08-paginacion-scroll/modelo.php
 * Consultas de los productos de la tienda, de N en N (LIMIT / OFFSET).
 */
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';

/** Tamaños de página que se permiten (lista blanca: el usuario no puede pedir ?por=1000000). */
const TAMANOS_PAGINA = [5, 10, 20];

function contarProductos(): int
{
    return (int) conexion()->query('SELECT COUNT(*) FROM productos')->fetchColumn();
}

/** Número de páginas (al menos 1, aunque no haya productos). */
function totalPaginas(int $porPagina): int
{
    return max(1, (int) ceil(contarProductos() / $porPagina));
}

/**
 * Productos de la página $pagina (la primera es la 1), con su familia y el principio de la descripción.
 *
 * ¡Trampa! LIMIT y OFFSET necesitan números. Con execute([':limite' => 5]) PDO envía los valores como texto y,
 * con la emulación de sentencias preparadas que usa por defecto pdo_mysql, la consulta queda
 * "LIMIT '5' OFFSET '0'", que MySQL / MariaDB rechaza (error de sintaxis 1064). Por eso se usa bindValue() con
 * PDO::PARAM_INT. Los valores ya vienen validados (enteroGet), pero la consulta sigue siendo preparada.
 *
 * @return list<array{id: int, nombre: string, pvp: string, familia: string, resumen: string}>
 */
function productosPagina(int $pagina, int $porPagina): array
{
    $sql = 'SELECT p.id, p.nombre, p.pvp, f.nombre AS familia, LEFT(COALESCE(p.descripcion, \'\'), 140) AS resumen
            FROM productos p JOIN familias f ON f.cod = p.familia
            ORDER BY p.id
            LIMIT :limite OFFSET :desplazamiento';
    $stmt = conexion()->prepare($sql);
    $stmt->bindValue(':limite', $porPagina, PDO::PARAM_INT);
    $stmt->bindValue(':desplazamiento', ($pagina - 1) * $porPagina, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
