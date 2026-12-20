<?php
/*
 * Prestamos\Validador: reglas de validación reutilizables. Cada método recibe un valor que llega del cliente
 * (mixed: puede ser cualquier cosa), devuelve el valor limpio si es válido o null si no, y en ese caso apunta el
 * mensaje del campo. Al final, comprobar() lanza UN error con TODOS los campos que fallan:
 *   400 si son parámetros de la consulta (?page=abc), 422 si son campos del cuerpo JSON.
 */

// TODO: final class Validador: los errores encontrados (campo => mensaje)
    // TODO: public function texto(mixed $valor, string $campo, int $min, int $max, string $mensaje, ?string $patron = null): ?string -> texto sin espacios a los lados, de $min a $max caracteres (mb_strlen) y, si se indica, que cumple el patrón
    // TODO: public function entero(mixed $valor, string $campo, int $min, int $max, string $mensaje): ?int -> entero entre $min y $max (de la consulta llega como texto "3"; del JSON, como número 3)
    // TODO: public function opcion(mixed $valor, string $campo, array $opciones, string $mensaje): ?string -> el valor si está en la lista blanca
    // TODO: public function fecha(mixed $valor, string $campo, string $mensaje): ?string -> fecha real con el formato aaaa-mm-dd (2027-02-30 no vale)
    // TODO: public function error(string $campo, string $mensaje): null -> apunta el error (solo el primero de cada campo) y devuelve null
    // TODO: public function comprobar(int $estado, string $titulo): void -> si hay errores, lanza ErrorHttp con todos ellos en "errors"
