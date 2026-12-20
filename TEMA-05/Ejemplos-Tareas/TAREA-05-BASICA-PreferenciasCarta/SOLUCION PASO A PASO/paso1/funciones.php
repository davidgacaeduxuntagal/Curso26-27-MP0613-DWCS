<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 BÁSICA: Preferencias de la carta del Bar Baio
 *  - funciones.php: funciones auxiliares. Todo lo que tiene que ver con cookies está aquí: leer una preferencia
 *    (validándola contra su lista blanca), guardarla, borrarla y el contador de visitas.
 */

// TODO: función auxiliar e(): escapar el texto para escribirlo en el HTML

// TODO: función auxiliar euros(): 12.5 -> "12,50 €"

// TODO: función preferencia(): el valor de su cookie si está en la lista blanca; si no, el valor por defecto

// TODO: función auxiliar t(): texto de la interfaz en el idioma elegido (si falta, la propia clave)

// TODO: función escribirCookie(): setcookie() con el array de opciones (expires 0 = cookie de sesión)

// TODO: función guardarPreferencia(): guarda una preferencia en su cookie, 30 días o hasta cerrar el navegador

// TODO: función borrarCookie(): se borra enviándola otra vez, vacía, con expires en el pasado (y el mismo path)

// TODO: función borrarPreferencias(): borra todas las cookies de la carta (preferencias, recordar y visitas)

// TODO: función contarVisita(): visitas de este navegador (cookie "visitas" + 1; 1 si no hay o no es válida)

// TODO: función cambiarUltimaVisita(): devuelve la fecha de la visita anterior (o null) y guarda la de ahora

// TODO: función fechaLarga(): "15 de decembro de 2025, 13:00" en el idioma elegido (sin strftime, obsoleta)
