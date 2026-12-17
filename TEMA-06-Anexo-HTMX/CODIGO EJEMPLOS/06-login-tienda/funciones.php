<?php
/*
 * 06-login-tienda/funciones.php
 * Lo que comparten las páginas del login: escapar, sesión, comprobar la sesión en cada petición y las consultas.
 */
declare(strict_types=1);

require __DIR__ . '/conexion.php';

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** ¿Petición de htmx (y no una restauración del historial)? Solo para elegir la respuesta, nunca como seguridad. */
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

function iniciarSesion(): void
{
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
}

function campoPost(string $nombre): string
{
    return is_string($_POST[$nombre] ?? null) ? $_POST[$nombre] : '';
}

/**
 * Comprueba la sesión en CADA petición (también en las de htmx) y devuelve el usuario. Si no hay sesión:
 *  - petición de htmx: HX-Redirect. Un "Location" no serviría: XMLHttpRequest sigue la redirección sin
 *    avisar y htmx metería la página de login DENTRO del trozo de página que iba a cambiar.
 *    htmx procesa HX-Redirect antes de mirar el código, así que funciona también con 401.
 *  - petición normal: Location, como siempre (y exit: sin él, el resto del script se seguiría ejecutando).
 */
function exigirSesion(): string
{
    if (is_string($_SESSION['usu'] ?? null)) {
        return $_SESSION['usu'];
    }
    if (esPeticionHtmx()) {
        http_response_code(401);
        header('HX-Redirect: login.php');
    } else {
        header('Location: login.php');
    }
    exit;
}

/** true si existe el usuario y la contraseña coincide con su hash (guardado con password_hash). */
function usuarioValido(string $usuario, string $pass): bool
{
    $consulta = conexion()->prepare('SELECT pass FROM usuarios WHERE usuario = :u');
    $consulta->execute([':u' => $usuario]);
    $hash = $consulta->fetchColumn();
    return is_string($hash) && password_verify($pass, $hash);
}

function productos(): array
{
    return conexion()->query(
        'SELECT p.id, p.nombre, p.nombre_corto, p.pvp, f.nombre AS familia
           FROM productos p JOIN familias f ON f.cod = p.familia
          ORDER BY p.id'
    )->fetchAll();
}

function familiasConProductos(): array
{
    return conexion()->query(
        'SELECT f.nombre, COUNT(p.id) AS cuantos
           FROM familias f LEFT JOIN productos p ON p.familia = f.cod
          GROUP BY f.cod, f.nombre ORDER BY f.nombre'
    )->fetchAll();
}

/** null si el producto no existe; si existe, sus unidades en cada tienda (puede ser un array vacío). */
function stockProducto(int $id): ?array
{
    $existe = conexion()->prepare('SELECT COUNT(*) FROM productos WHERE id = :id');
    $existe->execute([':id' => $id]);
    if ((int) $existe->fetchColumn() === 0) {
        return null;
    }
    $consulta = conexion()->prepare(
        'SELECT t.nombre, s.unidades FROM stocks s JOIN tiendas t ON t.id = s.tienda
          WHERE s.producto = :id ORDER BY t.nombre'
    );
    $consulta->execute([':id' => $id]);
    return $consulta->fetchAll();
}

function euros(string|float $cantidad): string
{
    return number_format((float) $cantidad, 2, ',', '.') . ' €';
}

/** Cabecera común de las páginas con sesión (parciales/cabecera.php). */
function pintarCabecera(string $usuario): string
{
    ob_start();
    require __DIR__ . '/parciales/cabecera.php';
    return (string) ob_get_clean();
}
