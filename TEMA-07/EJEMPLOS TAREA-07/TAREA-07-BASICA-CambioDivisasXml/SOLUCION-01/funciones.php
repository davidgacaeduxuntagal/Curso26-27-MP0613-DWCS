<?php
/*
 * funciones.php — Funciones auxiliares de la página y del servicio (no escriben nada).
 */
// tipos estrictos
declare(strict_types=1);

// function e(string $texto): string -> escapar un texto para escribirlo en HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// function textoDe(string $campo, string $defecto): string -> un campo GET como texto (sin avisos si falta o si es un array)
function textoDe(string $campo, string $defecto = ''): string
{
    $valor = $_GET[$campo] ?? $defecto;
    return is_string($valor) ? trim($valor) : '';                    // ?importe[]=1 llega como array: no vale
}

// function cargarTabla(): TablaCambios -> la tabla del día: caché de hoy, descarga del BCE o copia guardada
function cargarTabla(): TablaCambios
{
    if (!MODO_SIN_RED) {
        // 1) si ya lo descargamos hoy, no volvemos a molestar al BCE (publica los cambios una vez al día)
        if (is_file(CACHE_BCE) && date('Y-m-d', (int) filemtime(CACHE_BCE)) === date('Y-m-d')) {
            try {
                return TablaCambios::desdeXml((string) file_get_contents(CACHE_BCE));
            } catch (RuntimeException) {
                // la caché está estropeada: se descarga otra vez
            }
        }
        // 2) descargar el XML del día (como mucho 5 segundos; la @ evita el aviso si no hay red)
        $contexto = stream_context_create(['http' => ['timeout' => 5, 'user_agent' => AGENTE_USUARIO]]);
        $xml = @file_get_contents(URL_BCE, false, $contexto);
        if ($xml !== false) {
            try {
                $tabla = TablaCambios::desdeXml($xml);               // solo se guarda si es un XML válido
                if (!is_dir(dirname(CACHE_BCE))) {
                    @mkdir(dirname(CACHE_BCE), 0777, true);
                }
                @file_put_contents(CACHE_BCE, $xml, LOCK_EX);        // si no se puede guardar, se descargará otra vez
                return $tabla;
            } catch (RuntimeException) {
                // el BCE ha respondido algo que no es el XML esperado: usamos la copia
            }
        }
    }
    // 3) la copia guardada en datos/ (sin red, en las pruebas o si falla la descarga)
    if (!is_file(COPIA_BCE)) {
        throw new RuntimeException('No se encuentra la copia guardada de los cambios.');
    }
    return TablaCambios::desdeXml((string) file_get_contents(COPIA_BCE));
}

// function nombreMoneda(string $codigo): string -> "PLN — Esloti polaco" (o solo el código si no tiene nombre)
function nombreMoneda(string $codigo): string
{
    return isset(NOMBRES_MONEDAS[$codigo]) ? $codigo . ' — ' . NOMBRES_MONEDAS[$codigo] : $codigo;
}

// formatos: importes con 2 decimales, cambios con 4 y fechas AAAA-MM-DD como DD/MM/AAAA
function formatoImporte(float $importe): string
{
    return number_format($importe, 2, ',', '.');                     // 41214.2 -> "41.214,20"
}

function formatoCambio(float $cambio): string
{
    return number_format($cambio, 4, ',', '.');                      // 4.4663 -> "4,4663"
}

function formatoFecha(string $fecha): string
{
    $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
    return $dia === false ? $fecha : $dia->format('d/m/Y');          // "2026-12-14" -> "14/12/2026"
}

// function urlServicio(): string -> dirección de servidor.php: la variable de entorno URL_SERVICIO o la de esta misma carpeta
function urlServicio(): string
{
    $url = getenv('URL_SERVICIO');
    if (is_string($url) && $url !== '') {
        return $url;
    }
    // El mismo servidor y la misma carpeta que esta página. No usamos $_SERVER['HTTP_HOST']: lo escribe el
    // navegador (cabecera Host) y nos podrían hacer llamar a otro servidor. SERVER_ADDR es la dirección por la
    // que ha llegado esta petición (127.0.0.1, o ::1 en IPv6, que en una URL va entre corchetes).
    $ip = $_SERVER['SERVER_ADDR'] ?? '127.0.0.1';
    $ip = str_contains($ip, ':') ? "[$ip]" : $ip;
    $carpeta = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $carpeta = implode('/', array_map('rawurlencode', explode('/', $carpeta)));    // por si hay espacios
    return 'http://' . $ip . ':' . (int) ($_SERVER['SERVER_PORT'] ?? 80) . $carpeta . '/servidor.php';
}

// function crearCliente(): SoapClient -> cliente SOAP sin WSDL (location, uri, trace); con SOAP_LOCAL=1, un ClienteSoapLocal
function crearCliente(): SoapClient
{
    $opciones = [
        'location' => urlServicio(),          // sin WSDL: a qué dirección se envían las peticiones...
        'uri' => URI_SERVICIO,                // ...y qué espacio de nombres llevan (el mismo que en el servidor)
        'trace' => true,                      // guardar los mensajes para __getLastRequest() / __getLastResponse()
        'exceptions' => true,                 // los Fault llegan como excepciones SoapFault
        'connection_timeout' => 5,
    ];
    ini_set('default_socket_timeout', '10');  // no esperar más de 10 s la respuesta
    if (getenv('SOAP_LOCAL') === '1') {
        // Con php -S (atiende una petición cada vez) la página no puede llamar a servidor.php del mismo
        // servidor: se quedaría esperando. ClienteSoapLocal le pasa la petición a un SoapServer en este proceso.
        require_once __DIR__ . '/ServicioDivisas.php';
        require_once __DIR__ . '/ClienteSoapLocal.php';
        $servidor = new SoapServer(null, ['uri' => URI_SERVICIO]);
        $servidor->setClass(ServicioDivisas::class);
        return new ClienteSoapLocal($servidor, $opciones);
    }
    return new SoapClient(null, $opciones);   // null: SIN WSDL
}

// function xmlConSangria(string $xml): string -> el mensaje SOAP con una etiqueta por línea (si no es XML, tal cual)
function xmlConSangria(string $xml): string
{
    $documento = new DOMDocument();
    $documento->preserveWhiteSpace = false;
    $documento->formatOutput = true;
    if ($xml === '' || !@$documento->loadXML($xml)) {
        return $xml;
    }
    return rtrim((string) $documento->saveXML($documento->documentElement));
}
