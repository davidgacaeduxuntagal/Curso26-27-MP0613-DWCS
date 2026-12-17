<?php
/*
 * 12-jquery4php/public/primer-ejemplo.php
 * jQuery4PHP: PHP que ESCRIBE código jQuery. No hace llamadas AJAX a funciones PHP como Jaxon: traduce
 *     YsJQuery::newInstance()->onClick()->in('#boton')->execute('...')
 * al JavaScript  jQuery('#boton').click(function(){ ... })  y lo escribe en la página.
 * Por eso la página tiene que cargar la librería jQuery (JavaScript).
 *
 * AVISO: jQuery4PHP (yepsua/jquery4php) está ABANDONADA: no se actualiza desde hace años (Composer lo avisa al
 * instalarla). Funciona con PHP 8.2, pero dentro de su código pasa null a funciones como strlen() o trim(), y
 * PHP 8.1+ avisa con mensajes "Deprecated" que aparecerían en mitad de la página. Como el fallo está en la
 * librería (no en nuestro código) y no tiene arreglo, estas páginas ocultan SOLO los avisos E_DEPRECATED; los
 * errores y warnings se siguen viendo. En un proyecto nuevo es más sencillo escribir jQuery (o JavaScript) directamente.
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/12-jquery4php/public/primer-ejemplo.php  ("Ver código fuente": el jQuery generado).
 */
declare(strict_types=1);

error_reporting(E_ALL & ~E_DEPRECATED);      // ver el aviso de arriba

require __DIR__ . '/../vendor/autoload.php';
YsJQueryAutoloader::register();               // carga las clases de la librería (YsJQuery, YsJsFunction...)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Primer ejemplo de jQuery4PHP</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs"
            crossorigin="anonymous"></script>
</head>
<body>
<button type="button" id="enviar">Pulsa aquí</button>
<button type="button" id="botonCarta">Ver / ocultar la lista</button>
<ul id="carta" style="display: none;">
    <li>Nintendo 3DS negro</li>
    <li>PS3 con disco duro de 320GB</li>
</ul>

<?php
// 1) Paso a paso: un objeto, sus métodos y write() para escribir el <script>
$jq = YsJQuery::newInstance();
$jq->onClick();                                   // evento click...
$jq->in('#enviar');                               // ...del elemento con id="enviar"...
$jq->execute('alert("Has pulsado el botón.")');   // ...ejecuta este código JavaScript
$jq->write();

// 2) Lo mismo encadenando los métodos; echo hace lo mismo que write()
echo YsJQuery::newInstance()
    ->onClick()
    ->in('#botonCarta')
    ->execute("jQuery('#carta').slideToggle(400)");
?>
</body>
</html>
