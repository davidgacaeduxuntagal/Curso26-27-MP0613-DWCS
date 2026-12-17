<?php
/*
 * >>> PASO 5 de 6: alta con validación (errores y valores en la sesión), número de serie repetido y código único <<<
 *
 * Clases\Vista: envuelve Blade (philo/laravel-blade) para que las páginas solo tengan que escribir
 * (new Vista())->mostrar('vequipos', compact('equipos', ...)). Añade siempre a la vista el mensaje flash.
 */
namespace Clases;

use Philo\Blade\Blade;

// class Vista: un objeto Blade con las carpetas views/ y cache/
class Vista
{
    // private Blade $blade
    private Blade $blade;

    // __construct(): crea el objeto Blade (las vistas en views/, las plantillas compiladas en cache/)
    public function __construct()
    {
        $this->blade = new Blade(__DIR__ . '/../views', __DIR__ . '/../cache');
    }

    // public function mostrar(string $vista, array $datos = []): void -> pinta la vista con sus datos y el mensaje flash
    public function mostrar(string $vista, array $datos = []): void
    {
        $datos['mensaje'] = Mensaje::sacar();
        echo $this->blade->view()->make($vista, $datos)->render();
    }
}
