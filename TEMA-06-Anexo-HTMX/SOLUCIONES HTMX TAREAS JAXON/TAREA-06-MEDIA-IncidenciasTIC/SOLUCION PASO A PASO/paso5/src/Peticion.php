<?php
/*
 * src/Peticion.php: lo que comparten los endpoints de htmx (public/filtrar.php, crear.php...): comprobar la sesión,
 * el método y el token CSRF, leer un campo, validar un id y responder con un aviso.
 *  - Con Jaxon esto estaba en AyudasTablon, una clase que NO se registraba para que el navegador no pudiera llamar
 *    a sus métodos. Con htmx no hay "clase registrada": el navegador solo puede pedir los ficheros de public/, y
 *    esta clase está en src/, fuera de public/ (en el servidor de verdad, la raíz web es public/).
 *  - Todo lo que llega en $_GET, $_POST y en las cabeceras viene del navegador: cualquiera puede repetir la
 *    petición desde la pestaña Red o con curl, con otros valores y SIN htmx. Cada endpoint lo comprueba todo.
 */
declare(strict_types=1);

namespace Tic;

use Tic\Modelo\Sesion;
use Tic\Modelo\Usuario;

// final class Peticion con métodos static
final class Peticion
{
    // public static esHtmx(): bool -> ¿la ha hecho htmx? (cabecera HX-Request; solo para decidir QUÉ se responde, nunca como seguridad)
    public static function esHtmx(): bool
    {
        return ($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true';
    }

    // public static usuario(): Usuario -> el de la sesión; si no hay, 401 + HX-Redirect al login (o Location si no es htmx) y termina
    public static function usuario(): Usuario
    {
        $usuario = Sesion::usuario();
        if ($usuario === null) {
            $destino = 'login.php?sesion=caducada';
            if (self::esHtmx()) {
                // header('Location') no serviría: la redirección la seguiría el XMLHttpRequest de htmx y el HTML
                // del login acabaría dentro de la tabla. HX-Redirect le dice a htmx que cambie de PÁGINA (como
                // $respuesta->redirect() de Jaxon). htmx la mira antes que el código de estado: vale con un 401.
                http_response_code(401);
                header('HX-Redirect: ' . $destino);
            } else {
                header('Location: ' . $destino);
            }
            exit('Tu sesión ha terminado. Vuelve a entrar.');
        }
        return $usuario;
    }

    // public static exigirMetodo(string $metodo): void -> 405 "Petición no válida." si la petición no llega con ese método
    public static function exigirMetodo(string $metodo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== $metodo) {
            http_response_code(405);
            header('Allow: ' . $metodo);
            exit('Petición no válida.');
        }
    }

    // public static exigirToken(): void -> el token CSRF de la cabecera X-CSRF-Token (lo pone hx-headers) debe ser el de la sesión; si no, 403
    public static function exigirToken(): void
    {
        $recibido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!is_string($recibido) || !hash_equals(Sesion::token(), $recibido)) {
            self::aviso(403, 'Petición no válida. Recarga la página y vuelve a intentarlo.');
        }
    }

    // public static aviso(int $codigo, string $texto): never -> responde con el código y el error en el párrafo #mensaje (HX-Retarget + HX-Reswap) y termina
    public static function aviso(int $codigo, string $texto): never
    {
        // Lo que con Jaxon era un alert(): el error va al párrafo #mensaje de la página, sea cual sea el hx-target
        // del elemento que hizo la petición (la tabla, una fila...). HX-Retarget cambia el destino y HX-Reswap la
        // forma de intercambiar. Los códigos 403, 404, 409 y 422 se intercambian porque así se ha configurado
        // responseHandling en el <meta name="htmx-config"> de index.php (por defecto, htmx 2 no intercambia los 4xx).
        http_response_code($codigo);
        header('HX-Retarget: #mensaje');
        header('HX-Reswap: outerHTML');
        exit(htmlMensaje($texto, true));
    }

    // public static texto(array $valores, string $campo): string -> el campo como texto sin espacios a los lados ('' si falta o es un array)
    public static function texto(array $valores, string $campo): string
    {
        return is_string($valores[$campo] ?? null) ? trim($valores[$campo]) : '';
    }

    // public static id(mixed $valor): ?int -> un id válido (entero mayor que 0) o null
    public static function id(mixed $valor): ?int
    {
        $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? null : $id;
    }
}
