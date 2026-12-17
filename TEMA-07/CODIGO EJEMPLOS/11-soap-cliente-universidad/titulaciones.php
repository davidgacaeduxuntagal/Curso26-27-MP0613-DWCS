<?php
/*
 * titulaciones.php — Página web cliente de un servicio SOAP: titulaciones de la Universidad de Alicante por curso.
 *
 * Ábrela en el navegador (php -S 127.0.0.1:8000 en esta carpeta y http://127.0.0.1:8000/titulaciones.php).
 * NECESITA INTERNET: sin conexión muestra un aviso en la página.
 * Lo que llega del formulario se valida antes de enviarlo al servicio, y lo que llega del servicio se escapa
 * con htmlspecialchars() antes de escribirlo en la página: un servicio externo no es de fiar.
 */
declare(strict_types=1);

const URL_WSDL = 'https://cvnet.cpd.ua.es/servicioweb/publicos/pub_gestdocente.asmx?wsdl';
const LENGUAS = ['es' => 'Castellano', 'va' => 'Valenciano', 'en' => 'Inglés'];

function e(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

$anioActual = (int) date('Y');
$curso = filter_input(INPUT_GET, 'curso', FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 2010, 'max_range' => $anioActual, 'default' => $anioActual - 1]]);
$lengua = $_GET['lengua'] ?? 'es';
if (!is_string($lengua) || !isset(LENGUAS[$lengua])) {
    $lengua = 'es';
}

$titulos = [];
$error = null;
try {
    $cliente = new SoapClient(URL_WSDL, ['cache_wsdl' => WSDL_CACHE_NONE, 'connection_timeout' => 10]);
    $respuesta = $cliente->wstitulosuni(['plengua' => $lengua, 'pcurso' => (string) $curso]);
    $titulos = $respuesta->wstitulosuniResult->ClaseTitulosUni ?? [];
    $titulos = is_array($titulos) ? $titulos : [$titulos];
} catch (SoapFault $fault) {
    error_log('Error SOAP: ' . $fault->getMessage());       // el detalle, al registro del servidor
    $error = 'Ahora mismo no se puede consultar el servicio de la universidad. Inténtalo más tarde.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titulaciones de la Universidad de Alicante</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #bbb; padding: .3rem .6rem; text-align: left; }
        .error { color: #a00; }
    </style>
</head>
<body>
<h1>Titulaciones de la Universidad de Alicante</h1>
<form method="get">
    <label>Curso <input type="number" name="curso" min="2010" max="<?= $anioActual ?>" value="<?= $curso ?>"></label>
    <label>Lengua
        <select name="lengua">
            <?php foreach (LENGUAS as $cod => $nombre): ?>
                <option value="<?= $cod ?>" <?= $cod === $lengua ? 'selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button>Consultar</button>
</form>

<?php if ($error !== null): ?>
    <p class="error"><?= e($error) ?></p>
<?php elseif ($titulos === []): ?>
    <p>No hay titulaciones para el curso <?= $curso ?>.</p>
<?php else: ?>
    <p><?= count($titulos) ?> titulaciones en el curso <?= $curso ?>.</p>
    <table>
        <tr><th>Código</th><th>Titulación</th><th>Área</th></tr>
        <?php foreach ($titulos as $t): ?>
            <tr>
                <td><?= e($t->codigo ?? '') ?></td>
                <td><a href="<?= e($t->url ?? '#') ?>" rel="noopener"><?= e($t->nombre ?? '') ?></a></td>
                <td><?= e($t->area ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>
