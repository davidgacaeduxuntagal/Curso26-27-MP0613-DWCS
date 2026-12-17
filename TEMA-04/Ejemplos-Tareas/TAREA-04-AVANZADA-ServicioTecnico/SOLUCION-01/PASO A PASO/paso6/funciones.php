<?php
/*
 * funciones.php — Funciones de ayuda: leer la entrada, validar, formatear y escapar
 *  No acceden a la base de datos ni escriben HTML.
 */
// incluir config.php
require_once __DIR__ . '/config.php';

// e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// idValido(mixed $valor): int -> el id como entero >= 1, o 0 si no es válido (ningún id vale 0)
function idValido(mixed $valor): int
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : $id;
}

// redirigir(string $url): never -> header('Location: ...') y terminar
function redirigir(string $url): never
{
    header('Location: ' . $url);
    exit;                              // sin exit, el resto de la página se seguiría ejecutando
}

// euros(mixed $importe): string -> "79.90" se muestra "79,90 €"
function euros(mixed $importe): string
{
    return number_format((float) $importe, 2, ',', '.') . ' €';
}

// fecha(string $fechaSql): string -> "2026-11-20 19:00:00" se muestra "20/11/2026 19:00"
function fecha(string $fechaSql): string
{
    return (new DateTimeImmutable($fechaSql))->format('d/m/Y H:i');
}

// entrada(array $origen, string $campo): string -> el campo de $_POST sin espacios sobrantes ('' si no llega o no es texto)
function entrada(array $origen, string $campo): string
{
    $valor = $origen[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';             // campo[]=x llega como array: se ignora
}

// validarAlta(array $origen): array -> AC2 y PL1: [datos limpios, errores]; errores es [campo => mensaje] ([] si todo es válido)
function validarAlta(array $origen): array
{
    $datos = [
        'cliente' => entrada($origen, 'cliente'),
        'telefono' => str_replace(' ', '', entrada($origen, 'telefono')),
        'equipo' => entrada($origen, 'equipo'),
        'averia' => entrada($origen, 'averia'),
    ];
    $errores = [];
    if (!preg_match('/^[\p{L} .\'-]{3,80}$/u', $datos['cliente'])) {
        $errores['cliente'] = 'El nombre del cliente debe tener entre 3 y 80 letras.';
    }
    if (!preg_match('/^[6789]\d{8}$/', $datos['telefono'])) {
        $errores['telefono'] = 'El teléfono debe tener 9 cifras y empezar por 6, 7, 8 o 9.';
    }
    if (mb_strlen($datos['equipo']) < 3 || mb_strlen($datos['equipo']) > 80) {
        $errores['equipo'] = 'Indica el equipo (de 3 a 80 caracteres).';
    }
    if (mb_strlen($datos['averia']) < 5 || mb_strlen($datos['averia']) > 255) {
        $errores['averia'] = 'Describe la avería (de 5 a 255 caracteres).';
    }
    return [$datos, $errores];
}

// leerImporte(mixed $valor): ?string -> "64", "64,5" o "64.50" como "64.00", "64.50" (con punto y dos decimales), o null si no es un importe
function leerImporte(mixed $valor): ?string
{
    if (!is_string($valor) || !preg_match('/^\d{1,4}([.,]\d{1,2})?$/', trim($valor))) {
        return null;
    }
    return number_format((float) str_replace(',', '.', trim($valor)), 2, '.', '');
}

// leerPresupuesto(array $origen, array $catalogo): array -> AC4 y PL2: [presupuesto, errores]; presupuesto = diagnostico, mano_obra y piezas [id => cantidad]
function leerPresupuesto(array $origen, array $catalogo): array
{
    $presupuesto = ['diagnostico' => entrada($origen, 'diagnostico'), 'mano_obra' => leerImporte($origen['mano_obra'] ?? null), 'piezas' => []];
    $errores = [];
    if (mb_strlen($presupuesto['diagnostico']) < 5 || mb_strlen($presupuesto['diagnostico']) > 255) {
        $errores['diagnostico'] = 'Escribe el diagnóstico (de 5 a 255 caracteres).';
    }
    if ($presupuesto['mano_obra'] === null || $presupuesto['mano_obra'] > MANO_OBRA_MAX) {
        $errores['mano_obra'] = 'La mano de obra debe ser un importe entre 0 y ' . MANO_OBRA_MAX . ' euros.';
    }
    $cantidades = is_array($origen['piezas'] ?? null) ? $origen['piezas'] : [];
    foreach ($cantidades as $id => $cantidad) {
        if ($cantidad === '' || $cantidad === '0') {
            continue;                                         // la pieza no se usa
        }
        $cantidad = filter_var($cantidad, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => UNIDADES_MAX]]);
        if ($cantidad === false || !isset($catalogo[$id])) {  // la pieza tiene que existir: el id también llega del navegador
            $errores['piezas'] = 'De cada pieza del catálogo se pueden usar de 0 a ' . UNIDADES_MAX . ' unidades.';
            break;
        }
        $presupuesto['piezas'][(int) $id] = $cantidad;
    }
    if ($errores === [] && $presupuesto['piezas'] === [] && (float) $presupuesto['mano_obra'] === 0.0) {
        $errores['mano_obra'] = 'El presupuesto no puede ser de 0 euros: indica la mano de obra o alguna pieza.';
    }
    return [$presupuesto, $errores];
}
