<?php
/*
 * src/Cliente/ClienteRest.php — ClienteNotas por REST: peticiones HTTP con cURL a /api/v1, el token en la cabecera
 * Authorization: Bearer, respuestas JSON que se convierten en objetos Alumno y Nota, y los problem+json en
 * ErrorCliente.
 */
declare(strict_types=1);

namespace Secretaria\Cliente;

use Secretaria\Modelo\Alumno;
use Secretaria\Modelo\Nota;

// class ClienteRest implements ClienteNotas: recibe la URL base de la API (http://.../api/v1)
class ClienteRest implements ClienteNotas
{
    private string $ultimaPeticion = '';
    private string $ultimaRespuesta = '';

    public function __construct(private string $urlBase)
    {
    }

    // login, alumnos y notas: método + ruta + token → JSON → objetos del modelo
    public function login(string $usuario, string $clave): string
    {
        $datos = $this->pedir('POST', '/tokens', null, ['usuario' => $usuario, 'clave' => $clave]);
        return is_string($datos['token'] ?? null) ? $datos['token'] : '';
    }

    public function alumnos(string $token): array
    {
        $datos = $this->pedir('GET', '/alumnos', $token);
        return array_map([Alumno::class, 'desdeArray'], array_filter($datos, 'is_array'));
    }

    public function notas(string $token, string $nia, int $evaluacion): array
    {
        $ruta = '/alumnos/' . rawurlencode($nia) . '/notas?' . http_build_query(['evaluacion' => $evaluacion]);
        $datos = $this->pedir('GET', $ruta, $token);
        $notas = is_array($datos['notas'] ?? null) ? $datos['notas'] : [];
        return array_map([Nota::class, 'desdeArray'], array_filter($notas, 'is_array'));
    }

    public function nombre(): string
    {
        return 'REST';
    }

    public function ultimosMensajes(): array
    {
        return [$this->ultimaPeticion, $this->ultimaRespuesta];
    }

    // private function pedir(...): array -> envía, guarda los mensajes, decodifica el JSON y si el estado es >= 400 lanza ErrorCliente
    private function pedir(string $metodo, string $ruta, ?string $token, ?array $json = null): array
    {
        $cuerpo = $json === null ? '' : json_encode($json, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        [$estado, $respuesta] = $this->enviar($metodo, $ruta, $token, $cuerpo);
        $this->ultimaPeticion = "$metodo /api/v1$ruta" . ($cuerpo === '' ? '' : "\n\n$cuerpo");
        $this->ultimaRespuesta = "HTTP $estado\n\n$respuesta";
        $datos = json_decode($respuesta, true);
        if (!is_array($datos) || $estado >= 500) {
            throw new ErrorCliente(ErrorCliente::SIN_SERVICIO);
        }
        if ($estado >= 400) {
            $detalle = is_string($datos['detail'] ?? null) ? $datos['detail'] : 'No se ha podido hacer la consulta.';
            throw new ErrorCliente($detalle, $estado === 401);
        }
        return $datos;
    }

    // protected function enviar(...): array -> [código de estado, cuerpo] con cURL (ClienteRestLocal la cambia)
    protected function enviar(string $metodo, string $ruta, ?string $token, string $cuerpo): array
    {
        $cabeceras = ['Accept: application/json'];
        if ($token !== null) {
            $cabeceras[] = 'Authorization: Bearer ' . $token;
        }
        $curl = curl_init($this->urlBase . $ruta);
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $metodo,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 5,
        ]);
        if ($cuerpo !== '') {
            $cabeceras[] = 'Content-Type: application/json';
            curl_setopt($curl, CURLOPT_POSTFIELDS, $cuerpo);
        }
        curl_setopt($curl, CURLOPT_HTTPHEADER, $cabeceras);
        $respuesta = curl_exec($curl);
        if ($respuesta === false) {                          // no hay conexión, tiempo agotado...
            error_log('Cliente REST: ' . curl_error($curl));
            throw new ErrorCliente(ErrorCliente::SIN_SERVICIO);
        }
        // Desde PHP 8.0 no hace falta curl_close(): se libera solo (en PHP 8.5 curl_close() está obsoleta)
        return [(int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE), (string) $respuesta];
    }
}
