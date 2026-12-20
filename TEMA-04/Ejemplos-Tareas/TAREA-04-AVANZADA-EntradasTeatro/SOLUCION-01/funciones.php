<?php
/*
 * funciones.php — Funciones de ayuda: leer la entrada, validar, formatear y escapar
 *  No acceden a la base de datos (salvo compraDeLocalizador(), que usa bd.php).
 */
// incluir config.php
require_once __DIR__ . '/config.php';

// e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// errorFatal(string $titulo, string $detalle): never -> página mínima de error y terminar (p. ej., sin conexión)
function errorFatal(string $titulo, string $detalle): never
{
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error</title>',
        '<link rel="stylesheet" href="estilos.css"></head><body><main>',
        '<h1>', e($titulo), '</h1><p class="aviso">', e($detalle), '</p>',
        '<p>Comprueba que el servidor de MySQL / MariaDB está en marcha y que has ejecutado <code>teatro.sql</code>.</p>',
        '</main></body></html>';
    exit;
}

// euros(mixed $importe): string -> "6.50" se muestra "6,50 €"
function euros(mixed $importe): string
{
    return number_format((float) $importe, 2, ',', '.') . ' €';
}

// fecha(string $fechaSql): string -> "2026-11-20 19:00:00" se muestra "20/11/2026 a las 19:00"
function fecha(string $fechaSql): string
{
    return (new DateTimeImmutable($fechaSql))->format('d/m/Y \a \l\a\s H:i');
}

// entrada(array $origen, string $campo): string -> el campo de $_POST sin espacios sobrantes ('' si no llega o no es texto)
function entrada(array $origen, string $campo): string
{
    $valor = $origen[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';             // campo[]=x llega como array: se ignora
}

// idValido(mixed $valor): int -> el id como entero >= 1, o 0 si no es válido (ningún id vale 0)
function idValido(mixed $valor): int
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : $id;
}

// leerButacas(mixed $valores): ?array -> PL3: de 1 a MAX_ENTRADAS butacas "fila-butaca" de la sala, sin repetir (ordenadas), o null
function leerButacas(mixed $valores): ?array
{
    if (!is_array($valores) || count($valores) < 1 || count($valores) > MAX_ENTRADAS) {
        return null;
    }
    $butacas = [];
    foreach ($valores as $valor) {
        // "3-7": fila 3, butaca 7. Sin ceros a la izquierda, para que "3-7" y "03-7" no sean dos butacas distintas
        if (!is_string($valor) || !preg_match('/^([1-9])-([1-9])$/', $valor, $partes)
            || $partes[1] > FILAS || $partes[2] > BUTACAS) {
            return null;
        }
        $butacas[] = $valor;
    }
    if (count(array_unique($butacas)) !== count($butacas)) {
        return null;
    }
    sort($butacas);
    return $butacas;
}

// textoButacas(array $butacas): string -> ["2-3", "2-4"] se muestra "fila 2, butaca 3 · fila 2, butaca 4"
function textoButacas(array $butacas): string
{
    $textos = [];
    foreach ($butacas as $butaca) {
        [$fila, $numero] = explode('-', $butaca);
        $textos[] = "fila $fila, butaca $numero";
    }
    return implode(' · ', $textos);
}

// validarComprador(string $nombre, string $email): array -> PL5: [campo => mensaje] ([] si todo es válido)
function validarComprador(string $nombre, string $email): array
{
    $errores = [];
    if (!preg_match('/^[\p{L} .\'-]{3,80}$/u', $nombre)) {
        $errores['nombre'] = 'El nombre debe tener entre 3 y 80 letras.';
    }
    if (strlen($email) > 120 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errores['email'] = 'Escribe un correo electrónico válido.';
    }
    return $errores;
}

// localizador(int $id): string -> "17-A3F29C": el id de la compra y una firma (hash_hmac) que solo sabe calcular el servidor
function localizador(int $id): string
{
    return $id . '-' . strtoupper(substr(hash_hmac('sha256', (string) $id, CLAVE_LOCALIZADOR), 0, 6));
}

// compraDeLocalizador(string $localizador, string $email): ?array -> PL7: la compra si el localizador es auténtico y el correo coincide, o null
function compraDeLocalizador(string $localizador, string $email): ?array
{
    $localizador = strtoupper($localizador);
    $id = idValido(explode('-', $localizador)[0]);
    // hash_equals() compara en tiempo constante: no da pistas de cuántos caracteres de la firma se han acertado
    if ($id === 0 || !hash_equals(localizador($id), $localizador)) {
        return null;
    }
    $compra = compra($id);
    return $compra !== null && strcasecmp($compra['email'], $email) === 0 ? $compra : null;
}
