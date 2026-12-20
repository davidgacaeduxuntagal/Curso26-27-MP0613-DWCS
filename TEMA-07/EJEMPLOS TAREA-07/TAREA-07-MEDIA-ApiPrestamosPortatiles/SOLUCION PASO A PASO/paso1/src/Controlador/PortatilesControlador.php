<?php
/*
 * Prestamos\Controlador\PortatilesControlador: las rutas de /api/v1/portatiles (solo lectura).
 */

// TODO: final class PortatilesControlador: recibe el repositorio de portátiles
    // TODO: const ORDENES: lista blanca de valores de ?orden= y su ORDER BY ("-" delante = descendente)
    // TODO: public function listar(Peticion $peticion): Respuesta -> GET /api/v1/portatiles
        // TODO: validar los filtros (estado, carro), el orden y la página: 400 con un error por cada parámetro que falla
        // TODO: buscar la página pedida, contar el total y responder con X-Total-Count y Link
    // TODO: public function ver(Peticion $peticion): Respuesta -> GET /api/v1/portatiles/{id}: el portátil o 404
