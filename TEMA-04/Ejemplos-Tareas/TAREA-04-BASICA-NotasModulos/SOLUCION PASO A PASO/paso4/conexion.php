<?php
/*
 * conexion.php — Conexión con la base de datos usando la extensión mysqli (interfaz orientada a objetos)
 */
declare(strict_types=1);

// incluir config.php (datos de conexión)
require_once __DIR__ . '/config.php';

// función conectar(): mysqli -> errores como excepciones, new mysqli(...) y juego de caracteres utf8mb4
function conectar(): mysqli
{
    // Cualquier error de mysqli (conexión o consulta) lanza una mysqli_sql_exception. Desde PHP 8.1 es el
    // comportamiento por defecto, pero se escribe para que quede claro y funcione igual en cualquier versión.
    // Así no hace falta comprobar $bd->connect_error ni el valor devuelto por cada método.
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // servidor, usuario, contraseña, base de datos y puerto (el puerto es un entero: de ahí el (int))
    $bd = new mysqli(DB_HOST, DB_USUARIO, DB_CLAVE, DB_NOMBRE, (int) DB_PUERTO);

    // juego de caracteres de la conexión: sin esto, las tildes y las eñes pueden llegar mal
    $bd->set_charset('utf8mb4');
    return $bd;
}
