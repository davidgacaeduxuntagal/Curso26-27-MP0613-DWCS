<?php
/*
 * QuizAula\Modelo\Profesor: un profesor de la tabla profesores. El hash de su contraseña es privado: desde fuera
 * solo se puede preguntar si una contraseña es correcta.
 */
declare(strict_types=1);

namespace QuizAula\Modelo;

use QuizAula\Conexion;

// final class Profesor extends Conexion
final class Profesor extends Conexion
{
    // constructor con promoción de propiedades readonly: id, usuario, nombre y hash (privado)
    public function __construct(
        public readonly int $id,
        public readonly string $usuario,
        public readonly string $nombre,
        private readonly string $hash,
    ) {
    }

    // public static function buscarPorUsuario(string $usuario): ?self -> consulta preparada; null si no existe
    public static function buscarPorUsuario(string $usuario): ?self
    {
        $consulta = self::pdo()->prepare('SELECT id, usuario, nombre, hash FROM profesores WHERE usuario = ?');
        $consulta->execute([$usuario]);
        $fila = $consulta->fetch();
        return $fila === false ? null : new self((int) $fila['id'], $fila['usuario'], $fila['nombre'], $fila['hash']);
    }

    // public static function buscar(int $id): ?self -> el profesor de la sesión
    public static function buscar(int $id): ?self
    {
        $consulta = self::pdo()->prepare('SELECT id, usuario, nombre, hash FROM profesores WHERE id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : new self((int) $fila['id'], $fila['usuario'], $fila['nombre'], $fila['hash']);
    }

    // public function claveCorrecta(string $clave): bool -> password_verify() con su hash
    public function claveCorrecta(string $clave): bool
    {
        return password_verify($clave, $this->hash);
    }
}
