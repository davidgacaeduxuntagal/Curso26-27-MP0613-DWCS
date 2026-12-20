<?php
/*
 * ej7_3_fichero_json.php — Guardar datos en un fichero JSON y recuperarlos
 *
 * ENUNCIADO EJEMPLO: se guarda la configuración de una tienda en datos/tienda.json, se lee, se modifica
 * (una tienda nueva) y se vuelve a guardar.
 */
$ruta = __DIR__ . '/datos/tienda.json';

$tienda = [
    'nombre'  => 'Tienda BK',
    'iva'     => 0.21,
    'tiendas' => [
        ['cod' => 1, 'nombre' => 'CENTRAL', 'tlf' => '600100100'],
        ['cod' => 2, 'nombre' => 'SUCURSAL1', 'tlf' => '600100200'],
    ],
];

// Guardar: json_encode + file_put_contents
$opciones = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR;
file_put_contents($ruta, json_encode($tienda, $opciones));

// Leer: file_get_contents + json_decode
$leida = json_decode(file_get_contents($ruta), true, 512, JSON_THROW_ON_ERROR);
echo count($leida['tiendas']), " tiendas\n";                    // 2 tiendas

// Modificar y volver a guardar
$leida['tiendas'][] = ['cod' => 3, 'nombre' => 'SUCURSAL2', 'tlf' => '600100300'];
file_put_contents($ruta, json_encode($leida, $opciones), LOCK_EX);

$otraVez = json_decode(file_get_contents($ruta), true, 512, JSON_THROW_ON_ERROR);
echo implode(", ", array_column($otraVez['tiendas'], 'nombre')), "\n";   // CENTRAL, SUCURSAL1, SUCURSAL2
var_dump($otraVez['iva']);                                        // float(0.21)
