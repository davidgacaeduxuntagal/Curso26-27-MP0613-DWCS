<?php
/*
 * e02-BD_problema.php
 *  Problemas de: leer datos (fetch, fetchColumn, FETCH_KEY_PAIR, FETCH_GROUP, FETCH_CLASS, tipos, JOIN)
 *  (repasa los ejemplos de ../e02-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado.
 */
require_once __DIR__ . '/../utilidades.php';

$pdo = conexionEjemplos();

// =============================================================================================
// PROBLEMA 1. El <select> de familias, con una elegida
//  Escribe selectFamilias(PDO $pdo, string $elegida): string que devuelva el HTML de un
//  <select name="familia"> con una <option value="código"> por familia (ordenadas por nombre) y el
//  atributo selected en la elegida. Todo escapado con htmlspecialchars. Para comprobarlo, cuenta las
//  opciones y busca la que lleva selected.
// =============================================================================================
titulo('Problema 1');
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 2. El resumen de una tienda
//  Escribe resumenTienda(PDO $pdo, int $tienda): array que devuelva, con UNA consulta, cuántos productos
//  distintos tiene la tienda y cuántas unidades en total, como enteros: ['productos' => ..., 'unidades' => ...].
//  Una tienda que no existe devuelve ['productos' => 0, 'unidades' => 0] (ojo con el NULL de SUM).
// =============================================================================================
titulo('Problema 2');
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 3. El catálogo por familias
//  Escribe catalogo(PDO $pdo, int $minimo): array que devuelva [nombre de la familia => [nombres cortos]]
//  solo de las familias con al menos $minimo productos, ordenado por el nombre de la familia y, dentro,
//  por nombre corto. Usa un JOIN para tener el nombre de la familia y FETCH_GROUP para agrupar.
// =============================================================================================
titulo('Problema 3');
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 4. Encuentra los dos errores
//  Esta función debería devolver el precio de un producto como float, o null si no existe. Tiene dos
//  errores: con un producto que no existe da un aviso, y la comparación del final nunca es true. Escribe
//  precioDe(PDO $pdo, string $nombreCorto): ?float bien hecha y repite las tres pruebas.
//
//      function precioMal(PDO $pdo, string $corto) {
//          $c = $pdo->prepare('SELECT pvp FROM productos WHERE nombre_corto = ?');
//          $c->execute([$corto]);
//          $fila = $c->fetch();
//          return $fila['pvp'];                 // si no existe, $fila es false
//      }
//      precioMal($pdo, '3DSNG') === 270.0       // false: es el string "270.00"
// =============================================================================================
titulo('Problema 4');
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 5. Las tiendas como objetos
//  Escribe la clase Tienda (propiedades públicas id, nombre y tlf, este último puede ser null) con un
//  método telefonoVisible(): string que devuelva el teléfono con el formato "600 100 100" o "sin teléfono".
//  Después, tiendas(PDO $pdo): array que devuelva todas las tiendas como objetos Tienda con FETCH_CLASS.
//  Muestra "NOMBRE: teléfono" de cada una.
// =============================================================================================
titulo('Problema 5');
// escribe aquí la clase Tienda, la función y las pruebas
