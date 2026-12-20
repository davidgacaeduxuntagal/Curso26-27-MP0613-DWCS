<?php
/*
 * src/estado.php: el estado de la terraza y el HTML que se repite en la página y en las respuestas de Jaxon.
 * Solo funciones: no escribe nada.
 *
 * El estado es COMPARTIDO por todos los camareros (cada uno con su móvil), así que no puede ir en la sesión
 * (cada navegador tiene la suya): se guarda en un fichero JSON en el servidor, datos/terraza.json:
 *     {"ocupacion": 16, "movimientos": [{"hora": "21:35", "camarero": "Uxía", "tipo": "entra",
 *                                        "personas": 4, "ocupacion": 16}, ...]}
 * (los movimientos, del más reciente al más antiguo; como mucho MAX_MOVIMIENTOS).
 */
declare(strict_types=1);

// función e(string $texto): string -> el texto escapado para escribirlo en HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función estadoInicial(): array -> la terraza vacía y sin movimientos
function estadoInicial(): array
{
    return ['ocupacion' => 0, 'movimientos' => []];
}

// función decodificarEstado(string $json): array -> el estado del JSON, o el inicial si está vacío o estropeado
function decodificarEstado(string $json): array
{
    try {
        $estado = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return estadoInicial();                     // fichero vacío (recién creado) o estropeado
    }
    if (!is_array($estado) || !is_int($estado['ocupacion'] ?? null) || !is_array($estado['movimientos'] ?? null)
        || $estado['ocupacion'] < 0 || $estado['ocupacion'] > AFORO) {
        return estadoInicial();
    }
    return $estado;
}

// función leerEstado(): array -> lee el fichero con un bloqueo compartido (LOCK_SH): espera si alguien lo está escribiendo
function leerEstado(): array
{
    if (!is_file(FICHERO_ESTADO)) {
        return estadoInicial();                     // todavía no se ha guardado nada
    }
    $fichero = fopen(FICHERO_ESTADO, 'r');
    if ($fichero === false) {
        return estadoInicial();
    }
    flock($fichero, LOCK_SH);                       // varios pueden leer a la vez, pero nadie escribe mientras
    $json = stream_get_contents($fichero);
    flock($fichero, LOCK_UN);
    fclose($fichero);
    return decodificarEstado($json === false ? '' : $json);
}

// función codificarEstado(array $estado): string -> el JSON que se guarda en el fichero
function codificarEstado(array $estado): string
{
    return json_encode($estado, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}

// función guardarEstado(array $estado): void -> escribe el fichero entero con un bloqueo exclusivo (LOCK_EX)
function guardarEstado(array $estado): void
{
    if (!is_dir(dirname(FICHERO_ESTADO))) {
        mkdir(dirname(FICHERO_ESTADO), 0777, true);
    }
    file_put_contents(FICHERO_ESTADO, codificarEstado($estado), LOCK_EX);
}

// TODO: funciones abrirParaCambiar(), leerAbierto(), guardarAbierto() y cerrar(): leer, cambiar y guardar con el MISMO bloqueo

// función porcentaje(int $ocupacion): int -> el % del aforo ocupado, redondeado
function porcentaje(int $ocupacion): int
{
    return (int) round($ocupacion * 100 / AFORO);
}

// función semaforo(int $ocupacion): string -> 'verde', 'ambar' o 'rojo' (el nombre de la clase CSS)
function semaforo(int $ocupacion): string
{
    $porcentaje = $ocupacion * 100 / AFORO;
    return match (true) {
        $porcentaje >= UMBRAL_ROJO => 'rojo',
        $porcentaje >= UMBRAL_AMBAR => 'ambar',
        default => 'verde',
    };
}

// función htmlMovimiento(array $movimiento): string -> el <li> de un movimiento, con los textos escapados
function htmlMovimiento(array $movimiento): string
{
    $tipo = $movimiento['tipo'] === 'entra' ? 'entra' : 'sale';
    return '<li class="' . $tipo . '"><time>' . e($movimiento['hora']) . '</time> '
        . e($movimiento['camarero']) . ': ' . $tipo . ' un grupo de ' . $movimiento['personas']
        . ' <span class="tras">→ ' . $movimiento['ocupacion'] . '/' . AFORO . '</span></li>';
}

// función htmlHistorial(array $movimientos): string -> los <li> de todos los movimientos (sin espacios entre ellos)
function htmlHistorial(array $movimientos): string
{
    $html = '';
    foreach ($movimientos as $movimiento) {
        $html .= htmlMovimiento($movimiento);
    }
    return $html;
}
