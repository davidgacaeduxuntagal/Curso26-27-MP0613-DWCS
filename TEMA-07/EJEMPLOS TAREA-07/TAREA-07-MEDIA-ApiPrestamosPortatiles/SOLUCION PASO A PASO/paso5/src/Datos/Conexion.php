<?php
/*
 * Prestamos\Datos\Conexion: abre la base de datos SQLite (pdo_sqlite). Si el fichero no existe, lo crea con el
 * script SQL de datos/ (tablas y datos de prueba): la API funciona sin instalar nada más.
 */
declare(strict_types=1);

namespace Prestamos\Datos;

use PDO;

// final class Conexion
final class Conexion
{
    // public static function abrir(string $fichero, string $script): PDO -> abre el SQLite con excepciones y FETCH_ASSOC; si es nuevo, ejecuta el script (y si falla, lo borra)
    public static function abrir(string $fichero, string $script): PDO
    {
        $nueva = !is_file($fichero);
        if ($nueva && !is_dir(dirname($fichero))) {
            mkdir(dirname($fichero), 0777, true);
        }
        $pdo = new PDO('sqlite:' . $fichero, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 5,                    // si otra petición está escribiendo, esperar hasta 5 s
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');        // en SQLite las claves ajenas se activan en cada conexión
        if ($nueva) {
            try {
                $pdo->exec('BEGIN');
                $pdo->exec((string) file_get_contents($script));     // exec() admite varias sentencias en SQLite
                $pdo->exec('COMMIT');
            } catch (\Throwable $e) {
                $pdo = null;                           // cerrar el fichero para poder borrarlo
                unlink($fichero);
                throw $e;
            }
        }
        return $pdo;
    }
}
