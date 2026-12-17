<?php
/*
 * funciones.php — Funciones de ayuda que no usan la base de datos
 */
declare(strict_types=1);

// incluir config.php (EVALUACIONES y NOTA_APROBADO)
require_once __DIR__ . '/config.php';

// función e(string $texto): string -> escapar un texto para escribirlo en HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función parametro(string $nombre): string -> valor de $_GET sin espacios, o '' si no llega o no es un texto
function parametro(string $nombre): string
{
    $valor = $_GET[$nombre] ?? '';
    // ?modulo[]=MP0613 llega como un array: no es un valor válido, se trata como si no hubiera llegado
    return is_string($valor) ? trim($valor) : '';
}

// TODO: función formatearNota(string|float|null $nota, string $siNula = 'NP'): string -> 8,50 (o 'NP' si es NULL)

// TODO: textos de cada calificación (la clave es también la clase CSS de la fila)

// TODO: función calificacion(string|float|null $nota): string -> 'aprobado', 'suspenso' o 'np' (NULL = no presentado)
