<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-07 MEDIA: API REST de préstamos de portátiles del IES de Rodeira — controlador frontal
 *  - TODAS las peticiones pasan por este fichero:  php -S 127.0.0.1:8000 -t public public/index.php
 *  - el enrutador elige el método del controlador según MÉTODO + RUTA; los controladores usan los repositorios
 *    (SQL), el validador y la autenticación, y devuelven un objeto Respuesta (JSON o application/problem+json);
 *  - cualquier ErrorHttp se convierte aquí en su respuesta de error; cualquier otro error, en un 500 sin
 *    detalles técnicos (el detalle va al registro de errores con error_log).
 */
declare(strict_types=1);

use Prestamos\Controlador\PortatilesControlador;
use Prestamos\Datos\Conexion;
use Prestamos\Datos\PortatilRepositorio;
use Prestamos\Http\Enrutador;
use Prestamos\Http\ErrorHttp;
use Prestamos\Http\Peticion;
use Prestamos\Http\Respuesta;
use Prestamos\Autenticacion;
use Prestamos\Controlador\TokensControlador;
use Prestamos\Datos\UsuarioRepositorio;
use Prestamos\Controlador\PrestamosControlador;
use Prestamos\Datos\PrestamoRepositorio;

// cargar el autoload de Composer (PSR-4: Prestamos\ → src/) y la configuración
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config.php';

// try: todo lo que sigue puede lanzar ErrorHttp (4xx) o cualquier otro error (500)
try {
    // leer la petición y abrir la base de datos
    $peticion = Peticion::desdeGlobales();
    $bd = Conexion::abrir(BD_FICHERO, BD_SCRIPT);

    // autenticación: salvo la raíz, la documentación y POST /api/v1/tokens, todo exige un token Bearer válido (401)
    $autenticacion = new Autenticacion(new UsuarioRepositorio($bd), TOKEN_SEGUNDOS);
    $esPublica = !str_starts_with($peticion->ruta, '/api/')
        || ($peticion->metodo === 'POST' && $peticion->ruta === '/api/v1/tokens');
    if (!$esPublica) {
        $peticion->usuario = $autenticacion->usuarioDe($peticion);
    }

    // crear los controladores con sus repositorios
    $portatiles = new PortatilRepositorio($bd);
    $ctlPortatiles = new PortatilesControlador($portatiles);
    $ctlTokens = new TokensControlador($autenticacion);
    $ctlPrestamos = new PrestamosControlador(new PrestamoRepositorio($bd), $portatiles, HOY);

    // registrar las rutas: la raíz (qué hay en la API), el contrato openapi.yaml y los portátiles
    $enrutador = new Enrutador();
    $enrutador->get('/', fn(): Respuesta => Respuesta::json([
        'api' => 'Préstamos de portátiles del IES de Rodeira',
        'version' => 'v1',
        'documentacion' => '/openapi.yaml',
        'recursos' => ['/api/v1/tokens', '/api/v1/portatiles', '/api/v1/prestamos'],
    ]));
    $enrutador->get('/openapi.yaml', fn(): Respuesta => new Respuesta(200,
        ['Content-Type' => 'application/yaml; charset=utf-8'], (string) file_get_contents(__DIR__ . '/../openapi.yaml')));
    $enrutador->get('/api/v1/portatiles', [$ctlPortatiles, 'listar']);
    $enrutador->get('/api/v1/portatiles/{id}', [$ctlPortatiles, 'ver']);
    // rutas de los tokens: iniciar y cerrar sesión
    $enrutador->post('/api/v1/tokens', [$ctlTokens, 'crear']);
    $enrutador->delete('/api/v1/tokens/actual', [$ctlTokens, 'borrar']);
    // rutas de los préstamos: listar, crear y consultar
    $enrutador->get('/api/v1/prestamos', [$ctlPrestamos, 'listar']);
    $enrutador->post('/api/v1/prestamos', [$ctlPrestamos, 'crear']);
    $enrutador->get('/api/v1/prestamos/{id}', [$ctlPrestamos, 'ver']);
    // rutas para cambiar (PATCH) y anular (DELETE) un préstamo
    $enrutador->patch('/api/v1/prestamos/{id}', [$ctlPrestamos, 'modificar']);
    $enrutador->delete('/api/v1/prestamos/{id}', [$ctlPrestamos, 'anular']);

    // ejecutar la acción de la ruta (404 o 405 si no hay)
    $respuesta = $enrutador->despachar($peticion);
} catch (ErrorHttp $error) {
    $respuesta = $error->aRespuesta();
} catch (Throwable $error) {
    error_log('API de préstamos: ' . $error);           // el detalle, solo en el registro del servidor
    $respuesta = Respuesta::problema(500, 'Error interno', 'No se ha podido completar la petición. Inténtalo más tarde.');
}

// enviar la respuesta
$respuesta->enviar();
