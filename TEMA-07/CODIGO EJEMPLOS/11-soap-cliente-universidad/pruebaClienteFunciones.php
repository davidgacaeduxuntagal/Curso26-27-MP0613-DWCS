<?php
/*
 * pruebaClienteFunciones.php — __getFunctions(): las operaciones que describe el WSDL de un servicio.
 *
 * Ábrelo en el navegador (lista HTML) o ejecútalo en la terminal. NECESITA INTERNET.
 * Cada operación aparece DOS veces: el servicio se ofrece en SOAP 1.1 y en SOAP 1.2 (dos <port> en <service>).
 * Salida esperada: 46 líneas como
 *   wstitulosuniResponse wstitulosuni(wstitulosuni $parameters)
 */
declare(strict_types=1);

const URL_WSDL = 'https://cvnet.cpd.ua.es/servicioweb/publicos/pub_gestdocente.asmx?wsdl';

try {
    $cliente = new SoapClient(URL_WSDL, ['cache_wsdl' => WSDL_CACHE_NONE, 'connection_timeout' => 10]);
    $funciones = $cliente->__getFunctions();
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    $funciones = null;
}

if (PHP_SAPI === 'cli') {
    echo $funciones === null ? 'No se puede leer el WSDL (¿hay conexión?).' . PHP_EOL : implode(PHP_EOL, $funciones) . PHP_EOL;
    return;
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Funciones del servicio</title></head>
<body>
<h1>Funciones de pub_gestdocente</h1>
<?php if ($funciones === null): ?>
    <p>No se puede leer el WSDL del servicio. ¿Hay conexión a Internet?</p>
<?php else: ?>
    <p><?= count($funciones) ?> funciones (<?= count(array_unique($funciones)) ?> distintas).</p>
    <ul>
        <?php foreach ($funciones as $funcion): ?>
            <li><code><?= htmlspecialchars($funcion, ENT_QUOTES, 'UTF-8') ?></code></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</body>
</html>
