<?php
/*
 * PantallaAlumno: la clase que registra Jaxon para el alumnado. En JavaScript: JaxonPantallaAlumno.entrar(...),
 * JaxonPantallaAlumno.responder(numero, opcion)... Como PanelProfesor, hereda de Jaxon\App\FuncComponent (métodos
 * void que escriben en $this->response), solo tiene los métodos que puede llamar el navegador, y cada uno comprueba
 * la sesión (rol alumno) y valida sus argumentos: qué partida, qué pregunta y si todavía se puede responder lo
 * decide el servidor, nunca el navegador. Lo que dibuja la pantalla está en QuizAula\Pantalla.
 * Sin namespace: Jaxon no sabe llamar a una clase registrada con espacio de nombres (Composer la carga con "classmap").
 */

// TODO: class PantallaAlumno extends FuncComponent: los métodos que puede llamar la pantalla del alumno (ninguno más)
    // TODO: public function entrar($formulario): void -> unirse a la partida del código con un alias (validado y único en la partida); si va bien, a alumno.php
    // TODO: public function estado(): void -> el jugador de la sesión (si no hay, a la portada) y dibujar su pantalla
    // TODO: public function responder($numero, $opcion): void -> validar los argumentos y responder (Jugador::responder decide si se puede)
    // TODO: public function salir(): void -> dejar la partida (cerrar la sesión) y volver a la portada
