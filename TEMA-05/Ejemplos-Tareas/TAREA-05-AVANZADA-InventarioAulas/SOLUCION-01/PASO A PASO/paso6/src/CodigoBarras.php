<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * Clases\CodigoBarras: hereda de Milon\Barcode\DNS1D (milon/barcode). La clase de la librería necesita una
 * carpeta para sus ficheros temporales, pero su setStorPath() es protected: una clase hija sí puede llamarlo.
 */
namespace Clases;

use Milon\Barcode\DNS1D;

// class CodigoBarras extends DNS1D: el código del inventario como SVG en formato CODE128
class CodigoBarras extends DNS1D
{
    // __construct(string $carpeta): la carpeta de los ficheros temporales (cache/)
    public function __construct(string $carpeta)
    {
        $this->setStorPath($carpeta);
    }

    // public function svg(string $codigo): string -> código de barras CODE128 en SVG, con el texto debajo
    public function svg(string $codigo): string
    {
        // CODE128 admite letras y cifras (EAN-13 solo cifras); 1.4 = ancho de la barra más fina, 40 = alto
        $svg = $this->getBarcodeSVG($codigo, 'C128', 1.4, 40, 'black', true);
        // la librería devuelve un fichero SVG completo (con <?xml ... y <!DOCTYPE): para meterlo dentro del
        // HTML solo hace falta desde <svg (su parámetro $inline = true lo haría, pero tiene un fallo en esta versión)
        return substr($svg, strpos($svg, '<svg'));
    }
}
