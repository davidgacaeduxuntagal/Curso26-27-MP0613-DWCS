<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-07 BÁSICA: Conversor de divisas Erasmus+ (XML del BCE y servicio SOAP sin WSDL)
 *  - TablaCambios.php lee con SimpleXML el XML de los cambios del Banco Central Europeo.
 *  - servidor.php publica la clase ServicioDivisas con un SoapServer SIN WSDL (opción uri).
 *  - index.php (esta página) es el CLIENTE: pide los datos al servicio con un SoapClient sin WSDL
 *    (location + uri) y enseña el resultado, el mensaje del SoapFault y los mensajes SOAP de la última llamada.
 */
// tipos estrictos y ficheros comunes: constantes, funciones y la tabla de cambios
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';
require __DIR__ . '/TablaCambios.php';

// leer el formulario (GET, no cambia nada) sin avisos: importe, moneda de origen y moneda de destino
$importe = textoDe('importe', '100');
$de = strtoupper(textoDe('de', 'EUR'));      // los códigos, en mayúsculas: "pln" -> "PLN"
$a = strtoupper(textoDe('a', 'PLN'));
$convertir = isset($_GET['convertir']);
$monedas = [];             // códigos para los desplegables
$fecha = '';               // fecha de los cambios (AAAA-MM-DD)
$resultado = null;         // importe convertido (float) si todo va bien
$error = '';               // mensaje del SoapFault

// llamar al servicio SOAP: monedas y fecha para el formulario y, si se pulsa Convertir, los cambios y la conversión
$cliente = crearCliente();
try {
    $monedas = $cliente->monedas();
    $fecha = $cliente->fecha();
    if ($convertir) {
        $cambioDe = $cliente->cambio($de);                         // 1 EUR = X monedas "de"
        $cambioA = $cliente->cambio($a);                           // 1 EUR = Y monedas "a"
        $resultado = $cliente->convertir($importe, $de, $a);       // la última llamada: la de "Mensajes SOAP"
    }
} catch (SoapFault $fault) {
    // faultcode "HTTP": no se ha podido hablar con el servicio; si no, es un Fault que ha enviado el servicio
    $error = $fault->faultcode === 'HTTP'
        ? 'No se puede contactar con el servicio de divisas en ' . urlServicio() . '. ¿Usas php -S? Lee el README.'
        : $fault->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conversor de divisas Erasmus+</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Conversor de divisas Erasmus+</h1>
    <p>Oficina de movilidad del IES de Rodeira · cambios de referencia del Banco Central Europeo</p>
</header>
<main>
    <form method="get" action="index.php" class="conversor">
        <label>Importe
            <!-- importe pegajoso (el que se ha escrito) -->
            <input type="text" name="importe" value="<?= e($importe) ?>" inputmode="decimal" size="12" required>
        </label>
        <label>De
            <select name="de">
                <!-- una opción por moneda; queda elegida la del formulario -->
                <?php foreach ($monedas as $codigo): ?>
                    <option value="<?= e($codigo) ?>"<?= $codigo === $de ? ' selected' : '' ?>><?= e(nombreMoneda($codigo)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>A
            <select name="a">
                <!-- una opción por moneda; queda elegida la del formulario -->
                <?php foreach ($monedas as $codigo): ?>
                    <option value="<?= e($codigo) ?>"<?= $codigo === $a ? ' selected' : '' ?>><?= e(nombreMoneda($codigo)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button name="convertir" value="1">Convertir</button>
    </form>

    <!-- el mensaje del SoapFault o el resultado con el cambio aplicado -->
    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php elseif ($resultado !== null): ?>
        <p class="resultado">
            <?= formatoImporte((float) str_replace(',', '.', $importe)) ?> <?= e($de) ?> =
            <strong><?= formatoImporte($resultado) ?> <?= e($a) ?></strong>
        </p>
        <p class="nota">Cambio aplicado: 1 <?= e($de) ?> = <?= formatoCambio($cambioA / $cambioDe) ?> <?= e($a) ?>
            <?php if ($de !== 'EUR' && $a !== 'EUR'): ?>
                (pasando por el euro: 1 EUR = <?= formatoCambio($cambioDe) ?> <?= e($de) ?> y 1 EUR = <?= formatoCambio($cambioA) ?> <?= e($a) ?>)
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <!-- los mensajes SOAP de la última llamada (escapados: son XML) en un details -->
    <?php if ($convertir && $cliente->__getLastRequest() !== null): ?>
        <details>
            <summary>Ver los mensajes SOAP de la última llamada</summary>
            <h3>Petición (POST a <?= e(urlServicio()) ?>)</h3>
            <pre><?= e(xmlConSangria((string) $cliente->__getLastRequest())) ?></pre>
            <h3>Respuesta</h3>
            <pre><?= e(xmlConSangria((string) $cliente->__getLastResponse())) ?></pre>
        </details>
    <?php endif; ?>
</main>
<footer>
    <!-- fecha de los cambios y fuente -->
    <p>Cambios de referencia del <?= e(formatoFecha($fecha)) ?>. Fuente: Banco Central Europeo
        (<a href="https://www.ecb.europa.eu/stats/policy_and_exchange_rates/euro_reference_exchange_rates/html/index.es.html">tipos de cambio de referencia del euro</a>).
        Son orientativos: tu banco aplicará su propio cambio y sus comisiones.</p>
</footer>
</body>
</html>
