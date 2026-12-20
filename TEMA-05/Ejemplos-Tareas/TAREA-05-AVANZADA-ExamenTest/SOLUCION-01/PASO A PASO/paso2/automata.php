<?php
/*
 * automata.php — El autómata del examen (DIAGRAMA ESTADO-TRANSICION/Automata-ExamenTest.pdf)
 *  El estado y las variables de estado están en $_SESSION: no viajan en la página, así que el alumno no puede
 *  cambiarlos. Cada estado tiene SU página (PAGINAS) y transitar() es el único sitio donde cambia el estado.
 */
// constantes del autómata: estados (ST), la página de cada estado y eventos entrantes (EE)
const ST0 = 0;      // Portada (sin examen)
const ST1 = 1;      // Respondiendo
const ST2 = 2;      // Revisión
const ST3 = 3;      // Entregado
const PAGINAS = [ST0 => 'index.php', ST1 => 'pregunta.php', ST2 => 'revision.php', ST3 => 'resultado.php'];

const EE1 = 1;      // Empezar
const EE2 = 2;      // Responder (guardar la respuesta de la pregunta actual y seguir)
const EE3 = 3;      // Ir (a la pregunta n)
const EE4 = 4;      // Revisar
const EE5 = 5;      // Entregar
const EE6 = 6;      // Tiempo: evento INTERNO (lo genera el programa cuando se acaba el tiempo)
const EE7 = 7;      // Salir (hacer otro examen)

// TODO: tabla de eventos-estados: AUTOMATA[estado][evento] = número de transición (null es ---)

// TODO: transitar(int $evento, array $datos): void -> atiende un evento: lee el estado de la sesión, hace la transición de la tabla y guarda el estado nuevo; el aviso queda en la sesión (flash)
    // TODO: PL0: la página que manda el evento estaba al día (su "paso" es el de la sesión). El evento interno no viene de ninguna página
                    // TODO: AC4: poner en marcha el reloj (la hora a la que se acaba el examen)
                    // TODO: AC5: recordar el nombre en una cookie (30 días; el servidor la valida cuando la lee)
            // TODO: T2: ST1 + Responder. Antes: AC6 (leer la opción). PL2 opción válida (o en blanco) -> AC7 guardarla; PL3 era la última pregunta
            // TODO: T3: ST1 o ST2 + Ir. Antes: AC8 (leer el número de pregunta). PL4 esa pregunta existe
            // TODO: T4: ST1 + Revisar
            // TODO: T5: ST2 + Entregar. PL5 no hay preguntas en blanco o se ha marcado la casilla -> AC9 corregir
            // TODO: T6: ST1 o ST2 + Tiempo (evento interno): AC9 corregir lo que haya y entregar
            // TODO: T7: ST3 + Salir: AC10 borrar el examen de la sesión
