<?php // archivo uno.php: solo contiene código PHP, así que no lleva la etiqueta de cierre
echo "Este archivo solo contiene código PHP<br>\n";
for ($i = 1; $i < 10; $i++) {
    echo $i . '<br>' . PHP_EOL;
}
// No cerramos el script: así no se cuela por error ningún espacio o salto de línea en la salida.
// ¡Ojo! Tampoco escribas la etiqueta de cierre dentro de un comentario de una línea (// o #):
// PHP la reconoce también ahí y sale del modo PHP.
