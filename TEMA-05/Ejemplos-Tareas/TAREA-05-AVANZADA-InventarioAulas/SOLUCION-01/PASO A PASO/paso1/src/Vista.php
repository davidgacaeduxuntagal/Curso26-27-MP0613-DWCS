<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * Clases\Vista: envuelve Blade (philo/laravel-blade) para que las páginas solo tengan que escribir
 * (new Vista())->mostrar('vequipos', compact('equipos', ...)). Añade siempre a la vista el mensaje flash.
 */

// TODO: class Vista: un objeto Blade con las carpetas views/ y cache/
    // TODO: private Blade $blade
    // TODO: __construct(): crea el objeto Blade (las vistas en views/, las plantillas compiladas en cache/)
    // TODO: public function mostrar(string $vista, array $datos = []): void -> pinta la vista con sus datos y el mensaje flash
