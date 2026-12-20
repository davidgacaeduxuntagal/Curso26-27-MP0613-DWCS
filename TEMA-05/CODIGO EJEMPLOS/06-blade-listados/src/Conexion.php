<?php
declare(strict_types=1);

namespace Clases;

use PDO;                 // sin este use, PHP buscaría la clase Clases\PDO (o habría que escribir \PDO)

/** Clase base de los modelos: conexión PDO compartida en $this->conexion. */
class Conexion
{
    private static ?PDO $pdo = null;
    protected PDO $conexion;

    public function __construct()
    {
        if (self::$pdo === null) {
            // Si tu MySQL usa otro puerto (en algunos XAMPP es el 3307), cámbialo aquí
            $puerto = getenv('DB_PUERTO') ?: '3306';
            self::$pdo = new PDO("mysql:host=localhost;port=$puerto;dbname=proyecto;charset=utf8mb4",
                'gestor', 'secreto', [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                ]);
        }
        $this->conexion = self::$pdo;
    }
}
