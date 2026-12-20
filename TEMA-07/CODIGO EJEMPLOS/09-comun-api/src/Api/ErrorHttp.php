<?php
/*
 * Api\ErrorHttp
 *  Excepción que sabe convertirse en una respuesta de error con el formato estándar "Problem Details"
 *  (RFC 9457, antes RFC 7807): Content-Type application/problem+json y un objeto con type, title,
 *  status y detail, más los campos que quiera añadir la API (por ejemplo, la lista de errores de cada
 *  campo de un formulario). Cualquier parte de la API puede lanzarla; el Router la captura.
 */
declare(strict_types=1);

namespace Api;

final class ErrorHttp extends \RuntimeException
{
    /**
     * @param array<string, mixed>  $extra     campos adicionales del problema (errores, limite...)
     * @param array<string, string> $cabeceras cabeceras de la respuesta (Allow, Retry-After, WWW-Authenticate...)
     */
    public function __construct(
        public readonly int $estado,
        public readonly string $titulo,
        public readonly string $detalle = '',
        public readonly array $extra = [],
        public readonly array $cabeceras = [],
    ) {
        parent::__construct("$estado $titulo" . ($detalle === '' ? '' : ": $detalle"));
    }

    public function aRespuesta(): Respuesta
    {
        $problema = ['type' => 'about:blank', 'title' => $this->titulo, 'status' => $this->estado];
        if ($this->detalle !== '') {
            $problema['detail'] = $this->detalle;
        }
        $problema += $this->extra;
        $respuesta = Respuesta::json($problema, $this->estado, $this->cabeceras);
        return $respuesta->con('Content-Type', 'application/problem+json; charset=utf-8');
    }
}
