<?php
/*
 * >>> PASO 4 de 6: el segundo paso: T2 (verificar: caducidad y código), entrar con identificador de sesión nuevo, la zona privada según el rol, T3 (reenviar) y T5 (salir) <<<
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
