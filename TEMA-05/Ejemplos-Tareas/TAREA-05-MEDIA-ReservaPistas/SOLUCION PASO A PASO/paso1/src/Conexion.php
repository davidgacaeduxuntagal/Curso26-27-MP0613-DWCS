<?php
/*
 * Polideportivo\Conexion: clase ABSTRACTA (no se crean objetos Conexion) de la que heredan los repositorios.
 * Todos comparten UNA conexión PDO, guardada en un atributo static, que se crea la primera vez que se usa.
 */

// TODO: abstract class Conexion
    // TODO: private static ?PDO $pdo -> la conexión compartida (null hasta que alguien la necesita)
    // TODO: protected static function pdo(): PDO -> la crea la primera vez (excepciones, FETCH_ASSOC y preparadas reales)
