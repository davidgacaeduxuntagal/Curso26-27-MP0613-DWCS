<?php
/*
 * funciones.php — Funciones de ayuda sin SQL: escapar, formatear, leer y validar lo que llega del usuario
 */
declare(strict_types=1);

// función e(): escapar un texto para escribirlo en el HTML
function e(string|int|float|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// función euros(): 1234.5 -> "1.234,50 €" (los DECIMAL llegan de la base de datos como cadenas: "1234.50")
function euros(string|float $importe): string
{
    return number_format((float) $importe, 2, ',', '.') . ' €';
}

// función fechaHora(): "2026-11-23 11:10:00" -> "23/11/2026 11:10"
function fechaHora(string $fecha): string
{
    return date('d/m/Y H:i', strtotime($fecha));
}

// función texto(): el valor de un campo como cadena sin espacios a los lados ('' si no llega o es un array)
function texto(mixed $valor): string
{
    return is_string($valor) ? trim($valor) : '';           // con ?id[]=1 llega un array: se trata como vacío
}

// función idValido(): el entero >= 1 que llega en un id, o null si no lo es
function idValido(mixed $valor): ?int
{
    $id = filter_var(texto($valor), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

// función redirigir(): cabecera Location y terminar (antes de escribir nada en la página)
function redirigir(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// función validarImporte(): [importe, null] si es correcto o [null, mensaje de error]
function validarImporte(string $texto): array
{
    if ($texto === '') {
        return [null, 'Escribe el importe de la recarga'];
    }
    $texto = str_replace(',', '.', $texto);                  // se admite la coma decimal: 7,50
    if (!preg_match('/^-?\d+(\.\d+)?$/', $texto)) {
        return [null, 'El importe debe ser un número, por ejemplo 10 o 7,50'];
    }
    if (preg_match('/\.\d{3,}$/', $texto)) {
        return [null, 'El importe puede tener como máximo 2 decimales'];
    }
    $importe = (float) $texto;
    if ($importe < RECARGA_MIN || $importe > RECARGA_MAX) {
        return [null, 'El importe debe estar entre ' . euros(RECARGA_MIN) . ' y ' . euros(RECARGA_MAX)];
    }
    return [$importe, null];
}

// función validarCantidad(): [cantidad, null] si es un entero entre 1 y CANTIDAD_MAX o [null, mensaje de error]
function validarCantidad(string $texto): array
{
    $cantidad = filter_var($texto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => CANTIDAD_MAX]]);
    if ($cantidad === false) {
        return [null, 'La cantidad debe ser un número entero entre 1 y ' . CANTIDAD_MAX];
    }
    return [$cantidad, null];
}

// función mensajeError(): el párrafo de error de un campo, o '' si no hay error
function mensajeError(?string $error): string
{
    return $error === null ? '' : '<p class="error">' . e($error) . '</p>';
}

// función mensajeOk(): el texto de una clave de la lista fija (nunca se escribe el texto que llega en la URL)
function mensajeOk(string $clave): ?string
{
    $mensajes = [
        'recarga' => 'Recarga anotada',
        'compra' => 'Compra anotada',
    ];
    return $mensajes[$clave] ?? null;
}
