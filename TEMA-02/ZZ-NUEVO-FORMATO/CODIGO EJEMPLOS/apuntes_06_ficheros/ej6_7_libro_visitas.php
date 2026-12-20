<?php
/*
 * ej6_7_libro_visitas.php — Ejercicio resuelto: libro de visitas guardado en un fichero CSV
 *
 * ENUNCIADO EJEMPLO: un formulario pide el nombre y un comentario. Cada mensaje se añade al final de
 * datos/libro.csv con la fecha y hora, y la página muestra todos los mensajes, del más reciente al más antiguo.
 * Después de guardar se redirige a la propia página (patrón POST-redirección-GET), para que al recargar
 * no se repita el envío.
 */
declare(strict_types=1);
date_default_timezone_set('Europe/Madrid');
const LIBRO = __DIR__ . '/datos/libro.csv';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim((string) filter_input(INPUT_POST, 'nombre'));
    $comentario = trim((string) filter_input(INPUT_POST, 'comentario'));
    if ($nombre === '' || $comentario === '' || mb_strlen($comentario) > 200) {
        $error = 'Escribe tu nombre y un comentario (200 caracteres como máximo).';
    } else {
        $fp = fopen(LIBRO, 'a');
        flock($fp, LOCK_EX);
        fputcsv($fp, [date('Y-m-d H:i'), $nombre, $comentario], ';', '"', '');
        flock($fp, LOCK_UN);
        fclose($fp);
        header('Location: ' . $_SERVER['PHP_SELF']);   // redirección: el navegador pide la página con GET
        exit;                                          // ¡imprescindible! si no, el script seguiría
    }
}

// Leemos todos los mensajes (si el fichero todavía no existe, no hay ninguno)
$mensajes = [];
if (is_readable(LIBRO)) {
    $fp = fopen(LIBRO, 'r');
    while (($fila = fgetcsv($fp, separator: ';', escape: '')) !== false) {
        if (count($fila) === 3) {
            $mensajes[] = $fila;
        }
    }
    fclose($fp);
}
$mensajes = array_reverse($mensajes);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libro de visitas</title>
</head>
<body>
<h1>Libro de visitas</h1>
<?php if ($error): ?><p style="color: #c00"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="">
    <p><label>Nombre: <input name="nombre" maxlength="40" required></label></p>
    <p><label>Comentario:<br><textarea name="comentario" rows="3" cols="40" maxlength="200" required></textarea></label></p>
    <p><button type="submit">Firmar</button></p>
</form>
<h2><?= count($mensajes) ?> mensajes</h2>
<?php foreach ($mensajes as [$fecha, $nombre, $comentario]): ?>
    <p><strong><?= htmlspecialchars($nombre) ?></strong> (<?= htmlspecialchars($fecha) ?>):
        <?= nl2br(htmlspecialchars($comentario)) ?></p>
<?php endforeach; ?>
</body>
</html>
