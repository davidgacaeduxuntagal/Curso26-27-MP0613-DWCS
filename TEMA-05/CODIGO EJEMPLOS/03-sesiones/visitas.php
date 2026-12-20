<?php
/*
 * visitas.php — Primeros pasos con sesiones: contar las visitas y guardar el instante de cada una.
 *
 * Recarga la página varias veces. Abre otro navegador (u otra ventana privada): tiene su propia sesión.
 * Con ?olvidar=1 se borran los datos de la sesión.
 */
declare(strict_types=1);

session_start();                                   // inicia la sesión o reanuda la que ya existía

if (isset($_GET['olvidar'])) {
    $_SESSION = [];                                // vacía los datos (la sesión sigue abierta)
}

// Contador: empieza en 1 la primera vez (?? 0 evita el aviso si aún no existe)
$_SESSION['visitas'] = ($_SESSION['visitas'] ?? 0) + 1;

// Array con el instante de cada visita. time() da la marca de tiempo actual
// (mktime() sin argumentos ya no existe: desde PHP 8.0 la hora es obligatoria)
$_SESSION['instantes'][] = time();

header('Content-Type: text/plain; charset=UTF-8');
echo "Identificador de sesión: ", session_id(), PHP_EOL;
echo "Visitas: {$_SESSION['visitas']}", PHP_EOL;
foreach ($_SESSION['instantes'] as $n => $instante) {
    echo $n + 1, ': ', date('d/m/Y H:i:s', $instante), PHP_EOL;
}
