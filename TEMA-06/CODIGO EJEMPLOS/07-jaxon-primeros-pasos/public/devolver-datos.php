<?php
/*
 * 07-jaxon-primeros-pasos/public/devolver-datos.php
 * Cómo "devuelve datos" a JavaScript una función de Jaxon.
 *
 *  - Las llamadas de Jaxon son ASÍNCRONAS: jaxon_devolverDatos() envía la petición y termina al momento, sin
 *    esperar y sin devolver nada (undefined). No se puede escribir  const datos = jaxon_devolverDatos();
 *  - Tampoco sirve pedir una llamada "síncrona" con jaxon.request(..., {mode: 'synchronous'}): también devuelve
 *    undefined y la respuesta llega después.
 *  - La forma correcta: la función PHP incluye en su respuesta la orden call('nombreFuncionJs', $datos), y
 *    Jaxon, cuando llega la respuesta, llama a esa función JavaScript pasándole los datos (un array asociativo
 *    de PHP llega como un objeto de JavaScript).
 *  - Las órdenes se ejecutan en orden: la segunda, exec(jo('console')->log(...)), escribe en la consola la
 *    variable global misDatos, que ya ha rellenado recibirDatos(). jo('console')->log(...) es la forma de
 *    Jaxon 5 de escribir en PHP una llamada a JavaScript, console.log(...), y jo('window')->misDatos es
 *    window.misDatos (por eso en la página se declara con var: una variable global declarada con let no es
 *    una propiedad de window).
 *  - jaxon.request({type: 'func', name: 'devolverDatos'}, {parameters: [...]}) es la llamada "larga" que hay
 *    dentro de jaxon_devolverDatos(): sirve para llamar a una función registrada con su nombre en una variable.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/07-jaxon-primeros-pasos/public/devolver-datos.php  con la consola (F12) abierta.
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Jaxon\Jaxon;
use function Jaxon\jaxon;
use function Jaxon\jo;

/** "Devuelve" datos llamando a la función JavaScript recibirDatos() del navegador. */
function devolverDatos(mixed $origen): void
{
    $datos = [
        'resultadoCorrecto' => true,
        'cadena' => 'Soy una cadena',
        'cantidad' => 123,
        'porcentaje' => 1.23,
        'origen' => is_string($origen) ? $origen : '',     // llega del navegador: solo un texto
        'hora' => date('H:i:s'),
    ];
    $respuesta = jaxon()->getResponse();
    $respuesta->call('recibirDatos', $datos);                   // recibirDatos({resultadoCorrecto: true, cadena: ...})
    // después: console.log('misDatos:', window.misDatos)
    $respuesta->exec(jo('console')->log('misDatos:', jo('window')->misDatos));
}

$jaxon = jaxon();
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'devolverDatos');
try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();
    }
} catch (Throwable $ex) {               // función o método que no existe, parámetro de otro tipo...
    error_log('Jaxon: ' . $ex->getMessage());   // el detalle va al log; al navegador, nada de rutas ni código
    http_response_code(400);
    exit('Petición no válida.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Devolver datos a JavaScript con Jaxon</title>
</head>
<body>
<button type="button" onclick="pedir()">Pedir datos</button>
<button type="button" onclick="pedirConRequest()">Pedir datos con jaxon.request</button>
<p>Lo que devuelve la llamada: <code id="devuelve"></code></p>
<p>Lo que llega a recibirDatos(): <code id="datos"></code></p>

<script>
    var misDatos = null;             // var: así es window.misDatos (la usa la orden exec de PHP)

    // La llama Jaxon cuando llega la respuesta (orden call de PHP)
    function recibirDatos(datosJS) {
        misDatos = datosJS;          // un objeto: misDatos.cadena, misDatos.cantidad...
        document.getElementById('datos').textContent = JSON.stringify(datosJS);
    }

    function pedir() {
        const devuelve = jaxon_devolverDatos('botón 1');
        document.getElementById('devuelve').textContent = String(devuelve);   // undefined: los datos llegan después
    }

    function pedirConRequest() {
        const devuelve = jaxon.request({type: 'func', name: 'devolverDatos'}, {parameters: ['botón 2']});
        document.getElementById('devuelve').textContent = String(devuelve);
    }
</script>
<?php
echo $jaxon->getJs();
echo $jaxon->getScript();
?>
</body>
</html>
