<?php
// conexion.php — Conexión con PDO controlando la excepción. Se incluye con require_once.
// Si falla, no se detiene el script: se anota el error en $error y $mensaje y la página lo muestra al final.

$error   = false;
$mensaje = '';

// Datos de conexión. getenv() lee una variable de entorno; si no existe, se usa el valor de la derecha de ?:
$host   = getenv('DB_HOST') ?: 'localhost';
$puerto = getenv('DB_PUERTO') ?: '3306';            // en algunos XAMPP el puerto es 3307
$db     = 'proyecto';
$user   = 'gestor';
$pass   = 'secreto';
$dsn    = "mysql:host=$host;port=$puerto;dbname=$db;charset=utf8mb4";

try {
    // Las opciones se pueden pasar en el cuarto parámetro del constructor
    $conProyecto = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $ex) {
    $error   = true;
    // En un servidor en producción el detalle técnico se guardaría con error_log() y el usuario solo vería
    // un mensaje genérico; aquí lo mostramos porque estamos aprendiendo.
    $mensaje = 'No se ha podido conectar con la base de datos: ' . $ex->getMessage();
    $conProyecto = null;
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
