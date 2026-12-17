<?php
/*
 * src/Cliente/ClienteSoapLocal.php — Un SoapClient que NO usa la red: pasa cada petición a un SoapServer creado en
 * el mismo proceso y devuelve su respuesta. Todo lo demás (construir el sobre con el WSDL, classmap, SoapFault,
 * trace...) lo hace el SoapClient de verdad.
 *
 * ¿Para qué? "php -S" atiende UNA petición cada vez: si la página del cliente llama con SoapClient al servicio
 * /soap del MISMO php -S, se queda esperando una respuesta que nunca llega. Con SERVICIO_LOCAL=1 (config.php) el
 * cliente usa esta clase y las pruebas funcionan con un solo servidor. Con Apache, o con el servicio en otro
 * php -S, no hace falta.
 */
declare(strict_types=1);

namespace Secretaria\Cliente;

use SoapClient;
use SoapServer;

// final class ClienteSoapLocal extends SoapClient: __doRequest() llama a handle() del SoapServer local
final class ClienteSoapLocal extends SoapClient
{
    public function __construct(private SoapServer $servidor, string $wsdl, array $opciones = [])
    {
        parent::__construct($wsdl, $opciones);
    }

    public function __doRequest(string $request, string $location, string $action, int $version, bool $oneWay = false): ?string
    {
        ob_start();
        // Desde la terminal (un script de prueba con el depurador) handle() no puede enviar cabeceras y avisa: se ignora
        set_error_handler(fn(int $nivel, string $mensaje): bool => str_starts_with($mensaje, 'Cannot modify header'));
        try {
            $this->servidor->handle($request);     // escribe la respuesta en la salida: la recogemos con ob_
            return (string) ob_get_contents();
        } finally {
            restore_error_handler();
            ob_end_clean();
            // handle() ha puesto las cabeceras de SU respuesta (Content-Type: text/xml, Content-Length y, si es un
            // Fault, el estado 500): las de nuestra página son otras.
            if (!headers_sent()) {
                header_remove('Content-Length');
                header(($_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1') . ' 200 OK', true, 200);
                header('Content-Type: text/html; charset=UTF-8');
            }
        }
    }
}
