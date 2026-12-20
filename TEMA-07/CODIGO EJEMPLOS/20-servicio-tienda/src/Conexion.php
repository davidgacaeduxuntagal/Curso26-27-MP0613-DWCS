<?php
/*
 * src/Conexion.php — Conexión PDO a la base de datos "proyecto" de la tienda (usuario gestor / secreto).
 * Una sola conexión por petición (se guarda en una propiedad estática). Si falla, la excepción PDOException sube
 * a quien la usa: en un servicio web la convierte en una SoapFault (ver Operaciones).
 * Si tu MySQL / MariaDB no usa el puerto 3306 (en algunos XAMPP es el 3307), cámbialo en PUERTO.
 */
declare(strict_types=1);

namespace Clases;

use PDO;

class Conexion
{
    private const BASE_DATOS = 'proyecto';
    private const USUARIO = 'gestor';
    private const CLAVE = 'secreto';
    private const PUERTO = '3306';

    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . (getenv('DB_HOST') ?: 'localhost') . ';port=' . (getenv('DB_PUERTO') ?: self::PUERTO)
                . ';dbname=' . (getenv('DB_NOMBRE') ?: self::BASE_DATOS) . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, self::USUARIO, self::CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$pdo;
    }
}
