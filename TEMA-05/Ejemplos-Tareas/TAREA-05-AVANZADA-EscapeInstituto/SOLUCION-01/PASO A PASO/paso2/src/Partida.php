<?php
/*
 * Escape\Partida — El estado y las variables de estado de una partida
 *  Un objeto de esta clase se guarda en la sesión ($_SESSION['partida']): PHP lo serializa al terminar la
 *  petición y lo reconstruye en la siguiente (por eso el autoload tiene que estar cargado antes de session_start()).
 */
// namespace Escape
namespace Escape;

// class Partida: estado, jugador, movimientos, fallos con el código, objetos que lleva y cosas que ya ha conseguido
final class Partida
{
    // propiedades públicas: $estado (VE0), $jugador, $pasos y $fallos
    public int $estado = 0;
    public string $jugador = '';
    public int $pasos = 0;
    public int $fallos = 0;
    // TODO: propiedades privadas: $objetos y $marcas (solo se tocan con los métodos)

    // TODO: empezar(string $jugador): void -> una partida nueva para ese jugador (todo a cero)

    // TODO: tiene(string $objeto): bool, coger(string $objeto): void y objetos(): array -> el inventario

    // TODO: marcar(string $marca): void y marcada(string $marca): bool -> lo que el jugador ya ha conseguido («alarma desactivada»)
}
