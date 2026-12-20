<?php
/*
 * conexion.php — Conexión a la base de datos "proyecto" y funciones comunes de la tienda.
 * Lo incluyen todas las páginas con require_once.
 */
declare(strict_types=1);

// Datos de conexión. Si tu MySQL / MariaDB usa otro puerto (en algunos XAMPP es el 3307), cámbialo aquí.
const DB_NOMBRE = 'proyecto';
const DB_USUARIO = 'gestor';
const DB_CLAVE = 'secreto';

/** Devuelve la conexión (se crea una sola vez por petición). */
function conectar(): PDO
{
    static $con = null;
    if ($con === null) {
        $dsn = 'mysql:host=' . (getenv('DB_HOST') ?: 'localhost') . ';port=' . (getenv('DB_PUERTO') ?: '3306')
            . ';dbname=' . (getenv('DB_NOMBRE') ?: DB_NOMBRE) . ';charset=utf8mb4';
        try {
            $con = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            ]);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            http_response_code(500);
            exit('Error en la conexión con la base de datos.');
        }
    }
    return $con;
}

/** Datos de un producto (id, nombre, pvp...) o null si no existe. */
function consultarProducto(int $id): ?object
{
    $stmt = conectar()->prepare('SELECT * FROM productos WHERE id = :i');
    $stmt->execute([':i' => $id]);
    return $stmt->fetch() ?: null;         // esta consulta devuelve como mucho una fila: no hace falta un while
}

/** Escapa un texto para HTML. */
function e(string|int|float|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** Redirige y termina el script (sin exit, el resto de la página se seguiría ejecutando). */
function redirigir(string $url): never
{
    header("Location: $url");
    exit;
}

/** Control de acceso: si no hay usuario en la sesión, a login.php. */
function exigirLogin(): void
{
    if (!isset($_SESSION['nombre'])) {
        redirigir('login.php');
    }
}

/** Número de productos de la cesta. */
function unidadesCesta(): int
{
    return count($_SESSION['cesta'] ?? []);
}
