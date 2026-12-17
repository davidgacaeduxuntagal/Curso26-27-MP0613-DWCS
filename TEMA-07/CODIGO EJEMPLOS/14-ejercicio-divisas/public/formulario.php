<?php
/*
 * public/formulario.php — Ejercicio resuelto: conversor de euros a otras divisas con un servicio SOAP.
 *
 * El usuario elige la cantidad en euros, la divisa y la fecha, y la página muestra el cambio. Los datos salen del
 * servicio del Banco Central de Armenia (https://api.cba.am/exchangerates.asmx?WSDL) a través de las clases
 * generadas a partir de su WSDL (src/Divisas) y de la clase Clases\ConversorDivisas.
 *  - La lista de divisas que tienen tipo de cambio (ISOCodes), con su nombre si se puede (ISOCodesDetailed).
 *  - Se validan TODOS los datos del formulario (también que la divisa sea una de la lista).
 *  - Patrón PRG: el POST guarda el resultado en la sesión y redirige; así, recargar no repite la consulta.
 *
 * Pruébalo: php -S 127.0.0.1:8000 -t public   y abre http://127.0.0.1:8000/formulario.php
 * NECESITA INTERNET: sin conexión la página lo dice y no deja convertir.
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Clases\ConversorDivisas;

session_start();

function e(string|int|float|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

$divisas = $_SESSION['divisas'] ?? [];
$aviso = null;
try {
    $conversor = new ConversorDivisas();
    if ($divisas === []) {
        // Las divisas con tipo de cambio (ISOCodes) y, si se puede, con su nombre (ISOCodesDetailed, que trae más
        // divisas de las que se cotizan). La lista casi nunca cambia: la guardamos en la sesión para no pedirla
        // al servicio en cada petición.
        $divisas = $conversor->codigos();
        try {
            $divisas = array_intersect_key($conversor->divisasConNombre(), $divisas) + $divisas;
        } catch (RuntimeException) {
            // sin nombres, pero se puede seguir con los códigos
        }
        unset($divisas['EUR']);
        $_SESSION['divisas'] = $divisas;
    }
} catch (RuntimeException $ex) {
    $aviso = $ex->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $aviso === null) {
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_FLOAT,
        ['options' => ['min_range' => 0.01, 'max_range' => 1_000_000_000]]);
    $divisa = $_POST['divisa'] ?? '';
    $textoFecha = $_POST['fecha'] ?? '';
    $fecha = is_string($textoFecha) ? DateTimeImmutable::createFromFormat('!Y-m-d', $textoFecha) : false;

    $errores = [];
    if ($cantidad === false || $cantidad === null) {
        $errores[] = 'La cantidad debe ser un número mayor que 0.';
    }
    if (!is_string($divisa) || !isset($divisas[$divisa])) {
        $errores[] = 'Elige una divisa de la lista.';
    }
    if ($fecha === false || $fecha->format('Y-m-d') !== $textoFecha || $fecha > new DateTimeImmutable('today')
        || $fecha < new DateTimeImmutable('2000-01-01')) {
        $errores[] = 'La fecha debe ser un día entre el 01/01/2000 y hoy.';
    }

    if ($errores === []) {
        try {
            $cambio = $conversor->convertir($cantidad, $divisa, $fecha);
            $_SESSION['resultado'] = sprintf('%s € = %s %s (cambio del %s)',
                number_format($cantidad, 2, ',', '.'), number_format($cambio['importe'], 2, ',', '.'), $divisa,
                DateTimeImmutable::createFromFormat('Y-m-d', $cambio['fecha'])->format('d/m/Y'));
        } catch (RuntimeException $ex) {
            $errores[] = $ex->getMessage();
        }
    }
    $_SESSION['errores'] = $errores;
    $_SESSION['ultimo'] = ['cantidad' => is_string($_POST['cantidad'] ?? null) ? $_POST['cantidad'] : '',
        'divisa' => is_string($divisa) ? $divisa : '', 'fecha' => is_string($textoFecha) ? $textoFecha : ''];
    header('Location: formulario.php');
    exit;
}

// Mensajes de la última consulta (se leen una vez y se borran: mensajes flash)
$resultado = $_SESSION['resultado'] ?? null;
$errores = $_SESSION['errores'] ?? [];
$ultimo = $_SESSION['ultimo'] ?? ['cantidad' => '100', 'divisa' => 'USD', 'fecha' => date('Y-m-d')];
unset($_SESSION['resultado'], $_SESSION['errores'], $_SESSION['ultimo']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de divisas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<main>
    <h1>Conversor de divisas</h1>
    <?php if ($aviso !== null): ?>
        <p class="error"><?= e($aviso) ?></p>
    <?php else: ?>
        <?php if ($resultado !== null): ?>
            <p class="resultado"><?= e($resultado) ?></p>
        <?php endif; ?>
        <?php foreach ($errores as $error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endforeach; ?>
        <form method="post" action="formulario.php">
            <label for="cantidad">Cantidad (€)</label>
            <input type="number" id="cantidad" name="cantidad" min="0.01" step="0.01" required
                   value="<?= e($ultimo['cantidad']) ?>">
            <label for="divisa">Divisa</label>
            <select id="divisa" name="divisa" required>
                <?php foreach ($divisas as $codigo => $nombre): ?>
                    <option value="<?= e($codigo) ?>" <?= $codigo === $ultimo['divisa'] ? 'selected' : '' ?>><?= e($codigo === $nombre ? $codigo : "$nombre ($codigo)") ?></option>
                <?php endforeach; ?>
            </select>
            <label for="fecha">Fecha</label>
            <input type="date" id="fecha" name="fecha" required max="<?= date('Y-m-d') ?>" value="<?= e($ultimo['fecha']) ?>">
            <button>Calcular</button>
        </form>
        <p><small>Tipos de cambio del Banco Central de Armenia (servicio web SOAP).</small></p>
    <?php endif; ?>
</main>
</body>
</html>
