<?php
/*
 * servidor.php — El servicio web SOAP de cambio de divisas, SIN WSDL.
 *  - POST servidor.php: recibe un sobre SOAP, SoapServer llama al método de ServicioDivisas que se pide
 *    y responde con otro sobre (o con un Fault, con el código HTTP 500).
 *  - GET servidor.php (abrirlo en el navegador): una página que explica las operaciones. Sin WSDL, el
 *    programador del cliente tiene que saber de antemano qué operaciones hay y qué parámetros llevan.
 */
// tipos estrictos y ficheros: constantes, funciones, la tabla de cambios y la clase del servicio
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';
require __DIR__ . '/TablaCambios.php';
require __DIR__ . '/ServicioDivisas.php';

// si no es un POST (lo han abierto en el navegador): página que explica el servicio, y terminar
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $operaciones = [
        'monedas()' => 'Lista con los códigos de las monedas, en orden alfabético (incluye EUR).',
        'fecha()' => 'Fecha de los cambios, AAAA-MM-DD.',
        'cambio(moneda)' => 'Unidades de esa moneda que da el BCE por 1 euro (cambio de referencia).',
        'convertir(importe, de, a)' => 'Importe convertido de la moneda "de" a la moneda "a", pasando por el euro y redondeado a 2 decimales. El importe admite coma decimal.',
    ];
    try {
        $tabla = cargarTabla();
        $datos = 'Cambios del ' . formatoFecha($tabla->fecha) . ' publicados por ' . $tabla->emisor
            . ' (' . count($tabla->monedas()) . ' monedas).';
    } catch (RuntimeException) {
        $datos = 'Ahora mismo no se pueden leer los cambios del BCE.';
    }
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Servicio SOAP de cambio de divisas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Servicio SOAP de cambio de divisas</h1>
    <p>Oficina de movilidad Erasmus+ del IES de Rodeira</p>
</header>
<main>
    <p>Este servicio <strong>no tiene WSDL</strong>. Para usarlo, crea un <code>SoapClient(null, [...])</code> con
        <code>location</code> = la dirección de esta página y <code>uri</code> = <code><?= e(URI_SERVICIO) ?></code>,
        y envía las peticiones por POST.</p>
    <p><?= e($datos) ?></p>
    <table class="tabla">
        <thead><tr><th>Operación</th><th>Qué devuelve</th></tr></thead>
        <tbody>
        <?php foreach ($operaciones as $operacion => $descripcion): ?>
            <tr><td><code><?= e($operacion) ?></code></td><td><?= e($descripcion) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p>Si la moneda no está en la tabla o el importe no es válido, la respuesta es un <code>SOAP-ENV:Fault</code>
        con el código <code>SOAP-ENV:Client</code> y un mensaje que explica el problema.</p>
</main>
</body>
</html>
    <?php
    exit;
}

// crear el SoapServer sin WSDL (opción uri), publicar la clase ServicioDivisas y atender la petición
$servidor = new SoapServer(null, ['uri' => URI_SERVICIO]);
$servidor->setClass(ServicioDivisas::class);
$servidor->handle();                          // lee el sobre del cuerpo del POST y escribe la respuesta
// NADA después de handle(): cualquier echo se añadiría al XML de la respuesta y la estropearía
