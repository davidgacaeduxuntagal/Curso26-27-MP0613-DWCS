<?php
/*
 * funciones.php — Funciones de ayuda: leer la entrada, validar, formatear y escapar
 *  No acceden a la base de datos ni escriben HTML: se pueden probar y depurar por separado.
 */
// incluir config.php (constantes de validación)
require_once __DIR__ . '/config.php';

// e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// idValido(mixed $valor): ?int -> el id como entero >= 1, o null si no es válido
function idValido(mixed $valor): ?int
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

// redirigir(string $url): never -> header('Location: ...') y terminar
function redirigir(string $url): never
{
    header('Location: ' . $url);
    exit;                              // sin exit, el resto de la página se seguiría ejecutando
}

// isbnConGuiones(string $isbn): string -> "9788497593120" se muestra "978-84-9759-312-0"
function isbnConGuiones(string $isbn): string
{
    return substr($isbn, 0, 3) . '-' . substr($isbn, 3, 2) . '-' . substr($isbn, 5, 4) . '-'
        . substr($isbn, 9, 3) . '-' . substr($isbn, 12, 1);
}

// TODO: fecha(string $fechaSql): string -> "2025-10-03" se muestra "03/10/2025"

// TODO: entrada(array $origen, string $campo): string -> el campo de $_GET o $_POST sin espacios sobrantes ('' si no llega o no es texto)

// TODO: mensaje(string $clave): ?string -> el texto del mensaje después de redirigir, SOLO de una lista fija

// TODO: isbnValido(string $isbn): bool -> 13 dígitos y dígito de control correcto (pesos 1 y 3 alternos)

// TODO: validarLibro(array $datos, array $generos): array -> [libro con los tipos correctos, errores campo => mensaje]

// TODO: comprobarEjemplares(?array $actual, int $nuevos): ?string -> no puede haber menos ejemplares que prestados

// TODO: erroresBd(PDOException $e): array -> ISBN repetido (error 1062 de MySQL) en su campo; cualquier otro, error general

// TODO: validarLector(string $lector): array -> [nombre, error o null]: de 3 a 80 letras, espacios, apóstrofos o guiones
