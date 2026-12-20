<?php
/*
 * Tienda\Conexion
 *  La conexión PDO con la base de datos "proyecto" de la tienda (familias, productos, tiendas, stocks y
 *  usuarios) y la lectura de los secretos de claves.php (usuario de la base de datos, clave de los tokens
 *  JWT y claves de API). claves.php NO se sube al repositorio: se crea copiando claves.ejemplo.php.
 *
 *  Servidor, puerto y nombre de la base de datos: localhost, 3306 y proyecto, salvo que las variables de
 *  entorno DB_HOST, DB_PUERTO o DB_NOMBRE digan otra cosa (si tu XAMPP usa el 3307: DB_PUERTO=3307, o
 *  cambia aquí el valor por defecto).
 */
declare(strict_types=1);

namespace Tienda;

use PDO;

final class Conexion
{
    /** Los secretos de claves.php (se leen una sola vez). */
    public static function claves(): array
    {
        static $claves = null;
        if ($claves === null) {
            $fichero = __DIR__ . '/../claves.php';
            if (!is_file($fichero)) {
                throw new \RuntimeException('Falta claves.php: cópialo de claves.ejemplo.php y pon tus secretos');
            }
            $claves = require $fichero;
        }
        return $claves;
    }

    /** Conexión con la base de datos (errores como excepciones, filas como arrays asociativos). */
    public static function abrir(): PDO
    {
        $claves = self::claves();
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            getenv('DB_HOST') ?: 'localhost',
            getenv('DB_PUERTO') ?: '3306',
            getenv('DB_NOMBRE') ?: 'proyecto'
        );
        return new PDO($dsn, $claves['bd_usuario'], $claves['bd_clave'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,              // consultas preparadas "de verdad" (LIMIT ? con enteros)
        ]);
    }
}
