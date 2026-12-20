<?php
/*
 * e04-BD_problema.php
 *  Problemas de: escribir datos (INSERT, UPDATE, DELETE, rowCount, errores de integridad, validación)
 *  (repasa los ejemplos de ../e04-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado. Todo se hace dentro de una transacción que
 *  se deshace al final: la base de datos queda como estaba.
 */
require_once __DIR__ . '/../utilidades.php';

$pdo = conexionEjemplos();
$pdo->beginTransaction();

// =============================================================================================
// PROBLEMA 1. Alta de una familia con mensajes claros
//  Escribe altaFamilia(PDO $pdo, string $codigo, string $nombre): string que guarde la familia (el código
//  en mayúsculas y sin espacios alrededor) y devuelva "Familia ALTAV creada", "Ya existe una familia con
//  el código CONSOL" o "El código es demasiado largo (máximo 6 caracteres)" según lo que diga la base de
//  datos. Los demás errores no se capturan.
// =============================================================================================
titulo('Problema 1');
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 2. Cambiar un precio y saber qué ha pasado
//  Escribe cambiarPrecio(PDO $pdo, int $id, string $precio): string que devuelva "Precio cambiado",
//  "El precio era el mismo" o "El producto no existe". Recuerda que rowCount() da 0 en los dos últimos
//  casos: averigua cuál de ellos es SIN abrir otra conexión.
// =============================================================================================
titulo('Problema 2');
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 3. Recibir un pedido del proveedor
//  Escribe recibirPedido(PDO $pdo, int $tienda, array $lineas): array que sume a la tienda las unidades de
//  cada línea [producto => unidades] (creando la fila de stock si no existe) con una única sentencia
//  preparada, y devuelva cuántas filas se han creado y cuántas se han actualizado:
//  ['nuevas' => ..., 'actualizadas' => ...]. Pista: el rowCount de ON DUPLICATE KEY UPDATE.
// =============================================================================================
titulo('Problema 3');
$pedido = [1 => 3, 4 => 2, 15 => 1];                    // el 1 no está en SUCURSAL2; el 4 y el 15, sí
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 4. Validar el formulario de stock
//  El formulario para fijar las unidades de un producto en una tienda envía producto, tienda y unidades
//  (todo texto). Escribe erroresStock(array $datos, array $tiendas): array que devuelva [campo => mensaje]:
//  producto y tienda deben ser enteros mayores que 0 y la tienda una de $tiendas (sus id); unidades, un
//  entero entre 0 y 10000. Sin errores, [].
// =============================================================================================
titulo('Problema 4');
$tiendas = $pdo->query('SELECT id FROM tiendas')->fetchAll(PDO::FETCH_COLUMN);
$envios = [
    'correcto' => ['producto' => '4', 'tienda' => '2', 'unidades' => '7'],
    'mal' => ['producto' => '4abc', 'tienda' => '9', 'unidades' => '-1'],
    'vacío' => [],
];
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 5. Borrar una familia sin llevarse sus productos
//  La tabla productos tiene ON DELETE CASCADE hacia familias: ¡borrar una familia borra sus productos (y su
//  stock)! Escribe borrarFamilia(PDO $pdo, string $codigo): string que solo la borre si no tiene
//  productos y devuelva "Familia VACIA borrada", "No se puede borrar CONSOL: tiene 2 productos" o
//  "No existe la familia XYZ".
// =============================================================================================
titulo('Problema 5');
$pdo->exec("INSERT INTO familias (cod, nombre) VALUES ('VACIA', 'Familia sin productos')");
// completa aquí tu solución

$pdo->rollBack();                                       // la base de datos queda como estaba
ver('familias al terminar', $pdo->query('SELECT COUNT(*) FROM familias')->fetchColumn()); // 15
