<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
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

// función borrarCookie(): se borra enviándola otra vez, vacía, con expires en el pasado (y el mismo path)
function borrarCookie(string $nombre): void
{
    escribirCookie($nombre, '', time() - 3600);
}

// función borrarPreferencias(): borra todas las cookies de la carta (preferencias, recordar y visitas)
function borrarPreferencias(): void
{
    foreach (COOKIES_CARTA as $nombre) {
        borrarCookie($nombre);
    }
}

// función contarVisita(): visitas de este navegador (cookie "visitas" + 1; 1 si no hay o no es válida)
function contarVisita(): int
{
    $anteriores = filter_var($_COOKIE['visitas'] ?? '0', FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 1_000_000]]);
    $visitas = $anteriores === false ? 1 : $anteriores + 1;
    escribirCookie('visitas', (string) $visitas, time() + DIAS_VISITAS * 24 * 60 * 60);
    return $visitas;
}

// función cambiarUltimaVisita(): devuelve la fecha de la visita anterior (o null) y guarda la de ahora
function cambiarUltimaVisita(): ?DateTimeImmutable
{
    // la cookie guarda una marca de tiempo (segundos desde 1970); no puede ser del futuro
    $marca = filter_var($_COOKIE['ultima_visita'] ?? '', FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => time()]]);
    escribirCookie('ultima_visita', (string) time(), time() + DIAS_VISITAS * 24 * 60 * 60);
    return $marca === false ? null : (new DateTimeImmutable())->setTimestamp($marca);
}

// función fechaLarga(): "15 de decembro de 2025, 13:00" en el idioma elegido (sin strftime, obsoleta)
function fechaLarga(DateTimeImmutable $fecha, string $idioma): string
{
    // IntlDateFormatter es de la extensión intl (extension=intl en php.ini); si no está activa, dd/mm/aaaa hh:mm
    if (!class_exists(IntlDateFormatter::class)) {
        return $fecha->format('d/m/Y H:i');
    }
    $formateador = new IntlDateFormatter(LOCALES[$idioma], IntlDateFormatter::NONE, IntlDateFormatter::NONE,
        null, null, t('formato_fecha'));
    return (string) $formateador->format($fecha);
}
