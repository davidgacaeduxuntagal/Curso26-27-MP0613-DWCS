<?php
/*
 * src/Ajax/AyudasTablon.php: lo que comparten los métodos de Tablon (comprobar la sesión, leer un campo, validar un
 * id, actualizar los contadores).
 *  Está en una clase aparte que NO se registra en Jaxon a propósito. Jaxon 5 ya no deja llamar desde el navegador a
 *  los métodos privados o protegidos de la clase registrada, pero sí a CUALQUIERA de sus métodos públicos (con
 *  jxncall={"type":"class","name":"Tablon","method":...}). La regla es sencilla de revisar: en Tablon, solo los
 *  métodos que llama la página; lo demás, aquí, donde nadie lo puede pedir a mano.
 */
declare(strict_types=1);

use Jaxon\Response\Response;                  // la clase de $this->response en Tablon
use Tic\Modelo\Incidencias;
use Tic\Modelo\Sesion;
use Tic\Modelo\Usuario;

// final class AyudasTablon con métodos static
final class AyudasTablon
{
    // public static usuario(Response $respuesta): ?Usuario -> el de la sesión; si no hay, alert y al login
    public static function usuario(Response $respuesta): ?Usuario
    {
        $usuario = Sesion::usuario();
        if ($usuario === null) {
            $respuesta->alert('Tu sesión ha terminado. Vuelve a entrar.');
            $respuesta->redirect('login.php');          // header('Location') no serviría: lo recibiría Jaxon
        }
        return $usuario;
    }

    // public static texto(array $valores, string $campo): string -> el campo de un formulario como texto (o '' si falta o no es un texto)
    public static function texto(array $valores, string $campo): string
    {
        return is_string($valores[$campo] ?? null) ? trim($valores[$campo]) : '';
    }

    // public static contadores(Response $respuesta): void -> actualizar los tres contadores de la cabecera
    public static function contadores(Response $respuesta): void
    {
        foreach (Incidencias::contadores() as $estado => $total) {
            $respuesta->html("cont-$estado", (string) $total);
        }
    }

    // public static id(mixed $valor): ?int -> un id válido (un entero mayor que 0, o un texto con él) o null
    public static function id(mixed $valor): ?int
    {
        // Number(id) de tablon.js llega como int; desde la consola puede llegar '5', 1.5, true, null, [5]...
        // (filter_var convierte true en 1: por eso primero se mira el tipo)
        if (!is_int($valor) && !is_string($valor)) {
            return null;
        }
        $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? null : $id;
    }
}
