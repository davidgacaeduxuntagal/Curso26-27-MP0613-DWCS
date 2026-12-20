<?php
/*
 * 05-busqueda-tienda/funciones.php
 * Funciones comunes y consultas de la búsqueda de productos.
 */
declare(strict_types=1);

require __DIR__ . '/conexion.php';

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** ¿Petición de htmx (y no una restauración del historial)? Solo para elegir qué HTML se devuelve. */
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

function parametro(string $nombre): string
{
    return is_string($_GET[$nombre] ?? null) ? trim($_GET[$nombre]) : '';
}

function euros(string|float $cantidad): string
{
    return number_format((float) $cantidad, 2, ',', '.') . ' €';
}

/** @return array<string, string> código de familia => nombre */
function familias(): array
{
    return conexion()->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll(PDO::FETCH_KEY_PAIR);
}

/**
 * Productos cuyo nombre o nombre corto contiene $texto, de la familia $familia ('' = todas).
 * LIKE: % y _ son comodines; si el usuario los escribe, se escapan con \ para buscarlos tal cual.
 */
function buscarProductos(string $texto, string $familia): array
{
    $sql = 'SELECT p.id, p.nombre, p.nombre_corto, p.pvp, f.nombre AS familia
              FROM productos p JOIN familias f ON f.cod = p.familia
             WHERE (p.nombre LIKE :texto1 OR p.nombre_corto LIKE :texto2)';
    $patron = '%' . addcslashes($texto, '%_\\') . '%';
    $parametros = [':texto1' => $patron, ':texto2' => $patron];
    if ($familia !== '') {
        $sql .= ' AND p.familia = :familia';
        $parametros[':familia'] = $familia;
    }
    $consulta = conexion()->prepare($sql . ' ORDER BY p.nombre');
    $consulta->execute($parametros);
    return $consulta->fetchAll();
}

/** Función de vista: las filas de la tabla (parciales/filas.php). La usan la página completa y la respuesta a htmx. */
function pintarFilas(array $productos): string
{
    ob_start();
    require __DIR__ . '/parciales/filas.php';
    return (string) ob_get_clean();
}

function textoResultados(int $n): string
{
    return $n === 1 ? '1 producto' : "$n productos";
}
