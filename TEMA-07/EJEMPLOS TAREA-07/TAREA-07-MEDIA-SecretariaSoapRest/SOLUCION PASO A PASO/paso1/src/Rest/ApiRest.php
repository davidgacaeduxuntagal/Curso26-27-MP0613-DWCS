<?php
/*
 * src/Rest/ApiRest.php — La API REST /api/v1: busca la ruta, llama a ServicioNotas y devuelve una RespuestaHttp
 * (JSON, o application/problem+json si hay un error).
 *
 *   POST /api/v1/tokens                            {"usuario": "...", "clave": "..."} → 201 {"token": ...}
 *   GET  /api/v1/alumnos                           Authorization: Bearer <token> → 200 [Alumno...]
 *   GET  /api/v1/alumnos/{nia}/notas?evaluacion=2  Authorization: Bearer <token> → 200 {"notas": [Nota...]}
 */

// TODO: final class ApiRest: tabla de rutas y un método privado por ruta
        // TODO: rutas que necesitan el token: GET /alumnos y GET /alumnos/{nia}/notas
    // TODO: public function atender(método, ruta, consulta, autorización, cuerpo): RespuestaHttp -> 404, 405 + Allow, errores → problem+json
    // TODO: private function crearToken(...): RespuestaHttp -> POST /tokens: 400 si el JSON está mal, 422 si faltan campos, 201
    // TODO: private function tokenBearer(string $autorizacion): string -> el token de "Bearer xxx" (Autenticacion si falta)
    // TODO: private function listarAlumnos(...): RespuestaHttp -> GET /alumnos: los hijos de la familia del token
    // TODO: private function verNotas(...): RespuestaHttp -> GET /alumnos/{nia}/notas?evaluacion=N (422 si evaluacion no es un entero)
