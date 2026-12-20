<?php
/*
 * 04-formularios-validacion/funciones.php
 * Lo que comparten las páginas de este ejemplo: escapar, saber si pide htmx, sesión con mensaje flash y token
 * CSRF, las funciones de validación del registro (las mismas reglas que en los apuntes de Jaxon) y la función de
 * vista que pinta el formulario (la usan la página completa y las respuestas a htmx).
 */
declare(strict_types=1);

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** ¿Petición de htmx? Solo para elegir qué HTML devolver, nunca como seguridad (la cabecera se puede falsificar). */
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

function iniciarSesion(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
    }
}

/** Mensaje "flash": se guarda antes de redirigir (PRG) y se muestra una sola vez en la página siguiente. */
function leerFlash(): string
{
    $mensaje = is_string($_SESSION['flash'] ?? null) ? $_SESSION['flash'] : '';
    unset($_SESSION['flash']);
    return $mensaje;
}

function tokenCsrf(): string
{
    if (!is_string($_SESSION['csrf'] ?? null)) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** El token llega en la cabecera X-CSRF-Token (hx-headers) o en el campo oculto _csrf (formularios sin JavaScript). */
function csrfValido(): bool
{
    $recibido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['_csrf'] ?? '');
    return is_string($recibido) && is_string($_SESSION['csrf'] ?? null) && hash_equals($_SESSION['csrf'], $recibido);
}

/** Valor de un campo de $_POST como texto ('' si no existe o si no es un texto, p. ej. usu[]=...). */
function campoPost(string $nombre): string
{
    return is_string($_POST[$nombre] ?? null) ? $_POST[$nombre] : '';
}

/** Usuario: de 4 a 20 letras (también con tilde o ñ), números o "_". */
function validarNombre(string $nombre): bool
{
    return preg_match('/^[\p{L}\p{N}_]{4,20}$/u', $nombre) === 1;
}

function validarEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** Iguales (===: "1000000" == "1e6" es true en PHP) y con más de 5 caracteres (mb_strlen cuenta letras, no bytes). */
function validarPasswords(string $pass1, string $pass2): bool
{
    return $pass1 === $pass2 && mb_strlen($pass1) > 5;
}

const MENSAJES = [
    'usu' => 'De 4 a 20 letras, números o "_".',
    'pass' => 'Las contraseñas deben coincidir y tener más de 5 caracteres.',
    'mail' => 'La dirección de email no es válida.',
];

/** Errores del formulario de registro: ['usu' => mensaje, ...] solo con los campos incorrectos. */
function erroresRegistro(string $usu, string $pass1, string $pass2, string $mail): array
{
    $errores = [];
    if (!validarNombre($usu)) {
        $errores['usu'] = MENSAJES['usu'];
    }
    if (!validarPasswords($pass1, $pass2)) {
        $errores['pass'] = MENSAJES['pass'];
    }
    if (!validarEmail($mail)) {
        $errores['mail'] = MENSAJES['mail'];
    }
    return $errores;
}

/**
 * Función de vista: devuelve el HTML del formulario de registro (parciales/formulario.php) con los datos, los
 * errores y el mensaje de éxito que reciba. $accion es la página a la que se envía (registro.php o registro-200.php).
 */
function pintarFormulario(array $datos, array $errores, string $mensajeOk, string $accion): string
{
    ob_start();
    require __DIR__ . '/parciales/formulario.php';
    return (string) ob_get_clean();
}
