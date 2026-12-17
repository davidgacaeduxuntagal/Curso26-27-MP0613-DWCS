<?php
/*
 * src/Cliente/ClienteRest.php — ClienteNotas por REST: peticiones HTTP con cURL a /api/v1, el token en la cabecera
 * Authorization: Bearer, respuestas JSON que se convierten en objetos Alumno y Nota, y los problem+json en
 * ErrorCliente.
 */

// TODO: class ClienteRest implements ClienteNotas: recibe la URL base de la API (http://.../api/v1)
    // TODO: login, alumnos y notas: método + ruta + token → JSON → objetos del modelo
    // TODO: private function pedir(...): array -> envía, guarda los mensajes, decodifica el JSON y si el estado es >= 400 lanza ErrorCliente
    // TODO: protected function enviar(...): array -> [código de estado, cuerpo] con cURL (ClienteRestLocal la cambia)
