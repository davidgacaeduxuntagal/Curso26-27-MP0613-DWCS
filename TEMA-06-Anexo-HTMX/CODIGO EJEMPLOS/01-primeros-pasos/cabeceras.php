<?php
/*
 * 01-primeros-pasos/cabeceras.php
 * Muestra las cabeceras HX-* que envía htmx con cada petición (en PHP están en $_SERVER['HTTP_HX_...']).
 *   HX-Request: true        siempre que la petición la hace htmx
 *   HX-Trigger / -Name      id y name del elemento que hace la petición (si los tiene)
 *   HX-Target               id del destino (hx-target), si lo tiene
 *   HX-Current-URL          la URL de la página desde la que se hace
 *   HX-Prompt               lo que se escribió en el prompt() de hx-prompt
 *   HX-Boosted              true en los enlaces y formularios con hx-boost
 * ¡Ojo!: son cabeceras que pone el navegador del usuario, así que se pueden falsificar. Sirven para decidir qué
 * HTML devolver, nunca para dar permisos.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

/** Valor de una cabecera de la petición (null si no ha llegado). */
function cabecera(string $nombre): ?string
{
    $clave = 'HTTP_' . strtoupper(str_replace('-', '_', $nombre));
    return isset($_SERVER[$clave]) && is_string($_SERVER[$clave]) ? $_SERVER[$clave] : null;
}

/**
 * El navegador envía las cabeceras en ISO-8859-1: "Uxía" llega como los bytes de Latin-1 (no UTF-8), y un
 * carácter que no existe en Latin-1 (€, emojis) hace fallar setRequestHeader(); htmx lo reintenta entonces
 * codificado con encodeURIComponent y añade la cabecera HX-Prompt-URI-AutoEncoded: true.
 */
function textoPrompt(): ?string
{
    $valor = cabecera('HX-Prompt');
    if ($valor === null) {
        return null;
    }
    if (cabecera('HX-Prompt-URI-AutoEncoded') === 'true') {
        $valor = rawurldecode($valor);
    } elseif (!mb_check_encoding($valor, 'UTF-8')) {
        $valor = mb_convert_encoding($valor, 'UTF-8', 'ISO-8859-1');
    }
    return $valor;
}

$filas = [];
foreach (['HX-Request', 'HX-Trigger', 'HX-Trigger-Name', 'HX-Target', 'HX-Current-URL', 'HX-Boosted'] as $nombre) {
    $filas[$nombre] = cabecera($nombre);
}
$filas['HX-Prompt'] = textoPrompt();
?>
<p>Petición <strong><?= e($_SERVER['REQUEST_METHOD']) ?></strong>
    <?= esPeticionHtmx() ? 'hecha por htmx.' : 'normal (no la ha hecho htmx).' ?></p>
<table>
    <tr><th>Cabecera</th><th>Valor recibido</th></tr>
    <?php foreach ($filas as $nombre => $valor): ?>
        <tr><td><code><?= e($nombre) ?></code></td>
            <td><?= $valor === null ? '<em>(no ha llegado)</em>' : e($valor) ?></td></tr>
    <?php endforeach; ?>
</table>
