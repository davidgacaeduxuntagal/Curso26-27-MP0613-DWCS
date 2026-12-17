<?php
/*
 * >>> PASO 2 de 6: estructura del proyecto: arranque con Composer, clase abstracta Conexion, Equipo, Mensaje, Vista con Blade, plantilla común e inicio -> instalación <<<
 *
 * Clases\CodigoBarras: hereda de Milon\Barcode\DNS1D (milon/barcode). La clase de la librería necesita una
 * carpeta para sus ficheros temporales, pero su setStorPath() es protected: una clase hija sí puede llamarlo.
 */

// TODO: class CodigoBarras extends DNS1D: el código del inventario como SVG en formato CODE128
    // TODO: __construct(string $carpeta): la carpeta de los ficheros temporales (cache/)
    // TODO: public function svg(string $codigo): string -> código de barras CODE128 en SVG, con el texto debajo
