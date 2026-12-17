<?php
/*
 * >>> PASO 3 de 6: evento.php, la tabla, transitar() y el primer paso del acceso: T1 (contraseña con password_verify), el código, el buzón simulado y T4 (cancelar) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  buzon.php — SIMULACIÓN del correo del usuario: muestra el código que se le "ha enviado". Solo tiene sentido
 *  (y solo se puede ver) en el estado ST1.
 */
// incluir comun.php y exigir el estado ST1
require __DIR__ . '/comun.php';
exigirEstado(ST1);

// la página: el código pendiente y lo que le queda de validez
$pendiente = $_SESSION['pendiente'];
cabecera('Buzón simulado');
?>
<p>Mensaje para <strong><?= e(usuarios()[$pendiente['usuario']]['nombre']) ?></strong>:</p>
<p class="mensaje">Tu código de verificación es <strong><?= e($pendiente['codigo']) ?></strong>.
    <?= time() < $pendiente['caduca'] ? 'Caduca dentro de ' . ($pendiente['caduca'] - time()) . ' segundos.' : 'Ya ha caducado.' ?></p>
<p><a href="codigo.php">Volver a escribir el código</a></p>
<?php
pie();
