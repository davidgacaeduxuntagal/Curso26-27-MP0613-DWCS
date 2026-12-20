<?php
/*
 * 05-fetch-json-tienda/conexion.php
 * Conexión PDO a la base de datos "proyecto" de la tienda (usuario gestor / secreto).
 * Si falla, PDO lanza una PDOException: la captura quien llama (index.php o productos.php).
 */
declare(strict_types=1);

function conectar(): PDO
{
    static $pdo = null;                        // se crea una sola vez por petición
    if ($pdo === null) {
        // Si tu MySQL / MariaDB está en otro equipo o usa otro puerto (en algunos XAMPP es el 3307), cámbialo aquí
        $host = getenv('DB_HOST') ?: 'localhost';
        $puerto = getenv('DB_PUERTO') ?: '3306';
        $base = getenv('DB_NOMBRE') ?: 'proyecto';
        $pdo = new PDO("mysql:host=$host;port=$puerto;dbname=$base;charset=utf8mb4", 'gestor', 'secreto', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
