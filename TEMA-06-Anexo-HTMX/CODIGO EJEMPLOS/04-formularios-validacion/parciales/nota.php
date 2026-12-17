<?php
/*
 * 04-formularios-validacion/parciales/nota.php
 * Funciones de vista de la "nota del día" (metodos.php y nota.php).
 */
declare(strict_types=1);

const NOTA_INICIAL = ['texto' => 'Hoy hay pulpo á feira.', 'importante' => false];

/** La nota (o el aviso de que no hay). */
function pintarNota(?array $nota): string
{
    if ($nota === null) {
        return '<p class="pequeno aparece">No hay nota del día.</p>';
    }
    return '<p class="aparece' . ($nota['importante'] ? ' aviso-error' : '') . '">'
        . ($nota['importante'] ? '<strong>¡Importante!</strong> ' : '') . e($nota['texto']) . '</p>';
}

/** Lo que ha llegado al servidor: se envía como elemento OOB (va a #recibido, fuera del destino). */
function pintarRecibido(string $metodo, string $cuerpo, array $datos): string
{
    $filas = [
        'Método' => $metodo,
        '$_GET' => var_export($_GET, true),
        '$_POST' => var_export($_POST, true),
        'php://input (cuerpo)' => $cuerpo === '' ? '(vacío)' : $cuerpo,
        'parse_str(cuerpo)' => var_export($datos, true),
    ];
    $html = '<table id="recibido" hx-swap-oob="true">';
    foreach ($filas as $nombre => $valor) {
        $html .= '<tr><th>' . e($nombre) . '</th><td><code>' . e($valor) . '</code></td></tr>';
    }
    return $html . '</table>';
}
