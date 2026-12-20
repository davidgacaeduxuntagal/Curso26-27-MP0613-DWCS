<?php
declare(strict_types=1);
/*
 * conexion.php — La conexión con la base de datos (PDO)
 *  conectar() crea la conexión una sola vez y la devuelve siempre que se pide. Si algo falla, el usuario ve un
 *  mensaje claro (errorFatal) y el detalle técnico se guarda en el registro de errores de PHP (error_log).
 */
// incluir config.php (datos de conexión)
require_once __DIR__ . '/config.php';

// errorFatal(string $mensaje): never -> página de error sencilla, SIN detalles técnicos, y terminar
function errorFatal(string $mensaje): never
{
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error · Colección de cómics</title>',
        '<link rel="stylesheet" href="estilos.css"></head><body><main>',
        '<h1>Colección de cómics</h1>',
        '<p class="mensaje error">', htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'), '</p>',
        '<p>Comprueba que MySQL / MariaDB está en marcha y que has importado <code>comics.sql</code>.</p>',
        '<p><a href="index.php">Volver al listado</a></p>',
        '</main></body></html>';
    exit;
}

// conectar(): PDO -> una sola conexión (static) con excepciones, fetch asociativo y preparadas reales
function conectar(): PDO
{
    static $pdo = null;                  // una variable static conserva su valor entre llamadas
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,         // cualquier error lanza PDOException
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,    // fetch() devuelve arrays asociativos
                PDO::ATTR_EMULATE_PREPARES => false,                 // el servidor prepara de verdad las consultas
            ]);
        } catch (PDOException $e) {
            error_log('No se puede conectar: ' . $e->getMessage());   // el detalle, para el programador
            errorFatal('No se puede conectar con la base de datos');
        }
    }
    return $pdo;
}

// último recurso: una excepción que nadie captura muestra un mensaje claro en lugar del error técnico
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    errorFatal('Se ha producido un error inesperado. Inténtalo de nuevo más tarde.');
});
