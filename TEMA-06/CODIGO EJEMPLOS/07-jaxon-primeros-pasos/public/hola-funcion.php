<?php
/*
 * 07-jaxon-primeros-pasos/public/hola-funcion.php
 * La primera página con Jaxon: una FUNCIÓN PHP que se ejecuta en el servidor al pulsar un botón del navegador,
 * y que cambia el contenido de la página sin recargarla.
 *
 * Los pasos de cualquier página con Jaxon (están numerados en el código):
 *   0. Cargar la librería (autoload de Composer).
 *   1. Escribir la función PHP; no devuelve nada (void): añade órdenes para el navegador a la respuesta de
 *      Jaxon, que se obtiene con jaxon()->getResponse().
 *   2. Obtener el objeto Jaxon con jaxon().
 *   3. Registrar la función: Jaxon crea en la página la función JavaScript jaxon_holaMundo().
 *   4. Procesar la petición AJAX, si lo es, ANTES de escribir nada (processRequest responde y termina).
 *   5. Escribir la página e incluir el JavaScript de Jaxon (getJs y getScript).
 *   6. Llamar a jaxon_holaMundo(...) desde un evento del navegador.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/07-jaxon-primeros-pasos/public/hola-funcion.php
 * F12 > Red: cada clic es un POST a esta misma página con un único parámetro, jxncall, que lleva en JSON la
 * función y sus argumentos: {"type":"func","name":"holaMundo","args":[true]}. La respuesta es otro JSON con las
 * órdenes. El JavaScript de Jaxon se descarga de cdn.jsdelivr.net (hace falta Internet).
 */
declare(strict_types=1);

// 0. Jaxon está instalado con Composer: cargamos el autoload
require __DIR__ . '/../vendor/autoload.php';

use Jaxon\Jaxon;
use function Jaxon\jaxon;

// 1. La función que se llamará desde el navegador
function holaMundo(bool $mayusculas): void
{
    $texto = $mayusculas ? '¡HOLA, MUNDO!' : '¡Hola, mundo!';
    $respuesta = jaxon()->getResponse();                // la respuesta de esta petición
    $respuesta->assign('div1', 'innerHTML', $texto);   // orden: cambia el innerHTML del elemento con id="div1"
}

// 2. El objeto Jaxon (siempre el mismo: "singleton")
$jaxon = jaxon();

// 3. Registrar la función
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'holaMundo');

// 4. Si la petición es de Jaxon, se ejecuta la función, se envía la respuesta y el script termina aquí.
//    try / catch: una petición fabricada a mano (una función que no existe...) hace que Jaxon lance una
//    excepción; la capturamos para no enviar al navegador un "Fatal error" con rutas del servidor.
try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();
    }
} catch (Throwable $ex) {               // función o método que no existe, parámetro de otro tipo...
    error_log('Jaxon: ' . $ex->getMessage());   // el detalle va al log; al navegador, nada de rutas ni código
    http_response_code(400);
    exit('Petición no válida.');
}

// 5. Si no, es una visita normal: se escribe la página
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hola mundo con Jaxon (función)</title>
</head>
<body>
<div id="div1">&nbsp;</div>
<!-- 6. Las funciones jaxon_... las crea getScript(); el resultado no llega aquí: llega después, como órdenes -->
<button type="button" onclick="jaxon_holaMundo(true)">Saludar en MAYÚSCULAS</button>
<button type="button" onclick="jaxon_holaMundo(false)">Saludar en minúsculas</button>

<?php
echo $jaxon->getJs();        // <script src="...">: la librería JavaScript de Jaxon (chibi.js y jaxon.core.js)
echo $jaxon->getScript();    // la configuración y las funciones jaxon_holaMundo...
?>
</body>
</html>
