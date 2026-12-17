<?php
/*
 * 13-seguridad/secreto-mal.php — ¡INCORRECTO A PROPÓSITO!
 * Cree que "si llega la cabecera HX-Request, la petición viene de mi página, así que es de fiar". Pero
 * HX-Request es solo una cabecera: cualquiera la envía. Desde la consola, sin sesión:
 *     curl -H "HX-Request: true" http://localhost:8000/13-seguridad/secreto-mal.php
 * y se lleva las notas. HX-Request sirve para decidir QUÉ HTML devolver (fragmento o página), nunca para
 * decidir QUIÉN puede verlo. Compáralo con secreto-bien.php.
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

if (($_SERVER['HTTP_HX_REQUEST'] ?? '') !== 'true') {          // ← esto NO es una medida de seguridad
    http_response_code(403);
    exit('<p class="mensaje-error">Solo se puede pedir desde la página.</p>');
}
echo '<p class="aviso">Notas de la evaluación (datos de prueba): Uxía 9, Brais 7, Antía 8.</p>';
