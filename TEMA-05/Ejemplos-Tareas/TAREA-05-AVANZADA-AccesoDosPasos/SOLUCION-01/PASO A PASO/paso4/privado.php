<?php
/*
 * >>> PASO 4 de 6: el segundo paso: T2 (verificar: caducidad y código), entrar con identificador de sesión nuevo, la zona privada según el rol, T3 (reenviar) y T5 (salir) <<<
 *
 * TAREA-05 AVANZADA: Acceso en dos pasos
 *  privado.php — La página del estado ST2 (dentro): el contenido depende del rol del usuario.
 */
// incluir comun.php y exigir el estado ST2
require __DIR__ . '/comun.php';
exigirEstado(ST2);

// la página: el saludo y el contenido según el rol
$usuario = usuarioActual();
cabecera('Zona privada');
?>
<p>Hola, <strong><?= e($usuario['nombre']) ?></strong> (<?= e($usuario['rol']) ?>).</p>
<?php if ($usuario['rol'] === 'profesorado'): ?>
    <h2>Tus grupos</h2>
    <ul>
        <li>2.º DAW — Desarrollo web en entorno servidor</li>
        <li>1.º DAW — Programación</li>
    </ul>
    <p><a href="actas.php">Actas de evaluación</a></p>
<?php else: ?>
    <h2>Tus notas del primer trimestre</h2>
    <ul>
        <li>Desarrollo web en entorno servidor: 8</li>
        <li>Desarrollo web en entorno cliente: 7</li>
        <li>Diseño de interfaces web: 9</li>
    </ul>
<?php endif; ?>
<?php
?>
<!-- TODO: si este navegador es de confianza, hasta cuándo -->
<!-- el formulario «Cerrar la sesión» -->
<form method="post" action="evento.php" class="ficha">
    <button name="salir">Cerrar la sesión</button>
</form>
<?php
pie();
