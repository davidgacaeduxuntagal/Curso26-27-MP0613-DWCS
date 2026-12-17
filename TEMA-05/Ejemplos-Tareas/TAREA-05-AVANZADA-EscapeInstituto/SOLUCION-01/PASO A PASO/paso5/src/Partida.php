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
    // propiedades privadas: $objetos y $marcas (solo se tocan con los métodos)
    private array $objetos = [];
    private array $marcas = [];

    // empezar(string $jugador): void -> una partida nueva para ese jugador (todo a cero)
    public function empezar(string $jugador): void
    {
        $this->jugador = $jugador;
        $this->pasos = 0;
        $this->fallos = 0;
        $this->objetos = [];
        $this->marcas = [];
    }

    // tiene(string $objeto): bool, coger(string $objeto): void y objetos(): array -> el inventario
    public function tiene(string $objeto): bool
    {
        return in_array($objeto, $this->objetos, true);
    }

    public function coger(string $objeto): void
    {
        $this->objetos[] = $objeto;
    }

    public function objetos(): array
    {
        return $this->objetos;
    }

    // marcar(string $marca): void y marcada(string $marca): bool -> lo que el jugador ya ha conseguido («alarma desactivada»)
    public function marcar(string $marca): void
    {
        $this->marcas[$marca] = true;
    }

    public function marcada(string $marca): bool
    {
        return isset($this->marcas[$marca]);
    }
}
