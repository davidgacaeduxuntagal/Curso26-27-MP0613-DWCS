<?php
/*
 * opciones.php — Las opciones de cada preferencia, en UN solo sitio: las dos páginas usan las mismas listas
 * (si cada página tuviera las suyas, un índice válido en una podría no existir en la otra).
 */
declare(strict_types=1);

const PREFERENCIAS = [
    'idioma' => ['titulo' => 'Idioma', 'icono' => 'fa-language', 'opciones' => ['es' => 'Español', 'en' => 'Inglés']],
    'perfil' => ['titulo' => 'Perfil público', 'icono' => 'fa-users', 'opciones' => ['si' => 'Sí', 'no' => 'No']],
    'zona' => ['titulo' => 'Zona horaria', 'icono' => 'fa-clock',
        'opciones' => ['GMT-2' => 'GMT-2', 'GMT-1' => 'GMT-1', 'GMT' => 'GMT', 'GMT+1' => 'GMT+1', 'GMT+2' => 'GMT+2']],
];

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function redirigir(string $url): never
{
    header("Location: $url");
    exit;
}
