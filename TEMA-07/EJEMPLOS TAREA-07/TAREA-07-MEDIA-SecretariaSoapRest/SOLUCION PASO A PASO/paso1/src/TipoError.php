<?php
/*
 * src/TipoError.php — Los errores que puede dar el servicio y cómo se cuentan en cada "idioma":
 * con un código de estado en REST y con un faultcode en SOAP.
 */

// TODO: enum TipoError: Autenticacion, Permiso, NoEncontrado y Validacion
    // TODO: public function estadoHttp(): int -> 401, 403, 404 o 422
    // TODO: public function titulo(): string -> el "title" del problem+json
    // TODO: public function codigoSoap(): string -> Client.Autenticacion, Client.Permiso o Client.Datos
