<?php
/*
 * plantilla.php — El HTML común de las dos páginas
 */
// incluir funciones.php (e())
require_once __DIR__ . '/funciones.php';

// cabecera(string $titulo, int $refresco): void -> <!DOCTYPE html>, <head> con estilos.css y <h1>; con $refresco > 0, la página se recarga sola cada tantos segundos
function cabecera(string $titulo, int $refresco = 0): void
{
    ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($refresco > 0): ?>
        <meta http-equiv="refresh" content="<?= $refresco ?>">
    <?php endif; ?>
    <title><?= e($titulo) ?> · Duelo en red</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>✊✋✌️ <?= e($titulo) ?></h1>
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
    echo '<p>Comprueba que el servidor de MySQL / MariaDB está en marcha y que has ejecutado <code>duelo.sql</code>.</p>';
    pie();
    exit;
}
