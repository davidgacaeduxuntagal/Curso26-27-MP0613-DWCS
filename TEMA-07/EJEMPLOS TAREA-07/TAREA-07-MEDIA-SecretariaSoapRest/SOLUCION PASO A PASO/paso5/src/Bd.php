<?php
/*
 * src/Bd.php — La conexión con la base de datos t07_secretaria
 */
declare(strict_types=1);

namespace Secretaria;

use PDO;

// abstract class Bd: una única conexión PDO por petición, guardada en un atributo static
abstract class Bd
{
    private static ?PDO $pdo = null;

    // public static function pdo(): PDO -> crea la conexión la primera vez (excepciones, FETCH_ASSOC, preparadas reales)
    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$pdo;
    }
}
