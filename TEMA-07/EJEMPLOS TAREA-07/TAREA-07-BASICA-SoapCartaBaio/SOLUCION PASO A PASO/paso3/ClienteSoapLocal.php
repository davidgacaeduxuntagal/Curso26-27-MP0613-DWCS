<?php
/*
 * ClienteSoapLocal.php — FICHERO PROPORCIONADO: no hay que programarlo (está igual en todos los pasos).
 *
 * Cliente SOAP para probar el servicio y la página con UN SOLO servidor "php -S". El servidor integrado de PHP
 * atiende las peticiones de una en una: si index.php llama con SoapClient a servicio.php del MISMO "php -S", se
 * queda esperando para siempre (el servidor está ocupado con index.php). Este cliente, en lugar de enviar la
 * petición por HTTP, se la pasa a un SoapServer creado en el mismo proceso y devuelve su respuesta. Todo lo demás
 * (construir el XML con el WSDL, el classmap, lanzar SoapFault, trace...) lo hace el SoapClient de verdad.
 *
 * crearCliente() (funciones.php) lo usa cuando existe la variable de entorno SOAP_LOCAL=1:
 *     SOAP_LOCAL=1 php -S 127.0.0.1:8000                   (Git Bash, Linux, macOS)
 *     $env:SOAP_LOCAL = "1"; php -S 127.0.0.1:8000         (PowerShell)
 * Sin la variable, la página usa un SoapClient normal contra URL_SERVICIO (config.php).
 */
declare(strict_types=1);

/**
 * Pasa una petición SOAP (el XML) a un SoapServer y devuelve el XML de la respuesta, que handle() escribe en la
 * salida. Es lo que hace el servidor web con el cuerpo de un POST.
 */
function procesarEnServidor(SoapServer $servidor, string $peticion): string
{
    // handle() envía cabeceras HTTP (Content-Type: text/xml, Content-Length y, si hay un Fault, el código 500)
    // que en una página web serían las de la PÁGINA: se guardan y se restauran después
    $codigo = http_response_code();
    set_error_handler(fn(int $nivel, string $mensaje): bool => str_starts_with($mensaje, 'Cannot modify header'));
    ob_start();
    try {
        $servidor->handle($peticion);
        return (string) ob_get_clean();
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    } finally {
        restore_error_handler();
        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            header_remove('Content-Length');
            header('Content-Type: text/html; charset=UTF-8');
            // handle() pone la línea de estado "HTTP/1.1 500 Internal Server Error": se sustituye por la de antes
            $codigo = is_int($codigo) ? $codigo : 200;
            header(($_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1') . ($codigo === 200 ? ' 200 OK' : " $codigo"), true, $codigo);
        }
    }
}

class ClienteSoapLocal extends SoapClient
{
    public ?Throwable $errorServidor = null;

    public function __construct(private SoapServer $servidor, ?string $wsdl = null, array $opciones = [])
    {
        if ($wsdl === null) {
            $opciones += ['location' => 'http://localhost/servicio.php', 'uri' => 'urn:ejemplo'];
        }
        parent::__construct($wsdl, $opciones + ['trace' => true, 'cache_wsdl' => WSDL_CACHE_NONE]);
    }

    public function __doRequest(string $request, string $location, string $action, int $version, bool $oneWay = false): ?string
    {
        $this->errorServidor = null;
        $operacion = self::operacionPedida($request);
        $existentes = array_map('strtolower', $this->servidor->getFunctions());
        if ($operacion !== null && !in_array(strtolower($operacion), $existentes, true)) {
            // un SoapServer de verdad responde con este Fault y TERMINA el script (aquí pararía la página)
            return self::fault('SOAP-ENV:Server', "Function '$operacion' doesn't exist");
        }
        try {
            return procesarEnServidor($this->servidor, $request);
        } catch (Throwable $e) {
            // un servidor de verdad moriría con un "Fatal error" en HTML y el cliente recibiría
            // "looks like we got no XML document": aquí pasa lo mismo y la excepción queda en errorServidor
            $this->errorServidor = $e;
            return 'Error interno del servicio';
        }
    }

    /** Nombre del primer elemento dentro de Body (la operación en el estilo rpc). */
    private static function operacionPedida(string $request): ?string
    {
        $documento = new DOMDocument();
        if (!@$documento->loadXML($request)) {
            return null;
        }
        foreach ($documento->documentElement->childNodes as $hijo) {
            if ($hijo instanceof DOMElement && $hijo->localName === 'Body') {
                foreach ($hijo->childNodes as $operacion) {
                    if ($operacion instanceof DOMElement) {
                        return $operacion->localName;
                    }
                }
            }
        }
        return null;
    }

    private static function fault(string $codigo, string $texto): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/"><SOAP-ENV:Body>'
            . "<SOAP-ENV:Fault><faultcode>$codigo</faultcode><faultstring>" . htmlspecialchars($texto) . '</faultstring>'
            . '</SOAP-ENV:Fault></SOAP-ENV:Body></SOAP-ENV:Envelope>';
    }
}
