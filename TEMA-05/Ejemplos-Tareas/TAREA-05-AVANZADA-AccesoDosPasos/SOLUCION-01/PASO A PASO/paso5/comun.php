<?php
/*
 * comun.php — Lo que necesitan todas las páginas: la sesión, el control de acceso por estado y las funciones de ayuda
 *  Todas las páginas empiezan con require 'comun.php'.
 */
// incluir config.php y automata.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/automata.php';

// la sesión: cookie de sesión httponly y samesite, session_start() y valores iniciales (estado ST0, 0 fallos)
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
$_SESSION['estado'] ??= ST0;
$_SESSION['fallos'] ??= 0;

// e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// estado(): int -> el estado del autómata, que está en la sesión
function estado(): int
{
    return $_SESSION['estado'];
}

// irA(string $pagina): never -> header('Location: ...') y terminar
function irA(string $pagina): never
{
    header('Location: ' . $pagina);
    exit;                              // sin exit, el resto de la página se seguiría ejecutando
}

// usuarios(): array -> los usuarios de usuarios.php (se lee una sola vez)
function usuarios(): array
{
    static $usuarios = null;
    return $usuarios ??= require __DIR__ . '/usuarios.php';
}

// entrada(array $origen, string $campo): string -> el campo de $_POST sin espacios sobrantes ('' si no llega o no es texto)
function entrada(array $origen, string $campo): string
{
    $valor = $origen[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';             // campo[]=x llega como array: se ignora
}

// eventoInterno(): void -> genera los eventos internos que produce el paso del tiempo: FinBloqueo (ST3) e Inactividad (ST2); si sigue dentro, anota la hora de esta petición
function eventoInterno(): void
{
    if (estado() === ST3 && time() >= $_SESSION['bloqueado_hasta']) {
        transitar(EE6);
    } elseif (estado() === ST2 && time() - $_SESSION['ultimo'] > SEGUNDOS_INACTIVIDAD) {
        transitar(EE7);
    } elseif (estado() === ST2) {
        $_SESSION['ultimo'] = time();  // hay actividad: el plazo de inactividad vuelve a empezar
    }
}

// exigirEstado(int ...$validos): void -> control de acceso: cada página es la de uno o varios estados; si la sesión está en otro, se redirige a su página
function exigirEstado(int ...$validos): void
{
    eventoInterno();                   // antes de mirar el estado: puede que el tiempo lo haya cambiado
    if (!in_array(estado(), $validos, true)) {
        irA(PAGINAS[estado()]);
    }
}

// usuarioActual(): array -> la ficha (nombre y rol) del usuario que está dentro
function usuarioActual(): array
{
    return usuarios()[$_SESSION['usuario']];
}

// cabecera(string $titulo, int $refresco): void -> principio de la página; muestra (y borra) el aviso flash; con $refresco > 0 la página se recarga sola a los tantos segundos
function cabecera(string $titulo, int $refresco = 0): void
{
    $aviso = $_SESSION['aviso'] ?? '';
    unset($_SESSION['aviso']);         // un mensaje flash se muestra una sola vez
    ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($refresco > 0): ?>
        <meta http-equiv="refresh" content="<?= $refresco ?>">
    <?php endif; ?>
    <title><?= e($titulo) ?> · Secretaría virtual</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>🔐 <?= e($titulo) ?></h1>
        <?php if ($aviso !== ''): ?>
            <p class="aviso"><?= e($aviso) ?></p>
        <?php endif; ?>
<?php
}

// pie(): void -> final de la página
function pie(): void
{
    ?>
    </main>
</body>

</html>
<?php
}
