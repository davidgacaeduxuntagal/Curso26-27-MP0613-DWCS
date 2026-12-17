<?php
/*
 * 03-validacion-servidor/validar.php
 * Funciones de validación del formulario de registro (las incluye registro.php con require).
 * Devuelven true si el dato es correcto.
 */
declare(strict_types=1);

/** Usuario: de 4 a 20 letras (también con tilde o ñ), números o "_". */
function validarNombre(string $nombre): bool
{
    // preg_match devuelve 1 si el texto encaja con la expresión regular y 0 si no.
    // \p{L} = cualquier letra, \p{N} = cualquier número; la "u" final trabaja con UTF-8 (sin ella, "ñ" son 2 bytes)
    return preg_match('/^[\p{L}\p{N}_]{4,20}$/u', $nombre) === 1;
}

/** Email: filter_var conoce el formato completo (admite ana+boletin@example.com, rechaza ana@@x). */
function validarEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** Contraseñas: iguales (=== compara el texto exacto) y con más de 5 caracteres (mb_strlen cuenta letras, no bytes). */
function validarPasswords(string $pass1, string $pass2): bool
{
    return $pass1 === $pass2 && mb_strlen($pass1) > 5;
}

/** Valor de un campo de $_POST como texto ('' si no existe o si no es un texto, p. ej. usu[]=...). */
function campoPost(string $nombre): string
{
    return is_string($_POST[$nombre] ?? null) ? $_POST[$nombre] : '';
}
