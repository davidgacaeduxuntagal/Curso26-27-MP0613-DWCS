<?php
/*
 * src/Modelo/Alumno.php — Un alumno o alumna. Es el tipo complejo "Alumno" del WSDL y el objeto JSON de la API.
 *
 * Propiedades públicas y SIN constructor con parámetros: el SoapClient (classmap) crea el objeto sin llamar al
 * constructor y rellena las propiedades que se llaman igual que los campos del WSDL; json_encode() también usa
 * las propiedades públicas. Por eso no son readonly (solo se podrían rellenar desde dentro de la clase).
 */

// TODO: class Alumno: nia, nombre, apellidos y grupo
    // TODO: public static function desdeArray(array $datos): self -> desde una fila de la BD o un objeto JSON
    // TODO: public function nombreCompleto(): string -> "Antía Barreiro Vilas"
