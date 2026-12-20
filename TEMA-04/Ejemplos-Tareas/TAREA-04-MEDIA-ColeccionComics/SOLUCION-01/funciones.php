<?php
declare(strict_types=1);
/*
 * funciones.php — Funciones de ayuda: escapar, leer y validar la entrada, paginación y mensajes
 *  No acceden a la base de datos: se pueden probar y depurar por separado.
 */
// incluir config.php (constantes) y Comic.php (validarComic devuelve un Comic)
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Comic.php';

// e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// entrada(array $origen, string $campo): string -> el campo de $_GET o $_POST sin espacios sobrantes ('' si no llega o no es texto)
function entrada(array $origen, string $campo): string
{
    $valor = $origen[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';           // ?campo[]=x llega como array: se ignora
}

// enteroPositivo(mixed $valor): ?int -> el valor como entero >= 1, o null (para ids, editorial y página)
function enteroPositivo(mixed $valor): ?int
{
    if (!is_string($valor) && !is_int($valor)) {
        return null;                                         // null (no llega) o un array (?id[]=1)
    }
    $numero = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $numero === false ? null : $numero;
}

// numeroPaginas(int $total, int $porPagina): int -> páginas necesarias; al menos 1 aunque no haya cómics
function numeroPaginas(int $total, int $porPagina): int
{
    return max(1, (int) ceil($total / $porPagina));          // 25 cómics de 10 en 10 -> 3 páginas
}

// enlacePagina(int $pagina, string $orden, ?int $editorial): string -> "index.php?pagina=2&orden=anio&editorial=3" (conserva filtro y orden)
function enlacePagina(int $pagina, string $orden, ?int $editorial): string
{
    $parametros = ['pagina' => $pagina, 'orden' => $orden];
    if ($editorial !== null) {
        $parametros['editorial'] = $editorial;
    }
    // http_build_query une los parámetros con & y codifica los valores para la URL
    return 'index.php?' . http_build_query($parametros);
}

// redirigir(string $url): never -> header('Location: ...') y terminar
function redirigir(string $url): never
{
    header('Location: ' . $url);
    exit;                                // sin exit, el resto de la página se seguiría ejecutando
}

// mensaje(string $clave): ?array -> ['tipo' => ..., 'texto' => ...] después de redirigir, SOLO de una lista fija
const MENSAJES = [
    'creado' => ['tipo' => 'ok', 'texto' => 'Cómic añadido a la colección'],
    'editado' => ['tipo' => 'ok', 'texto' => 'Cambios guardados'],
    'no-existe' => ['tipo' => 'error', 'texto' => 'Ese cómic no existe (puede que ya se haya borrado)'],
    'borrado' => ['tipo' => 'ok', 'texto' => 'Cómic borrado de la colección'],
];

function mensaje(string $clave): ?array
{
    return MENSAJES[$clave] ?? null;     // cualquier otra cosa que llegue por la URL se ignora
}

// datosDelFormulario(array $post): array -> los campos enviados, como texto (leido: true si la casilla llega marcada)
function datosDelFormulario(array $post): array
{
    return [
        'titulo' => entrada($post, 'titulo'),
        'numero' => entrada($post, 'numero'),
        'editorial' => entrada($post, 'editorial'),
        'anio' => entrada($post, 'anio'),
        'precio' => entrada($post, 'precio'),
        'leido' => isset($post['leido']),          // una casilla sin marcar NO se envía
    ];
}

// datosDeComic(Comic $comic): array -> los datos de un cómic guardado, como texto, para rellenar el formulario
function datosDeComic(Comic $comic): array
{
    return [
        'titulo' => $comic->titulo,
        'numero' => (string) $comic->numero,
        'editorial' => (string) $comic->editorial,
        'anio' => (string) $comic->anio,
        'precio' => number_format($comic->precio, 2, ',', ''),     // 16.0 -> "16,00"
        'leido' => $comic->leido,
    ];
}

// validarComic(array $datos, array $editoriales): array -> [Comic con los tipos correctos, errores campo => mensaje]
function validarComic(array $datos, array $editoriales): array
{
    $errores = [];

    if ($datos['titulo'] === '') {
        $errores['titulo'] = 'El título es obligatorio';
    } elseif (mb_strlen($datos['titulo']) > 120) {
        $errores['titulo'] = 'El título no puede tener más de 120 caracteres';
    }

    $numero = filter_var($datos['numero'], FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => NUMERO_MAX]]);
    if ($numero === false) {
        $errores['numero'] = 'El número debe ser un entero entre 1 y ' . NUMERO_MAX;
    }

    // la editorial debe ser una de la tabla (el usuario puede cambiar el value del desplegable)
    $editorial = enteroPositivo($datos['editorial']);
    if ($editorial === null || !isset($editoriales[$editorial])) {
        $errores['editorial'] = 'Elige una editorial de la lista';
    }

    $anioActual = (int) date('Y');
    $anio = filter_var($datos['anio'], FILTER_VALIDATE_INT,
        ['options' => ['min_range' => ANIO_MIN, 'max_range' => $anioActual]]);
    if ($anio === false) {
        $errores['anio'] = 'El año debe estar entre ' . ANIO_MIN . " y $anioActual";
    }

    // se admite la coma decimal ("12,95"): FILTER_VALIDATE_FLOAT solo entiende el punto
    $precio = filter_var(str_replace(',', '.', $datos['precio']), FILTER_VALIDATE_FLOAT);
    if ($precio === false || $precio < 0 || $precio > PRECIO_MAX) {
        $errores['precio'] = 'El precio debe ser un número entre 0 y 9999,99 (por ejemplo, 12,95)';
        $precio = 0.0;
    }

    $comic = new Comic(
        titulo: $datos['titulo'],
        numero: (int) $numero,
        editorial: (int) $editorial,
        anio: (int) $anio,
        precio: round($precio, 2),
        leido: $datos['leido'],
    );
    return [$comic, $errores];
}

// errorCampo(array $errores, string $campo): string -> el mensaje de error del campo ('' si no tiene)
function errorCampo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? '<span class="error">' . e($errores[$campo]) . '</span>' : '';
}
