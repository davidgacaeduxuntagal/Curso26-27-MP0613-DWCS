<?php
/*
 * prueba4-errores.php — XML mal formado: cómo detectarlo sin que PHP llene la salida de avisos.
 *
 * Ejecútalo en la terminal (php prueba4-errores.php) o en el navegador.
 * Con libxml_use_internal_errors(true) los errores no se muestran como Warning: se guardan y se leen con
 * libxml_get_errors(). Así la aplicación puede dar un mensaje claro (y registrar el detalle).
 * Salida esperada:
 *   El XML no es válido:
 *    - línea 1: Opening and ending tag mismatch: precio line 1 and pvp
 *   ...
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$malo = '<producto><nombre>Nintendo 3DS</nombre><precio>270</pvp></producto>';

libxml_use_internal_errors(true);                           // recogemos los errores en lugar de mostrarlos
$xml = simplexml_load_string($malo);
if ($xml === false) {
    echo 'El XML no es válido:', PHP_EOL;
    foreach (libxml_get_errors() as $error) {
        echo ' - línea ', $error->line, ': ', trim($error->message), PHP_EOL;
    }
    libxml_clear_errors();
}

// new SimpleXMLElement() lanza una excepción con el XML mal formado: también se puede usar try/catch
try {
    new SimpleXMLElement('<sin-cerrar>');
} catch (Exception $e) {
    echo 'Excepción: ', $e->getMessage(), PHP_EOL;          // String could not be parsed as XML
}
libxml_clear_errors();
