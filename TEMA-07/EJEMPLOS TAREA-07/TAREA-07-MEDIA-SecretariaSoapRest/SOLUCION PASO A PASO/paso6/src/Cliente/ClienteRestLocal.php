<?php
/*
 * src/Cliente/ClienteRestLocal.php — El mismo cliente REST, pero sin red: en lugar de cURL, pasa la petición a
 * ApiRest::atender() en el mismo proceso (la misma idea que ClienteSoapLocal, por el mismo motivo: php -S atiende
 * una petición cada vez). Se usa con SERVICIO_LOCAL=1.
 */
declare(strict_types=1);

namespace Secretaria\Cliente;

use Secretaria\Rest\ApiRest;

// final class ClienteRestLocal extends ClienteRest: enviar() llama a ApiRest::atender()
final class ClienteRestLocal extends ClienteRest
{
    public function __construct(private ApiRest $api)
    {
        parent::__construct('');
    }

    protected function enviar(string $metodo, string $ruta, ?string $token, string $cuerpo): array
    {
        parse_str((string) parse_url($ruta, PHP_URL_QUERY), $consulta);
        $camino = (string) parse_url($ruta, PHP_URL_PATH);
        $respuesta = $this->api->atender($metodo, $camino, $consulta, $token === null ? '' : "Bearer $token", $cuerpo);
        return [$respuesta->estado, $respuesta->cuerpo];
    }
}
