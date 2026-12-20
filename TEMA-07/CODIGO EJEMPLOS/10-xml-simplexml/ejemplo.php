<?php
/*
 * ejemplo.php — Un documento XML de ejemplo: parte del catálogo de la tienda (familias, productos y stock).
 *
 * No muestra nada: lo incluyen prueba1.php y prueba2-recorrer.php, que lo leen con SimpleXML.
 * Fíjate en la estructura: un único elemento raíz (<catalogo>), elementos anidados, atributos (cod, id, tienda)
 * y texto. El &amp; de "Cámaras &amp; vídeo" es la forma de escribir & dentro de un XML.
 */
$xmlstr = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<catalogo tienda="Tienda online de BK Programación">
  <familia cod="CONSOL">
    <nombre>Consolas</nombre>
    <producto id="1" nombre_corto="3DSNG">
      <nombre>Nintendo 3DS negro</nombre>
      <pvp moneda="EUR">270.00</pvp>
      <stock tienda="CENTRAL">2</stock>
      <stock tienda="SUCURSAL1">1</stock>
    </producto>
    <producto id="20" nombre_corto="PS3320GB">
      <nombre>PlayStation 3 320GB</nombre>
      <pvp moneda="EUR">380.00</pvp>
      <stock tienda="SUCURSAL1">2</stock>
      <stock tienda="SUCURSAL2">2</stock>
    </producto>
  </familia>
  <familia cod="CAMARA">
    <nombre>Cámaras &amp; vídeo</nombre>
    <producto id="7" nombre_corto="EOS1000D">
      <nombre>Canon EOS 1000D</nombre>
      <pvp moneda="EUR">490.00</pvp>
      <stock tienda="SUCURSAL1">2</stock>
    </producto>
  </familia>
</catalogo>
XML;
