<?php
/*
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - CartaBaio.php: la clase que implementa el servicio (servicio.php la publica con SoapServer::setClass).
 *    Cada método público es una operación del WSDL y lo que devuelve tiene la forma del tipo de su <part>:
 *      ListaCategorias -> ['categoria' => ['Raciones', 'Platos', ...]]
 *      ListaPlatos     -> ['plato' => [Plato, Plato, ...]]
 *  - No sabe nada de HTTP ni de XML (solo lanza SoapFault): se podría probar sin servidor.
 */

// TODO: clase CartaBaio: el servicio web; recibe en el constructor la ruta de carta.json
    // TODO: private function leerCarta(): array -> las categorías de carta.json (cada una con su nombre y sus platos)
        // TODO: si no se puede leer la carta, Fault "Server" (la culpa no es del cliente) sin detalles internos
    // TODO: public function getCategorias(): array -> operación getCategorias: ['categoria' => lista de nombres]
    // TODO: public function getPlatos(string $categoria): array -> operación getPlatos: ['plato' => lista de objetos Plato]
        // TODO: la categoría no existe: Fault "Client" (la culpa es de la petición) con un mensaje para el usuario
    // TODO: public function getPrecio(string $codigo): float -> operación getPrecio: precio del plato o Fault si no existe o está agotado
