<?php
/*
 * QuizAula\Modelo\Pregunta: una pregunta de un cuestionario, con sus cuatro opciones (a, b, c, d) y la correcta.
 */
declare(strict_types=1);

namespace QuizAula\Modelo;

use QuizAula\Conexion;

// final class Pregunta extends Conexion
final class Pregunta extends Conexion
{
    // constante OPCIONES = ['a', 'b', 'c', 'd'] (las únicas respuestas válidas)
    public const OPCIONES = ['a', 'b', 'c', 'd'];

    // constructor con promoción de propiedades readonly: id, numero, enunciado, opciones (letra => texto) y correcta
    public function __construct(
        public readonly int $id,
        public readonly int $numero,
        public readonly string $enunciado,
        public readonly array $opciones,
        public readonly string $correcta,
    ) {
    }

    // public static function buscar(int $cuestionarioId, int $numero): ?self -> la pregunta con ese número del cuestionario
    public static function buscar(int $cuestionarioId, int $numero): ?self
    {
        $consulta = self::pdo()->prepare('SELECT id, numero, enunciado, opcion_a, opcion_b, opcion_c, opcion_d, correcta
            FROM preguntas WHERE cuestionario_id = ? AND numero = ?');
        $consulta->execute([$cuestionarioId, $numero]);
        $fila = $consulta->fetch();
        if ($fila === false) {
            return null;
        }
        $opciones = [];
        foreach (self::OPCIONES as $letra) {
            $opciones[$letra] = $fila["opcion_$letra"];
        }
        return new self((int) $fila['id'], (int) $fila['numero'], $fila['enunciado'], $opciones, $fila['correcta']);
    }

    // public function texto(string $opcion): string -> la opción con su letra: "B. count()"
    public function texto(string $opcion): string
    {
        return strtoupper($opcion) . '. ' . ($this->opciones[$opcion] ?? '');
    }
}
