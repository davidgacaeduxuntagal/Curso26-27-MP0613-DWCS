<?php
/*
 * >>> PASO 2 de 4: reglas en config.php, formulario pegajoso con atributos HTML5 y validación en el servidor <<<
 *
 * funciones.php: funciones auxiliares de index.php y comprobar.php. No escriben nada en la página.
 * Una inscripción es un array ['nombre' => ..., 'correo' => ..., 'curso' => '3ESO', 'turno' => 'lunes', 'fecha' => ...].
 */
// función e(texto): string -> escapar un texto para escribirlo en el HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// función texto(valor): string -> lo recibido sin espacios a los lados ('' si no es una cadena: nombre[]=x llega como array)
function texto(mixed $valor): string
{
    return is_string($valor) ? trim($valor) : '';
}

// función correoValido(correo): bool -> formato de correo (filter_var) y longitud máxima; la usan index.php y comprobar.php
function correoValido(string $correo): bool
{
    return strlen($correo) <= CORREO_MAX && filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;
}

// función validarInscripcion(datos): array -> [inscripción limpia, errores por campo]; nunca te fíes del navegador
function validarInscripcion(array $datos): array
{
    // el nombre, sin espacios repetidos (si no es UTF-8 válido, preg_replace con /u devuelve null)
    $nombre = preg_replace('/\s+/u', ' ', texto($datos['nombre'] ?? null)) ?? '';
    // el correo, en minúsculas: Ana@Example.com y ana@example.com son el mismo (strtolower basta: solo se admite ASCII)
    $correo = strtolower(texto($datos['correo'] ?? null));
    $curso = texto($datos['curso'] ?? null);
    $turno = texto($datos['turno'] ?? null);

    $errores = [];
    $largo = mb_strlen($nombre);                 // caracteres, no bytes: "Uxía" tiene 4
    if ($largo < NOMBRE_MIN || $largo > NOMBRE_MAX) {
        $errores['nombre'] = 'Escribe tu nombre y apellidos (entre ' . NOMBRE_MIN . ' y ' . NOMBRE_MAX . ' caracteres).';
    }
    if (!correoValido($correo)) {
        $errores['correo'] = 'Escribe un correo electrónico válido (como mucho ' . CORREO_MAX . ' caracteres).';
    }
    if (!isset(CURSOS[$curso])) {
        $errores['curso'] = 'Elige tu curso de la lista.';
    }
    if (!isset(TURNOS[$turno])) {
        $errores['turno'] = 'Elige un turno de la lista.';
    } elseif (isset(CURSOS[$curso]) && !in_array($curso, TURNOS[$turno]['cursos'], true)) {
        $errores['turno'] = 'El turno «' . TURNOS[$turno]['nombre'] . '» es solo para: '
            . implode(', ', array_map(fn(string $c): string => CURSOS[$c], TURNOS[$turno]['cursos'])) . '.';
    }
    return [['nombre' => $nombre, 'correo' => $correo, 'curso' => $curso, 'turno' => $turno], $errores];
}

// TODO: función leerInscripciones(): array -> la lista del fichero JSON (la primera vez copia las de ejemplo); si está roto, JsonException

// TODO: función guardarInscripciones(lista): bool -> escribir el JSON con LOCK_EX (nadie más escribe a la vez)

// TODO: función inscritosEn(lista, turno): array -> las inscripciones de ese turno, por orden de llegada

// TODO: función plazasLibres(lista, turno): int -> plazas del turno menos inscritos (nunca menos de 0)

// TODO: función estaInscrito(lista, correo): bool -> ¿ya hay una inscripción con ese correo (en cualquier turno)?

// TODO: función erroresDisponibilidad(inscripción, lista): array -> correo repetido o turno sin plazas (se comprueba al guardar)
