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

// tabla de eventos-estados: AUTOMATA[estado][evento] = número de transición (null es ---)
const AUTOMATA = [
    //       Empezar      Responder    Ir           Revisar      Entregar     Tiempo       Salir
    ST0 => [EE1 => 1,    EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => null, EE7 => null],
    ST1 => [EE1 => null, EE2 => 2,    EE3 => 3,    EE4 => 4,    EE5 => null, EE6 => 6,    EE7 => null],
    ST2 => [EE1 => null, EE2 => null, EE3 => 3,    EE4 => null, EE5 => 5,    EE6 => 6,    EE7 => null],
    ST3 => [EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => null, EE7 => 7],
];

// transitar(int $evento, array $datos): void -> atiende un evento: lee el estado de la sesión, hace la transición de la tabla y guarda el estado nuevo; el aviso queda en la sesión (flash)
function transitar(int $evento, array $datos = []): void
{
    // AC1: el estado y las variables de estado se leen de la sesión
    $estado = estado();
    $examen = $_SESSION['examen'] ?? [];
    $preguntas = preguntas();
    $transicion = AUTOMATA[$estado][$evento] ?? null;
    $hecho = false;
    $aviso = '';
    // PL0: la página que manda el evento estaba al día (su "paso" es el de la sesión). El evento interno no viene de ninguna página
    $pl0 = $evento === EE6 || ($datos['paso'] ?? null) === (string) $_SESSION['paso'];
    if (!$pl0) {
        $aviso = 'La página desde la que has enviado estaba anticuada (¿tienes el examen en dos pestañas?): esta es la situación actual.';
    } else {
        switch ($transicion) {
            // T1: ST0 + Empezar. Antes: AC2 (leer el nombre). PL1 nombre válido -> AC3 examen nuevo
            case 1:
                $nombre = leerNombre($datos['nombre'] ?? null);
                $pl1 = $nombre !== null;
                if ($pl1) {
                    session_regenerate_id(true);              // identificador nuevo al empezar: evita la fijación de sesión
                    $examen = ['alumno' => $nombre, 'respuestas' => array_fill(0, count($preguntas), null), 'actual' => 0,
                        'agotado' => false, 'nota' => null];
                    // AC4: poner en marcha el reloj (la hora a la que se acaba el examen)
                    $examen['fin'] = time() + SEGUNDOS_EXAMEN;
                    // AC5: recordar el nombre en una cookie (30 días; el servidor la valida cuando la lee)
                    setcookie(COOKIE_ALUMNO, $nombre, ['expires' => time() + DIAS_COOKIE * 86400, 'httponly' => true, 'samesite' => 'Lax']);
                    $estado = ST1;
                    $hecho = true;
                } else {
                    $aviso = 'Escribe tu nombre (de 3 a 40 letras).';
                }
                break;

            // T2: ST1 + Responder. Antes: AC6 (leer la opción). PL2 opción válida (o en blanco) -> AC7 guardarla; PL3 era la última pregunta
            case 2:
                $opcion = leerOpcion($datos['opcion'] ?? '', count($preguntas[$examen['actual']]['opciones']));
                $pl2 = $opcion !== false;
                if ($pl2) {
                    $examen['respuestas'][$examen['actual']] = $opcion;
                    $pl3 = $examen['actual'] === count($preguntas) - 1;
                    if ($pl3) {
                        $estado = ST2;
                    } else {
                        $examen['actual']++;
                    }
                    $hecho = true;
                } else {
                    $aviso = 'Marca una de las opciones o deja la pregunta en blanco.';
                }
                break;

            // T3: ST1 o ST2 + Ir. Antes: AC8 (leer el número de pregunta). PL4 esa pregunta existe
            case 3:
                $n = filter_var($datos['ir'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => count($preguntas)]]);
                $pl4 = $n !== false;
                if ($pl4) {
                    $examen['actual'] = $n - 1;
                    $estado = ST1;
                    $hecho = true;
                } else {
                    $aviso = 'Esa pregunta no existe.';
                }
                break;

            // T4: ST1 + Revisar
            case 4:
                $estado = ST2;
                $hecho = true;
                break;

            // T5: ST2 + Entregar. PL5 no hay preguntas en blanco o se ha marcado la casilla -> AC9 corregir
            case 5:
                $blancos = count(array_filter($examen['respuestas'], 'is_null'));
                $pl5 = $blancos === 0 || isset($datos['confirmo']);
                if ($pl5) {
                    $examen['nota'] = nota($examen['respuestas']);
                    $estado = ST3;
                    $hecho = true;
                } else {
                    $aviso = 'Tienes ' . ($blancos === 1 ? 'una pregunta' : "$blancos preguntas")
                        . ' en blanco: marca la casilla para entregar el examen así.';
                }
                break;

            // T6: ST1 o ST2 + Tiempo (evento interno): AC9 corregir lo que haya y entregar
            case 6:
                $examen['agotado'] = true;
                $examen['nota'] = nota($examen['respuestas']);
                $estado = ST3;
                $hecho = true;
                $aviso = 'Se ha acabado el tiempo: el examen se ha entregado con lo que tenías contestado.';
                break;

            // T7: ST3 + Salir: AC10 borrar el examen de la sesión
            case 7:
                session_regenerate_id(true);
                $examen = [];
                $estado = ST0;
                $hecho = true;
                break;

            // --- : ese evento no se espera en ese estado
            default:
                $aviso = 'Eso no se puede hacer ahora.';
        }
    }
    // AC11: si ha habido transición, el estado nuevo, sus variables y un "paso" más quedan en la sesión
    if ($hecho) {
        $_SESSION['estado'] = $estado;
        $_SESSION['examen'] = $examen;
        $_SESSION['paso']++;
    }
    if ($aviso !== '') {
        $_SESSION['aviso'] = $aviso;                          // mensaje flash: lo mostrará la página siguiente
    }
}
