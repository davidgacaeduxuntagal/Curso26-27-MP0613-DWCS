<?php
/*
 * Polideportivo\Repositorio\UsuarioRepositorio: todo el SQL de la tabla usuarios. Devuelve objetos Usuario.
 */
declare(strict_types=1);

namespace Polideportivo\Repositorio;

use Polideportivo\Conexion;
use Polideportivo\Modelo\Usuario;

// final class UsuarioRepositorio extends Conexion
final class UsuarioRepositorio extends Conexion
{
    // public static function buscarPorNombre(string $usuario): ?Usuario -> para el login (null si no existe)
    public static function buscarPorNombre(string $usuario): ?Usuario
    {
        $consulta = self::pdo()->prepare('SELECT id, usuario, nombre, hash, rol FROM usuarios WHERE usuario = ?');
        $consulta->execute([$usuario]);
        $fila = $consulta->fetch();
        return $fila === false ? null : Usuario::desdeFila($fila);
    }

    // public static function buscarPorId(int $id): ?Usuario -> el usuario de la sesión (null si ya no existe)
    public static function buscarPorId(int $id): ?Usuario
    {
        $consulta = self::pdo()->prepare('SELECT id, usuario, nombre, hash, rol FROM usuarios WHERE id = ?');
        $consulta->execute([$id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : Usuario::desdeFila($fila);
    }
}
