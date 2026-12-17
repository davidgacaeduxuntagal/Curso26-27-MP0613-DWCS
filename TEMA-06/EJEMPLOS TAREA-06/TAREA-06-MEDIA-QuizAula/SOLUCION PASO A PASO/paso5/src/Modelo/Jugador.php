<?php
/*
 * QuizAula\Modelo\Jugador: un alumno dentro de una partida (con su alias, sin contraseña). Sus reglas: el alias es
 * único en la partida y cada jugador responde una sola vez a cada pregunta, solo mientras está abierta. Las dos
 * "una sola vez" las garantiza un UNIQUE de la base de datos (error 1062), no una consulta previa.
 */
declare(strict_types=1);

namespace QuizAula\Modelo;

use LogicException;
use PDOException;
use QuizAula\Conexion;
use QuizAula\QuizException;

// final class Jugador extends Conexion
final class Jugador extends Conexion
{
    // constantes PUNTOS_ACIERTO = 100 y BONIFICACION = [50, 30, 10] (rapidez: los tres primeros en acertar cada pregunta)
    public const PUNTOS_ACIERTO = 100;
    public const BONIFICACION = [50, 30, 10];

    // constructor con promoción de propiedades readonly: id, partidaId y alias
    public function __construct(
        public readonly int $id,
        public readonly int $partidaId,
        public readonly string $alias,
    ) {
    }

    // public static function unirse(Partida $partida, string $alias): self -> INSERT; si el alias ya está en la partida (1062), QuizException
    public static function unirse(Partida $partida, string $alias): self
    {
        try {
            $consulta = self::pdo()->prepare('INSERT INTO jugadores (partida_id, alias) VALUES (?, ?)');
            $consulta->execute([$partida->id, $alias]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                throw new QuizException('Ese alias ya está en uso en esta partida: elige otro.');
            }
            throw $e;
        }
        return new self((int) self::pdo()->lastInsertId(), $partida->id, $alias);
    }

    // public static function buscar(int $id): ?self -> el jugador de la sesión
    public static function buscar(int $id): ?self
    {
        $consulta = self::pdo()->prepare('SELECT id, partida_id, alias FROM jugadores WHERE id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : new self((int) $fila['id'], (int) $fila['partida_id'], $fila['alias']);
    }

    // public function partida(): Partida -> su partida, leída otra vez de la base de datos (el profesor la puede haber cambiado)
    public function partida(): Partida
    {
        return Partida::buscar($this->partidaId) ?? throw new LogicException('Partida no encontrada');
    }

    // public function respuestaA(Pregunta $pregunta): ?array -> su respuesta a esa pregunta (['opcion' => 'b', 'puntos' => 150]) o null
    public function respuestaA(Pregunta $pregunta): ?array
    {
        $consulta = self::pdo()->prepare('SELECT opcion, puntos FROM respuestas WHERE jugador_id = ? AND pregunta_id = ?');
        $consulta->execute([$this->id, $pregunta->id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : ['opcion' => $fila['opcion'], 'puntos' => (int) $fila['puntos']];
    }

    // public function responder(int $numero, string $opcion): int -> reglas, puntos (acierto + bonificación por rapidez) e INSERT; devuelve los puntos
    public function responder(int $numero, string $opcion): int
    {
        $partida = $this->partida();
        // el número evita responder a la pregunta siguiente con un botón de la anterior (si el profesor ha avanzado)
        if ($partida->estado !== Estado::Abierta || $partida->numero !== $numero) {
            throw new QuizException('Esa pregunta no está abierta: ya no se admiten respuestas.');
        }
        $pregunta = $partida->pregunta();
        $puntos = 0;
        if ($opcion === $pregunta->correcta) {
            $puntos = self::PUNTOS_ACIERTO + (self::BONIFICACION[$this->aciertosAnteriores($pregunta)] ?? 0);
        }
        try {
            $consulta = self::pdo()->prepare('INSERT INTO respuestas (jugador_id, pregunta_id, opcion, puntos) VALUES (?, ?, ?, ?)');
            $consulta->execute([$this->id, $pregunta->id, $opcion, $puntos]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {     // UNIQUE (jugador_id, pregunta_id)
                throw new QuizException('Ya has respondido a esta pregunta.');
            }
            throw $e;
        }
        return $puntos;
    }

    // private function aciertosAnteriores(Pregunta $pregunta): int -> cuántos jugadores de la partida han acertado ya esa pregunta
    private function aciertosAnteriores(Pregunta $pregunta): int
    {
        $consulta = self::pdo()->prepare('SELECT COUNT(*) FROM respuestas r JOIN jugadores j ON j.id = r.jugador_id
            WHERE j.partida_id = ? AND r.pregunta_id = ? AND r.opcion = ?');
        $consulta->execute([$this->partidaId, $pregunta->id, $pregunta->correcta]);
        return (int) $consulta->fetchColumn();
    }
}
