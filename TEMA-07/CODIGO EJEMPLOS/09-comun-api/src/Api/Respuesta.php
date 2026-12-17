<?php
/*
 * Api\Respuesta
 *  Una respuesta HTTP como objeto: código de estado, cabeceras y cuerpo. La API la construye y, al final,
 *  enviar() la manda al navegador o al cliente (http_response_code + header + echo). En la terminal se
 *  puede inspeccionar sin enviarla: así se prueba la API paso a paso con el depurador.
 *  Es inmutable: con() devuelve una copia con una cabecera más (como PSR-7).
 */
declare(strict_types=1);

namespace Api;

final class Respuesta
{
    /** Textos oficiales de los códigos que usan los ejemplos (RFC 9110 y otras). */
    public const TEXTOS = [
        200 => 'OK', 201 => 'Created', 202 => 'Accepted', 204 => 'No Content',
        301 => 'Moved Permanently', 304 => 'Not Modified',
        400 => 'Bad Request', 401 => 'Unauthorized', 403 => 'Forbidden', 404 => 'Not Found',
        405 => 'Method Not Allowed', 406 => 'Not Acceptable', 409 => 'Conflict', 410 => 'Gone',
        412 => 'Precondition Failed', 415 => 'Unsupported Media Type', 422 => 'Unprocessable Content',
        428 => 'Precondition Required', 429 => 'Too Many Requests',
        500 => 'Internal Server Error', 503 => 'Service Unavailable',
    ];

    /** @param array<string, string> $cabeceras */
    public function __construct(
        public readonly int $estado = 200,
        public readonly array $cabeceras = [],
        public readonly string $cuerpo = '',
    ) {
    }

    /** Respuesta JSON (con tildes y barras sin escapar, como la escribiría una persona). */
    public static function json(mixed $datos, int $estado = 200, array $cabeceras = []): self
    {
        $texto = json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
        return new self($estado, ['Content-Type' => 'application/json; charset=utf-8'] + $cabeceras, $texto);
    }

    /** Respuesta sin cuerpo: 204 después de borrar, 304 si no ha cambiado... */
    public static function vacia(int $estado = 204, array $cabeceras = []): self
    {
        return new self($estado, $cabeceras, '');
    }

    /** Copia de la respuesta con una cabecera añadida o cambiada. */
    public function con(string $nombre, string $valor): self
    {
        return new self($this->estado, [$nombre => $valor] + $this->cabeceras, $this->cuerpo);
    }

    /** Valor de una cabecera sin distinguir mayúsculas (null si no está). */
    public function cabecera(string $nombre): ?string
    {
        foreach ($this->cabeceras as $clave => $valor) {
            if (strcasecmp($clave, $nombre) === 0) {
                return $valor;
            }
        }
        return null;
    }

    /** El cuerpo JSON decodificado (null si no hay cuerpo). */
    public function datos(): mixed
    {
        return $this->cuerpo === '' ? null : json_decode($this->cuerpo, true, 512, JSON_THROW_ON_ERROR);
    }

    /** Envía la respuesta: SOLO en un servidor web y antes de cualquier otra salida. */
    public function enviar(): void
    {
        http_response_code($this->estado);
        if ($this->cuerpo === '') {
            ini_set('default_mimetype', '');                    // sin cuerpo, PHP no debe añadir Content-Type: text/html
        }
        foreach ($this->cabeceras as $nombre => $valor) {
            header("$nombre: $valor");
        }
        echo $this->cuerpo;
    }

    /** La respuesta como el texto que viaja por la red. */
    public function __toString(): string
    {
        $texto = "HTTP/1.1 {$this->estado} " . (self::TEXTOS[$this->estado] ?? '') . "\r\n";
        foreach ($this->cabeceras as $nombre => $valor) {
            $texto .= "$nombre: $valor\r\n";
        }
        return $texto . "\r\n" . $this->cuerpo;
    }
}
