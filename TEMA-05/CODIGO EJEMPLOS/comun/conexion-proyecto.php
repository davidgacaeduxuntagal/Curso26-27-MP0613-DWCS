<?php
/*
 * conexion-proyecto.php — Funciones comunes de los ejemplos de autenticación, cookies y sesiones.
 *
 * - conectar(): conexión PDO a la base de datos "proyecto" (usuario gestor / secreto).
 * - pedirCredenciales(): envía el código 401 para que el navegador pida usuario y contraseña (HTTP Basic).
 * - credencialesValidas(): comprueba usuario y contraseña con la tabla "usuarios" (password_verify).
 * - e(): escapa un texto para mostrarlo en HTML.
 *
 * Si tu MySQL / MariaDB no usa el puerto 3306 (en algunos XAMPP es el 3307), cámbialo en DB_PUERTO.
 */
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NOMBRE = 'proyecto';
const DB_USUARIO = 'gestor';
const DB_CLAVE = 'secreto';
define('DB_PUERTO', getenv('DB_PUERTO') ?: '3306');

function conectar(): PDO
{
    static $pdo = null;                    // una sola conexión por petición
    if ($pdo === null) {
        $dsn = 'mysql:host=' . (getenv('DB_HOST') ?: DB_HOST) . ';port=' . DB_PUERTO
            . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $ex) {
            error_log('Error de conexión: ' . $ex->getMessage());   // el detalle, al registro del servidor
            http_response_code(500);
            exit('No se puede conectar con la base de datos.');       // al usuario, un mensaje claro
        }
    }
    return $pdo;
}

function pedirCredenciales(string $mensaje = 'Usuario no reconocido'): never
{
    header('WWW-Authenticate: Basic realm="Contenido restringido", charset="UTF-8"');
    http_response_code(401);               // equivale a header('HTTP/1.1 401 Unauthorized')
    exit($mensaje);                        // solo se ve si el usuario pulsa "Cancelar"
}

function credencialesValidas(string $usuario, string $clave): bool
{
    $stmt = conectar()->prepare('SELECT pass FROM usuarios WHERE usuario = :u');
    $stmt->execute([':u' => $usuario]);
    $hash = $stmt->fetchColumn();          // false si el usuario no existe
    return $hash !== false && password_verify($clave, $hash);
}

function e(string|int|float|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
