<?php
/*
 * >>> PASO 3 de 6: listado de equipos con Blade (forelse, if) y filtro por aula <<<
 *
 * Clases\Mensaje: mensajes "flash" en la sesión. Una página guarda el mensaje y redirige; la siguiente lo
 * muestra una sola vez. Solo tiene métodos static: no hace falta crear objetos.
 */
namespace Clases;

// class Mensaje: guardar() y sacar() un mensaje de $_SESSION['mensaje']
class Mensaje
{
    // public static function guardar(string $tipo, string $texto): void -> $tipo: success, warning, danger...
    public static function guardar(string $tipo, string $texto): void
    {
        $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    // public static function sacar(): ?array -> devuelve el mensaje (o null) y lo borra de la sesión
    public static function sacar(): ?array
    {
        $mensaje = $_SESSION['mensaje'] ?? null;
        unset($_SESSION['mensaje']);
        return is_array($mensaje) ? $mensaje : null;
    }
}
