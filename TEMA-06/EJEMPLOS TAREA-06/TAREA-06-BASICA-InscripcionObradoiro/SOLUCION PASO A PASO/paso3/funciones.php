<?php
/*
 * >>> PASO 3 de 4: fichero JSON (leer, comprobar plazas y correo repetido, guardar con LOCK_EX), PRG con mensaje flash, lista de inscritos y comprobar.php (responde JSON) <<<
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

// función leerInscripciones(): array -> la lista del fichero JSON (la primera vez copia las de ejemplo); si está roto, JsonException
function leerInscripciones(): array
{
    if (!is_file(FICHERO_INSCRIPCIONES)) {
        copy(FICHERO_EJEMPLO, FICHERO_INSCRIPCIONES);
    }
    // un fichero vacío o roto NO es una lista vacía: si lo fuera, al guardar se perderían todas las inscripciones
    $lista = json_decode((string) file_get_contents(FICHERO_INSCRIPCIONES), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($lista)) {
        throw new JsonException('El fichero de inscripciones no tiene una lista');
    }
    return $lista;
}

// función guardarInscripciones(lista): bool -> escribir el JSON con LOCK_EX (nadie más escribe a la vez)
function guardarInscripciones(array $lista): bool
{
    $json = json_encode(array_values($lista), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        | JSON_THROW_ON_ERROR);
    return file_put_contents(FICHERO_INSCRIPCIONES, $json . "\n", LOCK_EX) !== false;
}

// función inscritosEn(lista, turno): array -> las inscripciones de ese turno, por orden de llegada
function inscritosEn(array $lista, string $turno): array
{
    return array_values(array_filter($lista, fn(array $i): bool => ($i['turno'] ?? '') === $turno));
}

// función plazasLibres(lista, turno): int -> plazas del turno menos inscritos (nunca menos de 0)
function plazasLibres(array $lista, string $turno): int
{
    return max(0, TURNOS[$turno]['plazas'] - count(inscritosEn($lista, $turno)));
}

// función estaInscrito(lista, correo): bool -> ¿ya hay una inscripción con ese correo (en cualquier turno)?
function estaInscrito(array $lista, string $correo): bool
{
    return in_array($correo, array_column($lista, 'correo'), true);
}

// función erroresDisponibilidad(inscripción, lista): array -> correo repetido o turno sin plazas (se comprueba al guardar)
function erroresDisponibilidad(array $inscripcion, array $lista): array
{
    $errores = [];
    if (estaInscrito($lista, $inscripcion['correo'])) {
        $errores['correo'] = 'Ese correo ya está inscrito en el obradoiro: solo se puede elegir un turno.';
    }
    if (plazasLibres($lista, $inscripcion['turno']) === 0) {
        $errores['turno'] = 'No quedan plazas en el turno «' . TURNOS[$inscripcion['turno']]['nombre'] . '».';
    }
    return $errores;
}
