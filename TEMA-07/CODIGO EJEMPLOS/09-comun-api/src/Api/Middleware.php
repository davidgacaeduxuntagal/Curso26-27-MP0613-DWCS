<?php
/*
 * Api\Middleware
 *  "Capas" que se ponen alrededor de TODAS las rutas con $router->usar(...). Cada una es una función
 *      function (Peticion $peticion, callable $siguiente): Respuesta
 *  que puede responder ella misma (cortar la cadena) o llamar a $siguiente($peticion) y retocar la
 *  respuesta que vuelve. Aquí están las tres que usa la API de la tienda (32-api-tienda): CORS, identificador
 *  de petición y límite de peticiones.
 */
declare(strict_types=1);

namespace Api;

final class Middleware
{
    /**
     * CORS (Cross-Origin Resource Sharing): permite que el JavaScript de OTRAS webs (otro origen:
     * esquema + dominio + puerto) llame a la API desde el navegador. Solo los orígenes de la lista.
     *  - Petición "simple" (GET...): basta con añadir Access-Control-Allow-Origin a la respuesta.
     *  - Petición con verificación previa (preflight): el navegador manda antes un OPTIONS con
     *    Access-Control-Request-Method; se responde 204 con los métodos y cabeceras permitidos.
     *
     * @param list<string> $origenes por ejemplo ['http://127.0.0.1:8038']
     */
    public static function cors(array $origenes): \Closure
    {
        return function (Peticion $peticion, callable $siguiente) use ($origenes): Respuesta {
            $origen = $peticion->cabecera('Origin');
            $permitido = $origen !== null && in_array($origen, $origenes, true);
            if ($peticion->metodo === 'OPTIONS' && $peticion->cabecera('Access-Control-Request-Method') !== null) {
                if (!$permitido) {
                    return Respuesta::vacia(403);
                }
                return Respuesta::vacia(204, [
                    'Access-Control-Allow-Origin' => $origen,
                    'Access-Control-Allow-Methods' => 'GET, POST, PUT, PATCH, DELETE',
                    'Access-Control-Allow-Headers' => 'Content-Type, Authorization, If-Match, If-None-Match, X-Api-Key, X-Request-Id',
                    'Access-Control-Max-Age' => '600',
                    'Vary' => 'Origin',
                ]);
            }
            $respuesta = $siguiente($peticion);
            if ($permitido) {
                $respuesta = $respuesta->con('Access-Control-Allow-Origin', $origen)
                    ->con('Access-Control-Expose-Headers', 'Location, ETag, Link, X-Total-Count, X-Request-Id, RateLimit-Remaining, Retry-After')
                    ->con('Vary', 'Origin');
            }
            return $respuesta;
        };
    }

    /**
     * Identificador de petición: si el cliente manda X-Request-Id se respeta (si es razonable); si no, se
     * genera uno. Se devuelve en la respuesta y se anota en el registro: con él se encuentra en los logs
     * del servidor la petición exacta de la que se queja un usuario.
     *
     * @param callable(string): void|null $registrar función que escribe una línea en el registro
     */
    public static function idPeticion(?callable $registrar = null): \Closure
    {
        return function (Peticion $peticion, callable $siguiente) use ($registrar): Respuesta {
            $id = $peticion->cabecera('X-Request-Id') ?? '';
            if (!preg_match('/^[A-Za-z0-9-]{8,64}$/', $id)) {
                $id = bin2hex(random_bytes(8));
            }
            $peticion->atributos['idPeticion'] = $id;
            $inicio = hrtime(true);
            $respuesta = $siguiente($peticion);
            $milisegundos = (hrtime(true) - $inicio) / 1e6;
            if ($registrar !== null) {
                $registrar(sprintf('%s %s %s -> %d (%.1f ms)', $id, $peticion->metodo, $peticion->ruta, $respuesta->estado, $milisegundos));
            }
            return $respuesta->con('X-Request-Id', $id);
        };
    }

    /**
     * Límite de peticiones (rate limiting) por "ventana fija": como mucho $maximo peticiones cada
     * $segundos por cliente. Al pasarse: 429 Too Many Requests con Retry-After.
     * $almacen guarda los contadores (en memoria en los ejemplos; en un fichero o Redis en producción).
     *
     * @param callable(Peticion): string $clave  quién es el cliente (la IP, la clave de API...)
     * @param callable(): int            $reloj  segundos actuales (time() o uno fijo para probar)
     */
    public static function limitar(int $maximo, int $segundos, \ArrayAccess $almacen, callable $clave, callable $reloj): \Closure
    {
        return function (Peticion $peticion, callable $siguiente) use ($maximo, $segundos, $almacen, $clave, $reloj): Respuesta {
            if ($peticion->metodo === 'OPTIONS') {
                return $siguiente($peticion);                      // las verificaciones previas de CORS no cuentan
            }
            $ahora = $reloj();
            $ventana = intdiv($ahora, $segundos);                  // número de la ventana actual
            $quien = $clave($peticion) . ':' . $ventana;
            $usadas = ($almacen[$quien] ?? 0) + 1;
            $almacen[$quien] = $usadas;
            $quedan = max(0, $maximo - $usadas);
            $reinicio = ($ventana + 1) * $segundos - $ahora;        // segundos hasta la ventana siguiente
            if ($usadas > $maximo) {
                throw new ErrorHttp(429, 'Demasiadas peticiones', "Máximo $maximo cada $segundos s", [], [
                    'Retry-After' => (string) $reinicio,
                    'RateLimit-Limit' => (string) $maximo,
                    'RateLimit-Remaining' => '0',
                    'RateLimit-Reset' => (string) $reinicio,
                ]);
            }
            return $siguiente($peticion)
                ->con('RateLimit-Limit', (string) $maximo)
                ->con('RateLimit-Remaining', (string) $quedan)
                ->con('RateLimit-Reset', (string) $reinicio);
        };
    }
}
