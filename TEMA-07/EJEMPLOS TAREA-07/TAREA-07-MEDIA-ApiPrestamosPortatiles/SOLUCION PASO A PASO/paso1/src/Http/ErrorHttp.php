<?php
/*
 * Prestamos\Http\ErrorHttp: excepción que lleva el código HTTP del error. Cualquier parte de la API la lanza
 * (throw new ErrorHttp(404, ...)) y el controlador frontal la convierte en una respuesta application/problem+json.
 */

// TODO: final class ErrorHttp extends \RuntimeException: código, título, detalle, errores por campo y cabeceras extra (Allow, WWW-Authenticate...)
    // TODO: public function aRespuesta(): Respuesta -> la respuesta de error con el formato problem+json
