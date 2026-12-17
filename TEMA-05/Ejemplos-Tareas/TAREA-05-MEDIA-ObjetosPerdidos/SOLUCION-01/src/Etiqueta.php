<?php
/*
 * Perdidos\Etiqueta: todo lo que tiene que ver con el código EAN-13 de la etiqueta de cada bolsa.
 * Un EAN-13 son 12 cifras más un DÍGITO DE CONTROL que se calcula con las otras 12: si alguien se equivoca
 * al teclear una cifra, el dígito de control ya no cuadra y el código se rechaza.
 */
// tipos estrictos, namespace Perdidos y las clases que se usan
declare(strict_types=1);

namespace Perdidos;

use InvalidArgumentException;
use Picqer\Barcode\BarcodeGeneratorSVG;

// final class Etiqueta: métodos static (no guarda datos)
final class Etiqueta
{
    // public static function digitoControl(string $doce): int -> dígito de control de un código de 12 cifras
    public static function digitoControl(string $doce): int
    {
        if (preg_match('/^[0-9]{12}$/', $doce) !== 1) {
            throw new InvalidArgumentException('Hacen falta exactamente 12 cifras');
        }
        // se multiplican las cifras, de izquierda a derecha, por 1, 3, 1, 3... y se suman
        $suma = 0;
        for ($i = 0; $i < 12; $i++) {
            $suma += (int) $doce[$i] * ($i % 2 === 0 ? 1 : 3);
        }
        // el dígito de control es lo que le falta a la suma para llegar a la siguiente decena (0 si ya es decena)
        // ejemplos reales: 841234567890 -> suma 105 -> 5;   400638133393 -> suma 89 -> 1 (4006381333931)
        return (10 - $suma % 10) % 10;
    }

    // public static function esValido(string $codigo): bool -> ¿13 cifras con el dígito de control correcto?
    public static function esValido(string $codigo): bool
    {
        return preg_match('/^[0-9]{13}$/', $codigo) === 1
            && self::digitoControl(substr($codigo, 0, 12)) === (int) $codigo[12];
    }

    // public static function nuevoCodigo(): string -> "20" + 10 cifras al azar + su dígito de control
    public static function nuevoCodigo(): string
    {
        // los EAN-13 que empiezan por 20-29 están reservados para uso interno: no coinciden con productos de tienda
        $doce = '20' . str_pad((string) random_int(0, 9_999_999_999), 10, '0', STR_PAD_LEFT);
        return $doce . self::digitoControl($doce);
    }

    // public static function svg(string $codigo): string -> el código de barras EAN-13 en SVG (picqer/php-barcode-generator)
    public static function svg(string $codigo): string
    {
        $generador = new BarcodeGeneratorSVG();
        // 2 = ancho de la barra más fina, 60 = alto (en píxeles)
        $svg = $generador->getBarcode($codigo, $generador::TYPE_EAN_13, 2, 60);
        // la librería devuelve un fichero SVG completo (<?xml ... y <!DOCTYPE ...): dentro del HTML basta desde <svg
        return substr($svg, (int) strpos($svg, '<svg'));
    }
}
