<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 BÁSICA: Cesta de la compra de la Praza de Abastos
 *  - funciones.php: funciones auxiliares de todas las páginas. No escribe nada en la página.
 *  - La cesta está en la sesión: $_SESSION['cesta'] = [id del producto => cantidad], por ejemplo [1 => 1.5, 4 => 2.0].
 */

// TODO: función auxiliar e(string $texto): string -> escapar el texto para escribirlo en HTML

// TODO: función auxiliar redirigir(string $pagina): never -> cabecera Location y terminar el script

// TODO: función auxiliar flash(string $tipo, string $texto): void -> guardar un mensaje en la sesión para la página siguiente

// TODO: función auxiliar leerFlash(): array -> devolver los mensajes guardados y borrarlos (se ven una sola vez)

// TODO: función auxiliar formatoEuros(float $importe): string -> 1234.5 => "1.234,50 €"

// TODO: función auxiliar formatoCantidad(float $cantidad, string $unidad): string -> "1,50 kg", "1 docena", "3 unidades"

// TODO: función auxiliar idProducto(mixed $valor): ?int -> el id si es un entero del catálogo; si no, null

// TODO: función auxiliar cantidadValida(mixed $valor, array $producto, float $enCesta): array -> [cantidad, ''] o [null, error]

// TODO: función auxiliar subtotal(int $id, float $cantidad): float -> precio por cantidad, redondeado a céntimos

// TODO: función auxiliar totalCesta(array $cesta): float -> suma de los subtotales de la cesta

// TODO: función auxiliar cuotaIva(float $total): float -> IVA que va incluido en un importe
