<?php
/*
 * Prestamos\Controlador\PortatilesControlador: las rutas de /api/v1/portatiles (solo lectura).
 */
declare(strict_types=1);

namespace Prestamos\Controlador;

use Prestamos\Datos\PortatilRepositorio;
use Prestamos\Http\ErrorHttp;
use Prestamos\Http\Peticion;
use Prestamos\Http\Respuesta;

// final class PortatilesControlador: recibe el repositorio de portátiles
final class PortatilesControlador
{
    // TODO: const ORDENES: lista blanca de valores de ?orden= y su ORDER BY ("-" delante = descendente)

    public function __construct(private readonly PortatilRepositorio $portatiles)
    {
    }

    // public function listar(Peticion $peticion): Respuesta -> GET /api/v1/portatiles
    public function listar(Peticion $peticion): Respuesta
    {
        // TODO: validar los filtros (estado, carro), el orden y la página: 400 con un error por cada parámetro que falla

        // TODO: buscar la página pedida, contar el total y responder con X-Total-Count y Link
        return Respuesta::json(['datos' => $this->portatiles->buscar()]);
    }

    // public function ver(Peticion $peticion): Respuesta -> GET /api/v1/portatiles/{id}: el portátil o 404
    public function ver(Peticion $peticion): Respuesta
    {
        $id = (int) $peticion->parametros['id'];
        $portatil = $this->portatiles->buscarPorId($id);
        if ($portatil === null) {
            throw new ErrorHttp(404, 'No encontrado', "No existe el portátil $id.");
        }
        return Respuesta::recurso($peticion, $portatil);
    }
}
