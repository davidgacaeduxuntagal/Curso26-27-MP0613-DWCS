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

// fecha(string $fechaSql): string -> "2025-10-03" se muestra "03/10/2025"
function fecha(string $fechaSql): string
{
    return DateTimeImmutable::createFromFormat('Y-m-d', $fechaSql)->format('d/m/Y');
}

// entrada(array $origen, string $campo): string -> el campo de $_GET o $_POST sin espacios sobrantes ('' si no llega o no es texto)
function entrada(array $origen, string $campo): string
{
    $valor = $origen[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';             // ?campo[]=x llega como array: se ignora
}

// mensaje(string $clave): ?string -> el texto del mensaje después de redirigir, SOLO de una lista fija
const MENSAJES = [
    'creado' => 'Libro dado de alta',
    'modificado' => 'Cambios guardados',
    'prestado' => 'Préstamo anotado',
    'devuelto' => 'Devolución anotada',
];

function mensaje(string $clave): ?string
{
    return MENSAJES[$clave] ?? null;    // cualquier otra cosa que llegue por la URL se ignora
}

// isbnValido(string $isbn): bool -> 13 dígitos y dígito de control correcto (pesos 1 y 3 alternos)
function isbnValido(string $isbn): bool
{
    if (strlen($isbn) !== 13 || !ctype_digit($isbn)) {
        return false;
    }
    $suma = 0;
    for ($i = 0; $i < 12; $i++) {
        $peso = $i % 2 === 0 ? 1 : 3;
        $suma += (int) $isbn[$i] * $peso;
    }
    $control = (10 - $suma % 10) % 10;
    return (int) $isbn[12] === $control;
}

// validarLibro(array $datos, array $generos): array -> [libro con los tipos correctos, errores campo => mensaje]
function validarLibro(array $datos, array $generos): array
{
    $errores = [];

    $isbn = str_replace(['-', ' '], '', $datos['isbn']);        // se admiten guiones y espacios
    if ($isbn === '') {
        $errores['isbn'] = 'El ISBN es obligatorio';
    } elseif (strlen($isbn) !== 13 || !ctype_digit($isbn)) {
        $errores['isbn'] = 'El ISBN debe tener 13 dígitos';
    } elseif (!isbnValido($isbn)) {
        $errores['isbn'] = 'El dígito de control del ISBN no es correcto';
    }

    if ($datos['titulo'] === '') {
        $errores['titulo'] = 'El título es obligatorio';
    } elseif (mb_strlen($datos['titulo']) > 150) {
        $errores['titulo'] = 'El título no puede tener más de 150 caracteres';
    }

    if ($datos['autor'] === '') {
        $errores['autor'] = 'El autor es obligatorio';
    } elseif (mb_strlen($datos['autor']) > 100) {
        $errores['autor'] = 'El autor no puede tener más de 100 caracteres';
    }

    if (!isset($generos[$datos['genero']])) {
        $errores['genero'] = 'Elige un género de la lista';
    }

    $anio = null;                                                 // el año es opcional
    if ($datos['anio'] !== '') {
        $anioActual = (int) date('Y');
        $anio = filter_var($datos['anio'], FILTER_VALIDATE_INT,
            ['options' => ['min_range' => ANIO_MIN, 'max_range' => $anioActual]]);
        if ($anio === false) {
            $errores['anio'] = 'El año debe ser un número entre ' . ANIO_MIN . " y $anioActual";
            $anio = null;
        }
    }

    $ejemplares = filter_var($datos['ejemplares'], FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => EJEMPLARES_MAX]]);
    if ($ejemplares === false) {
        $errores['ejemplares'] = 'Los ejemplares deben ser un número entre 1 y ' . EJEMPLARES_MAX;
    }

    $libro = [
        'isbn' => $isbn,
        'titulo' => $datos['titulo'],
        'autor' => $datos['autor'],
        'genero' => $datos['genero'],
        'anio' => $anio,
        'ejemplares' => (int) $ejemplares,
    ];
    return [$libro, $errores];
}

// comprobarEjemplares(?array $actual, int $nuevos): ?string -> no puede haber menos ejemplares que prestados
function comprobarEjemplares(?array $actual, int $nuevos): ?string
{
    if ($actual === null) {
        return 'El libro ya no existe';
    }
    $prestados = $actual['ejemplares'] - $actual['disponibles'];
    if ($nuevos < $prestados) {
        $hay = $prestados === 1 ? 'Hay 1 ejemplar prestado' : "Hay $prestados ejemplares prestados";
        return "$hay: no puede tener menos de $prestados";
    }
    return null;
}

// erroresBd(PDOException $e): array -> ISBN repetido (error 1062 de MySQL) en su campo; cualquier otro, error general
function erroresBd(PDOException $e): array
{
    // getCode() es el SQLSTATE (23000 para TODOS los errores de integridad); errorInfo[1], el código de MySQL
    if (($e->errorInfo[1] ?? null) === 1062) {
        return ['isbn' => 'Ya hay un libro con ese ISBN'];
    }
    return ['general' => 'Error de la base de datos: ' . $e->getMessage()];
}

// validarLector(string $lector): array -> [nombre, error o null]: de 3 a 80 letras, espacios, apóstrofos o guiones
function validarLector(string $lector): array
{
    $lector = preg_replace('/\s+/u', ' ', $lector);              // "Ana    López" -> "Ana López"
    if (!preg_match("/^[\\p{L}' -]{3,80}$/u", $lector)) {
        return [$lector, 'El nombre del lector debe tener de 3 a 80 letras'];
    }
    return [$lector, null];
}
