<?php
/*
 * src/Soap/FachadaSoap.php — Lo que publica el SoapServer: una operación por cada operación del WSDL, que llama
 * a ServicioNotas y traduce sus ErrorServicio a SoapFault con códigos propios (Client.Autenticacion,
 * Client.Permiso, Client.Datos). Cualquier otro error se convierte en un Fault "Server" sin datos técnicos.
 */
declare(strict_types=1);

namespace Secretaria\Soap;

use Secretaria\ErrorServicio;
use Secretaria\Modelo\Alumno;
use Secretaria\Modelo\Nota;
use Secretaria\ServicioNotas;
use SoapFault;
use SoapServer;
use Throwable;

// final class FachadaSoap: recibe el ServicioNotas en el constructor (por eso se publica con setObject)
final class FachadaSoap
{
    /** Tipos complejos del WSDL → clases de PHP */
    public const CLASSMAP = ['Alumno' => Alumno::class, 'Nota' => Nota::class];

    public function __construct(private ServicioNotas $servicio)
    {
    }

    // Los parámetros admiten null: si un sobre escrito a mano no trae alguno, llega null y, con el tipo string,
    // PHP lanzaría un TypeError que el SoapServer enviaría como Fault con un mensaje técnico.

    // public function login(?string $usuario, ?string $clave): string
    public function login(?string $usuario = null, ?string $clave = null): string
    {
        return $this->llamar(fn() => $this->servicio->login(trim($usuario), $clave), $usuario, $clave);
    }

    // public function getAlumnos(?string $token): array -> ArrayOfAlumno
    public function getAlumnos(?string $token = null): array
    {
        return $this->llamar(fn() => $this->servicio->alumnos($token), $token);
    }

    // public function getNotas(?string $token, ?string $nia, ?int $evaluacion): array -> ArrayOfNota
    public function getNotas(?string $token = null, ?string $nia = null, ?int $evaluacion = null): array
    {
        return $this->llamar(fn() => $this->servicio->notas($token, $nia, $evaluacion), $token, $nia, $evaluacion);
    }

    // private function llamar(callable $operacion, mixed ...$parametros): mixed -> faltan → Client.Datos; ErrorServicio → SoapFault con su código; lo demás → Fault Server
    private function llamar(callable $operacion, mixed ...$parametros): mixed
    {
        if (in_array(null, $parametros, true)) {
            throw new SoapFault('Client.Datos', 'Faltan parámetros en la petición.');
        }
        try {
            return $operacion();
        } catch (ErrorServicio $e) {
            throw new SoapFault($e->tipo->codigoSoap(), $e->getMessage());
        } catch (Throwable $e) {
            error_log('Servicio SOAP de la secretaría: ' . $e);   // el detalle, solo en el registro del servidor
            throw new SoapFault('Server', 'Error interno del servicio. Inténtalo más tarde.');
        }
    }

    // public static function crearServidor(ServicioNotas $servicio): SoapServer -> con el WSDL, classmap y setObject
    public static function crearServidor(ServicioNotas $servicio): SoapServer
    {
        $servidor = new SoapServer(RUTA_WSDL, ['cache_wsdl' => WSDL_CACHE_NONE, 'classmap' => self::CLASSMAP]);
        $servidor->setObject(new self($servicio));
        return $servidor;
    }

    // public static function wsdl(string $direccion): string -> el WSDL con la soap:address de este servidor
    public static function wsdl(string $direccion): string
    {
        $wsdl = (string) file_get_contents(RUTA_WSDL);
        return str_replace('http://localhost:8000/soap', htmlspecialchars($direccion, ENT_XML1 | ENT_QUOTES, 'UTF-8'), $wsdl);
    }
}
