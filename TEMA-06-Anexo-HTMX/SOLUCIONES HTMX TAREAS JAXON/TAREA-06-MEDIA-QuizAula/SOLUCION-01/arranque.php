<?php
/*
 * arranque.php: lo incluyen todas las páginas de public/ y los dos puntos de entrada de htmx (panel.php y
 * pantalla.php). Carga la configuración y las clases (un autoload propio: sin Jaxon no hace falta Composer), inicia
 * la sesión y define las funciones comunes. No escribe nada: después se envían cabeceras (HX-Redirect, Location...).
 */
// cargar config.php y registrar el autoload de nuestras clases: QuizAula\Modelo\Partida -> src/Modelo/Partida.php
declare(strict_types=1);

require __DIR__ . '/config.php';

use QuizAula\Sesion;

// Lo mismo que hacía el autoload PSR-4 de Composer ("QuizAula\\": "src/"), en unas líneas: sin Jaxon no hay
// ninguna dependencia que instalar y no hace falta composer.json ni vendor/.
spl_autoload_register(function (string $clase): void {
    $prefijo = 'QuizAula\\';
    if (!str_starts_with($clase, $prefijo)) {
        return;                             // no es nuestra: que la busque otro autoload
    }
    $fichero = __DIR__ . '/src/' . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';
    if (is_file($fichero)) {
        require $fichero;
    }
});

// zona horaria e iniciar la sesión con opciones seguras (Sesion::iniciar)
date_default_timezone_set('Europe/Madrid');
Sesion::iniciar();

// los avisos que una página puede enseñar al llegar con ?aviso=clave (lista blanca: en la URL nunca va el texto)
const AVISOS = [
    'permiso' => 'Tu sesión ha terminado o no tienes permiso: vuelve a entrar.',
    'fuera' => 'No estás en ninguna partida: escribe su código y tu alias.',
];

// función e(): escapar un texto para HTML (también en los fragmentos que se devuelven a htmx)
function e(string|int|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// función esPeticionHtmx(): ¿la ha hecho htmx (cabecera HX-Request) y no es una restauración del historial?
// Solo sirve para decidir QUÉ se devuelve (un fragmento, HX-Redirect...), NUNCA como seguridad: cualquiera puede
// enviar esa cabecera.
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

// función campo(): un campo de texto del POST ('' si no llega o no es texto: campo[]=... llega como array)
function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? $valor : '';
}

// función avisoDeLaUrl(): el texto del aviso de ?aviso=clave ('' si no hay o no es una clave de AVISOS)
function avisoDeLaUrl(): string
{
    $clave = $_GET['aviso'] ?? null;
    return is_string($clave) ? (AVISOS[$clave] ?? '') : '';
}

// función fragmento(): el HTML de una vista de vistas/ con sus datos (para la página y para las respuestas a htmx)
function fragmento(string $vista, array $datos = []): string
{
    extract($datos, EXTR_SKIP);             // los datos los elige el programa, nunca vienen de $_POST
    ob_start();
    require __DIR__ . "/vistas/$vista.php";
    return (string) ob_get_clean();
}

// función irA(): ir a otra página. Con htmx, la cabecera HX-Redirect (un Location lo seguiría la propia petición de htmx y la página nueva acabaría DENTRO de la actual); sin htmx, Location
function irA(string $pagina): never
{
    if (esPeticionHtmx()) {
        http_response_code(204);            // sin contenido: htmx no intercambia nada y navega a la página
        header('HX-Redirect: ' . $pagina);
    } else {
        header('Location: ' . $pagina, true, 303);      // PRG: recargar la página no repite el POST
    }
    exit;
}

// función terminar(): responder con un código de error y un mensaje en texto plano, sin datos técnicos
// (los 4xx htmx no los intercambia: el mensaje solo se ve en la pestaña Red; los envía quien manipula la petición)
function terminar(int $codigo, string $mensaje): never
{
    http_response_code($codigo);
    header('Content-Type: text/plain; charset=UTF-8');
    echo $mensaje;
    exit;
}

// función accionPedida(): la acción del POST si está en la lista blanca y todos los campos son textos; si no, 400 (lo que con Jaxon era un método que no existe o unos argumentos que no son una lista)
function accionPedida(array $permitidas): string
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !esPeticionHtmx()) {
        // alguien abre la dirección en el navegador: aquí solo se contestan fragmentos para htmx
        terminar(400, 'Esta dirección solo atiende las peticiones de htmx de la página.');
    }
    foreach ($_POST as $nombre => $valor) {
        // las firmas del sondeo son el único campo que llega como array (firmas[partida]=...)
        if ($nombre === 'firmas') {
            continue;
        }
        if (!is_string($valor)) {
            terminar(400, 'Petición no válida.');
        }
    }
    $accion = $_POST['accion'] ?? null;
    if (!in_array($accion, $permitidas, true)) {
        terminar(400, 'Petición no válida.');
    }
    return $accion;
}

// función echarFuera(): sin la sesión que hace falta, 403 y HX-Redirect a la página de entrada con su aviso (con Jaxon: alert + redirect)
function echarFuera(string $pagina, string $aviso): never
{
    http_response_code(403);
    header("HX-Redirect: $pagina?aviso=$aviso");    // htmx la sigue aunque el código sea 403
    header('Content-Type: text/plain; charset=UTF-8');
    echo AVISOS[$aviso];
    exit;
}

// función exigirToken(): el token CSRF de la cabecera X-CSRF-Token (la pone hx-headers en <body>) debe ser el de la sesión; si no, 403 y HX-Refresh (la página se recarga y coge el token bueno)
function exigirToken(): void
{
    if (!Sesion::tokenValido($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        header('HX-Refresh: true');         // p. ej., si en otra pestaña se ha vuelto a entrar y el token ha cambiado
        terminar(403, 'La petición no es válida: recarga la página.');
    }
}

// función firmasRecibidas(): las firmas (md5) del HTML que el navegador tiene en cada bloque: firmas[partida]=... (solo textos)
function firmasRecibidas(): array
{
    $firmas = $_POST['firmas'] ?? [];
    return is_array($firmas) ? array_filter($firmas, 'is_string') : [];
}
