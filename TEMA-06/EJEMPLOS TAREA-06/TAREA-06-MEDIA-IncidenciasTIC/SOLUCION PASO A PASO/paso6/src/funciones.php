<?php
/*
 * src/funciones.php: funciones para escribir HTML (las carga Composer: "files" en composer.json).
 * Las usan las páginas al dibujarse Y la clase Tablon al responder por AJAX: el HTML de una fila se escribe en un
 * solo sitio y siempre escapado.
 */
declare(strict_types=1);

use Tic\Modelo\Estado;
use Tic\Modelo\Usuario;

// función e(string $texto): string -> htmlspecialchars con ENT_QUOTES y UTF-8
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función fecha(string $fechaHora): string -> '2026-12-14 13:35:00' => '14/12/2026 13:35'
function fecha(string $fechaHora): string
{
    return (new DateTimeImmutable($fechaHora))->format('d/m/Y H:i');
}

// función celdasIncidencia(array $incidencia, Usuario $usuario): string -> los <td> de una incidencia, todo escapado
function celdasIncidencia(array $incidencia, Usuario $usuario): string
{
    $id = (int) $incidencia['id'];
    $estado = Estado::from($incidencia['estado']);
    $descripcion = e($incidencia['descripcion']);
    if ($incidencia['comentario'] !== null) {
        $descripcion .= '<br><small>Resolución: ' . e($incidencia['comentario']) . '</small>';
    }
    $acciones = '';
    // la coordinación: botón para pasar al estado siguiente (Empezar o Resolver), con data-accion y data-id
    $siguiente = $estado->siguiente();
    if ($usuario->esCoordinacion() && $siguiente !== null) {
        $acciones .= $siguiente === Estado::Resuelta
            ? '<button type="button" data-accion="resolver" data-id="' . $id . '">Resolver</button>'
            : '<button type="button" data-accion="empezar" data-id="' . $id . '">Empezar</button>';
    }
    // botón Borrar solo si este usuario puede borrarla
    if ($usuario->puedeBorrar($incidencia)) {
        $acciones .= ' <button type="button" class="peligro" data-accion="borrar" data-id="' . $id . '">Borrar</button>';
    }
    return '<td>' . $id . '</td>'
        . '<td>' . e(fecha($incidencia['creada'])) . '</td>'
        . '<td>' . e($incidencia['aula']) . '</td>'
        . '<td>' . e($incidencia['equipo']) . '</td>'
        . '<td>' . $descripcion . '</td>'
        . '<td>' . e($incidencia['autor']) . '</td>'
        . '<td><span class="estado">' . e($estado->etiqueta()) . '</span></td>'
        . '<td class="acciones">' . $acciones . '</td>';
}

// función filaIncidencia(array $incidencia, Usuario $usuario): string -> <tr id="inc-7" class="estado-abierta"> con sus celdas
function filaIncidencia(array $incidencia, Usuario $usuario): string
{
    return '<tr id="inc-' . (int) $incidencia['id'] . '" class="estado-' . e($incidencia['estado']) . '">'
        . celdasIncidencia($incidencia, $usuario) . '</tr>';
}
