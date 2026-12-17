<?php
/*
 * >>> PASO 2 de 4: datos de la carta y traducciones, e() y t(), la carta con las preferencias por defecto y el formulario pegajoso (sin guardar) <<<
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

// TODO: función preferencia(): el valor de su cookie si está en la lista blanca; si no, el valor por defecto
function preferencia(string $nombre): string
{
    return POR_DEFECTO[$nombre] ?? '';     // provisional: de momento, siempre el valor por defecto
}

// función auxiliar t(): texto de la interfaz en el idioma elegido (si falta, la propia clave)
function t(string $clave): string
{
    return TEXTOS[preferencia('idioma')][$clave] ?? $clave;
}

// TODO: función escribirCookie(): setcookie() con el array de opciones (expires 0 = cookie de sesión)

// TODO: función guardarPreferencia(): guarda una preferencia en su cookie, 30 días o hasta cerrar el navegador

// TODO: función borrarCookie(): se borra enviándola otra vez, vacía, con expires en el pasado (y el mismo path)

// TODO: función borrarPreferencias(): borra todas las cookies de la carta (preferencias, recordar y visitas)

// TODO: función contarVisita(): visitas de este navegador (cookie "visitas" + 1; 1 si no hay o no es válida)

// TODO: función cambiarUltimaVisita(): devuelve la fecha de la visita anterior (o null) y guarda la de ahora

// TODO: función fechaLarga(): "15 de decembro de 2025, 13:00" en el idioma elegido (sin strftime, obsoleta)
