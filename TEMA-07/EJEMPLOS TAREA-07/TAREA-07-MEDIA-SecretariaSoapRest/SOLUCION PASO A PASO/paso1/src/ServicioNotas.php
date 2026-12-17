<?php
/*
 * src/ServicioNotas.php — La CAPA DE SERVICIO: las reglas y todo el SQL. No sabe nada de SOAP ni de REST:
 * recibe datos de PHP, devuelve objetos del modelo y, si algo no se puede hacer, lanza ErrorServicio.
 * La publican dos "envoltorios": Soap\FachadaSoap y Rest\ApiRest.
 */

// TODO: final class ServicioNotas: recibe la conexión PDO en el constructor
    // TODO: public function login(string $usuario, string $clave): string -> un token nuevo (Autenticacion si no es correcto)
    // TODO: private function familiaDelToken(string $token): int -> id de la familia (Autenticacion si no vale o ha caducado)
    // TODO: public function alumnos(string $token): array -> los Alumno de la familia, ordenados por apellidos y nombre
    // TODO: public function notas(string $token, string $nia, int $evaluacion): array -> las Nota (Validacion, Permiso, NoEncontrado)
