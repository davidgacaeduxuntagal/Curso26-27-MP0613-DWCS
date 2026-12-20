<?php
/*
 * 03-disparadores/funciones.php
 * Funciones y datos que comparten los PHP de este ejemplo.
 */
declare(strict_types=1);

const PLATOS = [
    'Caldo galego', 'Empanada de bonito', 'Empanada de zamburiñas', 'Filloas', 'Lacón con grelos',
    'Mejillones al vapor', 'Navajas a la plancha', 'Orella á prancha', 'Pementos de Padrón', 'Pulpo á feira',
    'Queixo de tetilla', 'Raxo con patacas', 'Tarta de Santiago', 'Tortilla de Betanzos', 'Zorza con patacas',
];

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function hora(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone('Europe/Madrid')))->format('H:i:s');
}

/** Parámetro GET como texto ('' si falta o es un array). */
function parametro(string $nombre): string
{
    return is_string($_GET[$nombre] ?? null) ? trim($_GET[$nombre]) : '';
}
