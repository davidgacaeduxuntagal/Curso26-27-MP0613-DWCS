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
// TODO: namespace Escape (PSR-4: la clase Escape\Automata está en src/Automata.php)

// TODO: class Automata: la tabla de eventos-estados, la tabla de transiciones y los eventos internos
    // TODO: NO_ESPERADO: la salida de un evento que no se espera en el estado (---)
    // TODO: __construct(array $tabla, array $transiciones, array $internos): guarda las tablas (propiedades promocionadas)
    // TODO: eventosDe(int $estado): array -> los eventos que el jugador puede mandar en un estado (las celdas de su fila que no son ---), sin los internos
    // TODO: recibir(Partida $partida, int $evento, array $datos): string -> atiende un evento del jugador y devuelve el evento saliente (el texto)
        // TODO: eventos internos: después de cada transición se mira si alguno tiene celda en el estado en el que ha quedado el autómata y se cumple algún camino
    // TODO: camino(Partida $partida, int $evento, array $datos): ?array -> la tabla da la transición; de sus caminos, el primero cuyo predicado se cumple (null si no hay ninguno)
    // TODO: aplicar(Partida $partida, array $camino, array $datos): string -> ejecuta un camino: las acciones, el nuevo estado y la salida
