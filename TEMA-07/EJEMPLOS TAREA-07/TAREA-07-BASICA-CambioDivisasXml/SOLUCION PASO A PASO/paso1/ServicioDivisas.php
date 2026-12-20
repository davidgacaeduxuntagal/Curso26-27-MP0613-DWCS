<?php
/*
 * ServicioDivisas.php — La clase que publica servidor.php con SoapServer::setClass().
 *  - Cada método PÚBLICO es una operación del servicio; los privados no se pueden llamar desde fuera.
 *  - Sin WSDL no hay contrato de tipos: cada parámetro llega con el tipo que haya puesto el cliente
 *    (xsi:type="xsd:string", "xsd:int"...) o puede no llegar. Por eso se reciben como mixed y se validan aquí.
 *  - Los errores se comunican con SoapFault: "Client" si la culpa es de la petición, "Server" si es nuestra.
 *  - SoapServer crea un objeto nuevo en cada petición: el servicio no recuerda nada entre llamadas.
 */
// TODO: tipos estrictos

// TODO: class ServicioDivisas: operaciones monedas(), fecha(), cambio() y convertir()
    // TODO: public function monedas(): array -> los códigos de las monedas, en orden alfabético (con EUR)
    // TODO: public function fecha(): string -> la fecha de los cambios (AAAA-MM-DD)
    // TODO: public function cambio(mixed $moneda): float -> unidades de esa moneda por 1 euro
    // TODO: public function convertir(mixed $importe, mixed $de, mixed $a): float -> pasando por el euro, redondeado a 2 decimales
    // TODO: private function tabla(): TablaCambios -> la tabla del día (SoapFault "Server" si no se puede leer)
    // TODO: private function moneda(mixed $codigo): string -> el código en mayúsculas si está en la tabla (SoapFault "Client" si no)
    // TODO: private function importe(mixed $importe): float -> número mayor que 0 y como mucho IMPORTE_MAXIMO, con coma o punto (SoapFault "Client" si no)
