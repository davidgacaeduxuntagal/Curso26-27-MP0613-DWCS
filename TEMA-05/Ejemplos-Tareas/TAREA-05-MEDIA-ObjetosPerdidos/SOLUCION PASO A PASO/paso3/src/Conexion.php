<?php
/*
 * Perdidos\Conexion: UNA conexión PDO para toda la petición. Se crea la primera vez que alguien la pide
 * (Conexion::pdo()) y se guarda en un atributo static; las demás veces se devuelve la misma.
 */
// tipos estrictos, namespace Perdidos y las clases que se usan
declare(strict_types=1);

namespace Perdidos;

use PDO;

// final class Conexion: solo métodos static (no se crean objetos Conexion)
final class Conexion
{
    // private static ?PDO $pdo -> la conexión compartida (null hasta que se pide por primera vez)
    private static ?PDO $pdo = null;

    // public static function pdo(): PDO -> crea la conexión si no existe (excepciones, FETCH_ASSOC, preparadas reales) y la devuelve
    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            // DB_HOST, DB_PUERTO... son constantes globales de config.php: dentro de un namespace, PHP las busca
            // primero en Perdidos\ y, si no están, en el espacio global
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PUERTO, DB_NOMBRE);
            // si no se puede conectar, la PDOException llega al manejador de arranque.php (sin datos técnicos)
            self::$pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }
}
