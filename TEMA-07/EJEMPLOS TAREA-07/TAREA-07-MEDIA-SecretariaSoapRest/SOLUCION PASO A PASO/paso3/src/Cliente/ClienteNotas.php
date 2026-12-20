<?php
/*
 * src/Cliente/ClienteNotas.php — Lo que la web de las familias necesita de la secretaría. La web solo conoce esta
 * interfaz: no sabe si por debajo habla SOAP (ClienteSoap) o REST (ClienteRest).
 */

// TODO: interface ClienteNotas: login, alumnos y notas (todos lanzan ErrorCliente si algo falla)
    // TODO: public function login(string $usuario, string $clave): string -> el token
    // TODO: public function alumnos(string $token): array -> Alumno[]
    // TODO: public function notas(string $token, string $nia, int $evaluacion): array -> Nota[]
    // TODO: public function nombre(): string -> 'SOAP' o 'REST'
    // TODO: public function ultimosMensajes(): array -> [petición, respuesta] de la última llamada, tal como viajaron
