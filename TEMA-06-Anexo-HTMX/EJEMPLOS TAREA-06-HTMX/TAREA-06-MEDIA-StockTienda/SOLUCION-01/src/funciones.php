<?php
/*
 * src/funciones.php: funciones comunes de las páginas y de los fragmentos que pide htmx: escapar, leer y validar
 * lo que llega, responder con un error y las comprobaciones de seguridad que se repiten en CADA endpoint.
 */
// función e(string $texto): string -> htmlspecialchars con ENT_QUOTES, ENT_SUBSTITUTE y UTF-8
declare(strict_types=1);

// Escapar SIEMPRE lo que se mete en el HTML, también en los fragmentos que se devuelven a htmx.
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// función esPeticionHtmx(): bool -> la ha hecho htmx (cabecera HX-Request) y no es una restauración del historial
// Solo para decidir QUÉ HTML se devuelve (fragmento o página entera); NUNCA como medida de seguridad: cualquiera
// puede enviar esa cabecera.
function esPeticionHtmx(): bool
{
    return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true'
        && ($_SERVER['HTTP_HX_HISTORY_RESTORE_REQUEST'] ?? '') !== 'true';
}

// función leerId(mixed $valor): ?int -> un entero mayor que 0 o null (también con '', 'abc', '1.5' o un array)
function leerId(mixed $valor): ?int
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

// función leerCuerpo(): array -> los campos de una petición PUT, que PHP no pone en $_POST
function leerCuerpo(): array
{
    // htmx envía el cuerpo de un PUT como un formulario (application/x-www-form-urlencoded): producto=19&tienda=1&unidades=5
    // En PHP 8.4 también se puede usar  [$datos] = request_parse_body();
    parse_str((string) file_get_contents('php://input'), $datos);
    return $datos;
}

// función terminar(int $codigo, string $mensaje): never -> responde con un código de error y un mensaje sin datos técnicos
function terminar(int $codigo, string $mensaje): never
{
    if (!headers_sent()) {
        http_response_code($codigo);
    }
    // a htmx, el mensaje en texto plano (no es una página: no se intercambia, pero se ve en la pestaña Red)
    if (esPeticionHtmx()) {
        if (!headers_sent()) {
            header('Content-Type: text/plain; charset=UTF-8');
        }
        echo $mensaje;
        exit;
    }
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error</title>'
        . '<link rel="stylesheet" href="estilos.css"></head><body><main class="caja">'
        . '<p class="error">' . e($mensaje) . '</p><p><a href="panel.php">Volver al panel</a></p></main></body></html>';
    exit;
}

// función exigirUsuario(): Usuario -> el usuario de la sesión; si no hay, al login (y se termina)
function exigirUsuario(): Usuario
{
    $usuario = Sesion::usuario();
    if ($usuario === null) {
        // sesión caducada en una petición de htmx: 401 y HX-Redirect (un Location lo seguiría el XHR y el login acabaría dentro de la tabla)
        if (esPeticionHtmx()) {
            http_response_code(401);
            header('HX-Redirect: login.php?aviso=caducada');
            exit;
        }
        header('Location: login.php');
        exit;
    }
    return $usuario;
}

// función exigirEncargado(Usuario $usuario): void -> 403 si su rol no puede cambiar las unidades
function exigirEncargado(Usuario $usuario): void
{
    if (!$usuario->puedeEditar()) {
        terminar(403, 'Tu usuario solo puede consultar el stock.');
    }
}

// función exigirToken(): void -> 403 si la cabecera X-CSRF-Token (la pone hx-headers) no es la de la sesión
function exigirToken(): void
{
    if (!Sesion::tokenValido($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        terminar(403, 'La petición no es válida: recarga la página.');
    }
}

// función exigirMetodo(string $metodo): void -> 405 (con la cabecera Allow) si la petición usa otro método
function exigirMetodo(string $metodo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $metodo) {
        header('Allow: ' . $metodo);
        terminar(405, 'Método no permitido.');
    }
}
