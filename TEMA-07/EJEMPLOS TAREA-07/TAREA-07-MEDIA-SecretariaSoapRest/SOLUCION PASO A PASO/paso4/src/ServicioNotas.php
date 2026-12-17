<?php
/*
 * src/ServicioNotas.php — La CAPA DE SERVICIO: las reglas y todo el SQL. No sabe nada de SOAP ni de REST:
 * recibe datos de PHP, devuelve objetos del modelo y, si algo no se puede hacer, lanza ErrorServicio.
 * La publican dos "envoltorios": Soap\FachadaSoap y Rest\ApiRest.
 */
declare(strict_types=1);

namespace Secretaria;

use PDO;
use Secretaria\Modelo\Alumno;
use Secretaria\Modelo\Nota;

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

    // private function familiaDelToken(string $token): int -> id de la familia (Autenticacion si no vale o ha caducado)
    private function familiaDelToken(string $token): int
    {
        $consulta = $this->pdo->prepare('SELECT familia_id FROM tokens WHERE hash = ? AND caduca > NOW()');
        $consulta->execute([hash('sha256', $token)]);
        $familia = $consulta->fetchColumn();
        if ($familia === false) {
            throw new ErrorServicio(TipoError::Autenticacion, 'El token no es válido o ha caducado: vuelve a iniciar sesión.');
        }
        return (int) $familia;
    }

    // public function alumnos(string $token): array -> los Alumno de la familia, ordenados por apellidos y nombre
    /** @return Alumno[] */
    public function alumnos(string $token): array
    {
        $familia = $this->familiaDelToken($token);
        $consulta = $this->pdo->prepare(
            'SELECT a.nia, a.nombre, a.apellidos, a.grupo
               FROM alumnos a JOIN familia_alumno fa ON fa.nia = a.nia
              WHERE fa.familia_id = ?
              ORDER BY a.apellidos, a.nombre'
        );
        $consulta->execute([$familia]);
        return array_map([Alumno::class, 'desdeArray'], $consulta->fetchAll());
    }

    // public function notas(string $token, string $nia, int $evaluacion): array -> las Nota (Validacion, Permiso, NoEncontrado)
    /** @return Nota[] */
    public function notas(string $token, string $nia, int $evaluacion): array
    {
        $familia = $this->familiaDelToken($token);
        if (preg_match('/^\d{8}$/', $nia) !== 1) {
            throw new ErrorServicio(TipoError::Validacion, 'El NIA debe tener 8 cifras.');
        }
        // Mismo mensaje si el alumno existe pero es de otra familia o si no existe: no damos pistas
        $esSuyo = $this->pdo->prepare('SELECT COUNT(*) FROM familia_alumno WHERE familia_id = ? AND nia = ?');
        $esSuyo->execute([$familia, $nia]);
        if ((int) $esSuyo->fetchColumn() === 0) {
            throw new ErrorServicio(TipoError::Permiso, 'No puedes consultar las notas de ese alumno.');
        }
        $existe = $this->pdo->prepare('SELECT COUNT(*) FROM evaluaciones WHERE numero = ?');
        $existe->execute([$evaluacion]);
        if ((int) $existe->fetchColumn() === 0) {
            throw new ErrorServicio(TipoError::NoEncontrado, "No existe la evaluación $evaluacion.");
        }
        $consulta = $this->pdo->prepare(
            'SELECT n.modulo, m.nombre AS nombreModulo, n.nota
               FROM notas n JOIN modulos m ON m.codigo = n.modulo
              WHERE n.nia = ? AND n.evaluacion = ?
              ORDER BY n.modulo'
        );
        $consulta->execute([$nia, $evaluacion]);
        return array_map([Nota::class, 'desdeArray'], $consulta->fetchAll());
    }
}
