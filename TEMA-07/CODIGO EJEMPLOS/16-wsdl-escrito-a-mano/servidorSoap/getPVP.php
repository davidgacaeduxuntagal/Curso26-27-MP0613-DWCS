<?php
/*
 * servidorSoap/getPVP.php — Servicio SOAP con WSDL escrito a mano (getPVP.wsdl) que consulta la base de datos de la
 * tienda: getPVP('KSTMSDHC8GB') devuelve 10.2.
 *
 * Necesita la base de datos "proyecto" (scripts de la carpeta datos/, usuario gestor / secreto).
 * Arráncalo desde esta carpeta (php -S 127.0.0.1:8000) y usa ../clienteSoap/consumir-pvp.php.
 * Los errores llegan al cliente como SoapFault:
 *   - Client: el código no es válido o no existe ese producto (la culpa es de la petición);
 *   - Server: la base de datos no responde (la culpa es del servidor). El detalle técnico va al registro.
 * Una función suelta se publica con addFunction() (con una clase sería setClass()).
 */
declare(strict_types=1);

if (PHP_SAPI === 'cli') {
    echo 'Este fichero es un servicio web: arráncalo con "php -S 127.0.0.1:8000" en su carpeta.', PHP_EOL;
    return;
}

ini_set('display_errors', '0');

/** Conexión PDO a la base de datos "proyecto" (una por petición). */
function conectar(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . (getenv('DB_HOST') ?: 'localhost') . ';port=' . (getenv('DB_PUERTO') ?: '3306')
            . ';dbname=' . (getenv('DB_NOMBRE') ?: 'proyecto') . ';charset=utf8mb4';
        $pdo = new PDO($dsn, 'gestor', 'secreto', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function getPVP(string $codigo): float
{
    $codigo = trim($codigo);
    if ($codigo === '' || mb_strlen($codigo) > 50) {
        throw new SoapFault('Client', 'El código del producto no es válido.');
    }
    try {
        $consulta = conectar()->prepare('SELECT pvp FROM productos WHERE nombre_corto = :codigo');
        $consulta->execute([':codigo' => $codigo]);
        $pvp = $consulta->fetchColumn();
    } catch (PDOException $ex) {
        error_log('getPVP: ' . $ex->getMessage());
        throw new SoapFault('Server', 'El servicio no está disponible en este momento.');
    }
    if ($pvp === false) {
        throw new SoapFault('Client', "No existe ningún producto con el código $codigo.");
    }
    return (float) $pvp;
}

$rutaWsdl = __DIR__ . '/getPVP.wsdl';
if (isset($_GET['wsdl'])) {
    header('Content-Type: text/xml; charset=UTF-8');
    echo str_replace('http://127.0.0.1:8000/getPVP.php', 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'],
        (string) file_get_contents($rutaWsdl));
    exit;
}

$servidor = new SoapServer($rutaWsdl, ['cache_wsdl' => WSDL_CACHE_NONE]);
$servidor->addFunction('getPVP');
$servidor->handle();
