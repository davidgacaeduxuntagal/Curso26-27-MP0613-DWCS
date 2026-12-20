<?php
/*
 * 14-htmx4/vistas-formulario.php
 * Validación y vista del formulario de registro (la usan formulario.php y registrar.php).
 */
declare(strict_types=1);

/** @return array<string, string> errores por campo (vacío si todo está bien) */
function validarRegistro(string $usuario, string $email): array
{
    $errores = [];
    if (preg_match('/^[\p{L}\p{N}_]{4,20}$/u', $usuario) !== 1) {
        $errores['usuario'] = 'De 4 a 20 letras, números o guiones bajos.';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errores['email'] = 'La dirección de correo no es válida.';
    }
    return $errores;
}

/**
 * El formulario, con los valores y los errores. hx-target="this" + hx-swap="outerHTML": la respuesta (el
 * formulario con errores o el mensaje de éxito) sustituye al formulario entero.
 * hx-disable="find button" (htmx 4) = hx-disabled-elt="find button" (htmx 2): el botón se desactiva mientras
 * dura la petición.
 */
function vistaFormulario(string $usuario = '', string $email = '', array $errores = []): string
{
    $error = fn(string $campo) => isset($errores[$campo]) ? '<span class="error">' . e($errores[$campo]) . '</span>' : '';
    $csrf = e(tokenCsrf());
    $usuario = e($usuario);
    $email = e($email);
    return <<<HTML
        <form id="registro" class="caja" action="registrar.php" method="post" novalidate
              hx-post="registrar.php" hx-target="this" hx-swap="outerHTML" hx-disable="find button">
            <input type="hidden" name="_csrf" value="$csrf">
            <p><label>Usuario: <input name="usuario" value="$usuario"></label> {$error('usuario')}</p>
            <p><label>Email: <input name="email" value="$email"></label> {$error('email')}</p>
            <button>Registrar</button>
        </form>
        HTML;
}
