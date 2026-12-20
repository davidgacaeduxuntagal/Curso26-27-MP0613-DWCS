<?php
/*
 * Api\ErrorApi
 *  Excepción del CLIENTE: la API ha respondido con un error (4xx o 5xx) o no se ha podido conectar
 *  (estado 0). Guarda el "problema" (el JSON application/problem+json) para poder enseñar al usuario el
 *  motivo y, por ejemplo, marcar los campos con error de un formulario.
 */
declare(strict_types=1);

namespace Api;

final class ErrorApi extends \RuntimeException
{
    /** @param array<string, mixed> $problema */
    public function __construct(
        public readonly int $estado,
        string $mensaje,
        public readonly array $problema = [],
        public readonly ?Respuesta $respuesta = null,
    ) {
        parent::__construct($mensaje);
    }

    /** Errores por campo (si la API los ha enviado en "errores"). */
    public function errores(): array
    {
        return is_array($this->problema['errores'] ?? null) ? $this->problema['errores'] : [];
    }
}
