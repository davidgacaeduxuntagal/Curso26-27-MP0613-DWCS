<?php
/*
 * funciones.php — Funciones de ayuda: escapar, dar formato, leer la entrada y preparar la carta
 *  No acceden a la base de datos: se pueden probar y depurar por separado.
 */
declare(strict_types=1);

// e(mixed $valor): string -> htmlspecialchars para escribir cualquier dato en la página
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// euros(float|string $importe): string -> 12.5 (o "12.50", como llega un DECIMAL desde PDO) se muestra "12,50 €"
function euros(float|string $importe): string
{
    return number_format((float) $importe, 2, ',', '.') . ' €';    // 2 decimales, coma decimal, punto de miles
}

// campoGet(string $nombre): ?string -> el campo de $_GET sin espacios: '' si no llega y null si no es un texto (?campo[]=1)
function campoGet(string $nombre): ?string
{
    $valor = $_GET[$nombre] ?? '';
    return is_string($valor) ? trim($valor) : null;
}

// TODO: agruparPorCategoria(array $platos): array -> ['Entrantes' => [plato, plato...], 'Raciones' => [...]...] en el orden en que llegan

// TODO: precioMedio(array $platos): float -> media de los precios de los platos que se muestran (0 si no hay ninguno)
