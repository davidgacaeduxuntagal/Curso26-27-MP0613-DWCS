<?php
/*
 * >>> PASO 2 de 4: catálogo en config.php, e(), session_start(), mensajes flash y cabecera común <<<
 *
 * TAREA-05 BÁSICA: Cesta de la compra de la Praza de Abastos
 *  - funciones.php: funciones auxiliares de todas las páginas. No escribe nada en la página.
 *  - La cesta está en la sesión: $_SESSION['cesta'] = [id del producto => cantidad], por ejemplo [1 => 1.5, 4 => 2.0].
 */
declare(strict_types=1);

// función auxiliar e(string $texto): string -> escapar el texto para escribirlo en HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función auxiliar redirigir(string $pagina): never -> cabecera Location y terminar el script
function redirigir(string $pagina): never
{
    header("Location: $pagina");
    exit;                                   // sin exit, el script seguiría ejecutándose después de la cabecera
}

// función auxiliar flash(string $tipo, string $texto): void -> guardar un mensaje en la sesión para la página siguiente
function flash(string $tipo, string $texto): void
{
    // $tipo: 'exito', 'error' o 'aviso' (es también la clase CSS del mensaje)
    $_SESSION['flash'][] = ['tipo' => $tipo, 'texto' => $texto];
}

// función auxiliar leerFlash(): array -> devolver los mensajes guardados y borrarlos (se ven una sola vez)
function leerFlash(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

// función auxiliar formatoEuros(float $importe): string -> 1234.5 => "1.234,50 €"
function formatoEuros(float $importe): string
{
    return number_format($importe, 2, ',', '.') . ' €';
}

// función auxiliar formatoCantidad(float $cantidad, string $unidad): string -> "1,50 kg", "1 docena", "3 unidades"
function formatoCantidad(float $cantidad, string $unidad): string
{
    if ($unidad === 'kg') {
        return number_format($cantidad, 2, ',', '.') . ' kg';
    }
    $plural = ['unidad' => 'unidades', 'docena' => 'docenas'];
    return number_format($cantidad, 0, ',', '.') . ' ' . ($cantidad == 1 ? $unidad : $plural[$unidad]);
}

// TODO: función auxiliar idProducto(mixed $valor): ?int -> el id si es un entero del catálogo; si no, null

// TODO: función auxiliar cantidadValida(mixed $valor, array $producto, float $enCesta): array -> [cantidad, ''] o [null, error]

// TODO: función auxiliar subtotal(int $id, float $cantidad): float -> precio por cantidad, redondeado a céntimos

// TODO: función auxiliar totalCesta(array $cesta): float -> suma de los subtotales de la cesta

// TODO: función auxiliar cuotaIva(float $total): float -> IVA que va incluido en un importe
