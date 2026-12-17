<?php
/*
 * 13-seguridad/secreto-bien.php — lo CORRECTO: se comprueba la sesión y el rol en CADA petición, venga de
 * htmx o no. Desde la consola, sin la cookie de sesión de alguien con rol "profesorado":
 *     curl -i -H "HX-Request: true" http://localhost:8000/13-seguridad/secreto-bien.php      → 401
 * (En una aplicación con login, a htmx se le respondería 401 + HX-Redirect: login.php; aquí se deja el
 * mensaje en la página para verlo.)
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';

if (($_SESSION['rol'] ?? null) !== 'profesorado') {
    http_response_code(401);
    exit('<p class="mensaje-error">401: tienes que entrar con un usuario del profesorado.</p>');
}
echo '<p class="mensaje-ok">Notas de la evaluación (datos de prueba): Uxía 9, Brais 7, Antía 8. Consultadas por '
    . e($_SESSION['nombre']) . '.</p>';
