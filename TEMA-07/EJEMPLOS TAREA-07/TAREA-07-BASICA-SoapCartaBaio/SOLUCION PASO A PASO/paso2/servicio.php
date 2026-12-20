<?php
/*
 * >>> PASO 2 de 4: el servicio: carta.json, clase Plato, clase CartaBaio (getCategorias y getPlatos), WSDL a mano y servicio.php con SoapServer y classmap <<<
 *
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - servicio.php: el servicio web SOAP de la carta.
 *      GET  servicio.php?wsdl  devuelve el WSDL, con la soap:address apuntando a ESTE script.
 *      POST servicio.php       recibe un sobre SOAP, llama al método de CartaBaio y responde con otro sobre.
 *  - Pruébalo:  curl http://127.0.0.1:8000/servicio.php?wsdl
 */
// tipos estrictos y ficheros comunes: constantes, funciones, la clase Plato y la clase del servicio
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/Plato.php';
require_once __DIR__ . '/CartaBaio.php';

// GET servicio.php?wsdl: devolver el WSDL cambiando la dirección de soap:address por la URL de este script
if (isset($_GET['wsdl'])) {
    // Así el WSDL sirve en cualquier equipo y puerto (127.0.0.1:8000, XAMPP en htdocs...): no hay que tocarlo
    $esquema = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $urlEsteScript = $esquema . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $_SERVER['SCRIPT_NAME'];
    // la cabecera Host la escribe el cliente: se escapa para que no pueda romper el XML
    $urlEnXml = htmlspecialchars($urlEsteScript, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    header('Content-Type: text/xml; charset=utf-8');
    echo str_replace(DIRECCION_EN_WSDL, $urlEnXml, (string) file_get_contents(RUTA_WSDL));
    exit;
}

// cualquier otra petición que no sea POST (abrirlo en el navegador): explicar qué es esto
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Servicio SOAP de la carta del Bar Baio</title>'
        . '</head><body><h1>Servicio SOAP de la carta del Bar Baio</h1>'
        . '<p>Este es un servicio web SOAP: las peticiones se envían por POST. Su descripción está en '
        . '<a href="servicio.php?wsdl">servicio.php?wsdl</a>.</p></body></html>';
    exit;
}

// POST: el SoapServer lee el sobre de la petición, llama al método de CartaBaio y escribe la respuesta
$servidor = crearServidor();
$servidor->handle();
// NADA después de handle(): cualquier echo se añadiría al XML de la respuesta y la estropearía.
