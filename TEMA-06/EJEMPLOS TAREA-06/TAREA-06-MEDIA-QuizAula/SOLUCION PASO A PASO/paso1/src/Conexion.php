<?php
/*
 * QuizAula\Conexion: la conexión PDO con la base de datos, una sola por petición. Las clases del modelo heredan de
 * ella y preparan sus consultas con self::pdo()->prepare(...).
 */

// TODO: abstract class Conexion
    // TODO: private static ?PDO $pdo -> la conexión compartida (null hasta que alguien la usa)
    // TODO: protected static function pdo(): PDO -> la crea la primera vez: DSN con puerto y utf8mb4, excepciones, FETCH_ASSOC y preparadas reales
