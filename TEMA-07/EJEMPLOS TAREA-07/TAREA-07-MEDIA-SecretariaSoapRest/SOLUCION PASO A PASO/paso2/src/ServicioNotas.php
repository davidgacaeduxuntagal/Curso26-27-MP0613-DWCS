<?php
/*
 * src/ServicioNotas.php — La CAPA DE SERVICIO: las reglas y todo el SQL. No sabe nada de SOAP ni de REST:
 * recibe datos de PHP, devuelve objetos del modelo y, si algo no se puede hacer, lanza ErrorServicio.
 * La publican dos "envoltorios": Soap\FachadaSoap y Rest\ApiRest.
 */
declare(strict_types=1);

namespace Secretaria;

use PDO;

// final class ServicioNotas: recibe la conexión PDO en el constructor
final class ServicioNotas
{
    public function __construct(private PDO $pdo)
    {
    }

    // public function login(string $usuario, string $clave): string -> un token nuevo (Autenticacion si no es correcto)
    public function login(string $usuario, string $clave): string
    {
        $consulta = $this->pdo->prepare('SELECT id, hash FROM familias WHERE usuario = ?');
        $consulta->execute([$usuario]);
        $familia = $consulta->fetch();
        if ($familia === false || !password_verify($clave, $familia['hash'])) {
            throw new ErrorServicio(TipoError::Autenticacion, 'Usuario o contraseña incorrectos.');
        }
        // El token es aleatorio (64 caracteres hexadecimales). En la BD se guarda su SHA-256: si alguien
        // consigue una copia de la tabla, no puede usar los tokens.
        $token = bin2hex(random_bytes(32));
        $this->pdo->exec('DELETE FROM tokens WHERE caduca < NOW()');               // limpiar los caducados
        $guardar = $this->pdo->prepare('INSERT INTO tokens (hash, familia_id, caduca) VALUES (?, ?, NOW() + INTERVAL ? MINUTE)');
        $guardar->execute([hash('sha256', $token), $familia['id'], TOKEN_MINUTOS]);
        return $token;
    }

    // TODO: private function familiaDelToken(string $token): int -> id de la familia (Autenticacion si no vale o ha caducado)

    // TODO: public function alumnos(string $token): array -> los Alumno de la familia, ordenados por apellidos y nombre

    // TODO: public function notas(string $token, string $nia, int $evaluacion): array -> las Nota (Validacion, Permiso, NoEncontrado)
}
