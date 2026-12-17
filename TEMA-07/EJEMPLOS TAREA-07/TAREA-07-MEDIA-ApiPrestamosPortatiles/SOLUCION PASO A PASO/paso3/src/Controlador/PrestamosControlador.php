<?php
/*
 * Prestamos\Controlador\PrestamosControlador: las rutas de /api/v1/prestamos.
 * Permisos: el profesorado (rol docente) ve, cambia y anula SOLO sus préstamos; la coordinación TIC (rol tic),
 * todos. El usuario siempre es el del token: lo que diga el cuerpo (usuario_id...) no se tiene en cuenta.
 * Orden de las comprobaciones: 401 (token) → 415 / 400 (cuerpo) → 404 → 403 → 428 / 412 (If-Match) → 422 → 409.
 */

// TODO: final class PrestamosControlador: recibe los repositorios y la fecha de hoy
    // TODO: public function listar(Peticion $peticion): Respuesta -> GET /api/v1/prestamos[?fecha=&page=&per_page=]: los míos (docente) o todos (tic), paginados
    // TODO: public function ver(Peticion $peticion): Respuesta -> GET /api/v1/prestamos/{id}: 404, 403 o el préstamo
    // TODO: public function crear(Peticion $peticion): Respuesta -> POST /api/v1/prestamos: valida (422), guarda (409 si el portátil está ocupado) y responde 201 + Location
    // TODO: public function modificar(Peticion $peticion): Respuesta -> PATCH /api/v1/prestamos/{id}: If-Match obligatorio; los cambios se mezclan con los datos actuales y se validan como al crear
    // TODO: public function anular(Peticion $peticion): Respuesta -> DELETE /api/v1/prestamos/{id}: 404, 403, 428, 412 o 204 sin cuerpo
    // TODO: private function buscarPermitido(Peticion $peticion): array -> el préstamo de la ruta; 404 si no existe, 403 si es de otro profesor (salvo para la coordinación TIC)
    // TODO: private function comprobarVersion(Peticion $peticion, array $actual): void -> 428 si falta If-Match; 412 (con el ETag actual) si alguien lo ha cambiado desde que el cliente lo leyó
    // TODO: private function validar(array $datos): array -> los 5 campos limpios o 422 con un error por campo: portátil que existe y está disponible, fecha de hoy a hoy + 30 de lunes a viernes, franja 1-6, grupo y observaciones
    // TODO: private function ocupado(array $datos): ErrorHttp -> 409: el portátil ya está prestado en esa fecha y franja
