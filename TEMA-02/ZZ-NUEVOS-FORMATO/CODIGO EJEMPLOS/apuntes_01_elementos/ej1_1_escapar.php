<?php
/*
 * ej1_1_escapar.php — Escapar los datos antes de meterlos en el HTML
 * ENLACE: https://www.php.net/manual/es/function.htmlspecialchars.php
 *
 * ENUNCIADO EJEMPLO: un usuario escribe como nombre un trozo de HTML con JavaScript. Si se muestra tal cual,
 * el navegador lo ejecuta (ataque XSS). Con htmlspecialchars se ve como texto.
 */
$nombre = '<script>alert("¡Te pillé!")</script> & "compañía"';

echo "<p>Sin escapar: $nombre</p>\n";                                   // ¡el navegador ejecutaría el script!
echo "<p>Escapado: " . htmlspecialchars($nombre) . "</p>\n";
// Escapado: &lt;script&gt;alert(&quot;¡Te pillé!&quot;)&lt;/script&gt; &amp; &quot;compañía&quot;

// Desde PHP 8.1 las opciones por defecto ya son ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML401 y la
// codificación es UTF-8: también se escapa la comilla simple
echo htmlspecialchars("D'Artagnan"), "\n";                               // D&#039;Artagnan
