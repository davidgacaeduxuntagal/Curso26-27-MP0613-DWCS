<?php
/*
 * 05-busqueda-tienda/conexion.php
 * Conexión PDO con la base de datos de la tienda (usuario gestor / secreto). Si falla, lanza PDOException.
 * Servidor, puerto y base de datos se pueden cambiar con variables de entorno (DB_HOST, DB_PUERTO, DB_NOMBRE);
 * si no existen: localhost, 3306 y proyecto. (Si tu MariaDB usa el 3307, cambia aquí el valor por defecto.)
 */
declare(strict_types=1);

function conexion(): PDO
{
    static $pdo = null;               // una sola conexión por petición
    if ($pdo === null) {
        $host = getenv('DB_HOST') ?: 'localhost';
        $puerto = getenv('DB_PUERTO') ?: '3306';
        $nombre = getenv('DB_NOMBRE') ?: 'proyecto';
        $pdo = new PDO("mysql:host=$host;port=$puerto;dbname=$nombre;charset=utf8mb4", 'gestor', 'secreto', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
