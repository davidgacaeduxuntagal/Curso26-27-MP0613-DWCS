<?php
/*
 * 11-eventos-cabeceras/conexion.php
 * Conexión PDO con la base de datos "proyecto" de la tienda (usuario gestor / secreto).
 * El servidor, el puerto y el nombre de la base de datos se pueden cambiar con variables de entorno
 * (DB_HOST, DB_PUERTO, DB_NOMBRE); si no existen se usan localhost, 3306 y proyecto.
 * Si tu MySQL / MariaDB usa otro puerto (en algunos XAMPP es el 3307), cámbialo aquí o arranca el servidor con
 *     DB_PUERTO=3307 php -S localhost:8000        (en PowerShell: $env:DB_PUERTO="3307"; php -S localhost:8000)
 */
declare(strict_types=1);

function conexion(): PDO
{
    static $pdo = null;              // una sola conexión por petición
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
