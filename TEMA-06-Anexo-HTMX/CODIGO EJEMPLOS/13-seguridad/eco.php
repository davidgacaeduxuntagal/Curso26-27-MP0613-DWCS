<?php
/*
 * 13-seguridad/eco.php
 * GET: devuelve qué ha recibido y cuántas peticiones lleva (para ver en csp.php qué hace htmx cuando no puede
 * evaluar JavaScript). Todo lo recibido se escapa.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

$_SESSION['ecos'] = ($_SESSION['ecos'] ?? 0) + 1;
$recibido = [];
foreach ($_GET as $clave => $valor) {
    $recibido[] = e((string) $clave) . '=' . e(is_string($valor) ? $valor : '(array)');
}
echo 'Petición nº ' . $_SESSION['ecos'] . ' a las ' . date('H:i:s') . '. Parámetros: '
    . ($recibido === [] ? '(ninguno)' : implode(', ', $recibido));
