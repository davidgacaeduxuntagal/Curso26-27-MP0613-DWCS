<?php
/*
 * 14-htmx4/vistas-lista.php
 * Las tareas de la sesión (lista inicial con dos tareas) y su vista (contenido de <ul id="lista">).
 */
declare(strict_types=1);

/** @return array<int, string> id => texto */
function tareas(): array
{
    return $_SESSION['tareas'] ??= [1 => 'Repasar htmx 2', 2 => 'Leer la guía de migración a htmx 4'];
}

function vistaTareas(): string
{
    $html = '';
    foreach (tareas() as $id => $texto) {
        // hx-ignore: htmx no procesa nada de lo que hay dentro (texto del usuario); el botón está fuera
        $html .= '<li><span hx-ignore>' . e($texto) . '</span> '
            . '<button class="secundario" hx-delete="tareas.php?id=' . $id . '">Borrar</button></li>';
    }
    return $html === '' ? '<li class="nota">No hay tareas.</li>' : $html;
}
