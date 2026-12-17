<?php
/*
 * >>> PASO 2 de 6: conexión PDO, estados y eventos, y la portada con las partidas que esperan rival y las que se están jugando <<<
 *
 * TAREA-04 AVANZADA: Duelo en red
 *  partida.php?id=N&clave=X — La misma partida vista por el jugador A, por el jugador B o por un espectador.
 *  No hay sesiones: quién mira lo dice la clave de la URL. Los botones mandan los eventos por POST y, si la
 *  transición se hace, se redirige (POST - redirección - GET) para que recargar no repita la jugada.
 */
// TODO: incluir bd.php, automata.php y plantilla.php

// TODO: la partida (id por GET; si no existe, a la portada) y quién mira: 'A', 'B' o '' según la clave

// TODO: los eventos (POST): cada botón es un evento; transitar() hace el resto. Si hay transición, se redirige
    // TODO: Jugar
    // TODO: Abandonar

// TODO: lo que necesita la página: el estado, los nombres, MI jugada de la ronda en curso (nunca la del rival) y las rondas resueltas
// TODO: refresco automático: solo para quien está esperando al otro (A sin rival; quien ya ha jugado; los espectadores)

?>
<!-- TODO: el aviso (escapado) -->

<!-- TODO: ES de ST1 (esperando rival): al jugador A, el enlace de invitación; a los demás, el formulario «Unirse» -->

<!-- TODO: el marcador (desde que hay rival) -->

<!-- TODO: ES de ST2 (ronda abierta): a quien no ha jugado, los tres botones; a quien ya ha jugado, SU jugada; al espectador, nada de las jugadas -->

<!-- TODO: ES de ST4 (terminada) y de ST5 (abandonada o cancelada) -->

<!-- TODO: las rondas ya resueltas: las jugadas de los dos y quién ganó cada una -->

<!-- TODO: el botón «Abandonar» (o «Cancelar»), solo para los jugadores y mientras la partida no ha terminado -->
<?php
