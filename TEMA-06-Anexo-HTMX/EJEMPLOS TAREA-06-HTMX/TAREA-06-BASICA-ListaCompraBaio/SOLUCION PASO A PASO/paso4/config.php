<?php
/*
 * config.php: la configuración de la lista de la compra. Solo constantes: no escribe nada.
 * Si el Bar Baio empieza a comprar por docenas, basta con añadir 'docenas' a UNIDADES.
 */
declare(strict_types=1);

// las unidades del desplegable y los límites del nombre del producto y de la cantidad
const UNIDADES = ['kg', 'l', 'unidades', 'cajas'];
const PRODUCTO_MIN = 2;              // caracteres del nombre del producto (después de quitar los espacios de sobra)
const PRODUCTO_MAX = 40;
const CANTIDAD_MAX = 999;            // la cantidad es un número mayor que 0 y como mucho 999 (con 2 decimales)

// el fichero de la lista, COMPARTIDA por la cocina y la barra, y la lista con la que se empieza
const FICHERO_LISTA = __DIR__ . '/datos/lista.json';             // lo crea la aplicación al guardar el primer cambio
const FICHERO_INICIAL = __DIR__ . '/datos/lista-inicial.json';   // no se modifica nunca
