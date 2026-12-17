<?php
/*
 * src/Soap/FachadaSoap.php — Lo que publica el SoapServer: una operación por cada operación del WSDL, que llama
 * a ServicioNotas y traduce sus ErrorServicio a SoapFault con códigos propios (Client.Autenticacion,
 * Client.Permiso, Client.Datos). Cualquier otro error se convierte en un Fault "Server" sin datos técnicos.
 */

// TODO: final class FachadaSoap: recibe el ServicioNotas en el constructor (por eso se publica con setObject)
    // TODO: public function login(?string $usuario, ?string $clave): string
    // TODO: public function getAlumnos(?string $token): array -> ArrayOfAlumno
    // TODO: public function getNotas(?string $token, ?string $nia, ?int $evaluacion): array -> ArrayOfNota
    // TODO: private function llamar(callable $operacion, mixed ...$parametros): mixed -> faltan → Client.Datos; ErrorServicio → SoapFault con su código; lo demás → Fault Server
    // TODO: public static function crearServidor(ServicioNotas $servicio): SoapServer -> con el WSDL, classmap y setObject
    // TODO: public static function wsdl(string $direccion): string -> el WSDL con la soap:address de este servidor
