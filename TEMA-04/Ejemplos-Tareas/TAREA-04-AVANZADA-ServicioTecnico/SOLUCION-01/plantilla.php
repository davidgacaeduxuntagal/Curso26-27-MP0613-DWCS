<?php
/*
 * plantilla.php — El HTML común de todas las páginas
 *  Cada página hace primero su lógica (y sus redirecciones) y después llama a cabecera(), escribe su contenido y
 *  llama a pie().
 */
// incluir funciones.php (e())
require_once __DIR__ . '/funciones.php';

// cabecera(string $titulo): void -> <!DOCTYPE html>, <head> con estilos.css, el menú y <h1>
function cabecera(string $titulo): void
{
    ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> · Servicio técnico</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <nav>
        <strong>🛠️ Servicio técnico</strong>
        <a href="index.php">Reparaciones</a>
        <a href="almacen.php">Almacén</a>
    </nav>
    <main>
        <h1><?= e($titulo) ?></h1>
<?php
}

// pie(): void -> cierre de </main>, </body> y </html>
function pie(): void
{
    ?>
    </main>
</body>

</html>
<?php
}

// errorFatal(string $titulo, string $detalle): never -> página completa de error y terminar (p. ej., sin conexión)
function errorFatal(string $titulo, string $detalle): never
{
    cabecera('Error');
    echo '<p class="aviso">', e($titulo), '</p><p><small>', e($detalle), '</small></p>';
    echo '<p>Comprueba que el servidor de MySQL / MariaDB está en marcha y que has ejecutado <code>taller.sql</code>.</p>';
    pie();
    exit;
}

// errorCampo(array $errores, string $campo): void -> el mensaje de error de un campo del formulario, si lo tiene
function errorCampo(array $errores, string $campo): void
{
    if (isset($errores[$campo])) {
        echo '<p class="error">', e($errores[$campo]), '</p>';
    }
}
