<?php
/*
 * 11-eventos-cabeceras/funciones.php
 * Sesión, escapar, ¿es htmx?, token CSRF, métodos permitidos, la cesta (en la sesión) y las consultas.
 */
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

/** Cupones de descuento que existen: código => porcentaje. */
const CUPONES = ['BAIO10' => 10, 'RODEIRA5' => 5];

function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

function tokenCsrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

/**
 * Comprueba el método y el token CSRF de una petición que cambia datos. En este ejemplo el token lo añade
 * js/eventos.js a TODAS las peticiones de htmx en el evento htmx:configRequest (cabecera X-CSRF-Token).
 */
function exigirCambio(string $metodo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $metodo) {
        http_response_code(405);
        header("Allow: $metodo");
        exit('Método no permitido.');
    }
    $enviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals(tokenCsrf(), $enviado)) {
        http_response_code(403);
        exit('Falta el token CSRF.');
    }
}

/** Lee un id de producto (entero >= 1) de $origen ($_GET o $_POST); null si no es válido. */
function idProducto(array $origen): ?int
{
    $id = filter_var($origen['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return is_int($id) ? $id : null;
}

/**
 * Cesta de la sesión: id de producto => unidades.
 * @return array<int, int>
 */
function cesta(): array
{
    return $_SESSION['cesta'] ?? [];
}

function unidadesEnCesta(): int
{
    return array_sum(cesta());
}

/** Productos con su stock total (suma de las tiendas). */
function productosTienda(): array
{
    return conexion()->query(
        'SELECT p.id, p.nombre, p.pvp, COALESCE(SUM(s.unidades), 0) AS stock
         FROM productos p LEFT JOIN stocks s ON s.producto = p.id
         GROUP BY p.id, p.nombre, p.pvp ORDER BY p.nombre'
    )->fetchAll();
}

/** Un producto con su familia, descripción y stock total; null si no existe. */
function producto(int $id): ?array
{
    $stmt = conexion()->prepare(
        'SELECT p.id, p.nombre, p.descripcion, p.pvp, f.nombre AS familia, COALESCE(SUM(s.unidades), 0) AS stock
         FROM productos p JOIN familias f ON f.cod = p.familia LEFT JOIN stocks s ON s.producto = p.id
         WHERE p.id = :id GROUP BY p.id, p.nombre, p.descripcion, p.pvp, f.nombre'
    );
    $stmt->execute([':id' => $id]);
    $fila = $stmt->fetch();
    return $fila === false ? null : $fila;
}

/** Precio con formato español: 1.234,50 € */
function euros(float $cantidad): string
{
    return number_format($cantidad, 2, ',', '.') . ' €';
}

/**
 * Envía la cabecera HX-Trigger con uno o varios eventos y sus datos (JSON).
 * ¡Sin JSON_UNESCAPED_UNICODE! Las cabeceras HTTP deben ser ASCII: el navegador lee los bytes de una cabecera
 * como ISO-8859-1 y "Añadido" llegaría como "AÃ±adido". json_encode por defecto escribe "Añadido", que es
 * ASCII, y JSON.parse lo devuelve a "Añadido".
 * No uséis las claves "target", "elt" ni "error" en los datos: htmx 2 las interpreta (otro elemento destino del
 * evento, o un error que se escribe en la consola).
 */
function lanzarEventos(array $eventos): void
{
    header('HX-Trigger: ' . json_encode($eventos, JSON_THROW_ON_ERROR));
}
