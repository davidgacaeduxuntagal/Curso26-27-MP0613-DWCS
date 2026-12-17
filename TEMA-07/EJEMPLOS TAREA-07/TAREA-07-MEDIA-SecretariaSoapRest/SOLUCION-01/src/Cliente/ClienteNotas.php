<?php
/*
 * src/Cliente/ClienteNotas.php — Lo que la web de las familias necesita de la secretaría. La web solo conoce esta
 * interfaz: no sabe si por debajo habla SOAP (ClienteSoap) o REST (ClienteRest).
 */
declare(strict_types=1);

namespace Secretaria\Cliente;

// interface ClienteNotas: login, alumnos y notas (todos lanzan ErrorCliente si algo falla)
interface ClienteNotas
{
    // public function login(string $usuario, string $clave): string -> el token
    public function login(string $usuario, string $clave): string;

    // public function alumnos(string $token): array -> Alumno[]
    public function alumnos(string $token): array;

    // public function notas(string $token, string $nia, int $evaluacion): array -> Nota[]
    public function notas(string $token, string $nia, int $evaluacion): array;

    // public function nombre(): string -> 'SOAP' o 'REST'
    public function nombre(): string;

    // public function ultimosMensajes(): array -> [petición, respuesta] de la última llamada, tal como viajaron
    public function ultimosMensajes(): array;
}
