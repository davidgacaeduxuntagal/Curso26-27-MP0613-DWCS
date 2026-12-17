<?php
/*
 * Escape\Vista — Envuelve Blade (philo/laravel-blade) para que la página solo tenga que decir qué vista quiere
 */
// namespace Escape y use de la clase Blade de la librería
namespace Escape;

use Philo\Blade\Blade;

// class Vista: un objeto Blade con las carpetas views/ (plantillas) y cache/ (plantillas compiladas)
final class Vista
{
    private Blade $blade;

    public function __construct()
    {
        $this->blade = new Blade(__DIR__ . '/../views', __DIR__ . '/../cache');
    }

    // pintar(string $vista, array $datos): string -> el HTML de una vista con sus datos
    public function pintar(string $vista, array $datos = []): string
    {
        return $this->blade->view()->make($vista, $datos)->render();
    }
}
