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

// entrada(array $origen, string $campo): string -> el campo de $_POST o $_GET sin espacios sobrantes ('' si no llega o no es texto)
function entrada(array $origen, string $campo): string
{
    $valor = $origen[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';             // campo[]=x llega como array: se ignora
}

// idValido(mixed $valor): ?int -> el valor como entero >= 1, o null si no lo es ("abc", "-3", un array...)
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

// validarSugerencia(array $datos, array $departamentos): array -> [sugerencia con los tipos correctos, errores campo => mensaje]
function validarSugerencia(array $datos, array $departamentos): array
{
    $errores = [];

    // el departamento debe ser uno de los que hay en la base de datos: el select se puede manipular
    if ($datos['departamento'] === '') {
        $errores['departamento'] = 'Elige un departamento';
    } elseif (!isset($departamentos[$datos['departamento']])) {
        $errores['departamento'] = 'Ese departamento no existe';
    }

    // el autor es opcional: vacío = anónima (se guardará NULL)
    $autor = preg_replace('/\s+/u', ' ', $datos['autor']);      // "Ana    Rey" -> "Ana Rey"
    if (mb_strlen($autor) > AUTOR_MAX) {
        $errores['autor'] = 'El nombre no puede tener más de ' . AUTOR_MAX . ' caracteres';
    }

    // mb_strlen cuenta caracteres (á, ñ, € son uno); strlen contaría bytes
    $largo = mb_strlen($datos['texto']);
    if ($largo === 0) {
        $errores['texto'] = 'Escribe tu sugerencia';
    } elseif ($largo < TEXTO_MIN) {
        $errores['texto'] = 'La sugerencia debe tener al menos ' . TEXTO_MIN . " caracteres (tiene $largo)";
    } elseif ($largo > TEXTO_MAX) {
        $errores['texto'] = 'La sugerencia no puede tener más de ' . TEXTO_MAX . " caracteres (tiene $largo)";
    }

    $valoracion = filter_var($datos['valoracion'], FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 5]]);
    if ($valoracion === false) {
        $errores['valoracion'] = 'Elige una valoración de 1 a 5 estrellas';
    }

    $sugerencia = [
        'departamento' => $datos['departamento'],
        'autor' => $autor === '' ? null : $autor,
        'texto' => $datos['texto'],
        'valoracion' => (int) $valoracion,
    ];
    return [$sugerencia, $errores];
}

// errorCampo(array $errores, string $campo): string -> el mensaje de error de un campo, listo para escribir debajo de él
function errorCampo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? '<p class="error">' . e($errores[$campo]) . '</p>' : '';
}
