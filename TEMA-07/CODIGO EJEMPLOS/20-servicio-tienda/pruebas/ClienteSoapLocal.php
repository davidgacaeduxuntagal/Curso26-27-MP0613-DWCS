<?php
/*
 * pruebas/ClienteSoapLocal.php (copia de la carpeta 18) — Un SoapClient que NO usa HTTP: pasa cada petición a un SoapServer del mismo script.
 *
 * ¿Para qué? Para probar (y depurar con Xdebug paso a paso, entrando con F11 desde la llamada del cliente hasta el
 * método del servicio) un servicio y su cliente en UN SOLO PROCESO, sin arrancar dos servidores. También para las
 * pruebas automáticas. Todo lo demás (construir el sobre SOAP, leer la respuesta, lanzar SoapFault, trace...) lo hace
 * el SoapClient de verdad: solo cambia el "transporte", que es el método __doRequest().
 *
 *   $servidor = new SoapServer(null, ['uri' => 'urn:operaciones']);       // o new SoapServer('fichero.wsdl')
 *   $servidor->setClass(Operaciones::class);
 *   $cliente = new ClienteSoapLocal($servidor, null, ['location' => 'http://localhost/servidor.php', 'uri' => 'urn:operaciones']);
 *   $cliente = new ClienteSoapLocal($servidor, 'fichero.wsdl');            // con WSDL
 *   echo $cliente->suma(2, 3);
 *
 * Diferencias con un servicio de verdad:
 *  - en un servidor web cada petición es un proceso nuevo; aquí, con setObject(), el objeto sobrevive entre llamadas;
 *  - si el método lanza una excepción que NO es SoapFault, un servidor real termina con un "Fatal error" en HTML y
 *    el cliente recibe "looks like we got no XML document". Aquí pasa lo mismo, y la excepción original queda en
 *    $cliente->errorServidor para que puedas verla.
 * Solo para pruebas: en producción el cliente y el servicio se comunican por HTTP.
 */
declare(strict_types=1);

class ClienteSoapLocal extends SoapClient
{
    public ?Throwable $errorServidor = null;

    public function __construct(private SoapServer $servidor, ?string $wsdl = null, array $opciones = [])
    {
        parent::__construct($wsdl, $opciones + ['trace' => true, 'cache_wsdl' => WSDL_CACHE_NONE]);
    }

    /** Lo que haría el servidor web: entregar el cuerpo de la petición a handle() y devolver lo que escribe. */
    public function __doRequest(string $request, string $location, string $action, int $version, bool $oneWay = false): ?string
    {
        $this->errorServidor = null;
        // handle() intenta enviar cabeceras HTTP; en la terminal no puede y avisa: lo ignoramos
        set_error_handler(fn(int $nivel, string $mensaje): bool => str_starts_with($mensaje, 'Cannot modify header'));
        $cabeceras = headers_list();                         // las de la página, antes de que handle() las cambie
        ob_start();
        try {
            $this->servidor->handle($request);
            return (string) ob_get_clean();
        } catch (Throwable $e) {
            ob_end_clean();
            $this->errorServidor = $e;
            return '<b>Fatal error</b>: Uncaught ' . get_class($e) . ': ' . $e->getMessage();
        } finally {
            restore_error_handler();
            $this->restaurarCabeceras($cabeceras);
        }
    }

    /**
     * Desde una página web, handle() deja en la respuesta HTTP de la PÁGINA sus propias cabeceras: el código 500
     * (si hubo un Fault), Content-Type: text/xml y un Content-Length que no corresponde. Las quitamos y volvemos a
     * poner las que tenía la página. Para el código hace falta header('HTTP/1.1 200 OK'): http_response_code(200)
     * no basta.
     */
    private function restaurarCabeceras(array $cabeceras): void
    {
        if (PHP_SAPI === 'cli' || headers_sent()) {
            return;
        }
        header_remove('Content-Length');
        header_remove('Content-Type');
        header(($_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1') . ' 200 OK', true, 200);
        foreach ($cabeceras as $cabecera) {
            if (stripos($cabecera, 'Content-Type:') === 0) {
                header($cabecera);
            }
        }
    }
}
