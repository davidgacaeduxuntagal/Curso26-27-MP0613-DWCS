<?php
/*
 * ej13_1_namespaces_autoload.php — Espacios de nombres y carga automática de clases con PSR-4
 * ENLACE: https://www.php.net/manual/es/language.namespaces.php
 * ENLACE: https://www.php.net/manual/es/function.spl-autoload-register.php
 *
 * Las clases están en src/, con una carpeta por espacio de nombres:
 *   src/Tienda/Modelo/Producto.php   → Tienda\Modelo\Producto
 *   src/Tienda/Modelo/Cliente.php    → Tienda\Modelo\Cliente
 *   src/Tienda/Servicio/Carrito.php  → Tienda\Servicio\Carrito
 *   src/Almacen/Producto.php         → Almacen\Producto
 */
// #region autoload
spl_autoload_register(function (string $clase): void {
    // "Tienda\Modelo\Producto"  ->  "src/Tienda/Modelo/Producto.php"
    $fichero = __DIR__ . '/src/' . str_replace('\\', '/', $clase) . '.php';
    if (is_file($fichero)) {
        require $fichero;
    }
});
// #endregion

// #region uso
use Tienda\Modelo\{Cliente, Producto};    // varios a la vez (PHP 7)
use Tienda\Servicio\Carrito;

$carrito = new Carrito(new Cliente('Antía'));                 // aquí se carga Carrito.php (la primera vez)
$carrito->anadir(new Producto('Ratón', 19.95), new Almacen\Producto('R-1', 3));
$carrito->anadir(new Producto('Teclado', 25.50), new Almacen\Producto('T-7', 1));
echo $carrito->resumen(), "\n";           // Antía: 2 productos, 45.45 € (18/12/2026)
echo Producto::class, "\n";               // Tienda\Modelo\Producto  (el nombre completo)
echo get_class($carrito), "\n";           // Tienda\Servicio\Carrito
print_r(array_map('basename', get_included_files()));
// [ej13_1_namespaces_autoload.php, Carrito.php, Cliente.php, Producto.php, Producto.php]
// #endregion

// #region inexistente
var_dump(class_exists('Tienda\Modelo\Pedido'));   // bool(false): el autoload lo busca y no lo encuentra
// #endregion
