<?php
declare(strict_types=1);

namespace Clases;

/** Tabla "usuarios": comprobar las credenciales con password_verify(). */
class Usuario extends Conexion
{
    public function isValido(string $usuario, string $pass): bool
    {
        $stmt = $this->conexion->prepare('SELECT pass FROM usuarios WHERE usuario = :u');
        $stmt->execute([':u' => $usuario]);
        $hash = $stmt->fetchColumn();
        return $hash !== false && password_verify($pass, $hash);
    }
}
