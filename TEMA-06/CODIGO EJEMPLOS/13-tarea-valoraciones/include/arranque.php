<?php
/*
 * 13-tarea-valoraciones/include/arranque.php
 * Lo que comparten todas las páginas: autoload de Composer (Jaxon y las clases de src/), la sesión y e().
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

/** Escapa un texto para escribirlo en HTML (contenido o atributo). */
function e(string|int|float $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/**
 * Procesa la petición de Jaxon, si lo es (antes de escribir nada). Si llega una petición fabricada a mano
 * (función inexistente, parámetros de otro tipo...), responde 400 sin mostrar errores técnicos.
 */
function procesarJaxon(\Jaxon\App\Ajax\Jaxon $jaxon): void
{
    try {
        if ($jaxon->canProcessRequest()) {
            $jaxon->processRequest();          // responde y termina el script
        }
    } catch (Throwable $ex) {
        error_log('Jaxon: ' . $ex->getMessage());
        http_response_code(400);
        exit('Petición no válida.');
    }
}
