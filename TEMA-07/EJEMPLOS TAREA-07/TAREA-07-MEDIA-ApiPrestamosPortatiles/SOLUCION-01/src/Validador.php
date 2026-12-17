<?php
/*
 * Prestamos\Validador: reglas de validación reutilizables. Cada método recibe un valor que llega del cliente
 * (mixed: puede ser cualquier cosa), devuelve el valor limpio si es válido o null si no, y en ese caso apunta el
 * mensaje del campo. Al final, comprobar() lanza UN error con TODOS los campos que fallan:
 *   400 si son parámetros de la consulta (?page=abc), 422 si son campos del cuerpo JSON.
 */
declare(strict_types=1);

namespace Prestamos;

use Prestamos\Http\ErrorHttp;

// final class Validador: los errores encontrados (campo => mensaje)
final class Validador
{
    /** @var array<string, string> */
    private array $errores = [];

    // public function texto(mixed $valor, string $campo, int $min, int $max, string $mensaje, ?string $patron = null): ?string -> texto sin espacios a los lados, de $min a $max caracteres (mb_strlen) y, si se indica, que cumple el patrón
    public function texto(mixed $valor, string $campo, int $min, int $max, string $mensaje, ?string $patron = null): ?string
    {
        if (!is_string($valor)) {
            return $this->error($campo, $mensaje);
        }
        $valor = trim($valor);
        $largo = mb_strlen($valor);
        if ($largo < $min || $largo > $max || ($patron !== null && preg_match($patron, $valor) !== 1)) {
            return $this->error($campo, $mensaje);
        }
        return $valor;
    }

    // public function entero(mixed $valor, string $campo, int $min, int $max, string $mensaje): ?int -> entero entre $min y $max (de la consulta llega como texto "3"; del JSON, como número 3)
    public function entero(mixed $valor, string $campo, int $min, int $max, string $mensaje): ?int
    {
        // filter_var convertiría true en 1: solo se admiten números enteros y textos
        if (!is_int($valor) && !is_string($valor)) {
            return $this->error($campo, $mensaje);
        }
        $numero = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
        return $numero === false ? $this->error($campo, $mensaje) : $numero;
    }

    // public function opcion(mixed $valor, string $campo, array $opciones, string $mensaje): ?string -> el valor si está en la lista blanca
    public function opcion(mixed $valor, string $campo, array $opciones, string $mensaje): ?string
    {
        return is_string($valor) && in_array($valor, $opciones, true) ? $valor : $this->error($campo, $mensaje);
    }

    // public function fecha(mixed $valor, string $campo, string $mensaje): ?string -> fecha real con el formato aaaa-mm-dd (2027-02-30 no vale)
    public function fecha(mixed $valor, string $campo, string $mensaje): ?string
    {
        if (!is_string($valor) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor) !== 1) {
            return $this->error($campo, $mensaje);
        }
        // createFromFormat acepta el 30 de febrero (lo pasa a marzo): por eso se compara con el texto original
        $fecha = \DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
        return $fecha !== false && $fecha->format('Y-m-d') === $valor ? $valor : $this->error($campo, $mensaje);
    }

    // public function error(string $campo, string $mensaje): null -> apunta el error (solo el primero de cada campo) y devuelve null
    public function error(string $campo, string $mensaje): null
    {
        $this->errores[$campo] ??= $mensaje;
        return null;
    }

    // public function comprobar(int $estado, string $titulo): void -> si hay errores, lanza ErrorHttp con todos ellos en "errors"
    public function comprobar(int $estado, string $titulo): void
    {
        if ($this->errores !== []) {
            throw new ErrorHttp($estado, $titulo, 'Revisa los campos de "errors".', $this->errores);
        }
    }
}
