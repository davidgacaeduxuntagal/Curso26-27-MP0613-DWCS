<?php
/*
 * >>> PASO 2 de 6: estructura del proyecto: arranque con Composer, clase abstracta Conexion, Equipo, Mensaje, Vista con Blade, plantilla común e inicio -> instalación <<<
 *
 * Clases\Conexion: clase ABSTRACTA (no se crean objetos Conexion) de la que heredan las clases que usan la
 * base de datos. Todos los objetos comparten una única conexión PDO (atributo static).
 */
namespace Clases;

use PDO;
use PDOException;

// abstract class Conexion: crea la conexión PDO la primera vez y la guarda en un atributo static
abstract class Conexion
{
    // constantes con los datos de conexión (usuario de sql/inventario.sql)
    private const HOST = 'localhost';
    private const BASE_DATOS = 'inventario';
    private const USUARIO = 'gestor';
    private const CLAVE = 'secreto';

    // protected static ?PDO $pdo -> la conexión, compartida por todos los objetos de las clases hijas
    protected static ?PDO $pdo = null;

    // __construct(): si todavía no hay conexión, la crea (con excepciones y FETCH_OBJ por defecto)
    public function __construct()
    {
        if (self::$pdo !== null) {
            return;
        }
        // el puerto se puede cambiar con la variable de entorno DB_PUERTO (p. ej. para probar con otro servidor)
        $puerto = getenv('DB_PUERTO') ?: '3306';
        $dsn = 'mysql:host=' . self::HOST . ";port=$puerto;dbname=" . self::BASE_DATOS . ';charset=utf8mb4';
        try {
            self::$pdo = new PDO($dsn, self::USUARIO, self::CLAVE, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,       // filas como objetos: $equipo->marca
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die('<h1>No se puede conectar con la base de datos</h1>'
                . '<p>Comprueba que MySQL está arrancado y que has ejecutado <code>sql/inventario.sql</code>.</p>');
        }
    }
}
