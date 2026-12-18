<?php
/*
 * ej5_2_registro.php — Formulario autoprocesado con errores junto a cada campo y valores recordados
 * ENLACE: https://www.php.net/manual/es/function.filter-input.php
 *
 * ENUNCIADO EJEMPLO: inscripción en una charla. Si hay errores, se vuelve a mostrar el formulario con lo que
 * ya había escrito el usuario y el mensaje de error al lado de cada campo. Si todo está bien, se muestra un
 * resumen.
 */
declare(strict_types=1);

const TURNOS = ['manana' => 'Mañana', 'tarde' => 'Tarde'];

function e(string $texto): string           // atajo para escapar
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$datos   = ['nombre' => '', 'plazas' => '1', 'turno' => 'manana', 'avisos' => false];
$errores = [];
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($enviado) {
    $datos['nombre'] = trim((string) filter_input(INPUT_POST, 'nombre'));
    $datos['plazas'] = trim((string) filter_input(INPUT_POST, 'plazas'));
    $datos['turno']  = (string) filter_input(INPUT_POST, 'turno');
    $datos['avisos'] = filter_input(INPUT_POST, 'avisos') !== null;   // una casilla sin marcar no se envía

    if (mb_strlen($datos['nombre']) < 2) {
        $errores['nombre'] = 'Escribe tu nombre (al menos 2 letras)';
    }
    $plazas = filter_var($datos['plazas'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4]]);
    if ($plazas === false) {
        $errores['plazas'] = 'Entre 1 y 4 plazas';
    }
    if (!array_key_exists($datos['turno'], TURNOS)) {
        $errores['turno'] = 'Elige un turno de la lista';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inscripción en la charla</title>
    <style>.error { color: #c00; } label { display: inline-block; width: 70px; }</style>
</head>
<body>
<h1>Inscripción en la charla</h1>
<?php if ($enviado && !$errores): ?>
    <p>Gracias, <?= e($datos['nombre']) ?>: tienes <?= $plazas ?> plaza(s) en el turno de
        <?= e(TURNOS[$datos['turno']]) ?><?= $datos['avisos'] ? ' y te avisaremos por correo' : '' ?>.</p>
    <p><a href="<?= e($_SERVER['PHP_SELF']) ?>">Otra inscripción</a></p>
<?php else: ?>
    <form method="post" action="" novalidate>
        <p><label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>">
            <span class="error"><?= e($errores['nombre'] ?? '') ?></span></p>
        <p><label for="plazas">Plazas</label>
            <input id="plazas" name="plazas" type="number" min="1" max="4" value="<?= e($datos['plazas']) ?>">
            <span class="error"><?= e($errores['plazas'] ?? '') ?></span></p>
        <p><label for="turno">Turno</label>
            <select id="turno" name="turno">
                <?php foreach (TURNOS as $valor => $texto): ?>
                    <option value="<?= e($valor) ?>" <?= $valor === $datos['turno'] ? 'selected' : '' ?>><?= e($texto) ?></option>
                <?php endforeach; ?>
            </select>
            <span class="error"><?= e($errores['turno'] ?? '') ?></span></p>
        <p><input type="checkbox" id="avisos" name="avisos" value="si" <?= $datos['avisos'] ? 'checked' : '' ?>>
            <label for="avisos" style="width: auto">Quiero recibir avisos</label></p>
        <p><button type="submit">Inscribirme</button></p>
    </form>
<?php endif; ?>
</body>
</html>
