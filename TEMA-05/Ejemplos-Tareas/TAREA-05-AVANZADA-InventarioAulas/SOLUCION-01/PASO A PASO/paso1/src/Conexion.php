<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * Clases\Conexion: clase ABSTRACTA (no se crean objetos Conexion) de la que heredan las clases que usan la
 * base de datos. Todos los objetos comparten una única conexión PDO (atributo static).
 */

// TODO: abstract class Conexion: crea la conexión PDO la primera vez y la guarda en un atributo static
    // TODO: constantes con los datos de conexión (usuario de sql/inventario.sql)
    // TODO: protected static ?PDO $pdo -> la conexión, compartida por todos los objetos de las clases hijas
    // TODO: __construct(): si todavía no hay conexión, la crea (con excepciones y FETCH_OBJ por defecto)
