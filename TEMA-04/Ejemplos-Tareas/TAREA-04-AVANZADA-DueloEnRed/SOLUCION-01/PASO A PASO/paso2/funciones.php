<?php
/*
 * funciones.php — Funciones de ayuda: leer la entrada, validar, identificar al jugador y escapar
 *  No acceden a la base de datos ni escriben HTML.
 */
// incluir config.php
require_once __DIR__ . '/config.php';

// e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// TODO: JUGADAS: las tres jugadas con el texto que se muestra, y GANA_A: a qué jugada gana cada una

// TODO: idValido(mixed $valor): int -> el id como entero >= 1, o 0 si no es válido (ningún id vale 0)

// TODO: redirigir(string $url): never -> header('Location: ...') y terminar

// TODO: entrada(array $origen, string $campo): string -> el campo de $_POST sin espacios sobrantes ('' si no llega o no es texto)

// TODO: leerNombre(array $origen): ?string -> PL1: el nombre del jugador (de 3 a 20 letras, cifras o espacios), o null si no es válido

// TODO: clave(int $id, string $jugador): string -> la clave del jugador 'A' o 'B' de una partida: hash_hmac() con la clave del servidor (no se guarda en ningún sitio)

// TODO: quien(array $partida, mixed $clave): string -> 'A' o 'B' si la clave es la de ese jugador de la partida; '' si no (un espectador)

// TODO: ganadorRonda(string $a, string $b): ?string -> 'A', 'B' o null (empate) según las jugadas de los dos
