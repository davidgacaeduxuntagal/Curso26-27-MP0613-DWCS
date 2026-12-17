<?php
/*
 * e03-BD_problema.php
 *  Problemas de: inyección SQL y consultas preparadas (validar, LIKE, LIMIT, lista blanca, IN, NULL)
 *  (repasa los ejemplos de ../e03-BD.php)
 *
 *  Resuelve cada problema donde se indica y ejecútalo en modo depuración para comprobarlo.
 *  Necesita la base de datos "proyecto" y MariaDB arrancado.
 */
require_once __DIR__ . '/../utilidades.php';

$pdo = conexionEjemplos();

// =============================================================================================
// PROBLEMA 1. Cerrar la puerta
//  Esta función del ejercicio ej3_1_4 de los apuntes es vulnerable: mira lo que devuelve con lo que envía
//  un atacante. Escribe stockProducto(PDO $pdo, string $recibido): ?array que haga lo mismo de forma
//  segura: si lo recibido no es un entero mayor que 0 devuelve null sin consultar nada; si lo es, usa una
//  consulta preparada y devuelve las filas [tienda => unidades] (FETCH_KEY_PAIR).
// =============================================================================================
titulo('Problema 1');
function stockInseguro(PDO $pdo, string $codProd): array
{
    return $pdo->query('SELECT tiendas.nombre, unidades FROM stocks, tiendas '
        . "WHERE tienda = tiendas.id AND producto = $codProd")->fetchAll(PDO::FETCH_KEY_PAIR);
}

ver('inseguro con "1"', stockInseguro($pdo, '1'));                   // ['CENTRAL' => 2, 'SUCURSAL1' => 1]
ver('inseguro con "0 OR 1=1"', count(stockInseguro($pdo, '0 OR 1=1'))); // 3 (una fila por tienda, de cualquier producto)
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 2. El buscador de la tienda
//  Escribe buscar(PDO $pdo, string $texto, int $maximo): array que devuelva los nombres cortos (ordenados)
//  de los productos cuyo NOMBRE contiene el texto, como mucho $maximo. Los % y _ que escriba el usuario se
//  buscan literalmente. El LIMIT debe funcionar también con una conexión que emula las preparadas
//  (pruébalo con las dos conexiones que se dan).
// =============================================================================================
titulo('Problema 2');
$emulando = conectar([PDO::ATTR_EMULATE_PREPARES => true]);
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 3. Ordenar sin abrir la puerta
//  Escribe consultaListado(string $campo, string $sentido): string que devuelva el SQL
//  "SELECT id, nombre_corto, pvp FROM productos ORDER BY <columna> <ASC|DESC>". Se puede ordenar por
//  'nombre' (nombre_corto), 'precio' (pvp) o 'familia' (familia y después nombre_corto); cualquier otra
//  cosa ordena por id. El sentido es DESC solo si llega exactamente 'desc'. Ejecuta la consulta de los
//  tres más caros para comprobarla.
// =============================================================================================
titulo('Problema 3');
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 4. Productos de varias familias
//  Escribe deFamilias(PDO $pdo, array $familias): array que devuelva los nombres cortos (ordenados) de los
//  productos de cualquiera de esas familias, con una sola consulta preparada (IN con tantos ? como haga
//  falta). Con la lista vacía devuelve [] sin consultar. Ojo: el array puede venir con claves no
//  consecutivas.
// =============================================================================================
titulo('Problema 4');
$elegidas = [3 => 'CONSOL', 7 => 'EBOOK'];
// completa aquí tu solución

// =============================================================================================
// PROBLEMA 5. Buscar tiendas por teléfono
//  El formulario de búsqueda de tiendas envía el teléfono como texto; si el campo va vacío significa
//  "las que no tienen teléfono". Escribe tiendasPorTelefono(PDO $pdo, string $tlf): array con los nombres
//  de las tiendas que tienen ese teléfono (quitando los espacios: "600 100 100" vale) o, con el campo
//  vacío, las que no tienen. Una sola consulta preparada que sirva para los dos casos.
// =============================================================================================
titulo('Problema 5');
// completa aquí tu solución
