<?php
/*
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - funciones.php: funciones auxiliares del servicio y del cliente. No escribe nada en la página.
 */
declare(strict_types=1);

// función auxiliar e(string $texto): string -> escapar el texto para escribirlo en HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función auxiliar formatoEuros(float $importe): string -> 14.5 => "14,50 €"
function formatoEuros(float $importe): string
{
    return number_format($importe, 2, ',', '.') . ' €';
}

// función crearServidor(): SoapServer -> servidor SOAP con el WSDL, el classmap y la clase CartaBaio
function crearServidor(): SoapServer
{
    $servidor = new SoapServer(RUTA_WSDL, [
        'classmap' => ['Plato' => Plato::class],          // tipo del WSDL => clase de PHP
        'cache_wsdl' => WSDL_CACHE_NONE,                   // mientras se escribe el WSDL: que no use una copia vieja
    ]);
    // los argumentos que siguen al nombre de la clase se pasan a su constructor
    $servidor->setClass(CartaBaio::class, RUTA_CARTA);
    return $servidor;
}

// TODO: función crearCliente(): SoapClient -> cliente con el WSDL y el mismo classmap (ClienteSoapLocal si SOAP_LOCAL=1)

// TODO: función auxiliar textoDeLaUrl(string $nombre): string -> el parámetro GET sin espacios a los lados ('' si falta o no es texto)

// TODO: función auxiliar xmlBonito(string $xml): string -> el XML con sangría para leer los mensajes SOAP

// TODO: función mensajeDeError(SoapFault $fault): string -> el texto del Fault si es culpa de la petición; si no, uno genérico
