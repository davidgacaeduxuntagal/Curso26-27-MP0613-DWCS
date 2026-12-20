<?php
/*
 * arranque.php: lo primero que incluye cada página de public/. Carga la configuración y el autoload de
 * Composer, inicia la sesión y define las pocas funciones globales de la aplicación: e(), euros(), vista(),
 * irA() y campo(). Todo lo demás son clases de src/.
 */
declare(strict_types=1);

// cargar la configuración y el autoload de Composer (carga las clases de src/ cuando se usan)
require __DIR__ . '/config.php';
require __DIR__ . '/vendor/autoload.php';

// zona horaria: las reglas de las reservas dependen de la fecha y la hora actuales
date_default_timezone_set('Europe/Madrid');

// TODO: iniciar (o reanudar) la sesión en TODAS las páginas, antes de escribir nada

// función e(): escapar un texto para escribirlo en el HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función euros(): 8.5 -> "8,50 €"
function euros(float $cantidad): string
{
    return number_format($cantidad, 2, ',', '.') . ' €';
}

// función vista(): muestra views/$nombre.php con las variables de $datos (separa el controlador de la vista)
function vista(string $nombre, array $datos = []): void
{
    // TODO: datos que necesitan todas las vistas: el usuario conectado, el token CSRF y el mensaje flash
    // extract() crea una variable por cada clave: ['pistas' => [...]] -> $pistas. Los datos los elige el
    // controlador; nunca se hace extract() de lo que manda el usuario ($_GET, $_POST...)
    extract($datos, EXTR_SKIP);
    require __DIR__ . '/views/' . basename($nombre) . '.php';
}

// TODO: función irA(): redirigir a otra página y terminar (header() y exit, siempre juntos)

// TODO: función campo(): un campo de $_POST como texto ('' si no llega o si llega un array)

// manejador de excepciones: el detalle técnico va al registro de errores; el usuario ve un mensaje claro
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    vista('error', [
        'titulo'  => 'No se ha podido completar la operación',
        'mensaje' => 'Ahora mismo no podemos atender tu petición. Inténtalo de nuevo dentro de un rato.',
        'usuario' => null,
    ]);
});
