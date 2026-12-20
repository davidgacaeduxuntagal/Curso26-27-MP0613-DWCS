<?php
/*
 * >>> PASO 3 de 4: fichero JSON (leer, comprobar plazas y correo repetido, guardar con LOCK_EX), PRG con mensaje flash, lista de inscritos y comprobar.php (responde JSON) <<<
 *
 * comprobar.php: no devuelve una página sino datos en JSON, para que inscripcion.js los pida con fetch() mientras
 * se rellena el formulario. Pruébalo escribiendo la URL en el navegador:
 *   comprobar.php?turno=jueves                    {"turno":"jueves","plazas":3,"libres":2}
 *   comprobar.php?correo=uxia.rial@example.com    {"inscrito":true}
 *   comprobar.php?turno=lunes&correo=...          las dos cosas a la vez
 * Si falta todo o algo no es válido: código 400 y {"error": "..."}. No cambia nada: solo consulta.
 */
// tipos estrictos, ficheros comunes y cabecera: lo que se envía es JSON en UTF-8, no HTML
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';
header('Content-Type: application/json; charset=utf-8');

// función auxiliar responder(código, datos): never -> código de estado HTTP, los datos en JSON y terminar
function responder(int $codigo, array $datos): never
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

// validar los parámetros de la URL: al menos uno, y el que llegue tiene que ser válido (aunque lo envíe nuestro JavaScript)
$hayTurno = array_key_exists('turno', $_GET);
$hayCorreo = array_key_exists('correo', $_GET);
if (!$hayTurno && !$hayCorreo) {
    responder(400, ['error' => 'Indica un turno o un correo.']);
}
$turno = texto($_GET['turno'] ?? null);
if ($hayTurno && !isset(TURNOS[$turno])) {
    responder(400, ['error' => 'Ese turno no existe.']);
}
$correo = strtolower(texto($_GET['correo'] ?? null));
if ($hayCorreo && !correoValido($correo)) {
    responder(400, ['error' => 'El correo no es válido.']);
}

// consultar el fichero de inscripciones (si está roto: código 500, sin detalles técnicos)
try {
    $inscripciones = leerInscripciones();
} catch (JsonException $e) {
    error_log('Obradoiro: ' . $e->getMessage());
    responder(500, ['error' => 'Ahora mismo no se pueden consultar las inscripciones.']);
}

// responder con lo que se ha preguntado: plazas del turno y/o si el correo ya está inscrito
$respuesta = [];
if ($hayTurno) {
    $respuesta['turno'] = $turno;
    $respuesta['plazas'] = TURNOS[$turno]['plazas'];
    $respuesta['libres'] = plazasLibres($inscripciones, $turno);
}
if ($hayCorreo) {
    $respuesta['inscrito'] = estaInscrito($inscripciones, $correo);
}
responder(200, $respuesta);
