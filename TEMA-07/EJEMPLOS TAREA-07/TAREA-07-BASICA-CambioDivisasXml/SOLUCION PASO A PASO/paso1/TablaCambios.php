<?php
/*
 * TablaCambios.php — Los cambios de referencia del día, leídos del XML del Banco Central Europeo.
 *
 * Así es el XML (eurofxref-daily.xml): dos espacios de nombres, gesmes (con prefijo) y el del BCE
 * (POR DEFECTO, sin prefijo: los <Cube> están en él aunque no lo parezca).
 *
 *   <gesmes:Envelope xmlns:gesmes="http://www.gesmes.org/xml/2002-08-01"
 *                    xmlns="http://www.ecb.int/vocabulary/2002-08-01/eurofxref">
 *     <gesmes:subject>Reference rates</gesmes:subject>
 *     <gesmes:Sender><gesmes:name>European Central Bank</gesmes:name></gesmes:Sender>
 *     <Cube>
 *       <Cube time="2026-12-14">                       el cubo del día: atributo time
 *         <Cube currency="USD" rate="1.0754"/>         un cubo por moneda: 1 EUR = 1,0754 USD
 *         ...
 */
// TODO: tipos estrictos

// TODO: class TablaCambios: fecha, emisor y cambios (código => unidades de esa moneda por 1 euro)
    // TODO: constructor privado (las tablas se crean con TablaCambios::desdeXml())
    // TODO: public static function desdeXml(string $xml): self -> lee el XML con SimpleXML (RuntimeException si no vale)
    // TODO: public function cambios(): array -> todos los cambios: código => unidades por 1 euro
    // TODO: public function monedas(): array -> lista de códigos, en orden alfabético (con EUR)
    // TODO: public function tiene(string $codigo): bool -> ¿está esa moneda en la tabla?
    // TODO: public function cambio(string $codigo): float -> unidades de esa moneda por 1 euro
    // TODO: public function convertir(float $importe, string $de, string $a): float -> pasando por el euro, redondeado a céntimos
