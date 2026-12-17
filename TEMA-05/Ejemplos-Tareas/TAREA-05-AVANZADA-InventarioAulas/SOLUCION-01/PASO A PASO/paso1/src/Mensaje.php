<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * Clases\Mensaje: mensajes "flash" en la sesión. Una página guarda el mensaje y redirige; la siguiente lo
 * muestra una sola vez. Solo tiene métodos static: no hace falta crear objetos.
 */

// TODO: class Mensaje: guardar() y sacar() un mensaje de $_SESSION['mensaje']
    // TODO: public static function guardar(string $tipo, string $texto): void -> $tipo: success, warning, danger...
    // TODO: public static function sacar(): ?array -> devuelve el mensaje (o null) y lo borra de la sesión
