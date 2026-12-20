<?php
/*
 * 11-eventos-cabeceras/cupon.php
 * POST codigo=...: aplica un cupón de descuento (BAIO10 o RODEIRA5).
 *  - Bien: 204 + HX-Trigger con carritoCambiado (la cesta se recarga y enseña el descuento) y un aviso.
 *  - Mal: 422 con el mensaje. htmx 2 NO intercambia un 422 por defecto: aquí se ve porque js/eventos.js,
 *    en el evento htmx:beforeSwap, pone shouldSwap = true para el 422.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

exigirCambio('POST');

$codigo = $_POST['codigo'] ?? '';
$codigo = is_string($codigo) ? strtoupper(trim($codigo)) : '';
if (!isset(CUPONES[$codigo])) {
    http_response_code(422);
    exit('<span class="error">El cupón «' . e($codigo) . '» no existe.</span>');
}
$_SESSION['cupon'] = $codigo;

http_response_code(204);
lanzarEventos([
    'carritoCambiado' => ['unidades' => unidadesEnCesta()],
    'aviso' => ['texto' => "Cupón $codigo aplicado: " . CUPONES[$codigo] . ' % de descuento.'],
]);
