<?php
// conexion.php — Conexión a la base de datos "proyecto" con MySQLi. Se incluye con require_once.

// Datos de conexión. getenv() lee una variable de entorno; si no existe, se usa el valor de la derecha de ?:
$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = (int) (getenv('DB_PUERTO') ?: 3306);      // en algunos XAMPP el puerto es 3307

// Desde PHP 8.1 mysqli lanza mysqli_sql_exception cuando algo falla (lo dejamos explícito)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conProyecto = new mysqli($host, 'gestor', 'secreto', 'proyecto', $puerto);
    $conProyecto->set_charset('utf8mb4');            // misma codificación que la base de datos
} catch (mysqli_sql_exception $e) {
    // die() detiene la ejecución del script
    die('Error de conexión (' . $e->getCode() . '): ' . htmlspecialchars($e->getMessage()));
}

function cerrarConexion(mysqli $conexion): void
{
    $conexion->close();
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
