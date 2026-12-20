<?php
/*
 * Prestamos\Http\Respuesta: una respuesta HTTP como objeto (código, cabeceras y cuerpo). Los controladores la
 * construyen y el controlador frontal la envía al final con enviar(). Así se puede ver entera en el depurador
 * antes de que salga nada.
 */
declare(strict_types=1);

namespace Prestamos\Http;

// final class Respuesta: estado, cabeceras y cuerpo (readonly)
final class Respuesta
{
    /** @param array<string, string> $cabeceras */
    public function __construct(
        public readonly int $estado = 200,
        public readonly array $cabeceras = [],
        public readonly string $cuerpo = '',
    ) {
    }

    // public static function json(mixed $datos, int $estado = 200, array $cabeceras = []): self -> cuerpo JSON legible (con sangría y tildes sin escapar)
    public static function json(mixed $datos, int $estado = 200, array $cabeceras = []): self
    {
        $opciones = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE;
        $texto = json_encode($datos, $opciones | JSON_THROW_ON_ERROR);
        return new self($estado, $cabeceras + ['Content-Type' => 'application/json; charset=utf-8'], $texto . "\n");
    }

    // public static function problema(int $estado, string $titulo, string $detalle = '', array $errores = [], array $cabeceras = []): self -> error application/problem+json (RFC 9457): type, title, status, detail y errors
    public static function problema(int $estado, string $titulo, string $detalle = '', array $errores = [],
                                    array $cabeceras = []): self
    {
        $problema = ['type' => 'about:blank', 'title' => $titulo, 'status' => $estado];
        if ($detalle !== '') {
            $problema['detail'] = $detalle;
        }
        if ($errores !== []) {
            $problema['errors'] = $errores;
        }
        return self::json($problema, $estado, ['Content-Type' => 'application/problem+json; charset=utf-8'] + $cabeceras);
    }

    // public static function vacia(int $estado = 204, array $cabeceras = []): self -> respuesta sin cuerpo (204 al borrar, 304 si no ha cambiado)
    public static function vacia(int $estado = 204, array $cabeceras = []): self
    {
        return new self($estado, $cabeceras, '');
    }

    // public static function recurso(Peticion $peticion, array $datos, int $estado = 200, array $cabeceras = []): self -> un recurso con su ETag; 304 sin cuerpo si el cliente ya tiene esa versión (If-None-Match)
    public static function recurso(Peticion $peticion, array $datos, int $estado = 200, array $cabeceras = []): self
    {
        $etag = self::etag($datos);
        // no-cache NO es "no guardar": el cliente puede guardarlo, pero debe preguntar (If-None-Match) antes de usarlo
        $cabeceras += ['ETag' => $etag, 'Cache-Control' => 'private, no-cache'];
        if ($peticion->metodo === 'GET' && $peticion->etagCoincide('If-None-Match', $etag)) {
            return self::vacia(304, $cabeceras);
        }
        return self::json($datos, $estado, $cabeceras);
    }

    // public static function etag(array $datos): string -> "huella" de la versión del recurso, entre comillas: cambia en cuanto cambia cualquier dato
    public static function etag(array $datos): string
    {
        return '"' . substr(hash('sha256', json_encode($datos, JSON_THROW_ON_ERROR)), 0, 20) . '"';
    }

    // public function enviar(): void -> código, cabeceras y cuerpo (solo en el servidor web y antes de cualquier otra salida)
    public function enviar(): void
    {
        http_response_code($this->estado);
        if ($this->cuerpo === '') {
            ini_set('default_mimetype', '');        // sin cuerpo (204, 304), PHP no debe añadir Content-Type: text/html
        }
        header('X-Content-Type-Options: nosniff');  // el navegador no debe "adivinar" otro tipo (p. ej. HTML)
        foreach ($this->cabeceras as $nombre => $valor) {
            header("$nombre: $valor");
        }
        echo $this->cuerpo;
    }
}
