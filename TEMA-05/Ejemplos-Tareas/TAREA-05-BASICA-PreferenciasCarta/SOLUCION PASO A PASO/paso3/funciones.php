<?php
/*
 * >>> PASO 3 de 4: guardar las preferencias en cookies con setcookie() (lista blanca y PRG) y leerlas validándolas contra la lista blanca <<<
 *
 * TAREA-05 BÁSICA: Preferencias de la carta del Bar Baio
 *  - funciones.php: funciones auxiliares. Todo lo que tiene que ver con cookies está aquí: leer una preferencia
 *    (validándola contra su lista blanca), guardarla, borrarla y el contador de visitas.
 */
declare(strict_types=1);

// función auxiliar e(): escapar el texto para escribirlo en el HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función auxiliar euros(): 12.5 -> "12,50 €"
function euros(float $cantidad): string
{
    return number_format($cantidad, 2, ',', '.') . ' €';
}

// función preferencia(): el valor de su cookie si está en la lista blanca; si no, el valor por defecto
function preferencia(string $nombre): string
{
    // la cookie la manda el navegador y el usuario puede cambiarla (idioma=fr, tema=<script>, letra[]=x...):
    // solo se acepta si es una cadena y está en la lista blanca de esa preferencia
    $valor = $_COOKIE[$nombre] ?? '';
    if (is_string($valor) && in_array($valor, LISTA_BLANCA[$nombre] ?? [], true)) {
        return $valor;
    }
    return POR_DEFECTO[$nombre] ?? '';
}

// función auxiliar t(): texto de la interfaz en el idioma elegido (si falta, la propia clave)
function t(string $clave): string
{
    return TEXTOS[preferencia('idioma')][$clave] ?? $clave;
}

// función escribirCookie(): setcookie() con el array de opciones (expires 0 = cookie de sesión)
function escribirCookie(string $nombre, string $valor, int $expira): void
{
    setcookie($nombre, $valor, [
        'expires'  => $expira,       // 0: se borra al cerrar el navegador; una fecha: dura hasta entonces
        'path'     => '/',           // la recibe cualquier página del sitio
        'httponly' => true,          // JavaScript no la puede leer (document.cookie)
        'samesite' => 'Lax',         // no se envía en peticiones POST que vienen de otros sitios
    ]);
}

// función guardarPreferencia(): guarda una preferencia en su cookie, 30 días o hasta cerrar el navegador
function guardarPreferencia(string $nombre, string $valor, bool $recordar): void
{
    $expira = $recordar ? time() + DIAS_RECORDAR * 24 * 60 * 60 : 0;
    escribirCookie($nombre, $valor, $expira);
}

// TODO: función borrarCookie(): se borra enviándola otra vez, vacía, con expires en el pasado (y el mismo path)

// TODO: función borrarPreferencias(): borra todas las cookies de la carta (preferencias, recordar y visitas)

// TODO: función contarVisita(): visitas de este navegador (cookie "visitas" + 1; 1 si no hay o no es válida)

// TODO: función cambiarUltimaVisita(): devuelve la fecha de la visita anterior (o null) y guarda la de ahora

// TODO: función fechaLarga(): "15 de decembro de 2025, 13:00" en el idioma elegido (sin strftime, obsoleta)
