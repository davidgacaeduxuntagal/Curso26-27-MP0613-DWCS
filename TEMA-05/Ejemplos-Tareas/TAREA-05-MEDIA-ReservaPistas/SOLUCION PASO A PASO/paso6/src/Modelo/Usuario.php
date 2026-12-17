<?php
/*
 * Polideportivo\Modelo\Usuario: una persona que puede entrar en la aplicación (un vecino o el administrador).
 */
declare(strict_types=1);

namespace Polideportivo\Modelo;

// final class Usuario
final class Usuario
{
    // constructor (readonly): id, usuario, nombre, hash (el de password_hash) y rol ('vecino' o 'admin')
    public function __construct(
        public readonly int $id,
        public readonly string $usuario,
        public readonly string $nombre,
        public readonly string $hash,
        public readonly string $rol,
    ) {
    }

    // public static function desdeFila(array $fila): self -> crea el usuario con una fila de la tabla usuarios
    public static function desdeFila(array $fila): self
    {
        return new self((int) $fila['id'], $fila['usuario'], $fila['nombre'], $fila['hash'], $fila['rol']);
    }

    // public function claveCorrecta(string $clave): bool -> password_verify() de la clave con el hash guardado
    public function claveCorrecta(string $clave): bool
    {
        return password_verify($clave, $this->hash);
    }

    // public function esAdmin(): bool
    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }
}
