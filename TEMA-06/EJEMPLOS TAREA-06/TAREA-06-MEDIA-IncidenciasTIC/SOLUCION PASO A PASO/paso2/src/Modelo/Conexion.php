<?php
/*
 * src/Modelo/Conexion.php: la conexión PDO, una sola por petición. Las clases con SQL heredan de ella.
 */
// abstract class Conexion: una única conexión PDO en un atributo static (como en la tienda de los apuntes)
declare(strict_types=1);

namespace Tic\Modelo;

use PDO;
use PDOException;
use RuntimeException;

abstract class Conexion
{
    private static ?PDO $pdo = null;

    // protected static pdo(): PDO -> crea la conexión la primera vez (excepciones, FETCH_ASSOC, preparadas reales)
    protected static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PUERTO . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
            try {
                self::$pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                // el detalle (usuario, puerto...) solo en el registro de errores, nunca en la página ni en la respuesta AJAX
                error_log('Conexión con la base de datos: ' . $e->getMessage());
                throw new RuntimeException('No se puede conectar con la base de datos.');
            }
        }
        return self::$pdo;
    }
}
