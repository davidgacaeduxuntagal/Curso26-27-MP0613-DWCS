<?php
/*
 * >>> PASO 5 de 6: el tiempo y los fallos: contador de intentos y bloqueo, y los dos eventos internos (fin del bloqueo e inactividad) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  actas.php — Otra página del estado ST2, pero solo para el profesorado: además del estado, se exige el rol.
 */
// incluir comun.php y exigir el estado ST2
require __DIR__ . '/comun.php';
exigirEstado(ST2);

// control de acceso por rol: quien no es del profesorado vuelve a la zona privada con un aviso
if (usuarioActual()['rol'] !== 'profesorado') {
    $_SESSION['aviso'] = 'Esa página es solo para el profesorado.';
    irA('privado.php');
}

// la página
cabecera('Actas de evaluación');
?>
<table>
    <tr><th>Grupo</th><th>Módulo</th><th>Estado</th></tr>
    <tr><td>2.º DAW</td><td>Desarrollo web en entorno servidor</td><td>Pendiente de firma</td></tr>
    <tr><td>1.º DAW</td><td>Programación</td><td>Firmada</td></tr>
</table>
<p><a href="privado.php">Volver</a></p>
<?php
pie();
