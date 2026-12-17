<?php
/*
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - funciones.php: funciones auxiliares del servicio y del cliente. No escribe nada en la página.
 */

// TODO: función auxiliar e(string $texto): string -> escapar el texto para escribirlo en HTML

// TODO: función auxiliar formatoEuros(float $importe): string -> 14.5 => "14,50 €"

// TODO: función crearServidor(): SoapServer -> servidor SOAP con el WSDL, el classmap y la clase CartaBaio

// TODO: función crearCliente(): SoapClient -> cliente con el WSDL y el mismo classmap (ClienteSoapLocal si SOAP_LOCAL=1)

// TODO: función auxiliar textoDeLaUrl(string $nombre): string -> el parámetro GET sin espacios a los lados ('' si falta o no es texto)

// TODO: función auxiliar xmlBonito(string $xml): string -> el XML con sangría para leer los mensajes SOAP

// TODO: función mensajeDeError(SoapFault $fault): string -> el texto del Fault si es culpa de la petición; si no, uno genérico
