<?php
/*
 * >>> PASO 5 de 6: cookie para recordar los datos del corredor (con consentimiento) y olvidarlos <<<
 *
 * TAREA-05 MEDIA: Inscripción en la carrera solidaria "Rodeira Corre"
 *  - comun.php: lo que usan todas las páginas (sesión, constantes, funciones auxiliares).
 *  - El asistente guarda lo que se va rellenando en $_SESSION['inscripcion'] ('datos' y 'carrera');
 *    las inscripciones confirmadas, en $_SESSION['confirmadas']; los mensajes "flash", en $_SESSION['mensaje'].
 *  - La cookie "corredor" recuerda (si el usuario lo permite) su nombre, apellidos y correo durante 30 días.
 */
declare(strict_types=1);

// iniciar (o reanudar) la sesión en TODAS las páginas, antes de cualquier salida
session_start();

// constantes: fecha de la carrera, distancias (precio y edades), tallas y suplemento solidario
const FECHA_CARRERA = '2026-11-22';
const DISTANCIAS = [
    '1k'  => ['nombre' => 'Carrera infantil (1 km)', 'precio' => 0.0,  'edad_min' => 6,  'edad_max' => 13],
    '5k'  => ['nombre' => 'Carrera popular (5 km)',  'precio' => 8.0,  'edad_min' => 14, 'edad_max' => 99],
    '10k' => ['nombre' => 'Carrera absoluta (10 km)', 'precio' => 12.0, 'edad_min' => 16, 'edad_max' => 99],
];
const TALLAS = ['XS', 'S', 'M', 'L', 'XL'];
const SUPLEMENTO_SOLIDARIO = 3.0;
// constantes de la cookie que recuerda al corredor
const COOKIE_CORREDOR = 'corredor';
const DIAS_COOKIE = 30;

// función auxiliar e(): escapar el texto para HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función auxiliar irA(): redirigir a otra página y terminar el script
function irA(string $pagina): never
{
    header("Location: $pagina");
    exit;
}

// función auxiliar campo(): valor de un campo de $_POST como texto ('' si falta o no es texto)
function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? trim($valor) : '';     // nombre[]=x llega como array: se ignora
}

// función auxiliar guardarMensaje(): mensaje "flash" en la sesión para la página siguiente
function guardarMensaje(string $tipo, string $texto): void
{
    // $tipo es una clase de alerta de Bootstrap: success, warning, danger, info
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

// función auxiliar sacarMensaje(): devuelve el mensaje flash (o null) y lo borra de la sesión
function sacarMensaje(): ?array
{
    $mensaje = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);           // un mensaje flash se muestra una sola vez
    return is_array($mensaje) ? $mensaje : null;
}

// función auxiliar edadEnLaCarrera(): años que tiene el corredor el día de la carrera
function edadEnLaCarrera(string $fechaNacimiento): int
{
    $nacimiento = new DateTime($fechaNacimiento);
    return $nacimiento->diff(new DateTime(FECHA_CARRERA))->y;
}

// función auxiliar distanciaPermitida(): ¿puede correr esa distancia con esa edad?
function distanciaPermitida(string $clave, int $edad): bool
{
    return isset(DISTANCIAS[$clave])
        && $edad >= DISTANCIAS[$clave]['edad_min']
        && $edad <= DISTANCIAS[$clave]['edad_max'];
}

// función auxiliar precio(): precio de la distancia más el suplemento solidario
function precio(array $carrera): float
{
    return DISTANCIAS[$carrera['distancia']]['precio'] + ($carrera['solidario'] ? SUPLEMENTO_SOLIDARIO : 0.0);
}

// función auxiliar euros(): 12.5 -> "12,50 €"
function euros(float $cantidad): string
{
    return number_format($cantidad, 2, ',', '.') . ' €';
}

// función auxiliar corredorRecordado(): datos de la cookie, si existe y es válida (o null)
function corredorRecordado(): ?array
{
    // la cookie la manda el navegador: el usuario puede cambiarla, así que se valida como cualquier entrada
    $datos = json_decode($_COOKIE[COOKIE_CORREDOR] ?? '', true);
    if (!is_array($datos)) {
        return null;
    }
    foreach (['nombre', 'apellidos', 'email'] as $campo) {
        if (!isset($datos[$campo]) || !is_string($datos[$campo])) {
            return null;
        }
    }
    return $datos;
}
