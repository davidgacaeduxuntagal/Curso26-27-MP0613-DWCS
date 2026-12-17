<?php
/*
 * Prestamos\Http\ErrorHttp: excepción que lleva el código HTTP del error. Cualquier parte de la API la lanza
 * (throw new ErrorHttp(404, ...)) y el controlador frontal la convierte en una respuesta application/problem+json.
 */
declare(strict_types=1);

namespace Prestamos\Http;

// final class ErrorHttp extends \RuntimeException: código, título, detalle, errores por campo y cabeceras extra (Allow, WWW-Authenticate...)
final class ErrorHttp extends \RuntimeException
{
    /**
     * @param array<string, string> $errores   un mensaje por cada campo o parámetro que no es válido
     * @param array<string, string> $cabeceras cabeceras que debe llevar la respuesta
     */
    public function __construct(
        public readonly int $estado,
        public readonly string $titulo,
        public readonly string $detalle = '',
        public readonly array $errores = [],
        public readonly array $cabeceras = [],
    ) {
        parent::__construct("$estado $titulo: $detalle");
    }

    // public function aRespuesta(): Respuesta -> la respuesta de error con el formato problem+json
    public function aRespuesta(): Respuesta
    {
        return Respuesta::problema($this->estado, $this->titulo, $this->detalle, $this->errores, $this->cabeceras);
    }
}
