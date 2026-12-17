<?php
/*
 * Escape\Aventura — La DEFINICIÓN del juego: es el autómata de DIAGRAMA ESTADO-TRANSICION/Automata-EscapeInstituto.pdf
 *  escrito como datos. Aquí no hay ni un if: los estados y los eventos son constantes, la tabla de eventos-estados
 *  es un array y cada fila de la tabla de transiciones es un camino con su predicado, su nuevo estado, sus
 *  acciones y su salida. Quien ejecuta todo esto es Escape\Automata.
 */
// TODO: namespace Escape

// TODO: class Aventura: estados, eventos, textos, tabla de eventos-estados y tabla de transiciones
    // TODO: los estados (las salas, la portada y los dos finales)
    // TODO: los eventos entrantes y el texto del botón de cada uno
    // TODO: SALAS: el nombre y la descripción de cada sala
    // TODO: las reglas del vestíbulo: CODIGO_ALARMA y MAX_FALLOS
    // TODO: MAX_PASOS: en cuántos movimientos aparece el conserje
    // TODO: automata(): Automata -> el motor con las tablas de este juego
        // TODO: el tercer parámetro: los eventos internos
    // TODO: tabla(): array -> la tabla de eventos-estados: [estado][evento] => transición (lo que no está es ---)
            // TODO: las filas del pasillo, la conserjería y la biblioteca
            // TODO: las filas del vestíbulo y de los dos finales
        // TODO: la columna del evento interno: el conserje puede aparecer en cualquier sala
    // TODO: transiciones(): array -> la tabla de transiciones: cada transición, con sus caminos en orden
            // TODO: T4 a T10: moverse por el pasillo, la conserjería (linterna y tablón) y la biblioteca (a oscuras sin linterna; la llave)
            // TODO: T11 (teclear el código de la alarma), T12 (abrir la puerta principal) y T14 (jugar otra vez)
            // TODO: T13: cualquier sala + Ronda (evento interno). PL8 se han agotado los movimientos. No tiene camino "en otro caso": si no se cumple, no pasa nada
    // TODO: nombre(array $datos): ?string -> PL1: el nombre del jugador (de 3 a 20 letras) o null si no es válido
