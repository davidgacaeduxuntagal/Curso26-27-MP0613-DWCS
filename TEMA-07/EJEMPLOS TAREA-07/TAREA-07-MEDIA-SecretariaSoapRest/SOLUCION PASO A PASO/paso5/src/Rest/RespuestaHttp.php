<?php
/*
 * src/Rest/RespuestaHttp.php — Una respuesta HTTP preparada pero todavía NO enviada (código, cabeceras y cuerpo).
 * Así ApiRest no escribe nada por su cuenta: public/index.php la envía con enviar() y el cliente local de las
 * pruebas (ClienteRestLocal) la lee sin que pase por la red.
 */
declare(strict_types=1);

namespace Secretaria\Rest;

// final class RespuestaHttp: estado, cuerpo y cabeceras (readonly)
final class RespuestaHttp
{
    public function __construct(
        public readonly int $estado,
        public readonly string $cuerpo,
        public readonly array $cabeceras = [],
    ) {
    }

    // public static function json(int $estado, mixed $datos, array $cabeceras = []): self -> application/json
    public static function json(int $estado, mixed $datos, array $cabeceras = []): self
    {
        $json = json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        return new self($estado, $json, ['Content-Type' => 'application/json; charset=utf-8'] + $cabeceras);
    }

    // public static function problema(int $estado, string $titulo, string $detalle, ...): self -> application/problem+json
    public static function problema(int $estado, string $titulo, string $detalle, array $extra = [], array $cabeceras = []): self
    {
        $problema = ['type' => 'about:blank', 'title' => $titulo, 'status' => $estado, 'detail' => $detalle] + $extra;
        $json = json_encode($problema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        return new self($estado, $json, ['Content-Type' => 'application/problem+json; charset=utf-8'] + $cabeceras);
    }

    // public function enviar(): void -> http_response_code, header() de cada cabecera y echo del cuerpo
    public function enviar(): void
    {
        http_response_code($this->estado);
        foreach ($this->cabeceras as $nombre => $valor) {
            header("$nombre: $valor");
        }
        echo $this->cuerpo;
    }
}
