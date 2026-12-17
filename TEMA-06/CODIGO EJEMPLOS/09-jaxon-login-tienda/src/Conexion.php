<?php
declare(strict_types=1);

namespace Clases;

use PDO;                 // sin este use, PHP buscaría la clase Clases\PDO

/** Clase base de los modelos: conexión PDO compartida en $this->conexion. Si falla, lanza PDOException. */
class Conexion
{
    private static ?PDO $pdo = null;
    protected PDO $conexion;

    public function __construct()
    {
        if (self::$pdo === null) {
            // Si tu MySQL / MariaDB está en otro equipo o usa otro puerto (en algunos XAMPP es el 3307), cámbialo aquí
            $host = getenv('DB_HOST') ?: 'localhost';
            $puerto = getenv('DB_PUERTO') ?: '3306';
            $base = getenv('DB_NOMBRE') ?: 'proyecto';
            self::$pdo = new PDO("mysql:host=$host;port=$puerto;dbname=$base;charset=utf8mb4", 'gestor', 'secreto', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            ]);
        }
        $this->conexion = self::$pdo;
    }
}
