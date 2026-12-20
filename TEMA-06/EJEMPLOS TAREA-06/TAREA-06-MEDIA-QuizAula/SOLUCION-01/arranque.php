<?php
/*
 * arranque.php: lo incluyen todas las páginas de public/ y ajax.php. Carga la configuración y las clases (autoload
 * de Composer), inicia la sesión, define las funciones comunes y configura Jaxon: a qué URL van las peticiones
 * (ajax.php) y qué clases puede llamar el navegador. No escribe nada: ajax.php envía cabeceras después de incluirlo.
 */
// cargar config.php y vendor/autoload.php (Composer: Jaxon y nuestras clases)
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/vendor/autoload.php';

use Jaxon\Jaxon;
use QuizAula\Sesion;
use function Jaxon\jaxon;
use Jaxon\Response\Response;

// zona horaria e iniciar la sesión con opciones seguras (Sesion::iniciar)
date_default_timezone_set('Europe/Madrid');
Sesion::iniciar();

// función e(): escapar un texto para HTML (también el HTML que se envía por AJAX)
function e(string|int|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// función campo(): un campo de texto del formulario que llega a Jaxon como array (o '' si no llega o no es texto)
function campo(mixed $formulario, string $nombre): string
{
    // jaxon.getFormValues('id') envía un objeto, que llega como array asociativo; pero cualquiera puede enviar otra
    // cosa (un texto, un número, un array dentro del campo...)
    if (!is_array($formulario) || !is_string($formulario[$nombre] ?? null)) {
        return '';
    }
    return $formulario[$nombre];
}

// función fragmento(): el HTML de una vista de vistas/ con sus datos (para enviarlo por AJAX)
function fragmento(string $vista, array $datos = []): string
{
    extract($datos, EXTR_SKIP);             // los datos los elige el programa, nunca vienen de $_POST
    ob_start();
    require __DIR__ . "/vistas/$vista.php";
    return (string) ob_get_clean();
}

// función bloque(): añadir a la respuesta de Jaxon la orden de poner ese HTML en el elemento con ese id
function bloque(Response $respuesta, string $id, string $html): void
{
    // solo si ha cambiado: si este navegador ya tiene ese mismo HTML, no se envía
    if (!Sesion::haCambiado($id, $html)) {
        return;
    }
    $respuesta->html($id, $html);
}

// Jaxon: las peticiones van a ajax.php y el navegador puede llamar a los métodos públicos de PanelProfesor
$jaxon = jaxon();
$jaxon->setOption('core.request.uri', 'ajax.php');           // relativa a la página: todas están en public/
$jaxon->setOption('core.language', 'es');                    // mensajes de Jaxon (en la consola) en español
$jaxon->register(Jaxon::CALLABLE_CLASS, PanelProfesor::class);      // en JavaScript: JaxonPanelProfesor.metodo()
// y los de PantallaAlumno
$jaxon->register(Jaxon::CALLABLE_CLASS, PantallaAlumno::class);     // en JavaScript: JaxonPantallaAlumno.metodo()
