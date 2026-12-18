<?php
/*
 * ej6_3_escribir_completo.php — Escribir de una vez con file_put_contents; bloqueos con flock
 * ENLACE: https://www.php.net/manual/es/function.file-put-contents.php
 * ENLACE: https://www.php.net/manual/es/function.flock.php
 */
date_default_timezone_set('Europe/Madrid');
$registro = __DIR__ . '/datos/registro.log';

// Sustituye el contenido (crea el fichero si no existe). Devuelve los bytes escritos o false
file_put_contents($registro, "Inicio del registro\n");
// FILE_APPEND añade al final; LOCK_EX bloquea el fichero mientras escribe (varias peticiones a la vez)
file_put_contents($registro, date('Y-m-d') . " Acceso de carlos\n", FILE_APPEND | LOCK_EX);
file_put_contents($registro, date('Y-m-d') . " Acceso de maria\n", FILE_APPEND | LOCK_EX);
echo count(file($registro)), " líneas\n";   // 3 líneas

// También admite un array: escribe sus elementos uno detrás de otro
file_put_contents($registro, ["a\n", "b\n", "c\n"]);
echo file_get_contents($registro);          // a / b / c

// Con fopen, el bloqueo se hace a mano con flock
$fp = fopen($registro, 'a');
if (flock($fp, LOCK_EX)) {                  // espera hasta tener el fichero para él solo
    fwrite($fp, "d\n");
    fflush($fp);
    flock($fp, LOCK_UN);                    // lo libera
}
fclose($fp);
echo implode(",", file($registro, FILE_IGNORE_NEW_LINES)), "\n";   // a,b,c,d

unlink($registro);
