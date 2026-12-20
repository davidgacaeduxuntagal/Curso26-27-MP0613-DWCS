<?php
/*
 * >>> PASO 3 de 4: añadir a la cesta (validar el id y la cantidad, sumarla en la sesión, PRG), resumen de la cesta con total e IVA <<<
 *
 * TAREA-05 BÁSICA: Cesta de la compra de la Praza de Abastos
 *  - config.php: constantes de la aplicación: catálogo del puesto, paso mínimo de cada unidad de venta,
 *    IVA y opciones de la cookie de sesión. No escribe nada en la página.
 */
// catálogo: id => nombre, precio (euros por unidad de venta, IVA incluido), unidad y máximo por pedido
const PRODUCTOS = [
    1 => ['nombre' => 'Manzana reineta del Morrazo', 'precio' => 2.40,  'unidad' => 'kg',     'maximo' => 10],
    2 => ['nombre' => 'Pimientos de Padrón',         'precio' => 6.80,  'unidad' => 'kg',     'maximo' => 3],
    3 => ['nombre' => 'Patata gallega',              'precio' => 1.20,  'unidad' => 'kg',     'maximo' => 25],
    4 => ['nombre' => 'Huevos camperos',             'precio' => 3.90,  'unidad' => 'docena', 'maximo' => 5],
    5 => ['nombre' => 'Lechuga de Cangas',           'precio' => 1.10,  'unidad' => 'unidad', 'maximo' => 6],
    6 => ['nombre' => 'Pan de Cea',                  'precio' => 3.50,  'unidad' => 'unidad', 'maximo' => 4],
    7 => ['nombre' => 'Queso de tetilla',            'precio' => 9.60,  'unidad' => 'unidad', 'maximo' => 3],
];

// paso mínimo de cada unidad de venta: por kilos, de 0,25 en 0,25; el resto, de 1 en 1
const PASOS = ['kg' => 0.25, 'unidad' => 1, 'docena' => 1];

// opciones de la cookie de sesión (no accesible desde JavaScript y solo en peticiones del propio sitio)
const OPCIONES_SESION = ['cookie_httponly' => true, 'cookie_samesite' => 'Lax'];

// IVA de los alimentos básicos (tipo superreducido del 4 %): los precios ya lo incluyen
const IVA = 0.04;
