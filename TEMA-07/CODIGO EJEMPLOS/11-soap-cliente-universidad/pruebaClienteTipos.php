<?php
/*
 * pruebaClienteTipos.php — __getTypes(): los tipos de datos (types del WSDL) que usa el servicio.
 *
 * Ábrelo en el navegador (lista HTML) o ejecútalo en la terminal. NECESITA INTERNET.
 * Busca en la lista "struct wstitulosuni" (los parámetros: plengua y pcurso, strings) y
 * "struct ClaseTitulosUni" (cada titulación: codigo, nombre, tipo, area, url, imagen).
 */
declare(strict_types=1);

const URL_WSDL = 'https://cvnet.cpd.ua.es/servicioweb/publicos/pub_gestdocente.asmx?wsdl';

try {
    $cliente = new SoapClient(URL_WSDL, ['cache_wsdl' => WSDL_CACHE_NONE, 'connection_timeout' => 10]);
    $tipos = $cliente->__getTypes();
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    $tipos = null;
}

if (PHP_SAPI === 'cli') {
    echo $tipos === null ? 'No se puede leer el WSDL (¿hay conexión?).' . PHP_EOL : implode(PHP_EOL, $tipos) . PHP_EOL;
    return;
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Tipos del servicio</title></head>
<body>
<h1>Tipos de pub_gestdocente</h1>
<?php if ($tipos === null): ?>
    <p>No se puede leer el WSDL del servicio. ¿Hay conexión a Internet?</p>
<?php else: ?>
    <ul>
        <?php foreach ($tipos as $tipo): ?>
            <li><pre><?= htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8') ?></pre></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</body>
</html>
