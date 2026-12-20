<?php
/*
 * comun.php — Lo que necesitan todas las páginas: la sesión, el control de acceso por estado y las funciones de ayuda
 *  Todas las páginas empiezan con require 'comun.php'.
 */
// incluir config.php y automata.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/automata.php';

// la sesión: cookie de sesión httponly y samesite, session_start() y valores iniciales (estado ST0, paso 0)
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
$_SESSION['estado'] ??= ST0;
$_SESSION['paso'] ??= 0;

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

// preguntas(): array -> las preguntas del examen (preguntas.php se lee una sola vez)
function preguntas(): array
{
    static $preguntas = null;
    return $preguntas ??= require __DIR__ . '/preguntas.php';
}

// eventoInterno(): bool -> si hay un examen en marcha (ST1 o ST2) y se ha acabado el tiempo, genera el evento Tiempo; devuelve si lo ha generado
function eventoInterno(): bool
{
    if (in_array(estado(), [ST1, ST2], true) && time() >= $_SESSION['examen']['fin']) {
        transitar(EE6);
        return true;
    }
    return false;
}

// exigirEstado(int $esperado): void -> control de acceso: cada página es la de UN estado; si la sesión está en otro, se redirige a su página
function exigirEstado(int $esperado): void
{
    eventoInterno();                   // antes de mirar el estado: puede que el tiempo se haya acabado
    if (estado() !== $esperado) {
        irA(PAGINAS[estado()]);
    }
}

// leerNombre(mixed $valor): ?string -> PL1: el nombre sin espacios sobrantes si tiene de 3 a 40 letras; null si no
function leerNombre(mixed $valor): ?string
{
    $nombre = is_string($valor) ? trim($valor) : '';
    return preg_match('/^[\p{L} .\'-]{3,40}$/u', $nombre) ? $nombre : null;
}

// leerOpcion(mixed $valor, int $opciones): int|null|false -> PL2: el número de la opción (0, 1...), null si se deja en blanco o false si no es válida
function leerOpcion(mixed $valor, int $opciones): int|null|false
{
    if ($valor === '') {
        return null;                   // en blanco
    }
    return filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => $opciones - 1]]);
}

// nota(array $respuestas): float -> AC9: la nota sobre 10 (aciertos entre preguntas; las preguntas en blanco y los fallos no restan)
function nota(array $respuestas): float
{
    $aciertos = 0;
    foreach (preguntas() as $i => $pregunta) {
        if ($respuestas[$i] === $pregunta['correcta']) {
            $aciertos++;
        }
    }
    return round(10 * $aciertos / count(preguntas()), 2);
}

// cabecera(string $titulo): void -> principio de la página; muestra (y borra) el aviso flash que haya en la sesión
function cabecera(string $titulo): void
{
    $aviso = $_SESSION['aviso'] ?? '';
    unset($_SESSION['aviso']);         // un mensaje flash se muestra una sola vez
    // con un examen en marcha: los segundos que quedan
    $quedan = in_array(estado(), [ST1, ST2], true) ? max(0, $_SESSION['examen']['fin'] - time()) : null;
    ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($quedan !== null): ?>
        <!-- la página se recarga sola cuando se acaba el tiempo: así el evento interno se atiende aunque el alumno no pulse nada -->
        <meta http-equiv="refresh" content="<?= $quedan + 1 ?>">
    <?php endif; ?>
    <title><?= e($titulo) ?> · Examen</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>📝 <?= e($titulo) ?></h1>
        <?php if ($quedan !== null): ?>
            <p class="tiempo">Te quedan <?= sprintf('%02d:%02d', intdiv($quedan, 60), $quedan % 60) ?> (al cargar esta página)</p>
        <?php endif; ?>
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

// campoPaso(): void -> el campo oculto "paso" que llevan todos los formularios (para PL0)
function campoPaso(): void
{
    echo '<input type="hidden" name="paso" value="', e($_SESSION['paso']), '">';
}
