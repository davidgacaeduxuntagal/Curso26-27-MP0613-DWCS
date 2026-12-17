<?php
/*
 * probarClienteSoap.php — Primer cliente SOAP: las titulaciones de la Universidad de Alicante.
 *
 * Usa el servicio público pub_gestdocente (document/literal, programado en .NET) a partir de su WSDL:
 *   https://cvnet.cpd.ua.es/servicioweb/publicos/pub_gestdocente.asmx?wsdl
 * Ejecútalo en la terminal (php probarClienteSoap.php) o en el navegador.
 * NECESITA INTERNET: si no hay conexión (o el servicio no responde) muestra un mensaje y termina.
 * En datos/ tienes el WSDL y una respuesta real (curso 2025) para ver el formato sin conexión.
 *
 * Salida esperada (diciembre de 2026; los datos dependen del servicio):
 *   Titulaciones del curso 2025: 131
 *   C001  GRADO EN GEOGRAFÍA Y ORDENACIÓN DEL TERRITORIO (Ciencias Sociales y Jurídicas)
 *   ...
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

const URL_WSDL = 'https://cvnet.cpd.ua.es/servicioweb/publicos/pub_gestdocente.asmx?wsdl';

ini_set('default_socket_timeout', '15');                     // segundos esperando la respuesta

try {
    // Con WSDL, SoapClient lee la descripción del servicio y sabe qué operaciones hay y cómo enviarlas.
    // WSDL_CACHE_NONE: mientras desarrollas, que no use una copia guardada del WSDL (ver los apuntes).
    $cliente = new SoapClient(URL_WSDL, [
        'cache_wsdl' => WSDL_CACHE_NONE,
        'connection_timeout' => 10,
    ]);

    // document/literal: un único parámetro, un array con los nombres de los elementos del WSDL (¡son strings!)
    $parametros = [
        'plengua' => 'es',
        'pcurso' => '2025',
    ];
    $titulos = $cliente->wstitulosuni($parametros);
} catch (SoapFault $fault) {
    // Sin red, con el servicio caído o con un error del servidor llega aquí: no seguimos
    error_log('Error SOAP: ' . $fault->getMessage());
    exit('No se puede consultar el servicio de la Universidad de Alicante. ¿Hay conexión a Internet?' . PHP_EOL);
}

// La respuesta es un objeto stdClass con la estructura del WSDL: wstitulosuniResponse -> wstitulosuniResult
// -> ClaseTitulosUni (un array de objetos stdClass). print_r($titulos) te la enseña entera.
$lista = $titulos->wstitulosuniResult->ClaseTitulosUni ?? [];
if (!is_array($lista)) {
    $lista = [$lista];                                       // si solo hubiera un título llegaría un objeto suelto
}

echo 'Titulaciones del curso 2025: ', count($lista), PHP_EOL;
foreach (array_slice($lista, 0, 5) as $titulo) {
    printf("%-5s %s (%s)\n", $titulo->codigo, $titulo->nombre, $titulo->area);
}
echo '...', PHP_EOL, 'FIN', PHP_EOL;
