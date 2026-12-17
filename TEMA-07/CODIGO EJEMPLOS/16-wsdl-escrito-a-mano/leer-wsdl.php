<?php
/*
 * leer-wsdl.php — Comprueba que los WSDL escritos a mano son correctos: si SoapClient los entiende, enseña sus
 * operaciones (__getFunctions) y sus tipos (__getTypes). No llama a ningún servicio ni necesita red.
 *
 * Ejecútalo en la terminal (php leer-wsdl.php) o en el navegador. Si te equivocas al escribir un WSDL (un message
 * que no existe, un binding mal escrito...), aquí verás el error "SOAP-ERROR: Parsing WSDL: ...".
 * Salida esperada (en parte):
 *   == servidorSoap/getPVP.wsdl
 *   float getPVP(string $codigo)
 *   == ejemplos-wsdl/usuarios.wsdl
 *   usuario getUsuario(int $id)
 *   ArrayOfusuario getUsuarios()
 *   struct direccion { string ciudad; ... }
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

foreach (['servidorSoap/operaciones.wsdl', 'servidorSoap/getPVP.wsdl', 'ejemplos-wsdl/usuarios.wsdl'] as $fichero) {
    echo '== ', $fichero, PHP_EOL;
    try {
        $cliente = new SoapClient(__DIR__ . '/' . $fichero, ['cache_wsdl' => WSDL_CACHE_NONE]);
        echo implode(PHP_EOL, $cliente->__getFunctions()), PHP_EOL;
        foreach ($cliente->__getTypes() as $tipo) {
            echo preg_replace('/\s+/', ' ', $tipo), PHP_EOL;
        }
    } catch (SoapFault $fault) {
        echo 'El WSDL tiene errores: ', $fault->getMessage(), PHP_EOL;
    }
    echo PHP_EOL;
}
