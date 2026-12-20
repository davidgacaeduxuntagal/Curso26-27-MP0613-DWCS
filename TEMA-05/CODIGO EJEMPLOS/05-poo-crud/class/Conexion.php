<?php
declare(strict_types=1);

/**
 * Conexion — Clase base de los modelos: guarda los datos de conexión y ofrece la conexión PDO en el atributo
 * protegido $conexion, que heredan Usuario, Familia y Producto.
 *
 * Todas las instancias comparten UNA sola conexión (atributo estático): crear diez objetos no abre diez
 * conexiones con la base de datos.
 */
class Conexion
{
    private const HOST = 'localhost';
    private const DB = 'proyecto';
    private const USER = 'gestor';
    private const PASS = 'secreto';

    private static ?PDO $pdo = null;      // la conexión compartida
    protected PDO $conexion;              // lo que usan las clases hijas

    public function __construct()
    {
        $this->conexion = self::crearConexion();
    }

    public static function crearConexion(): PDO
    {
        if (self::$pdo === null) {
            // Si tu MySQL usa otro puerto (en algunos XAMPP es el 3307), cámbialo aquí
            $puerto = getenv('DB_PUERTO') ?: '3306';
            $dsn = 'mysql:host=' . self::HOST . ";port=$puerto;dbname=" . self::DB . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, self::USER, self::PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,      // los errores lanzan PDOException
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            ]);
        }
        return self::$pdo;
    }
}
