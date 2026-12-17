<?php
/*
 * plantilla.php — El HTML común de todas las páginas
 *  Cada página hace primero su lógica (y sus redirecciones) y después llama a cabecera(), escribe su contenido y
 *  llama a pie().
 */
// incluir funciones.php (e())
require_once __DIR__ . '/funciones.php';

// cabecera(string $titulo): void -> <!DOCTYPE html>, <head> con Bootstrap y estilos.css, barra superior y <h1>
function cabecera(string $titulo): void
{
    ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> · Biblioteca</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">📚 Biblioteca del IES de Rodeira</a>
        </div>
    </nav>
    <main class="container">
        <h1 class="h3 mb-3"><?= e($titulo) ?></h1>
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

// alerta(?string $texto, string $tipo): void -> caja de Bootstrap con un mensaje (nada si $texto es null)
function alerta(?string $texto, string $tipo = 'success'): void
{
    if ($texto !== null) {
        echo '<div class="alert alert-', e($tipo), '">', e($texto), '</div>';
    }
}

// errorFatal(string $titulo, string $detalle): never -> página completa de error y terminar (p. ej., sin conexión)
function errorFatal(string $titulo, string $detalle): never
{
    cabecera('Error');
    alerta($titulo, 'danger');
    echo '<p class="text-muted small">', e($detalle), '</p>';
    echo '<p>Comprueba que el servidor de MySQL / MariaDB está en marcha y que has ejecutado <code>biblioteca.sql</code>.</p>';
    pie();
    exit;
}

// invalido(array $errores, string $campo): string -> clase "is-invalid" de Bootstrap si el campo tiene error
function invalido(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? ' is-invalid' : '';
}

// errorCampo(array $errores, string $campo): string -> el mensaje de error debajo del campo
function errorCampo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? '<div class="invalid-feedback">' . e($errores[$campo]) . '</div>' : '';
}
