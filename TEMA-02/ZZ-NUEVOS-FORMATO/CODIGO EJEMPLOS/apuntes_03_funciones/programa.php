<?php
// programa.php: incluye definiciones.php, que está en la misma carpeta
echo "Módulo " . ($modulo ?? '') . " del ciclo " . ($ciclo ?? '') . "<br>\n";   // Módulo  del ciclo
// (sin el ?? '', usar $modulo antes de incluir el fichero daría el aviso "Undefined variable $modulo")

// __DIR__ es la carpeta de ESTE fichero: así la ruta no depende de desde dónde se ejecute
include __DIR__ . '/definiciones.php';
print "Módulo $modulo del ciclo $ciclo<br>\n";   // Módulo DWCS del ciclo DAW
