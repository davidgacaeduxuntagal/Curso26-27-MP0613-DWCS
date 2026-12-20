<?php
/*
 * conexion.php — Conexión con la base de datos (PDO)
 */
declare(strict_types=1);

// incluir config.php (datos de conexión)
require_once __DIR__ . '/config.php';

// conectar(): PDO -> DSN con charset utf8mb4 y las tres opciones (excepciones, fetch asociativo, preparadas reales); si falla lanza PDOException, que captura index.php
function conectar(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
    return new PDO($dsn, DB_USUARIO, DB_CLAVE, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,         // cualquier error lanza una PDOException
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,    // cada fila es un array asociativo: $fila['nombre']
        PDO::ATTR_EMULATE_PREPARES => false,                 // el servidor prepara de verdad las consultas
    ]);
}
