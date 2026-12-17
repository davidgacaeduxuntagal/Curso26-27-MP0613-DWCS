<?php
/*
 * Prestamos\Datos\UsuarioRepositorio: el SQL de las tablas usuarios y tokens. De cada token solo se guarda su
 * hash SHA-256: si alguien roba una copia de la base de datos, no puede usar los tokens.
 */
declare(strict_types=1);

namespace Prestamos\Datos;

use PDO;

// final class UsuarioRepositorio: recibe la conexión PDO en el constructor
final class UsuarioRepositorio
{
    public function __construct(private readonly PDO $bd)
    {
    }

    // public function buscarPorNombre(string $usuario): ?array -> id, usuario, nombre, hash y rol, o null
    public function buscarPorNombre(string $usuario): ?array
    {
        $consulta = $this->bd->prepare('SELECT id, usuario, nombre, hash, rol FROM usuarios WHERE usuario = ?');
        $consulta->execute([$usuario]);
        return $consulta->fetch() ?: null;
    }

    // public function guardarToken(string $hash, int $usuarioId, int $caduca): void -> INSERT del token nuevo (y, de paso, DELETE de los caducados)
    public function guardarToken(string $hash, int $usuarioId, int $caduca): void
    {
        $this->bd->prepare('DELETE FROM tokens WHERE caduca < ?')->execute([time()]);
        $this->bd->prepare('INSERT INTO tokens (hash, usuario_id, caduca) VALUES (?, ?, ?)')
            ->execute([$hash, $usuarioId, $caduca]);
    }

    // public function buscarPorToken(string $hash): ?array -> el usuario del token (id, usuario, nombre, rol) y su caducidad, o null
    public function buscarPorToken(string $hash): ?array
    {
        $consulta = $this->bd->prepare('SELECT u.id, u.usuario, u.nombre, u.rol, t.caduca
                                        FROM tokens t JOIN usuarios u ON u.id = t.usuario_id
                                        WHERE t.hash = ?');
        $consulta->execute([$hash]);
        return $consulta->fetch() ?: null;
    }

    // public function borrarToken(string $hash): void -> DELETE del token (cerrar sesión)
    public function borrarToken(string $hash): void
    {
        $this->bd->prepare('DELETE FROM tokens WHERE hash = ?')->execute([$hash]);
    }
}
