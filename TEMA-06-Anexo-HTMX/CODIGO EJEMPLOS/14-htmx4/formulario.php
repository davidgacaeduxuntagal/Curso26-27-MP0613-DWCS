<?php
/*
 * 14-htmx4/formulario.php
 * El formulario de registro con errores 422 en htmx 4.0.2.
 *  - En htmx 2, un 422 NO se intercambia: hacía falta <meta name="htmx-config"> con responseHandling (o
 *    responder 200). En htmx 4 se intercambian todas las respuestas salvo 204 y 304 (config.noSwap), así que
 *    registrar.php responde 422 con el formulario y sus errores y htmx lo pone en su sitio sin configurar nada.
 *  - Para volver al comportamiento de htmx 2: <meta name="htmx-config" content='{"noSwap": [204, 304, "4xx", "5xx"]}'>
 *    o, en un elemento, hx-status:4xx="swap:none".
 *  - novalidate: para ver la validación del servidor (el navegador no valida antes).
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/14-htmx4/formulario.php   F12 → Red: POST registrar.php → 422 con el formulario.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas-formulario.php';

echo vistaInicioPagina('Formulario con error 422 (htmx 4)');
echo vistaFormulario();
echo "\n</body>\n</html>\n";
