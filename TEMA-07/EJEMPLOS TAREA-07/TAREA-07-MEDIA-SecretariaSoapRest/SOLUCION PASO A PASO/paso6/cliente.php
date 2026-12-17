<?php
/*
 * cliente.php — La web de las familias: un CLIENTE de los servicios de la secretaría (no toca la base de datos:
 * todo lo pide por SOAP o por REST a través de la interfaz ClienteNotas). La incluye public/index.php:
 *   GET  /        sin sesión, el formulario de entrada; con sesión, los hijos y la tabla de notas
 *                 (?nia=10230001&evaluacion=2)
 *   POST /entrar  pide un token al servicio (login) y lo guarda en la sesión
 *   POST /salir   cierra la sesión
 */
declare(strict_types=1);

use Secretaria\Bd;
use Secretaria\Cliente\ClienteNotas;
use Secretaria\Cliente\ClienteSoap;
use Secretaria\Cliente\ClienteSoapLocal;
use Secretaria\Cliente\ErrorCliente;
use Secretaria\ServicioNotas;
use Secretaria\Soap\FachadaSoap;
use Secretaria\Cliente\ClienteRest;
use Secretaria\Cliente\ClienteRestLocal;
use Secretaria\Rest\ApiRest;

// función conectar(string $servicio): ClienteNotas -> el cliente del servicio elegido (local si SERVICIO_LOCAL)
function conectar(string $servicio): ClienteNotas
{
    // por REST: ClienteRest con cURL o, en local, ClienteRestLocal (llama a ApiRest sin pasar por la red)
    if ($servicio === 'rest') {
        return SERVICIO_LOCAL ? new ClienteRestLocal(new ApiRest(new ServicioNotas(Bd::pdo())))
                              : new ClienteRest(URL_SERVICIO . '/api/v1');
    }
    try {
        $soap = SERVICIO_LOCAL
            ? new ClienteSoapLocal(FachadaSoap::crearServidor(new ServicioNotas(Bd::pdo())), RUTA_WSDL, ClienteSoap::OPCIONES)
            : new SoapClient(URL_SERVICIO . '/soap?wsdl', ClienteSoap::OPCIONES);
    } catch (SoapFault $fault) {                              // no se puede leer el WSDL: el servicio no responde
        error_log('Cliente SOAP: ' . $fault->getMessage());
        throw new ErrorCliente(ErrorCliente::SIN_SERVICIO);
    }
    return new ClienteSoap($soap);
}

// función comprobarCsrf(): void -> 400 si el token del formulario no coincide con el de la sesión
function comprobarCsrf(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals($_SESSION['csrf'], $enviado)) {
        http_response_code(400);
        vista('error', ['mensaje' => 'La petición no es válida: recarga la página y vuelve a intentarlo.']);
        exit;
    }
}

// iniciar la sesión (con nombre propio), crear el token CSRF y recoger el mensaje flash
session_name('SECRETARIA');          // otra aplicación del mismo servidor (localhost) no comparte la cookie PHPSESSID
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// POST /entrar: validar el formulario, pedir el token al servicio y guardarlo en la sesión (PRG)
if ($ruta === '/entrar' && $metodo === 'POST') {
    comprobarCsrf();
    $usuario = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
    $clave = is_string($_POST['clave'] ?? null) ? $_POST['clave'] : '';
    // el servicio elegido en el formulario (lista blanca: 'soap' o 'rest'; si no, el de config.php)
    $servicio = in_array($_POST['servicio'] ?? null, ['soap', 'rest'], true) ? $_POST['servicio'] : CLIENTE_SERVICIO;
    $error = null;
    if ($usuario === '' || $clave === '') {
        $error = 'Escribe el usuario y la contraseña.';
    } else {
        try {
            $token = conectar($servicio)->login($usuario, $clave);
            session_regenerate_id(true);
            $_SESSION['token'] = $token;
            $_SESSION['usuario'] = $usuario;
            $_SESSION['servicio'] = $servicio;
            $_SESSION['flash'] = "Hola, $usuario. Estas son las notas de tus hijos.";
            irA('./');
        } catch (ErrorCliente $e) {
            $error = $e->getMessage();
        }
    }
    vista('entrar', ['error' => $error, 'usuario' => $usuario, 'servicio' => $servicio, 'flash' => null]);
    return;
}

// POST /salir: cerrar la sesión y volver al formulario de entrada
if ($ruta === '/salir' && $metodo === 'POST') {
    comprobarCsrf();
    $_SESSION = [];
    session_destroy();
    irA('./');
}

// cualquier otra ruta (o /entrar y /salir con GET): 404
if ($ruta !== '/') {
    http_response_code(404);
    vista('error', ['mensaje' => 'Esa página no existe.']);
    return;
}

// sin sesión (o con una sesión incompleta): el formulario de entrada
if (!is_string($_SESSION['token'] ?? null) || !in_array($_SESSION['servicio'] ?? null, ['soap', 'rest'], true)) {
    // con el servicio de config.php marcado
    $servicio = CLIENTE_SERVICIO;
    vista('entrar', ['error' => null, 'usuario' => '', 'servicio' => $servicio, 'flash' => $flash]);
    return;
}

// con sesión: leer y validar ?nia (8 cifras) y ?evaluacion (entero; por defecto la 1ª)
$nia = is_string($_GET['nia'] ?? null) ? $_GET['nia'] : '';
$evaluacion = filter_var($_GET['evaluacion'] ?? '1', FILTER_VALIDATE_INT);
$error = null;
if ($nia !== '' && preg_match('/^\d{8}$/', $nia) !== 1) {
    $error = 'Elige uno de tus hijos de la lista.';
} elseif ($evaluacion === false) {
    $error = 'Elige una evaluación de la lista.';
}

// pedir al servicio los hijos y las notas (si el token ya no vale, volver a entrar)
$cliente = null;
$alumnos = [];
$notas = [];
try {
    $cliente = conectar($_SESSION['servicio']);
    $alumnos = $cliente->alumnos($_SESSION['token']);
    if ($error === null && $alumnos !== []) {
        $nia = $nia === '' ? $alumnos[0]->nia : $nia;
        $notas = $cliente->notas($_SESSION['token'], $nia, $evaluacion);
    }
} catch (ErrorCliente $e) {
    if ($e->volverAEntrar) {
        unset($_SESSION['token'], $_SESSION['usuario'], $_SESSION['servicio']);
        $_SESSION['flash'] = 'Tu sesión ha caducado: vuelve a entrar.';
        irA('./');
    }
    $error = $e->getMessage();
}

// mostrar la vista con los hijos, la tabla de notas y la media
vista('notas', [
    'alumnos' => $alumnos,
    'nia' => $nia,
    'evaluacion' => is_int($evaluacion) ? $evaluacion : 1,
    'notas' => $notas,
    'error' => $error,
    'flash' => $flash,
    // qué servicio se usa y los últimos mensajes (con el token recortado: no se enseña entero)
    'servicio' => $cliente?->nombre() ?? '',
    'mensajes' => str_replace($_SESSION['token'], substr($_SESSION['token'], 0, 8) . '…', $cliente?->ultimosMensajes() ?? ['', '']),
]);
