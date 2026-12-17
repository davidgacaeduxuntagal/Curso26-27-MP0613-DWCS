<?php
/*
 * Polideportivo\Conexion: clase ABSTRACTA (no se crean objetos Conexion) de la que heredan los repositorios.
 * Todos comparten UNA conexión PDO, guardada en un atributo static, que se crea la primera vez que se usa.
 */
declare(strict_types=1);

namespace Polideportivo;

use PDO;

// abstract class Conexion
abstract class Conexion
{
    // private static ?PDO $pdo -> la conexión compartida (null hasta que alguien la necesita)
    private static ?PDO $pdo = null;

    // protected static function pdo(): PDO -> la crea la primera vez (excepciones, FETCH_ASSOC y preparadas reales)
    protected static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
            // si no se puede conectar, la PDOException llega al manejador de excepciones de arranque.php:
            // el usuario ve un mensaje claro y el detalle técnico queda en el registro de errores
            self::$pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,    // preparadas reales: los INT llegan como int
            ]);
        }
        return self::$pdo;
    }
}
