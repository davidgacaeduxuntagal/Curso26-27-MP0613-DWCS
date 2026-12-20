<?php
/*
 * ApiPrestamos: cliente de la API de préstamos con cURL. enviar() hace UNA petición y devuelve
 *     ['estado' => 201, 'cabeceras' => ['location' => '...', 'etag' => '...'], 'datos' => [...]]
 * con el código, las cabeceras (nombre en minúsculas) y el cuerpo JSON decodificado (también el de los errores
 * application/problem+json). Si no se puede conectar con la API, lanza RuntimeException.
 */
declare(strict_types=1);

// final class ApiPrestamos: URL base de la API (y, desde el paso del login, el token Bearer)
final class ApiPrestamos
{
    public function __construct(
        private readonly string $base,
        private readonly ?string $token = null,
    ) {
    }

    // public function enviar(string $metodo, string $ruta, ?array $json = null, array $cabeceras = []): array -> la petición con cURL: código, cabeceras y JSON de la respuesta
    public function enviar(string $metodo, string $ruta, ?array $json = null, array $cabeceras = []): array
    {
        $cabeceras[] = 'Accept: application/json';
        // el token, en la cabecera Authorization
        if ($this->token !== null) {
            $cabeceras[] = 'Authorization: Bearer ' . $this->token;
        }
        $recibidas = [];
        $curl = curl_init($this->base . $ruta);
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $metodo,
            CURLOPT_RETURNTRANSFER => true,          // curl_exec() devuelve el cuerpo en vez de escribirlo
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 10,
            // cURL llama a esta función con cada línea de cabecera de la respuesta
            CURLOPT_HEADERFUNCTION => function ($curl, string $linea) use (&$recibidas): int {
                $partes = explode(':', $linea, 2);
                if (count($partes) === 2) {
                    $recibidas[strtolower(trim($partes[0]))] = trim($partes[1]);
                }
                return strlen($linea);
            },
        ]);
        // el cuerpo, en JSON
        if ($json !== null) {
            $cabeceras[] = 'Content-Type: application/json';
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($json, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        }
        curl_setopt($curl, CURLOPT_HTTPHEADER, $cabeceras);

        $cuerpo = curl_exec($curl);
        if ($cuerpo === false) {
            throw new RuntimeException('Sin conexión con ' . $this->base . ': ' . curl_error($curl));
        }
        // (no hace falta curl_close(): desde PHP 8 no hace nada y en PHP 8.5 está obsoleta)
        return [
            'estado' => curl_getinfo($curl, CURLINFO_RESPONSE_CODE),
            'cabeceras' => $recibidas,
            'datos' => $cuerpo === '' ? null : json_decode((string) $cuerpo, true),
        ];
    }

    // public static function mensaje(array $respuesta): string -> el texto de un error de la API (detail o title de problem+json)
    public static function mensaje(array $respuesta): string
    {
        $problema = is_array($respuesta['datos']) ? $respuesta['datos'] : [];
        $texto = $problema['detail'] ?? $problema['title'] ?? 'La API ha respondido con un error';
        return is_string($texto) ? $texto . " (HTTP {$respuesta['estado']})" : "Error HTTP {$respuesta['estado']}";
    }
}
