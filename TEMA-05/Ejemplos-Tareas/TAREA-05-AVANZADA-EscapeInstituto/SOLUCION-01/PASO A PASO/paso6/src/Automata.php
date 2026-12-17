<?php
/*
 * Escape\Automata — Un motor de autómatas de estado-transición ampliados
 *  No sabe nada del juego: recibe la tabla de eventos-estados y la tabla de transiciones COMO DATOS y las ejecuta.
 *  Cada transición es una lista de caminos; cada camino tiene:
 *      'si'  => el predicado (una función que devuelve true o false); sin 'si', el camino vale "en cualquier otro caso"
 *      'a'   => el nuevo estado (si no se indica, el autómata sigue en el mismo)
 *      'haz' => las acciones (una función que cambia las variables de estado)
 *      'di'  => el evento saliente (el texto que verá el jugador)
 *  Se ejecuta el PRIMER camino cuyo predicado se cumple: por eso los siguientes no repiten la negación.
 */
// namespace Escape (PSR-4: la clase Escape\Automata está en src/Automata.php)
namespace Escape;

// class Automata: la tabla de eventos-estados, la tabla de transiciones y los eventos internos
final class Automata
{
    // NO_ESPERADO: la salida de un evento que no se espera en el estado (---)
    public const NO_ESPERADO = 'Eso no se puede hacer aquí.';

    // __construct(array $tabla, array $transiciones, array $internos): guarda las tablas (propiedades promocionadas)
    public function __construct(
        private array $tabla,                  // [estado][evento] => clave de la transición ('T3'); sin celda es ---
        private array $transiciones,           // ['T3' => [camino, camino...]]
        private array $internos = [],          // los eventos que genera el programa, no el jugador
    ) {
    }

    // eventosDe(int $estado): array -> los eventos que el jugador puede mandar en un estado (las celdas de su fila que no son ---), sin los internos
    public function eventosDe(int $estado): array
    {
        return array_values(array_diff(array_keys($this->tabla[$estado] ?? []), $this->internos));
    }

    // recibir(Partida $partida, int $evento, array $datos): string -> atiende un evento del jugador y devuelve el evento saliente (el texto)
    public function recibir(Partida $partida, int $evento, array $datos = []): string
    {
        $camino = $this->camino($partida, $evento, $datos);
        if ($camino === null) {
            return self::NO_ESPERADO;
        }
        $partida->pasos++;                                    // cada cosa que se intenta cuenta como un movimiento
        $salida = $this->aplicar($partida, $camino, $datos);
        // eventos internos: después de cada transición se mira si alguno tiene celda en el estado en el que ha quedado el autómata y se cumple algún camino
        foreach ($this->internos as $interno) {
            $camino = $this->camino($partida, $interno, []);
            if ($camino !== null) {
                $salida .= ' ' . $this->aplicar($partida, $camino, []);
            }
        }
        return $salida;
    }

    // camino(Partida $partida, int $evento, array $datos): ?array -> la tabla da la transición; de sus caminos, el primero cuyo predicado se cumple (null si no hay ninguno)
    private function camino(Partida $partida, int $evento, array $datos): ?array
    {
        $clave = $this->tabla[$partida->estado][$evento] ?? null;
        foreach ($this->transiciones[$clave] ?? [] as $camino) {
            if (!isset($camino['si']) || $camino['si']($partida, $datos)) {
                return $camino;
            }
        }
        return null;
    }

    // aplicar(Partida $partida, array $camino, array $datos): string -> ejecuta un camino: las acciones, el nuevo estado y la salida
    private function aplicar(Partida $partida, array $camino, array $datos): string
    {
        if (isset($camino['haz'])) {
            $camino['haz']($partida, $datos);
        }
        $partida->estado = $camino['a'] ?? $partida->estado;
        return $camino['di'];
    }
}
