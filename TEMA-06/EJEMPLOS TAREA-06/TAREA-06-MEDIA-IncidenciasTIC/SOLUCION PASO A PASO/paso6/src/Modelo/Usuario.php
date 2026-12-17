<?php
/*
 * src/Modelo/Usuario.php: un usuario de la aplicación (profesorado o coordinación TIC) y sus consultas.
 */
// final class Usuario extends Conexion: id, usuario, nombre y rol (readonly) y el hash de la contraseña
declare(strict_types=1);

namespace Tic\Modelo;

final class Usuario extends Conexion
{
    public const COORDINACION = 'coordinacion';

    public function __construct(
        public readonly int $id,
        public readonly string $usuario,
        public readonly string $nombre,
        public readonly string $rol,
        private readonly string $hash,
    ) {
    }

    // private static desdeFila(array $fila): self -> el objeto a partir de una fila de la tabla usuarios
    private static function desdeFila(array $fila): self
    {
        return new self((int) $fila['id'], $fila['usuario'], $fila['nombre'], $fila['rol'], $fila['hash']);
    }

    // public static buscarPorNombre(string $usuario): ?self -> para el login (consulta preparada)
    public static function buscarPorNombre(string $usuario): ?self
    {
        $consulta = self::pdo()->prepare('SELECT * FROM usuarios WHERE usuario = ?');
        $consulta->execute([$usuario]);
        $fila = $consulta->fetch();
        return $fila === false ? null : self::desdeFila($fila);
    }

    // public static buscarPorId(int $id): ?self -> el usuario de la sesión
    public static function buscarPorId(int $id): ?self
    {
        $consulta = self::pdo()->prepare('SELECT * FROM usuarios WHERE id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : self::desdeFila($fila);
    }

    // public claveCorrecta(string $clave): bool -> password_verify con el hash guardado
    public function claveCorrecta(string $clave): bool
    {
        return password_verify($clave, $this->hash);
    }

    // public esCoordinacion(): bool
    public function esCoordinacion(): bool
    {
        return $this->rol === self::COORDINACION;
    }

    // public nombreRol(): string -> "coordinación TIC" o "profesorado"
    public function nombreRol(): string
    {
        return $this->esCoordinacion() ? 'coordinación TIC' : 'profesorado';
    }

    // public puedeBorrar(array $incidencia): bool -> la coordinación, siempre; el profesorado, solo las suyas y abiertas
    public function puedeBorrar(array $incidencia): bool
    {
        return $this->esCoordinacion()
            || ((int) $incidencia['usuario_id'] === $this->id && $incidencia['estado'] === Estado::Abierta->value);
    }
}
