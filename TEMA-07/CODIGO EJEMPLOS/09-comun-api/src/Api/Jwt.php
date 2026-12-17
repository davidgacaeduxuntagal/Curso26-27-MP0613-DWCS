<?php
/*
 * Api\Jwt
 *  JSON Web Token (RFC 7519) firmado con HMAC-SHA256 ("HS256"), escrito a mano para ver cómo funciona:
 *      base64url(cabecera) . "." . base64url(datos) . "." . base64url(firma)
 *  La firma es hash_hmac('sha256', "cabecera.datos", CLAVE_SECRETA). Quien no conoce la clave puede LEER
 *  el token (no está cifrado), pero no puede cambiarlo sin que la firma deje de coincidir.
 *  En un proyecto real usa una librería probada (firebase/php-jwt, lcobucci/jwt).
 */
declare(strict_types=1);

namespace Api;

final class Jwt
{
    /** base64 "para URL": sin relleno '=', con '-' y '_' en lugar de '+' y '/'. */
    public static function base64url(string $binario): string
    {
        return rtrim(strtr(base64_encode($binario), '+/', '-_'), '=');
    }

    public static function desdeBase64url(string $texto): string
    {
        $resultado = base64_decode(strtr($texto, '-_', '+/'), true);
        if ($resultado === false) {
            throw new \InvalidArgumentException('base64url no válido');
        }
        return $resultado;
    }

    /**
     * Crea un token con los datos ("claims") indicados. Añade iat (emitido) y exp (caduca) si se da $duracion.
     *
     * @param array<string, mixed> $datos por ejemplo ['sub' => 'maria', 'rol' => 'admin']
     */
    public static function crear(array $datos, string $clave, int $duracion = 3600, ?int $ahora = null): string
    {
        $ahora ??= time();
        $cabecera = ['alg' => 'HS256', 'typ' => 'JWT'];
        $datos = $datos + ['iat' => $ahora, 'exp' => $ahora + $duracion];
        $parte1 = self::base64url(json_encode($cabecera));
        $parte2 = self::base64url(json_encode($datos, JSON_UNESCAPED_UNICODE));
        $firma = hash_hmac('sha256', "$parte1.$parte2", $clave, true);
        return "$parte1.$parte2." . self::base64url($firma);
    }

    /**
     * Comprueba la firma y la caducidad y devuelve los datos. Lanza ErrorHttp 401 si algo falla.
     *
     * @return array<string, mixed>
     */
    public static function verificar(string $token, string $clave, ?int $ahora = null): array
    {
        $partes = explode('.', $token);
        if (count($partes) !== 3) {
            throw new ErrorHttp(401, 'Token no válido', 'El token debe tener tres partes separadas por puntos');
        }
        [$parte1, $parte2, $firmaRecibida] = $partes;
        try {
            $cabecera = json_decode(self::desdeBase64url($parte1), true, 8, JSON_THROW_ON_ERROR);
            $datos = json_decode(self::desdeBase64url($parte2), true, 32, JSON_THROW_ON_ERROR);
            $firmaRecibida = self::desdeBase64url($firmaRecibida);
        } catch (\JsonException | \InvalidArgumentException) {
            throw new ErrorHttp(401, 'Token no válido', 'El token no se puede leer');
        }
        if (($cabecera['alg'] ?? '') !== 'HS256') {               // nunca aceptar "alg": "none" ni otro algoritmo
            throw new ErrorHttp(401, 'Token no válido', 'Algoritmo no admitido');
        }
        $firmaCorrecta = hash_hmac('sha256', "$parte1.$parte2", $clave, true);
        if (!hash_equals($firmaCorrecta, $firmaRecibida)) {       // comparación en tiempo constante
            throw new ErrorHttp(401, 'Token no válido', 'La firma no coincide');
        }
        if (isset($datos['exp']) && ($ahora ?? time()) >= $datos['exp']) {
            throw new ErrorHttp(401, 'Token caducado', 'Pide un token nuevo');
        }
        return $datos;
    }
}
