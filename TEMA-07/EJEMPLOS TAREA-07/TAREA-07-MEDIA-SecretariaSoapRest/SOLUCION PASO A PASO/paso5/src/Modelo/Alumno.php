<?php
/*
 * src/Modelo/Alumno.php — Un alumno o alumna. Es el tipo complejo "Alumno" del WSDL y el objeto JSON de la API.
 *
 * Propiedades públicas y SIN constructor con parámetros: el SoapClient (classmap) crea el objeto sin llamar al
 * constructor y rellena las propiedades que se llaman igual que los campos del WSDL; json_encode() también usa
 * las propiedades públicas. Por eso no son readonly (solo se podrían rellenar desde dentro de la clase).
 */
declare(strict_types=1);

namespace Secretaria\Modelo;

// class Alumno: nia, nombre, apellidos y grupo
class Alumno
{
    public string $nia;
    public string $nombre;
    public string $apellidos;
    public string $grupo;

    // public static function desdeArray(array $datos): self -> desde una fila de la BD o un objeto JSON
    public static function desdeArray(array $datos): self
    {
        $alumno = new self();
        $alumno->nia = self::texto($datos['nia'] ?? '');
        $alumno->nombre = self::texto($datos['nombre'] ?? '');
        $alumno->apellidos = self::texto($datos['apellidos'] ?? '');
        $alumno->grupo = self::texto($datos['grupo'] ?? '');
        return $alumno;
    }

    private static function texto(mixed $valor): string
    {
        return is_scalar($valor) ? (string) $valor : '';      // un JSON malicioso podría traer arrays
    }

    // public function nombreCompleto(): string -> "Antía Barreiro Vilas"
    public function nombreCompleto(): string
    {
        return $this->nombre . ' ' . $this->apellidos;
    }
}
