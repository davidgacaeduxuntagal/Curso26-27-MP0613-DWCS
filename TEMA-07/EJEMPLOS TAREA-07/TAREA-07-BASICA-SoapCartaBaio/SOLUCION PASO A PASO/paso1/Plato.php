<?php
/*
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - Plato.php: la clase PHP del tipo complejo "Plato" del WSDL. La usan el servidor (para crear los platos
 *    que devuelve) y el cliente (con 'classmap', SoapClient crea objetos Plato en lugar de stdClass).
 *  - Las propiedades se llaman IGUAL que los elementos de <xsd:complexType name="Plato"> y son públicas.
 *    SoapClient crea el objeto SIN llamar al constructor: por eso todas tienen un valor por defecto.
 */

// TODO: clase Plato con las propiedades del tipo Plato del WSDL: codigo, nombre, precio, alergeno (lista) y disponible
    // TODO: public static function desdeArray(array $datos): Plato -> crear un plato con los datos de carta.json
    // TODO: public function precioFormateado(): string -> 14.5 => "14,50 €" (con formatoEuros() de funciones.php)
    // TODO: public function alergenosTexto(): string -> "gluten, lácteos, huevo" o "sin alérgenos"
