<?php
/*
 * Prestamos\Http\Enrutador: guarda qué acción atiende cada MÉTODO + RUTA y, cuando llega una petición, ejecuta la
 * que coincide. Los patrones admiten parámetros numéricos: '/api/v1/portatiles/{id}'.
 *   - 404 si ninguna ruta coincide;
 *   - 405 con la cabecera Allow si la ruta existe, pero no con ese método.
 */

// TODO: final class Enrutador: lista de rutas [método, expresión regular, acción]
    // TODO: public function agregar(string $metodo, string $patron, callable $accion): void -> guarda la ruta; {id} se convierte en (?P<id>[1-9][0-9]{0,9})
    // TODO: get(), post(), patch() y delete(): atajos de agregar()
    // TODO: public function despachar(Peticion $peticion): Respuesta -> ejecuta la acción de la ruta; ErrorHttp 404 si no existe y 405 + Allow si existe con otros métodos
