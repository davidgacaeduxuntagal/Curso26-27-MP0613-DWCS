<?php
/*
 * biblioteca.php — Funciones del catálogo: escapar, saber si pide htmx, validar los filtros y consultar SQLite.
 * Las usan index.php (la página entera) y buscar.php (los fragmentos para htmx).
 */
// cargar la configuración
declare(strict_types=1);

require_once __DIR__ . '/config.php';

// función auxiliar e(): escapar el texto para meterlo en el HTML (también en los fragmentos de htmx)
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// función esPeticionHtmx(): ¿la petición la ha hecho htmx? Solo sirve para decidir QUÉ HTML se devuelve (fragmento o página entera), NUNCA como seguridad: cualquiera puede enviar esa cabecera
function esPeticionHtmx(): bool
{
    // ...y no es una restauración del historial: entonces htmx manda también HX-Request, pero necesita la página entera
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

// función leerFiltros(array $datos): array -> los filtros validados: ['q' => texto, 'genero' => género o '', ...]
function leerFiltros(array $datos): array
{
    // q: un texto, sin espacios a los lados y de MAX_Q caracteres como mucho (mb_: «ñ» y «á» son UN carácter)
    $q = $datos['q'] ?? '';
    $q = is_string($q) ? trim(mb_substr(trim($q), 0, MAX_Q)) : '';      // ?q[]=x: un array, no un texto

    // genero: uno de la lista o '' (todos)
    $genero = $datos['genero'] ?? '';
    $genero = is_string($genero) && in_array($genero, GENEROS, true) ? $genero : '';

    // pagina: un entero de 1 a MAX_PAGINA; si no (?pagina=abc, 0, -1, ?pagina[]=2), la 1
    $pagina = filter_var($datos['pagina'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => MAX_PAGINA]]);

    return ['q' => $q, 'genero' => $genero, 'pagina' => $pagina === false ? 1 : $pagina];
}

// función conectar(): PDO -> abre la base de datos SQLite y, si todavía no tiene la tabla libros, ejecuta datos/biblioteca.sql
function conectar(): PDO
{
    $pdo = new PDO('sqlite:' . RUTA_BD, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    // new PDO('sqlite:...') crea el fichero vacío si no existe: se mira si ya tiene la tabla
    $tablas = $pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = 'libros'")->fetchColumn();
    if ((int) $tablas === 0) {
        if (!is_readable(SQL_INICIAL)) {
            throw new RuntimeException('No se puede leer ' . SQL_INICIAL);
        }
        $pdo->exec((string) file_get_contents(SQL_INICIAL));      // exec() admite varias sentencias en SQLite
    }
    return $pdo;
}

// función patronLike(string $texto): string -> '%texto%' para encontrar el texto en cualquier parte
function patronLike(string $texto): string
{
    // los comodines de LIKE que escribe el usuario (% y _) se escapan con \ (primero la propia \): «%» busca un % de verdad
    return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $texto) . '%';
}

// función condicionesSql(array $filtros): array -> [el WHERE, sus parámetros] (el SQL solo lleva textos fijos; lo que escribe el usuario va en los parámetros)
function condicionesSql(array $filtros): array
{
    $condiciones = [];
    $parametros = [];
    if ($filtros['q'] !== '') {
        // ESCAPE '\' dice a LIKE cuál es el carácter de escape (en SQLite no hay ninguno por defecto)
        $condiciones[] = "(titulo LIKE :titulo ESCAPE '\\' OR autor LIKE :autor ESCAPE '\\')";
        $parametros['titulo'] = patronLike($filtros['q']);
        $parametros['autor'] = patronLike($filtros['q']);
    }
    if ($filtros['genero'] !== '') {
        $condiciones[] = 'genero = :genero';
        $parametros['genero'] = $filtros['genero'];
    }
    $where = $condiciones === [] ? '' : 'WHERE ' . implode(' AND ', $condiciones);
    return [$where, $parametros];
}

// función contarLibros(PDO $pdo, array $filtros): int -> cuántos libros cumplen los filtros
function contarLibros(PDO $pdo, array $filtros): int
{
    [$where, $parametros] = condicionesSql($filtros);
    $consulta = $pdo->prepare("SELECT COUNT(*) FROM libros $where");
    $consulta->execute($parametros);
    return (int) $consulta->fetchColumn();
}

// función buscarLibros(PDO $pdo, array $filtros, int $desde, int $cuantos): array -> los libros ordenados por título (LIMIT / OFFSET)
function buscarLibros(PDO $pdo, array $filtros, int $desde, int $cuantos): array
{
    [$where, $parametros] = condicionesSql($filtros);
    $consulta = $pdo->prepare("SELECT titulo, autor, genero, anio, disponibles FROM libros $where
                               ORDER BY titulo COLLATE NOCASE, id LIMIT :cuantos OFFSET :desde");
    foreach ($parametros as $nombre => $valor) {
        $consulta->bindValue(':' . $nombre, $valor);
    }
    $consulta->bindValue(':cuantos', $cuantos, PDO::PARAM_INT);
    $consulta->bindValue(':desde', $desde, PDO::PARAM_INT);
    $consulta->execute();
    return $consulta->fetchAll();
}

// función consultarCatalogo(array $filtros, int $desde, int $cuantos): array -> ['total' => n, 'libros' => [...]]; si la base de datos falla, error_log y 500 sin detalles técnicos
function consultarCatalogo(array $filtros, int $desde, int $cuantos): array
{
    try {
        $pdo = conectar();
        return ['total' => contarLibros($pdo, $filtros), 'libros' => buscarLibros($pdo, $filtros, $desde, $cuantos)];
    } catch (PDOException | RuntimeException $excepcion) {
        error_log('Catálogo de la biblioteca: ' . $excepcion->getMessage());
        http_response_code(500);
        exit('El catálogo no está disponible en este momento. Inténtalo más tarde.');
    }
}
