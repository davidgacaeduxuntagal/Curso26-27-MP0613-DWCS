<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - funciones.php: funciones auxiliares y de seguridad que usan todas las páginas.
 *    En la sesión se guardan: 'usuario' (usuario, nombre y rol), 'ultima_actividad' (time()) y 'intentos'.
 */
declare(strict_types=1);

// función auxiliar e(): escapar el texto para escribirlo en el HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// función auxiliar campo(): valor de un campo de $_POST como texto ('' si falta o no es texto)
function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? $valor : '';      // usuario[]=x llega como array: se trata como vacío
}

// función auxiliar redirigir(): enviar la cabecera Location y terminar el script
function redirigir(string $url): never
{
    header("Location: $url");
    exit;                                         // sin exit, el resto de la página se ejecutaría igualmente
}

// función autenticar(): datos del socio si el usuario y la contraseña son correctos, o null
function autenticar(string $usuario, string $clave): ?array
{
    $datos = USUARIOS[$usuario] ?? null;

    // Se verifica SIEMPRE, también si el usuario no existe (contra el hash ficticio): mismo tiempo de respuesta.
    $hash = $datos['hash'] ?? HASH_FICTICIO;
    $correcta = password_verify($clave, $hash);
    if ($datos === null || !$correcta) {
        return null;
    }

    // ¿El hash se hizo con un algoritmo o un coste más antiguo que el actual? (en PHP 8.4 el coste por
    // defecto de bcrypt pasó de 10 a 12). Con una base de datos se guardaría aquí password_hash($clave, ...);
    // como los usuarios están en un fichero, solo se anota en el registro de errores del servidor.
    if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
        error_log("Club de Remo: conviene regenerar el hash de la contraseña de $usuario");
    }

    // a la sesión van los datos que se necesitan, NUNCA el hash ni la contraseña
    return ['usuario' => $usuario, 'nombre' => $datos['nombre'], 'rol' => $datos['rol']];
}

// función exigirLogin(): array -> datos del socio de la sesión; si no ha entrado, a login.php
function exigirLogin(): array
{
    $socio = $_SESSION['usuario'] ?? null;
    if (!is_array($socio)) {
        redirigir('login.php');
    }

    // caducidad por inactividad: si han pasado más de INACTIVIDAD segundos, cerrar y avisar en login.php
    $ultima = $_SESSION['ultima_actividad'] ?? 0;
    if (!is_int($ultima) || time() - $ultima > INACTIVIDAD) {
        cerrarSesion();
        redirigir('login.php?caducada=1');        // la sesión ya no existe: el aviso va en la URL
    }
    $_SESSION['ultima_actividad'] = time();       // esta petición cuenta como actividad

    return $socio;
}

// función exigirRol(string $rol): array -> como exigirLogin(), pero con otro rol responde 403
function exigirRol(string $rol): array
{
    $socio = exigirLogin();                       // sin sesión (o caducada) -> login.php
    if (($socio['rol'] ?? '') !== $rol) {
        // 403 Forbidden: sabemos quién es, pero no tiene permiso (401 sería "no sabemos quién eres")
        http_response_code(403);
        ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso denegado - Club de Remo de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<main>
    <h1>Acceso denegado</h1>
    <p class="error">Lo sentimos, <?= e($socio['nombre'] ?? '') ?>: esta zona está reservada al rol
        «<?= e(ROLES[$rol] ?? $rol) ?>».</p>
    <p><a href="index.php">Volver al área de socios</a></p>
</main>
</body>
</html>
        <?php
        exit;
    }
    return $socio;
}

// función cerrarSesion(): vaciar $_SESSION, borrar la cookie de sesión y destruir la sesión
function cerrarSesion(): void
{
    $_SESSION = [];                               // 1) vaciar los datos de la sesión

    if (ini_get('session.use_cookies')) {         // 2) borrar la cookie: misma ruta y dominio, fecha pasada
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'],
        ]);
    }

    session_destroy();                            // 3) borrar el fichero de la sesión en el servidor
}
