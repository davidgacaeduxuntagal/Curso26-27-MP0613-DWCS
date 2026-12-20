<?php
/*
 * src/Cliente/ClienteSoap.php — ClienteNotas por SOAP: usa un SoapClient con el WSDL y classmap (llegan objetos
 * Alumno y Nota) y traduce los SoapFault a ErrorCliente.
 */

// TODO: final class ClienteSoap implements ClienteNotas: recibe el SoapClient (de verdad o ClienteSoapLocal)
    // TODO: login, alumnos y notas: cada una llama a su operación del WSDL
    // TODO: nombre() y ultimosMensajes() con __getLastRequest() y __getLastResponse()
    // TODO: private function llamar(string $operacion, mixed ...$argumentos): mixed -> __soapCall y SoapFault → ErrorCliente
