<?php
/*
 * QuizAula\Modelo\Jugador: un alumno dentro de una partida (con su alias, sin contraseña). Sus reglas: el alias es
 * único en la partida y cada jugador responde una sola vez a cada pregunta, solo mientras está abierta. Las dos
 * "una sola vez" las garantiza un UNIQUE de la base de datos (error 1062), no una consulta previa.
 */

// TODO: final class Jugador extends Conexion
    // TODO: constantes PUNTOS_ACIERTO = 100 y BONIFICACION = [50, 30, 10] (rapidez: los tres primeros en acertar cada pregunta)
    // TODO: constructor con promoción de propiedades readonly: id, partidaId y alias
    // TODO: public static function unirse(Partida $partida, string $alias): self -> INSERT; si el alias ya está en la partida (1062), QuizException
    // TODO: public static function buscar(int $id): ?self -> el jugador de la sesión
    // TODO: public function partida(): Partida -> su partida, leída otra vez de la base de datos (el profesor la puede haber cambiado)
    // TODO: public function respuestaA(Pregunta $pregunta): ?array -> su respuesta a esa pregunta (['opcion' => 'b', 'puntos' => 150]) o null
    // TODO: public function responder(int $numero, string $opcion): int -> reglas, puntos (acierto + bonificación por rapidez) e INSERT; devuelve los puntos
    // TODO: private function aciertosAnteriores(Pregunta $pregunta): int -> cuántos jugadores de la partida han acertado ya esa pregunta
