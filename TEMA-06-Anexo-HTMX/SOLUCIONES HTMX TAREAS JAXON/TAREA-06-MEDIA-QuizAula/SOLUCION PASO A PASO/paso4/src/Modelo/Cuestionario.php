<?php
/*
 * QuizAula\Modelo\Cuestionario: un cuestionario de un profesor, con el número de preguntas que tiene.
 */
declare(strict_types=1);

namespace QuizAula\Modelo;

use QuizAula\Conexion;

// final class Cuestionario extends Conexion
final class Cuestionario extends Conexion
{
    // constructor con promoción de propiedades readonly: id, titulo y preguntas (cuántas tiene)
    public function __construct(
        public readonly int $id,
        public readonly string $titulo,
        public readonly int $preguntas,
    ) {
    }

    // CONSULTA: los cuestionarios de un profesor con su número de preguntas (LEFT JOIN y GROUP BY)
    private const CONSULTA = 'SELECT c.id, c.titulo, COUNT(p.id) AS preguntas
        FROM cuestionarios c LEFT JOIN preguntas p ON p.cuestionario_id = c.id
        WHERE c.profesor_id = :profesor';

    // public static function delProfesor(int $profesorId): array -> sus cuestionarios (Cuestionario[])
    public static function delProfesor(int $profesorId): array
    {
        $consulta = self::pdo()->prepare(self::CONSULTA . ' GROUP BY c.id, c.titulo ORDER BY c.id');
        $consulta->execute(['profesor' => $profesorId]);
        return array_map(fn(array $fila) => new self((int) $fila['id'], $fila['titulo'], (int) $fila['preguntas']),
            $consulta->fetchAll());
    }

    // public static function buscarDelProfesor(int $id, int $profesorId): ?self -> null si no existe o si es de OTRO profesor
    public static function buscarDelProfesor(int $id, int $profesorId): ?self
    {
        $consulta = self::pdo()->prepare(self::CONSULTA . ' AND c.id = :id GROUP BY c.id, c.titulo');
        $consulta->execute(['profesor' => $profesorId, 'id' => $id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : new self((int) $fila['id'], $fila['titulo'], (int) $fila['preguntas']);
    }
}
