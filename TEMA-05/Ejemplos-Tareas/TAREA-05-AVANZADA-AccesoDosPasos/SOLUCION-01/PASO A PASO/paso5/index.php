<?php
/*
 * >>> PASO 5 de 6: el tiempo y los fallos: contador de intentos y bloqueo, y los dos eventos internos (fin del bloqueo e inactividad) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  index.php — La página de los estados ST0 (anónimo: el formulario de acceso) y ST3 (bloqueado: cuánto falta).
 */
// incluir comun.php y exigir el estado ST0 o el ST3
require __DIR__ . '/comun.php';
exigirEstado(ST0, ST3);

// en ST3, los segundos de bloqueo que quedan (la página se recargará sola cuando termine)
$quedan = estado() === ST3 ? max(1, $_SESSION['bloqueado_hasta'] - time()) : 0;

// la página
cabecera('Secretaría virtual del IES de Rodeira', $quedan > 0 ? $quedan + 1 : 0);
?>
<!-- ES de ST3: el aviso de bloqueo con el tiempo que falta -->
<?php if (estado() === ST3): ?>
    <p class="bloqueo">Acceso bloqueado. Podrás volver a intentarlo dentro de <?= $quedan ?> segundos.</p>
<?php endif; ?>
<!-- ES de ST0: el formulario de acceso (usuario y contraseña) -->
<?php if (estado() === ST0): ?>
    <form method="post" action="evento.php" class="ficha">
        <label>Usuario <input name="usuario" maxlength="20" autocomplete="username"></label>
        <label>Contraseña <input type="password" name="clave" maxlength="72" autocomplete="current-password"></label>
        <button name="entrar">Entrar</button>
    </form>
<?php endif; ?>
<p><small>Zona privada para el alumnado y el profesorado. El acceso se hace en dos pasos: contraseña y código de verificación.</small></p>
<?php
pie();
