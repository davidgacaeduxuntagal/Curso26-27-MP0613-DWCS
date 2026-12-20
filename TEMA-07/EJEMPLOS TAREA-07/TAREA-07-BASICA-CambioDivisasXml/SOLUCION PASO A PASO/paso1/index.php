<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-07 BÁSICA: Conversor de divisas Erasmus+ (XML del BCE y servicio SOAP sin WSDL)
 *  - TablaCambios.php lee con SimpleXML el XML de los cambios del Banco Central Europeo.
 *  - servidor.php publica la clase ServicioDivisas con un SoapServer SIN WSDL (opción uri).
 *  - index.php (esta página) es el CLIENTE: pide los datos al servicio con un SoapClient sin WSDL
 *    (location + uri) y enseña el resultado, el mensaje del SoapFault y los mensajes SOAP de la última llamada.
 */
// TODO: tipos estrictos y ficheros comunes: constantes, funciones y la tabla de cambios

// TODO: leer el formulario (GET, no cambia nada) sin avisos: importe, moneda de origen y moneda de destino

// TODO: llamar al servicio SOAP: monedas y fecha para el formulario y, si se pulsa Convertir, los cambios y la conversión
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
            <!-- TODO: importe pegajoso (el que se ha escrito) -->
            <input type="text" name="importe" value="100" inputmode="decimal" size="12" required>
        </label>
        <label>De
            <select name="de">
                <!-- TODO: una opción por moneda; queda elegida la del formulario -->
            </select>
        </label>
        <label>A
            <select name="a">
                <!-- TODO: una opción por moneda; queda elegida la del formulario -->
            </select>
        </label>
        <button name="convertir" value="1">Convertir</button>
    </form>

    <!-- TODO: el mensaje del SoapFault o el resultado con el cambio aplicado -->

    <!-- TODO: los mensajes SOAP de la última llamada (escapados: son XML) en un details -->
</main>
<footer>
    <!-- TODO: fecha de los cambios y fuente -->
</footer>
</body>
</html>
