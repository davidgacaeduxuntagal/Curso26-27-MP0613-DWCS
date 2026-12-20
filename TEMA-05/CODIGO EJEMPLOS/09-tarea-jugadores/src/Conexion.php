<?php
declare(strict_types=1);

namespace Clases;

use PDO;

/** Clase base de los modelos: una conexión PDO compartida, en $this->conexion. */
abstract class Conexion
{
    private static ?PDO $pdo = null;
    protected PDO $conexion;

    public function __construct()
    {
        if (self::$pdo === null) {
            // Si tu MySQL usa otro puerto (en algunos XAMPP es el 3307), cámbialo aquí
            $puerto = getenv('DB_PUERTO') ?: '3306';
            $host = getenv('DB_HOST') ?: 'localhost';
            self::$pdo = new PDO("mysql:host=$host;port=$puerto;dbname=practicaUnidad5;charset=utf8mb4", 'gestor', 'secreto', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            ]);
        }
        $this->conexion = self::$pdo;
    }
}
