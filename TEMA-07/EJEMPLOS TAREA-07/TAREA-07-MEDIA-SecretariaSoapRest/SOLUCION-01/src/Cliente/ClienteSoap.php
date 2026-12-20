<?php
/*
 * src/Cliente/ClienteSoap.php — ClienteNotas por SOAP: usa un SoapClient con el WSDL y classmap (llegan objetos
 * Alumno y Nota) y traduce los SoapFault a ErrorCliente.
 */
declare(strict_types=1);

namespace Secretaria\Cliente;

use Secretaria\Modelo\Alumno;
use Secretaria\Modelo\Nota;
use SoapClient;
use SoapFault;

// final class ClienteSoap implements ClienteNotas: recibe el SoapClient (de verdad o ClienteSoapLocal)
final class ClienteSoap implements ClienteNotas
{
    /** Opciones del SoapClient: classmap (tipo del WSDL → clase), sin caché del WSDL, trace para ver los mensajes */
    public const OPCIONES = [
        'classmap' => ['Alumno' => Alumno::class, 'Nota' => Nota::class],
        'features' => SOAP_SINGLE_ELEMENT_ARRAYS,     // una lista de un solo elemento llega también como array
        'cache_wsdl' => WSDL_CACHE_NONE,
        'trace' => true,
        'exceptions' => true,
        'connection_timeout' => 5,
    ];

    public function __construct(private SoapClient $soap)
    {
    }

    // login, alumnos y notas: cada una llama a su operación del WSDL
    public function login(string $usuario, string $clave): string
    {
        return (string) $this->llamar('login', $usuario, $clave);
    }

    public function alumnos(string $token): array
    {
        return $this->llamar('getAlumnos', $token) ?? [];
    }

    public function notas(string $token, string $nia, int $evaluacion): array
    {
        return $this->llamar('getNotas', $token, $nia, $evaluacion) ?? [];
    }

    // nombre() y ultimosMensajes() con __getLastRequest() y __getLastResponse()
    public function nombre(): string
    {
        return 'SOAP';
    }

    public function ultimosMensajes(): array
    {
        return [(string) $this->soap->__getLastRequest(), (string) $this->soap->__getLastResponse()];
    }

    // private function llamar(string $operacion, mixed ...$argumentos): mixed -> __soapCall y SoapFault → ErrorCliente
    private function llamar(string $operacion, mixed ...$argumentos): mixed
    {
        try {
            return $this->soap->__soapCall($operacion, $argumentos);
        } catch (SoapFault $fault) {
            throw match ($fault->faultcode) {
                'Client.Autenticacion' => new ErrorCliente($fault->getMessage(), true),
                'Client.Permiso', 'Client.Datos' => new ErrorCliente($fault->getMessage()),
                default => new ErrorCliente(ErrorCliente::SIN_SERVICIO),   // HTTP, WSDL, Server...: nada técnico
            };
        }
    }
}
