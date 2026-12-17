<?php
/*
 * >>> PASO 3 de 4: añadir a la cesta (validar el id y la cantidad, sumarla en la sesión, PRG), resumen de la cesta con total e IVA <<<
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

// función auxiliar idProducto(mixed $valor): ?int -> el id si es un entero del catálogo; si no, null
function idProducto(mixed $valor): ?int
{
    // 'abc', '2.5', '' o un array (id[]=1) dan false; un entero que no está en el catálogo, también se rechaza
    $id = filter_var($valor, FILTER_VALIDATE_INT);
    return ($id !== false && isset(PRODUCTOS[$id])) ? $id : null;
}

// función auxiliar cantidadValida(mixed $valor, array $producto, float $enCesta): array -> [cantidad, ''] o [null, error]
function cantidadValida(mixed $valor, array $producto, float $enCesta = 0.0): array
{
    $unidad = $producto['unidad'];

    // 1) tiene que ser un número; se acepta la coma decimal ("1,5"), aunque input type="number" envía "1.5"
    $cantidad = is_string($valor) ? filter_var(str_replace(',', '.', $valor), FILTER_VALIDATE_FLOAT) : false;
    if ($cantidad === false) {
        return [null, 'Escribe la cantidad con un número (por ejemplo, 1,5).'];
    }

    // 2) mayor que 0
    if ($cantidad <= 0) {
        return [null, 'La cantidad debe ser mayor que 0.'];
    }

    // 3) múltiplo del paso de su unidad: 0,75 / 0,25 = 3 (sí); 0,3 / 0,25 = 1,2 (no)
    $paso = PASOS[$unidad];
    $veces = $cantidad / $paso;
    if (abs($veces - round($veces)) > 1e-9) {      // los float no son exactos: se compara con un margen
        return [null, "La cantidad de {$producto['nombre']} debe ser múltiplo de " . formatoCantidad($paso, $unidad) . '.'];
    }

    // 4) lo que ya hay en la cesta más lo nuevo no puede pasar del máximo del producto
    if ($enCesta + $cantidad > $producto['maximo'] + 1e-9) {
        $error = 'Como máximo se pueden pedir ' . formatoCantidad($producto['maximo'], $unidad) . " de {$producto['nombre']}";
        if ($enCesta > 0) {
            $error .= ' (ya tienes ' . formatoCantidad($enCesta, $unidad) . ' en la cesta)';
        }
        return [null, "$error."];
    }

    return [round($cantidad, 2), ''];
}

// función auxiliar subtotal(int $id, float $cantidad): float -> precio por cantidad, redondeado a céntimos
function subtotal(int $id, float $cantidad): float
{
    return round(PRODUCTOS[$id]['precio'] * $cantidad, 2);
}

// función auxiliar totalCesta(array $cesta): float -> suma de los subtotales de la cesta
function totalCesta(array $cesta): float
{
    $total = 0.0;
    foreach ($cesta as $id => $cantidad) {
        $total += subtotal($id, $cantidad);
    }
    return round($total, 2);
}

// función auxiliar cuotaIva(float $total): float -> IVA que va incluido en un importe
function cuotaIva(float $total): float
{
    // total = base + base * IVA  =>  base = total / (1 + IVA)
    return round($total - $total / (1 + IVA), 2);
}
