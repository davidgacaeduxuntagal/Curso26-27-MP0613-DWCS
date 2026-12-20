<?php
/*
 * src/Usuario.php: un usuario de la aplicación (tabla usuarios) y las consultas para buscarlo.
 */
// final class Usuario extends Conexion: propiedades readonly id, usuario, nombre y rol (y el hash, privado)
declare(strict_types=1);

final class Usuario extends Conexion
{
    public function __construct(
        public readonly int $id,
        public readonly string $usuario,
        public readonly string $nombre,
        public readonly string $rol,
        private readonly string $hash,
    ) {
    }

    // public static buscarPorNombre(string $usuario): ?Usuario -> SELECT preparada por el nombre de usuario
    public static function buscarPorNombre(string $usuario): ?Usuario
    {
        $consulta = self::pdo()->prepare('SELECT id, usuario, nombre, hash, rol FROM usuarios WHERE usuario = ?');
        $consulta->execute([$usuario]);
        return self::desdeFila($consulta->fetch());
    }

    // public static buscarPorId(int $id): ?Usuario -> el de la sesión (se lee de la base de datos en cada petición)
    public static function buscarPorId(int $id): ?Usuario
    {
        $consulta = self::pdo()->prepare('SELECT id, usuario, nombre, hash, rol FROM usuarios WHERE id = ?');
        $consulta->execute([$id]);
        return self::desdeFila($consulta->fetch());
    }

    // private static desdeFila(array|false $fila): ?Usuario -> el objeto a partir de la fila (o null si no hay fila)
    private static function desdeFila(array|false $fila): ?Usuario
    {
        if ($fila === false) {
            return null;
        }
        return new Usuario((int) $fila['id'], $fila['usuario'], $fila['nombre'], $fila['rol'], $fila['hash']);
    }

    // public claveCorrecta(string $clave): bool -> password_verify con el hash guardado
    public function claveCorrecta(string $clave): bool
    {
        return password_verify($clave, $this->hash);
    }

    // public puedeEditar(): bool -> solo el rol encargado cambia las unidades; consulta solo mira
    public function puedeEditar(): bool
    {
        return $this->rol === 'encargado';
    }
}
