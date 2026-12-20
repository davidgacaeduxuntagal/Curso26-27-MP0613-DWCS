<?php
// cabecera común; calcular la media y los módulos suspensos
require __DIR__ . '/cabecera.php';
$media = \Secretaria\Modelo\Nota::media($notas);
$suspensos = count(array_filter($notas, fn($nota) => !$nota->aprobada()));
?>
<section>
    <h2>Tus hijos</h2>
    <!-- un enlace por hijo (?nia=...&evaluacion=...), resaltado el elegido -->
    <?php if ($alumnos === []): ?>
        <p>No hay ningún alumno asociado a tu usuario.</p>
    <?php else: ?>
        <ul class="hijos">
            <?php foreach ($alumnos as $alumno): ?>
                <li>
                    <a href="?<?= e(http_build_query(['nia' => $alumno->nia, 'evaluacion' => $evaluacion])) ?>"
                       class="<?= $alumno->nia === $nia ? 'elegido' : '' ?>">
                        <?= e($alumno->nombreCompleto()) ?> <small>(<?= e($alumno->grupo) ?>)</small>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<section>
    <h2>Notas</h2>
    <form method="get" class="evaluacion">
        <!-- elegir la evaluación (GET, con el nia en un campo oculto) -->
        <input type="hidden" name="nia" value="<?= e($nia) ?>">
        <label>Evaluación
            <select name="evaluacion">
                <?php foreach (EVALUACIONES as $numero => $nombre): ?>
                    <option value="<?= $numero ?>" <?= $numero === $evaluacion ? 'selected' : '' ?>><?= e($nombre) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button>Ver</button>
    </form>

    <!-- la tabla de notas (los suspensos resaltados) con la media y el número de suspensos -->
    <?php if ($notas === [] && $error === null && $alumnos !== []): ?>
        <p>Todavía no hay notas de esta evaluación.</p>
    <?php elseif ($notas !== []): ?>
        <table>
            <thead><tr><th>Código</th><th>Módulo</th><th>Nota</th></tr></thead>
            <tbody>
            <?php foreach ($notas as $nota): ?>
                <tr class="<?= $nota->aprobada() ? '' : 'suspenso' ?>">
                    <td><?= e($nota->modulo) ?></td>
                    <td><?= e($nota->nombreModulo) ?></td>
                    <td class="numero"><?= $nota->nota ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><th colspan="2">Media</th><td class="numero"><?= number_format($media, 2, ',', '.') ?></td></tr>
                <tr><th colspan="2">Módulos suspensos</th><td class="numero"><?= $suspensos ?></td></tr>
            </tfoot>
        </table>
    <?php endif; ?>
</section>

<!-- qué servicio se ha usado y los mensajes de la última llamada (para comparar SOAP y REST) -->
<?php if ($servicio !== ''): ?>
    <section class="mensajes">
        <h2>Conectado por <?= e($servicio) ?></h2>
        <p>Última llamada: la petición ocupa <strong><?= strlen($mensajes[0]) ?> bytes</strong> y la respuesta
            <strong><?= strlen($mensajes[1]) ?> bytes</strong> (sin las cabeceras HTTP; en REST se cuenta también la línea de la petición o la del estado).</p>
        <details>
            <summary>Ver los mensajes</summary>
            <h3>Petición</h3>
            <pre><?= e($mensajes[0]) ?></pre>
            <h3>Respuesta</h3>
            <pre><?= e($mensajes[1]) ?></pre>
        </details>
    </section>
<?php endif; ?>
<!-- pie común -->
<?php require __DIR__ . '/pie.php'; ?>
