<?php
/*
 * funciones.php — Funciones de ayuda: escapar, formatear, leer la entrada y validar
 *  No acceden a la base de datos: reciben datos y devuelven resultados, así que se depuran por separado.
 */
declare(strict_types=1);

// incluir config.php (reglas de validación)
require_once __DIR__ . '/config.php';

// e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// errorFatal(string $mensaje): never -> página mínima de error (sin detalles técnicos) y terminar
function errorFatal(string $mensaje): never
{
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error</title>',
        '<link rel="stylesheet" href="estilos.css"></head><body><main>',
        '<h1>Buzón de sugerencias</h1><p class="aviso">', e($mensaje), '</p>',
        '<p>Comprueba que MySQL / MariaDB está en marcha y que has ejecutado <code>buzon.sql</code>.</p>',
        '</main></body></html>';
    exit;
}

// estrellas(int $valoracion): string -> 3 se muestra ★★★☆☆
function estrellas(int $valoracion): string
{
    return str_repeat('★', $valoracion) . str_repeat('☆', 5 - $valoracion);
}

// textoVotos(int $votos): string -> "1 voto", "7 votos" (singular o plural)
function textoVotos(int $votos): string
{
    return $votos === 1 ? '1 voto' : "$votos votos";
}

// fechaCorta(string $fechaSql): string -> "2026-11-25 10:50:00" se muestra "25/11/2026 10:50"
function fechaCorta(string $fechaSql): string
{
    $fecha = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $fechaSql);
    return $fecha === false ? $fechaSql : $fecha->format('d/m/Y H:i');
}

// TODO: entrada(array $origen, string $campo): string -> el campo de $_POST o $_GET sin espacios sobrantes ('' si no llega o no es texto)

// TODO: idValido(mixed $valor): ?int -> el valor como entero >= 1, o null si no lo es ("abc", "-3", un array...)

// TODO: redirigir(string $url): never -> header('Location: ...') y terminar

// TODO: validarSugerencia(array $datos, array $departamentos): array -> [sugerencia con los tipos correctos, errores campo => mensaje]

// TODO: errorCampo(array $errores, string $campo): string -> el mensaje de error de un campo, listo para escribir debajo de él
