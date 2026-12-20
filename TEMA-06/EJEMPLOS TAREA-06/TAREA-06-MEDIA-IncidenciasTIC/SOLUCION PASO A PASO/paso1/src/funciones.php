<?php
/*
 * src/funciones.php: funciones para escribir HTML (las carga Composer: "files" en composer.json).
 * Las usan las páginas al dibujarse Y la clase Tablon al responder por AJAX: el HTML de una fila se escribe en un
 * solo sitio y siempre escapado.
 */

// TODO: función e(string $texto): string -> htmlspecialchars con ENT_QUOTES y UTF-8

// TODO: función fecha(string $fechaHora): string -> '2026-12-14 13:35:00' => '14/12/2026 13:35'

// TODO: función celdasIncidencia(array $incidencia, Usuario $usuario): string -> los <td> de una incidencia, todo escapado
    // TODO: la coordinación: botón para pasar al estado siguiente (Empezar o Resolver), con data-accion y data-id
    // TODO: botón Borrar solo si este usuario puede borrarla

// TODO: función filaIncidencia(array $incidencia, Usuario $usuario): string -> <tr id="inc-7" class="estado-abierta"> con sus celdas
