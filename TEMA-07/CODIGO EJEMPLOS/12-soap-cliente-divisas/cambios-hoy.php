<?php
/*
 * cambios-hoy.php — Tipos de cambio del día: respuestas con tipos complejos, listas y el campo Amount.
 *
 * Operación ExchangeRatesLatest del Banco Central de Armenia (https://api.cba.am/exchangerates.asmx?WSDL).
 * Cada ExchangeRate dice cuántos drams armenios (AMD) valen "Amount" unidades de una divisa: para algunas
 * divisas Amount no es 1 (el rial iraní se da por cada 100). Para pasar de euros a otra divisa usamos el dram
 * como intermediario:  euros × (AMD por euro) ÷ (AMD por unidad de la otra divisa).
 *
 * SOAP_SINGLE_ELEMENT_ARRAYS: si una lista tiene un solo elemento, SoapClient la entrega como un objeto suelto
 * en lugar de un array de uno. Con esta opción llega SIEMPRE como array (y el foreach no falla).
 *
 * Ejecútalo en la terminal (php cambios-hoy.php) o en el navegador. NECESITA INTERNET.
 * Salida esperada (los valores cambian cada día):
 *   Cambios del 2026-12-15 (1 EUR = 385.64 AMD)
 *   100 EUR = 107,39 USD
 *   ...
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

const URL_WSDL = 'https://api.cba.am/exchangerates.asmx?WSDL';

try {
    $cliente = new SoapClient(URL_WSDL, [
        'cache_wsdl' => WSDL_CACHE_NONE,
        'connection_timeout' => 10,
        'features' => SOAP_SINGLE_ELEMENT_ARRAYS,
    ]);
    $resultado = $cliente->ExchangeRatesLatest()->ExchangeRatesLatestResult;
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());
    exit('No se puede consultar el servicio del Banco Central de Armenia. ¿Hay conexión a Internet?' . PHP_EOL);
}

// AMD por UNA unidad de cada divisa (Rate y Amount llegan como texto: los convertimos)
$amdPorUnidad = [];
foreach ($resultado->Rates->ExchangeRate as $cambio) {
    $amdPorUnidad[$cambio->ISO] = (float) $cambio->Rate / max(1, (int) $cambio->Amount);
}
if (!isset($amdPorUnidad['EUR'])) {
    exit('El servicio no ha devuelto el cambio del euro.' . PHP_EOL);
}

echo 'Cambios del ', substr($resultado->CurrentDate, 0, 10), ' (1 EUR = ', $amdPorUnidad['EUR'], ' AMD)', PHP_EOL;
foreach (['USD', 'GBP', 'JPY', 'CHF', 'IRR'] as $iso) {
    if (isset($amdPorUnidad[$iso])) {
        $importe = 100 * $amdPorUnidad['EUR'] / $amdPorUnidad[$iso];
        echo "100 EUR = ", number_format($importe, 2, ',', '.'), " $iso", PHP_EOL;
    }
}
