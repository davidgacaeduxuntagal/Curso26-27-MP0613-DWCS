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

// JUGADAS: las tres jugadas con el texto que se muestra, y GANA_A: a qué jugada gana cada una
const JUGADAS = ['piedra' => '✊ Piedra', 'papel' => '✋ Papel', 'tijera' => '✌️ Tijera'];
const GANA_A = ['piedra' => 'tijera', 'papel' => 'piedra', 'tijera' => 'papel'];

// idValido(mixed $valor): int -> el id como entero >= 1, o 0 si no es válido (ningún id vale 0)
function idValido(mixed $valor): int
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : $id;
}

// redirigir(string $url): never -> header('Location: ...') y terminar
function redirigir(string $url): never
{
    header('Location: ' . $url);
    exit;                              // sin exit, el resto de la página se seguiría ejecutando
}

// entrada(array $origen, string $campo): string -> el campo de $_POST sin espacios sobrantes ('' si no llega o no es texto)
function entrada(array $origen, string $campo): string
{
    $valor = $origen[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';             // campo[]=x llega como array: se ignora
}

// leerNombre(array $origen): ?string -> PL1: el nombre del jugador (de 3 a 20 letras, cifras o espacios), o null si no es válido
const MENSAJE_NOMBRE = 'El nombre debe tener de 3 a 20 letras, cifras o espacios.';
function leerNombre(array $origen): ?string
{
    $nombre = entrada($origen, 'nombre');
    return preg_match('/^[\p{L}\p{N} ]{3,20}$/u', $nombre) ? $nombre : null;
}

// clave(int $id, string $jugador): string -> la clave del jugador 'A' o 'B' de una partida: hash_hmac() con la clave del servidor (no se guarda en ningún sitio)
function clave(int $id, string $jugador): string
{
    return substr(hash_hmac('sha256', "$id-$jugador", CLAVE_SERVIDOR), 0, 16);
}

// quien(array $partida, mixed $clave): string -> 'A' o 'B' si la clave es la de ese jugador de la partida; '' si no (un espectador)
function quien(array $partida, mixed $clave): string
{
    if (is_string($clave)) {
        // el jugador B solo existe cuando alguien se ha unido
        foreach ($partida['jugador_b'] === null ? ['A'] : ['A', 'B'] as $jugador) {
            // hash_equals() compara en tiempo constante: no da pistas de cuántos caracteres se han acertado
            if (hash_equals(clave($partida['id'], $jugador), $clave)) {
                return $jugador;
            }
        }
    }
    return '';
}

// ganadorRonda(string $a, string $b): ?string -> 'A', 'B' o null (empate) según las jugadas de los dos
function ganadorRonda(string $a, string $b): ?string
{
    return match (true) {
        $a === $b => null,
        GANA_A[$a] === $b => 'A',
        default => 'B',
    };
}
