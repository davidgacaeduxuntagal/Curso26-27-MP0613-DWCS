<?php
/*
 * src/Modelo/Nota.php — La nota de un módulo en una evaluación. Es el tipo complejo "Nota" del WSDL y el objeto
 * JSON de la API (mismas reglas que Alumno: propiedades públicas, sin constructor con parámetros).
 */
declare(strict_types=1);

namespace Secretaria\Modelo;

// class Nota: modulo (código), nombreModulo y nota (1 a 10)
class Nota
{
    public string $modulo;
    public string $nombreModulo;
    public int $nota;

    // public static function desdeArray(array $datos): self -> desde una fila de la BD o un objeto JSON
    public static function desdeArray(array $datos): self
    {
        $nota = new self();
        $nota->modulo = is_scalar($datos['modulo'] ?? null) ? (string) $datos['modulo'] : '';
        $nota->nombreModulo = is_scalar($datos['nombreModulo'] ?? null) ? (string) $datos['nombreModulo'] : '';
        $nota->nota = (int) filter_var($datos['nota'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['default' => 0]]);
        return $nota;
    }

    // public function aprobada(): bool -> 5 o más
    public function aprobada(): bool
    {
        return $this->nota >= 5;
    }

    // public static function media(array $notas): ?float -> media de una lista de Nota (null si está vacía)
    public static function media(array $notas): ?float
    {
        if ($notas === []) {
            return null;
        }
        return array_sum(array_map(fn(Nota $n) => $n->nota, $notas)) / count($notas);
    }
}
