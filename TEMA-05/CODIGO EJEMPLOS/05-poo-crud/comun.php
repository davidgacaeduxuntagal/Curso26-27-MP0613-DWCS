<?php
/*
 * comun.php — Lo que necesitan todas las páginas de public/: sesión, autocarga de clases y funciones de ayuda.
 */
declare(strict_types=1);

session_start();

// Autocarga: al hacer "new Producto()" se incluye class/Producto.php. __DIR__ hace que la ruta no dependa
// de la carpeta desde la que se ejecuta la página.
spl_autoload_register(function (string $clase): void {
    $fichero = __DIR__ . '/class/' . $clase . '.php';
    if (is_file($fichero)) {
        require $fichero;
    }
});

// Cualquier excepción no capturada (por ejemplo, la base de datos parada): mensaje claro y detalle al registro
set_exception_handler(function (Throwable $ex): void {
    error_log((string) $ex);
    http_response_code(500);
    echo 'Se ha producido un error. Inténtalo más tarde.';
});

function e(string|int|float|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function redirigir(string $url): never
{
    header("Location: $url");
    exit;
}

/** Usuario de la sesión o null si es un invitado. */
function usuarioActual(): ?string
{
    return $_SESSION['nombre'] ?? null;
}

/** Token CSRF de la sesión (se crea la primera vez) para los formularios que cambian datos. */
function tokenCsrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

/** Comprueba el token enviado con el formulario; si no coincide, se rechaza la petición. */
function comprobarCsrf(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(tokenCsrf(), $enviado)) {
        http_response_code(403);
        exit('Petición no válida');
    }
}

/** Mensaje "flash": se guarda ahora y se muestra (una sola vez) en la página siguiente. */
function flash(?string $mensaje = null): ?string
{
    if ($mensaje !== null) {
        $_SESSION['mensaje'] = $mensaje;
        return null;
    }
    $m = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);
    return $m;
}
