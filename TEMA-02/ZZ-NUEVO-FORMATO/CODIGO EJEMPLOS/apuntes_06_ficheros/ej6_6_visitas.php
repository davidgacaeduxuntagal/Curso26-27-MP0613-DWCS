<?php
/*
 * ej6_6_visitas.php — Ejercicio resuelto: contador de visitas guardado en un fichero
 *
 * ENUNCIADO EJEMPLO: cada vez que alguien abre la página, se suma 1 al número guardado en datos/contador.txt
 * y se muestra. Varias peticiones a la vez no deben perder visitas: se bloquea el fichero con flock.
 */
declare(strict_types=1);

function sumarVisita(string $ruta): int
{
    $fp = fopen($ruta, 'c+');            // c+: lectura y escritura; lo crea si no existe y NO lo vacía
    if ($fp === false) {
        return 0;
    }
    flock($fp, LOCK_EX);                 // nadie más puede tocarlo hasta que lo liberemos
    $visitas = (int) stream_get_contents($fp) + 1;
    ftruncate($fp, 0);                   // vaciamos...
    rewind($fp);                         // ...volvemos al principio...
    fwrite($fp, (string) $visitas);      // ...y escribimos el nuevo valor
    flock($fp, LOCK_UN);
    fclose($fp);
    return $visitas;
}

$visitas = sumarVisita(__DIR__ . '/datos/contador.txt');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contador de visitas</title>
</head>
<body>
<h1>Bienvenido</h1>
<p>Eres la visita número <strong><?= $visitas ?></strong>.</p>
</body>
</html>
