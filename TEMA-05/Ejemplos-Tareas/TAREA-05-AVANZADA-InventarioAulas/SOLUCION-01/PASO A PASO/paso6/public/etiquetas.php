<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * public/etiquetas.php: hoja de etiquetas con el código de barras de cada equipo de un aula, para imprimir
 * y pegar en los equipos.
 */
require __DIR__ . '/../arranque.php';

use Clases\CodigoBarras;
use Clases\Equipo;
use Clases\Mensaje;
use Clases\Vista;

// el aula es obligatoria y tiene que ser de la lista
$aula = campo($_GET, 'aula');
if (!in_array($aula, Equipo::AULAS, true)) {
    Mensaje::guardar('warning', 'Elige un aula para imprimir sus etiquetas.');
    irA('equipos.php');
}

// mostrar la vista con los equipos del aula y el objeto de los códigos de barras
(new Vista())->mostrar('vetiquetas', [
    'titulo'  => "Etiquetas del aula $aula",
    'aula'    => $aula,
    'equipos' => (new Equipo())->listar($aula),
    'barras'  => new CodigoBarras(__DIR__ . '/../cache'),
]);
