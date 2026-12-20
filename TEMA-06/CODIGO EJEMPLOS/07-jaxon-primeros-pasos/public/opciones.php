<?php
/*
 * 07-jaxon-primeros-pasos/public/opciones.php
 * Muestra el valor de las opciones de configuración de Jaxon (getOption) y cambia alguna (setOption).
 * Las opciones se cambian ANTES de registrar funciones y de llamar a getScript().
 * getVersion() escribe "Jaxon 5.x"; una opción que no existe devuelve NULL.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/07-jaxon-primeros-pasos/public/opciones.php   (o, en la terminal, php opciones.php)
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use function Jaxon\jaxon;

header('Content-Type: text/plain; charset=UTF-8');

$jaxon = jaxon();
$opciones = [
    'core.language' => 'idioma de los mensajes de error de la librería',
    'core.encoding' => 'codificación de caracteres',
    'core.prefix.function' => 'prefijo de las funciones JavaScript (jaxon_holaMundo)',
    'core.prefix.class' => 'prefijo de los objetos JavaScript (JaxonHolaMundo)',
    'core.request.uri' => 'URL que procesa las peticiones (NULL = la página actual)',
    'core.request.mode' => 'modo de las llamadas',
    'core.request.method' => 'método HTTP de las llamadas',
    'core.process.exit' => 'terminar el script después de responder',
    'core.debug.on' => 'mensajes de depuración en el navegador',
    'core.debug.verbose' => 'depuración detallada',
    'js.lib.uri' => 'carpeta de chibi.js y jaxon.core.js (NULL = el CDN)',
];

echo $jaxon->getVersion(), "\n\n";
foreach ($opciones as $nombre => $explicacion) {
    // var_export muestra true / false / null / 'texto' (echo de false no escribiría nada)
    printf("%-22s = %-14s %s\n", $nombre, var_export($jaxon->getOption($nombre), true), "($explicacion)");
}

// Cambiar opciones: la depuración (útil cuando algo no funciona; getJs() añade jaxon.debug.js y los mensajes en
// el idioma elegido) y el idioma de los mensajes de la librería
$jaxon->setOption('core.debug.on', true);
$jaxon->setOption('core.language', 'es');
echo "\nDespués de setOption: core.debug.on = ", var_export($jaxon->getOption('core.debug.on'), true),
    ", core.language = ", var_export($jaxon->getOption('core.language'), true), "\n";
