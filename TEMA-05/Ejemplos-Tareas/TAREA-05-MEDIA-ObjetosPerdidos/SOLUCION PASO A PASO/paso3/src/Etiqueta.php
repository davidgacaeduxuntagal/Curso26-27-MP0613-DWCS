<?php
/*
 * Perdidos\Etiqueta: todo lo que tiene que ver con el código EAN-13 de la etiqueta de cada bolsa.
 * Un EAN-13 son 12 cifras más un DÍGITO DE CONTROL que se calcula con las otras 12: si alguien se equivoca
 * al teclear una cifra, el dígito de control ya no cuadra y el código se rechaza.
 */
// TODO: tipos estrictos, namespace Perdidos y las clases que se usan

// TODO: final class Etiqueta: métodos static (no guarda datos)
    // TODO: public static function digitoControl(string $doce): int -> dígito de control de un código de 12 cifras
    // TODO: public static function esValido(string $codigo): bool -> ¿13 cifras con el dígito de control correcto?
    // TODO: public static function nuevoCodigo(): string -> "20" + 10 cifras al azar + su dígito de control
    // TODO: public static function svg(string $codigo): string -> el código de barras EAN-13 en SVG (picqer/php-barcode-generator)
