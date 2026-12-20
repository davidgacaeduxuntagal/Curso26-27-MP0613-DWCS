<?php
/*
 * src/Ajax/AyudasTablon.php: lo que comparten los métodos de Tablon (comprobar la sesión, leer un campo, validar un
 * id, actualizar los contadores).
 *  Está en una clase aparte que NO se registra en Jaxon a propósito. Jaxon 5 ya no deja llamar desde el navegador a
 *  los métodos privados o protegidos de la clase registrada, pero sí a CUALQUIERA de sus métodos públicos (con
 *  jxncall={"type":"class","name":"Tablon","method":...}). La regla es sencilla de revisar: en Tablon, solo los
 *  métodos que llama la página; lo demás, aquí, donde nadie lo puede pedir a mano.
 */

// TODO: final class AyudasTablon con métodos static
    // TODO: public static usuario(Response $respuesta): ?Usuario -> el de la sesión; si no hay, alert y al login
    // TODO: public static texto(array $valores, string $campo): string -> el campo de un formulario como texto (o '' si falta o no es un texto)
    // TODO: public static contadores(Response $respuesta): void -> actualizar los tres contadores de la cabecera
    // TODO: public static id(mixed $valor): ?int -> un id válido (un entero mayor que 0, o un texto con él) o null
