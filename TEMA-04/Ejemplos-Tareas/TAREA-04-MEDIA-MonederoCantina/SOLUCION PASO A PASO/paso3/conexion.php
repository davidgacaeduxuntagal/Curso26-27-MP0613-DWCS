<?php
/*
 * conexion.php — Conexión con la base de datos (PDO)
 *  Cada página hace $pdo = conectar(); y pasa $pdo a las funciones de monedero.php.
 */
declare(strict_types=1);

// incluir config.php
require_once __DIR__ . '/config.php';

// conectar(): PDO -> excepciones, fetch asociativo y preparadas reales; si falla, página de error SIN detalles técnicos
function conectar(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
    try {
        return new PDO($dsn, DB_USUARIO, DB_CLAVE, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,         // cualquier error lanza PDOException
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,    // fetch() devuelve arrays asociativos
            PDO::ATTR_EMULATE_PREPARES => false,                 // el servidor prepara de verdad las consultas
        ]);
    } catch (PDOException $e) {
        // el detalle técnico va al registro de errores de PHP; al usuario, solo un mensaje claro
        error_log('cantina: ' . $e->getMessage());
        http_response_code(503);
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Cantina</title>'
            . '<link rel="stylesheet" href="estilos.css"></head><body><main>'
            . '<p class="error">No se puede conectar con la base de datos. Comprueba que MySQL está en marcha'
            . ' y que has importado cantina.sql (si tu MySQL usa otro puerto, cámbialo en config.php).</p>'
            . '</main></body></html>';
        exit;
    }
}
