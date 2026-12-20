<?php
/*
 * Perdidos\Conserje: un conserje identificado (usuario y nombre) y el método que comprueba su contraseña
 * con password_verify() contra el hash guardado en la tabla conserjes (creado con password_hash()).
 */
// tipos estrictos, namespace Perdidos y las clases que se usan
declare(strict_types=1);

namespace Perdidos;

use PDO;

// final class Conserje: usuario y nombre (readonly)
final class Conserje
{
    // __construct(public readonly string $usuario, public readonly string $nombre)
    public function __construct(
        public readonly string $usuario,
        public readonly string $nombre,
    ) {
    }

    // public static function login(PDO $pdo, string $usuario, string $clave): ?self -> el conserje si la contraseña es correcta; si no, null
    public static function login(PDO $pdo, string $usuario, string $clave): ?self
    {
        $consulta = $pdo->prepare('SELECT usuario, nombre, hash FROM conserjes WHERE usuario = :usuario');
        $consulta->execute(['usuario' => $usuario]);
        $fila = $consulta->fetch();
        // usuario inexistente o contraseña incorrecta: el mismo resultado (no se dice cuál de las dos ha fallado)
        if ($fila === false || !password_verify($clave, $fila['hash'])) {
            return null;
        }
        return new self($fila['usuario'], $fila['nombre']);
    }
}
