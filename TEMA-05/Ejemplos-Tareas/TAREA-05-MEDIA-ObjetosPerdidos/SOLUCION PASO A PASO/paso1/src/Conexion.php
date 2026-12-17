<?php
/*
 * Perdidos\Conexion: UNA conexión PDO para toda la petición. Se crea la primera vez que alguien la pide
 * (Conexion::pdo()) y se guarda en un atributo static; las demás veces se devuelve la misma.
 */
// TODO: tipos estrictos, namespace Perdidos y las clases que se usan

// TODO: final class Conexion: solo métodos static (no se crean objetos Conexion)
    // TODO: private static ?PDO $pdo -> la conexión compartida (null hasta que se pide por primera vez)
    // TODO: public static function pdo(): PDO -> crea la conexión si no existe (excepciones, FETCH_ASSOC, preparadas reales) y la devuelve
