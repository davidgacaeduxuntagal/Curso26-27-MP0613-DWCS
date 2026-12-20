<?php
/*
 * ej14_4_generadores.php — Generadores: funciones con yield
 * ENLACE: https://www.php.net/manual/es/language.generators.overview.php
 */
// #region xrange
function xrange(int $inicio, int $limite, int $paso = 1): Generator
{
    if ($inicio <= $limite) {
        if ($paso <= 0) {
            throw new LogicException("El paso tiene que ser positivo");
        }
        for ($i = $inicio; $i <= $limite; $i += $paso) {
            yield $i;
        }
    } else {
        if ($paso >= 0) {
            throw new LogicException("El paso tiene que ser negativo");
        }
        for ($i = $inicio; $i >= $limite; $i += $paso) {   // al bajar, la condición es >=
            yield $i;
        }
    }
}
echo "Números impares de una cifra con range(): ", implode(', ', range(1, 9, 2)), "\n";
echo "Números impares de una cifra con xrange(): ";
foreach (xrange(1, 9, 2) as $numero) {
    echo "$numero ";                      // 1 3 5 7 9
}
echo "\nCuenta atrás: ", implode(' ', iterator_to_array(xrange(5, 1, -1))), "\n";   // 5 4 3 2 1
// #endregion

// #region traza
function numeros(): Generator
{
    echo "El generador ha empezado\n";
    for ($i = 0; $i < 3; ++$i) {
        yield $i;                         // entrega $i y se queda en pausa aquí
        echo "Se ha hecho yield en $i\n";
    }
    echo "El generador ha terminado\n";
}
$gen = numeros();                         // todavía no se ha ejecutado nada
echo get_class($gen), "\n";               // Generator
foreach ($gen as $numero) {
    echo "Recibido $numero\n";
}
// El generador ha empezado / Recibido 0 / Se ha hecho yield en 0 / Recibido 1 / ... / El generador ha terminado
// #endregion

// #region lineas
function lineasDeArchivo(string $nombreArchivo): Generator
{
    $archivo = fopen($nombreArchivo, 'r');
    try {
        while (($linea = fgets($archivo)) !== false) {
            yield rtrim($linea, "\r\n");
        }
    } finally {
        fclose($archivo);                 // se cierra aunque el foreach termine antes con break
    }
}
foreach (lineasDeArchivo(__DIR__ . '/datos/archivo.txt') as $num => $linea) {   // claves 0, 1, 2...
    echo "$num: $linea\n";
}
// #endregion

// #region clave
function lineasConError(string $fichero): Generator
{
    $f = new SplFileObject($fichero);
    foreach ($f as $numero => $linea) {
        if (str_contains($linea, 'ERROR')) {
            yield $numero + 1 => trim($linea);   // clave => valor
        }
    }
}
foreach (lineasConError(__DIR__ . '/datos/servidor.log') as $numero => $linea) {   // aunque el log tenga varios GB
    echo "$numero: $linea\n";
}
// 2: 2026-12-18 10:00:05 ERROR No hay conexión con la base de datos
// 4: 2026-12-18 10:02:13 ERROR Fichero no encontrado: logo.png
// #endregion

// #region send
function contador(): Generator
{
    for ($i = 0; $i < 10; ++$i) {
        $orden = yield $i;                // yield también RECIBE lo que se manda con send()
        if ($orden === 'parar') {
            return;                       // termina el generador
        }
    }
}
$generador = contador();
foreach ($generador as $valor) {
    echo "$valor ";
    if ($valor == 5) {
        $generador->send('parar');        // send reanuda el generador con ese valor
    }
}
echo "\n";                                // 0 1 2 3 4 5
// #endregion

// #region from
function todos(): Generator
{
    yield 'a';
    yield from ['b', 'c'];                // delega en un array (o en otro generador)
    yield 'd';
}
echo implode('', iterator_to_array(todos(), false)), "\n";   // abcd
// #endregion

// #region memoria
// Un generador no guarda todos los valores: la memoria no crece con el número de elementos
$inicio = memory_get_usage();
$suma = 0;
foreach (xrange(1, 1_000_000) as $n) {
    $suma += $n;
}
$conGenerador = memory_get_usage() - $inicio;
$array = range(1, 1_000_000);
$conArray = memory_get_usage() - $inicio;
echo "Suma: $suma. Memoria con generador: ", $conGenerador < 10_000 ? 'casi nada' : $conGenerador,
     "; con el array: ", round($conArray / 1024 / 1024), " MB\n";
// Suma: 500000500000. Memoria con generador: casi nada; con el array: 18 MB
// #endregion
