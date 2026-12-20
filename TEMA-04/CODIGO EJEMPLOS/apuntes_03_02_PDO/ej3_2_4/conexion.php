<?php
// conexion.php — Conexión a la base de datos "proyecto" con PDO. Se incluye con require_once.

// Datos de conexión. getenv() lee una variable de entorno; si no existe, se usa el valor de la derecha de ?:
$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = getenv('DB_PUERTO') ?: '3306';            // en algunos XAMPP el puerto es 3307
$db     = 'proyecto';
$user   = 'gestor';
$pass   = 'secreto';
$dsn    = "mysql:host=$host;port=$puerto;dbname=$db;charset=utf8mb4";

try {
    $conProyecto = new PDO($dsn, $user, $pass);
    // Desde PHP 8.0 este ya es el modo por defecto; lo dejamos escrito para que se vea
    $conProyecto->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . htmlspecialchars($e->getMessage()));
}

// Escapa un valor para mostrarlo dentro del HTML (evita ataques XSS)
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Enlace para volver al formulario inicial
function pintarBoton(): void
{
    echo "<a href='" . e($_SERVER['PHP_SELF']) . "' class='btn btn-success mb-2'>Consultar otro artículo</a>";
}
