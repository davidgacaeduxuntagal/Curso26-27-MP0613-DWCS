<?php
/*
 * Prestamos\Controlador\TokensControlador: iniciar sesión (POST /api/v1/tokens) y cerrarla
 * (DELETE /api/v1/tokens/actual).
 */

// TODO: final class TokensControlador: recibe la clase Autenticacion
    // TODO: public function crear(Peticion $peticion): Respuesta -> POST /api/v1/tokens {"usuario", "clave"}: 422 si faltan, 401 si no coinciden, 201 con el token (Cache-Control: no-store)
    // TODO: public function borrar(Peticion $peticion): Respuesta -> DELETE /api/v1/tokens/actual: el token de la petición deja de valer (204)
