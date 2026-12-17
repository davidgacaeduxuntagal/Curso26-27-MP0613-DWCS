<?php
/*
 * ClienteSoapLocal.php — Cliente SOAP para probar la página con el servidor integrado de PHP (php -S).
 *  Este fichero SE DA HECHO: no es parte de lo que hay que programar.
 *
 *  El problema: php -S atiende las peticiones DE UNA EN UNA. Mientras atiende index.php, la llamada del
 *  SoapClient a servidor.php (del mismo php -S) se queda en la cola... esperando a que termine index.php,
 *  que a su vez espera la respuesta. Con Apache (XAMPP) no pasa: atiende varias peticiones a la vez.
 *
 *  La solución para probar: un SoapClient que, en lugar de enviar la petición por HTTP, se la pasa a un
 *  SoapServer creado en el mismo proceso. Todo lo demás (construir el sobre, interpretar la respuesta,
 *  lanzar SoapFault, trace...) lo hace el SoapClient de verdad. Se activa con la variable de entorno
 *  SOAP_LOCAL=1 (mira crearCliente() en funciones.php).
 */
// tipos estrictos
declare(strict_types=1);

// class ClienteSoapLocal extends SoapClient (se da hecha): __doRequest() pasa la petición a un SoapServer de este mismo proceso
final class ClienteSoapLocal extends SoapClient
{
    public function __construct(private SoapServer $servidor, array $opciones)
    {
        parent::__construct(null, $opciones);                      // sin WSDL, como el cliente de verdad
    }

    /** SoapClient llama a este método para enviar cada petición: aquí está el "envío" por HTTP. */
    public function __doRequest(string $request, string $location, string $action, int $version,
                                bool $oneWay = false, mixed ...$otros): ?string
    {
        // ...$otros: los parámetros opcionales que añaden las versiones nuevas de PHP
        ob_start();                                                  // handle() escribe la respuesta: la recogemos
        try {
            $this->servidor->handle($request);
            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
            // handle() ha preparado las cabeceras HTTP de SU respuesta (text/xml, "HTTP/1.1 500" si es un
            // Fault, Content-Length...); esta página es HTML y su respuesta es un 200
            header_remove('Content-Length');
            header('Content-Type: text/html; charset=UTF-8');
            header(($_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1') . ' 200 OK', true, 200);
        }
    }
}
