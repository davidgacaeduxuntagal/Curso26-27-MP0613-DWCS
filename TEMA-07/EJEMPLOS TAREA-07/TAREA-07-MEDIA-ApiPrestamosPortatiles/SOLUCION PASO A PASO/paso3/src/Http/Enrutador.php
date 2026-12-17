<?php
/*
 * Prestamos\Http\Enrutador: guarda qué acción atiende cada MÉTODO + RUTA y, cuando llega una petición, ejecuta la
 * que coincide. Los patrones admiten parámetros numéricos: '/api/v1/portatiles/{id}'.
 *   - 404 si ninguna ruta coincide;
 *   - 405 con la cabecera Allow si la ruta existe, pero no con ese método.
 */
declare(strict_types=1);

namespace Prestamos\Http;

// final class Enrutador: lista de rutas [método, expresión regular, acción]
final class Enrutador
{
    /** @var list<array{0: string, 1: string, 2: callable}> */
    private array $rutas = [];

    // public function agregar(string $metodo, string $patron, callable $accion): void -> guarda la ruta; {id} se convierte en (?P<id>[1-9][0-9]{0,9})
    public function agregar(string $metodo, string $patron, callable $accion): void
    {
        // {id} solo admite enteros positivos sin ceros delante: /portatiles/abc o /portatiles/0 no coinciden (404)
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[1-9][0-9]{0,9})', $patron) . '$#';
        $this->rutas[] = [$metodo, $regex, $accion];
    }

    // get(), post(), patch() y delete(): atajos de agregar()
    public function get(string $patron, callable $accion): void
    {
        $this->agregar('GET', $patron, $accion);
    }

    public function post(string $patron, callable $accion): void
    {
        $this->agregar('POST', $patron, $accion);
    }

    public function patch(string $patron, callable $accion): void
    {
        $this->agregar('PATCH', $patron, $accion);
    }

    public function delete(string $patron, callable $accion): void
    {
        $this->agregar('DELETE', $patron, $accion);
    }

    // public function despachar(Peticion $peticion): Respuesta -> ejecuta la acción de la ruta; ErrorHttp 404 si no existe y 405 + Allow si existe con otros métodos
    public function despachar(Peticion $peticion): Respuesta
    {
        $permitidos = [];
        foreach ($this->rutas as [$metodo, $regex, $accion]) {
            if (preg_match($regex, $peticion->ruta, $partes) !== 1) {
                continue;
            }
            if ($metodo !== $peticion->metodo) {
                $permitidos[] = $metodo;                 // la ruta existe, pero con otro método
                continue;
            }
            // solo los grupos con nombre: ['id' => '3']
            $peticion->parametros = array_filter($partes, 'is_string', ARRAY_FILTER_USE_KEY);
            return $accion($peticion);
        }
        if ($permitidos === []) {
            throw new ErrorHttp(404, 'No encontrado', "No existe la ruta {$peticion->ruta}.");
        }
        throw new ErrorHttp(405, 'Método no permitido', "La ruta {$peticion->ruta} no admite el método {$peticion->metodo}.",
            [], ['Allow' => implode(', ', $permitidos)]);
    }
}
