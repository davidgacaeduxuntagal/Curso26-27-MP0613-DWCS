<?php
/*
 * 07-crud-carta/funciones.php
 * Escapar, sesión y token CSRF, validación de un plato y las FUNCIONES DE VISTA: la fila de la tabla, la fila en
 * edición y el contador se pintan con el mismo código en la página (index.php) y en las respuestas a htmx (plato.php).
 */
declare(strict_types=1);

require __DIR__ . '/bd.php';

const CATEGORIAS = ['Tapas', 'Raciones', 'Postres', 'Bebidas'];

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** ¿Petición de htmx? Solo para elegir la respuesta (fragmento o redirección), nunca como seguridad. */
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

function iniciarSesion(): void
{
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
}

function tokenCsrf(): string
{
    if (!is_string($_SESSION['csrf'] ?? null)) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Token en la cabecera X-CSRF-Token (htmx, por hx-headers del <body>) o en el campo _csrf (sin JavaScript). */
function csrfValido(): bool
{
    $recibido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['_csrf'] ?? '');
    return is_string($recibido) && is_string($_SESSION['csrf'] ?? null) && hash_equals($_SESSION['csrf'], $recibido);
}

/** Céntimos a texto: 350 → "3,50 €" */
function euros(int $centimos): string
{
    return number_format($centimos / 100, 2, ',', '.') . ' €';
}

/** "3,50", "3.5" o "12" → céntimos (350, 350, 1200); null si no es un precio válido (0,10 a 999,99). */
function leerPrecio(string $texto): ?int
{
    if (preg_match('/^(\d{1,3})(?:[.,](\d{1,2}))?$/', $texto, $m) !== 1) {
        return null;
    }
    $centimos = (int) $m[1] * 100 + (int) str_pad($m[2] ?? '', 2, '0');
    return $centimos >= 10 && $centimos <= 99999 ? $centimos : null;
}

/**
 * Valida los datos de un plato que llegan del cliente (de $_POST o del cuerpo de un PUT).
 * Devuelve [valores escritos, plato listo para guardar o null, errores por campo].
 */
function validarPlato(array $datos): array
{
    $valores = [];
    foreach (['nombre', 'categoria', 'precio'] as $campo) {
        $valores[$campo] = is_string($datos[$campo] ?? null) ? trim($datos[$campo]) : '';
    }
    $errores = [];
    $largo = mb_strlen($valores['nombre']);
    if ($largo < 2 || $largo > 60) {
        $errores['nombre'] = 'El nombre debe tener de 2 a 60 caracteres.';
    }
    if (!in_array($valores['categoria'], CATEGORIAS, true)) {
        $errores['categoria'] = 'Elige una categoría de la lista.';
    }
    $centimos = leerPrecio($valores['precio']);
    if ($centimos === null) {
        $errores['precio'] = 'Precio de 0,10 a 999,99 € (por ejemplo, 3,50).';
    }
    $plato = $errores === []
        ? ['nombre' => $valores['nombre'], 'categoria' => $valores['categoria'], 'precio' => $centimos]
        : null;
    return [$valores, $plato, $errores];
}

/** ¿Es la excepción de un nombre repetido (restricción UNIQUE)? */
function esDuplicado(PDOException $ex): bool
{
    return $ex->getCode() === '23000';
}

/** id válido (entero >= 1) de $_GET, o null. */
function idDeLaUrl(): ?int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return is_int($id) ? $id : null;
}

/** Incluye un parcial con unas variables y devuelve su HTML. */
function parcial(string $fichero, array $variables): string
{
    extract($variables);
    ob_start();
    require __DIR__ . '/parciales/' . $fichero;
    return (string) ob_get_clean();
}

function pintarFila(array $plato, bool $nueva = false): string
{
    return parcial('fila.php', ['plato' => $plato, 'nueva' => $nueva]);
}

/** $valores: lo que se ve en los campos (al empezar, los datos guardados; tras un error, lo que se escribió). */
function pintarFilaEdicion(int $id, array $valores, array $errores = []): string
{
    return parcial('fila-edicion.php', ['id' => $id, 'valores' => $valores, 'errores' => $errores]);
}

/** El contador de platos; con $oob = true, para colocarlo fuera de banda en una respuesta a htmx. */
function pintarContador(int $n, bool $oob = false): string
{
    return '<span id="contador"' . ($oob ? ' hx-swap-oob="true"' : '') . '>'
        . ($n === 1 ? '1 plato' : "$n platos") . '</span>';
}
