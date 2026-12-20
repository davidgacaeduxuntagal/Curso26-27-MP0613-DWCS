<?php
/*
 * QuizAula\Conexion: la conexión PDO con la base de datos, una sola por petición. Las clases del modelo heredan de
 * ella y preparan sus consultas con self::pdo()->prepare(...).
 */
declare(strict_types=1);

namespace QuizAula;

use PDO;

// abstract class Conexion
abstract class Conexion
{
    // private static ?PDO $pdo -> la conexión compartida (null hasta que alguien la usa)
    private static ?PDO $pdo = null;

    // protected static function pdo(): PDO -> la crea la primera vez: DSN con puerto y utf8mb4, excepciones, FETCH_ASSOC y preparadas reales
    protected static function pdo(): PDO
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
