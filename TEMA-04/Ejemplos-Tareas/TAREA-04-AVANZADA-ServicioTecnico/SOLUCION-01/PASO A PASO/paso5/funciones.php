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

// TODO: leerPresupuesto(array $origen, array $catalogo): array -> AC4 y PL2: [presupuesto, errores]; presupuesto = diagnostico, mano_obra y piezas [id => cantidad]
