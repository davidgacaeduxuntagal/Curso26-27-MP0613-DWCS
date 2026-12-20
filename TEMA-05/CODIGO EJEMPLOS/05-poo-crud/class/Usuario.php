<?php
declare(strict_types=1);

/** Usuario — Tabla "usuarios": comprobar las credenciales. */
class Usuario extends Conexion
{
    // No hace falta escribir el constructor: si una clase hija no tiene, se usa el del padre.

    /** true si existe el usuario y la contraseña coincide con su hash (password_hash / password_verify). */
    public function isValido(string $usuario, string $pass): bool
    {
        $stmt = $this->conexion->prepare('SELECT pass FROM usuarios WHERE usuario = :u');
        $stmt->execute([':u' => $usuario]);
        $hash = $stmt->fetchColumn();
        return $hash !== false && password_verify($pass, $hash);
    }
}
