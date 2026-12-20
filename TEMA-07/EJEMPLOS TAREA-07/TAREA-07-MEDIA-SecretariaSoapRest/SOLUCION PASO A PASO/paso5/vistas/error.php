<?php
// página de error (400, 404): la cabecera común, el mensaje, un enlace al inicio y el pie
require __DIR__ . '/cabecera.php';
echo '<p class="error">', e($mensaje), '</p>', '<p><a href="./">Volver al inicio</a></p>';
require __DIR__ . '/pie.php';
