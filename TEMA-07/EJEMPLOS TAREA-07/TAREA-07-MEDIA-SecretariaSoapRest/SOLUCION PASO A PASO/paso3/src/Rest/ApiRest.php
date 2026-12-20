<?php
/*
 * src/Rest/ApiRest.php — La API REST /api/v1: busca la ruta, llama a ServicioNotas y devuelve una RespuestaHttp
 * (JSON, o application/problem+json si hay un error).
 *
 *   POST /api/v1/tokens                            {"usuario": "...", "clave": "..."} → 201 {"token": ...}
 *   GET  /api/v1/alumnos                           Authorization: Bearer <token> → 200 [Alumno...]
 *   GET  /api/v1/alumnos/{nia}/notas?evaluacion=2  Authorization: Bearer <token> → 200 {"notas": [Nota...]}
 */
declare(strict_types=1);

namespace Secretaria\Rest;

use JsonException;
use Secretaria\ErrorServicio;
use Secretaria\ServicioNotas;
use Secretaria\TipoError;
use Throwable;

// final class ApiRest: tabla de rutas y un método privado por ruta
final class ApiRest
{
    /** [método HTTP, expresión regular de la ruta (sin /api/v1), método de esta clase que la atiende] */
    private const RUTAS = [
        ['POST', '#^/tokens$#', 'crearToken'],
        // rutas que necesitan el token: GET /alumnos y GET /alumnos/{nia}/notas
        ['GET', '#^/alumnos$#', 'listarAlumnos'],
        ['GET', '#^/alumnos/(?P<nia>\d{8})/notas$#', 'verNotas'],
    ];

    public function __construct(private ServicioNotas $servicio)
    {
    }

    // public function atender(método, ruta, consulta, autorización, cuerpo): RespuestaHttp -> 404, 405 + Allow, errores → problem+json
    public function atender(string $metodo, string $ruta, array $consulta, string $autorizacion, string $cuerpo): RespuestaHttp
    {
        try {
            $permitidos = [];
            foreach (self::RUTAS as [$metodoRuta, $patron, $accion]) {
                if (preg_match($patron, $ruta, $partes) === 1) {
                    $permitidos[] = $metodoRuta;
                    if ($metodoRuta === $metodo) {
                        return $this->$accion($partes, $consulta, $autorizacion, $cuerpo);
                    }
                }
            }
            if ($permitidos === []) {
                return RespuestaHttp::problema(404, 'No encontrado', "No existe la ruta /api/v1$ruta");
            }
            return RespuestaHttp::problema(405, 'Método no permitido', "$metodo no se admite en /api/v1$ruta", [],
                ['Allow' => implode(', ', $permitidos)]);
        } catch (ErrorServicio $e) {
            // El mismo error de la capa de servicio, contado "en HTTP": código de estado + problem+json
            $cabeceras = $e->tipo === TipoError::Autenticacion ? ['WWW-Authenticate' => 'Bearer realm="secretaria"'] : [];
            return RespuestaHttp::problema($e->tipo->estadoHttp(), $e->tipo->titulo(), $e->getMessage(), [], $cabeceras);
        } catch (Throwable $e) {
            error_log('API de la secretaría: ' . $e);           // el detalle, solo en el registro del servidor
            return RespuestaHttp::problema(500, 'Error interno', 'Inténtalo más tarde.');
        }
    }

    // private function crearToken(...): RespuestaHttp -> POST /tokens: 400 si el JSON está mal, 422 si faltan campos, 201
    private function crearToken(array $partes, array $consulta, string $autorizacion, string $cuerpo): RespuestaHttp
    {
        try {
            $datos = json_decode($cuerpo, true, 8, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $datos = null;
        }
        if (!is_array($datos)) {
            return RespuestaHttp::problema(400, 'JSON mal formado', 'Envía un objeto JSON: {"usuario": "...", "clave": "..."}');
        }
        $errores = [];
        foreach (['usuario', 'clave'] as $campo) {
            if (!is_string($datos[$campo] ?? null) || trim($datos[$campo]) === '') {
                $errores[$campo] = 'Obligatorio: un texto';
            }
        }
        if ($errores !== []) {
            return RespuestaHttp::problema(422, 'Datos no válidos', 'Revisa los campos de errors.', ['errors' => $errores]);
        }
        $token = $this->servicio->login(trim($datos['usuario']), $datos['clave']);
        return RespuestaHttp::json(201, ['token' => $token, 'tipo' => 'Bearer', 'caduca_en' => TOKEN_MINUTOS * 60]);
    }

    // private function tokenBearer(string $autorizacion): string -> el token de "Bearer xxx" (Autenticacion si falta)
    private function tokenBearer(string $autorizacion): string
    {
        if (preg_match('/^Bearer\s+(\S+)$/i', trim($autorizacion), $partes) !== 1) {
            throw new ErrorServicio(TipoError::Autenticacion, 'Falta el token: envía la cabecera Authorization: Bearer <token>.');
        }
        return $partes[1];
    }

    // private function listarAlumnos(...): RespuestaHttp -> GET /alumnos: los hijos de la familia del token
    private function listarAlumnos(array $partes, array $consulta, string $autorizacion, string $cuerpo): RespuestaHttp
    {
        $alumnos = $this->servicio->alumnos($this->tokenBearer($autorizacion));
        return RespuestaHttp::json(200, $alumnos);
    }

    // private function verNotas(...): RespuestaHttp -> GET /alumnos/{nia}/notas?evaluacion=N (422 si evaluacion no es un entero)
    private function verNotas(array $partes, array $consulta, string $autorizacion, string $cuerpo): RespuestaHttp
    {
        $token = $this->tokenBearer($autorizacion);
        $evaluacion = $consulta['evaluacion'] ?? null;                        // puede llegar como array: ?evaluacion[]=2
        $numero = is_string($evaluacion) ? filter_var($evaluacion, FILTER_VALIDATE_INT) : false;
        if ($numero === false) {
            return RespuestaHttp::problema(422, 'Datos no válidos', 'Indica la evaluación: ?evaluacion=número.',
                ['errors' => ['evaluacion' => 'Obligatorio: un número entero']]);
        }
        $notas = $this->servicio->notas($token, $partes['nia'], $numero);
        return RespuestaHttp::json(200, ['nia' => $partes['nia'], 'evaluacion' => $numero, 'notas' => $notas]);
    }
}
