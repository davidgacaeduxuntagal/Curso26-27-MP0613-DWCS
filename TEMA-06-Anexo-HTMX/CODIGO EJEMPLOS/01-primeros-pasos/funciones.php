<?php
/*
 * 01-primeros-pasos/funciones.php
 * Funciones que comparten los PHP de este ejemplo (se incluyen con require; no se abren en el navegador).
 */
declare(strict_types=1);

/** Escapa un texto para escribirlo en HTML. SIEMPRE, también en los trozos que se devuelven a htmx. */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * ¿La petición la ha hecho htmx (y no es una restauración del historial)? Solo sirve para decidir QUÉ HTML se
 * devuelve; NUNCA como medida de seguridad: cualquiera puede enviar esa cabecera (con curl, por ejemplo).
 */
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

/** Valor de un parámetro como texto ('' si no existe o si no es un texto, p. ej. nombre[]=...). */
function parametro(array $datos, string $nombre): string
{
    return is_string($datos[$nombre] ?? null) ? trim($datos[$nombre]) : '';
}
