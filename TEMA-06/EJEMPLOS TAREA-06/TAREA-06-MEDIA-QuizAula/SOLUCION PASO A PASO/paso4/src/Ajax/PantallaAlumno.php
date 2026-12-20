<?php
/*
 * PantallaAlumno: la clase que registra Jaxon para el alumnado. En JavaScript: JaxonPantallaAlumno.entrar(...),
 * JaxonPantallaAlumno.responder(numero, opcion)... Como PanelProfesor, hereda de Jaxon\App\FuncComponent (métodos
 * void que escriben en $this->response), solo tiene los métodos que puede llamar el navegador, y cada uno comprueba
 * la sesión (rol alumno) y valida sus argumentos: qué partida, qué pregunta y si todavía se puede responder lo
 * decide el servidor, nunca el navegador. Lo que dibuja la pantalla está en QuizAula\Pantalla.
 * Sin namespace: Jaxon no sabe llamar a una clase registrada con espacio de nombres (Composer la carga con "classmap").
 */
declare(strict_types=1);

use Jaxon\App\FuncComponent;
use QuizAula\Modelo\Jugador;
use QuizAula\Modelo\Partida;
use QuizAula\Modelo\Pregunta;
use QuizAula\Pantalla;
use QuizAula\QuizException;
use QuizAula\Sesion;

// class PantallaAlumno extends FuncComponent: los métodos que puede llamar la pantalla del alumno (ninguno más)
class PantallaAlumno extends FuncComponent
{
    // public function entrar($formulario): void -> unirse a la partida del código con un alias (validado y único en la partida); si va bien, a alumno.php
    public function entrar(mixed $formulario = null): void
    {
        $codigo = trim(campo($formulario, 'codigo'));
        $alias = trim(campo($formulario, 'alias'));
        if (preg_match('/^\d{6}$/', $codigo) !== 1) {
            $this->response->html('error', 'El código de la partida tiene 6 cifras.');
            return;
        }
        if (preg_match('/^[\p{L}\p{N} ]{3,15}$/u', $alias) !== 1) {
            $this->response->html('error', 'El alias debe tener de 3 a 15 letras, números o espacios.');
            return;
        }
        $partida = Partida::porCodigo($codigo);
        if ($partida === null || !$partida->enCurso()) {
            $this->response->html('error', 'No hay ninguna partida en marcha con ese código.');
            return;
        }
        try {
            $jugador = Jugador::unirse($partida, $alias);
        } catch (QuizException $e) {
            $this->response->html('error', e($e->getMessage()));
            return;
        }
        Sesion::entrar(Sesion::ALUMNO, $jugador->id);
        $this->response->redirect('alumno.php');
    }

    // public function estado(): void -> el jugador de la sesión (si no hay, a la portada) y dibujar su pantalla
    public function estado(): void
    {
        $jugadorId = Sesion::id(Sesion::ALUMNO);
        $jugador = $jugadorId === null ? null : Jugador::buscar($jugadorId);
        if ($jugador === null) {
            Pantalla::fuera($this->response);
            return;
        }
        Pantalla::alumno($this->response, $jugador);
    }

    // public function responder($numero, $opcion): void -> validar los argumentos y responder (Jugador::responder decide si se puede)
    public function responder(mixed $numero = null, mixed $opcion = null): void
    {
        $jugadorId = Sesion::id(Sesion::ALUMNO);
        $jugador = $jugadorId === null ? null : Jugador::buscar($jugadorId);
        if ($jugador === null) {
            Pantalla::fuera($this->response);
            return;
        }
        // los argumentos llegan con su tipo JSON: el número, un int (o un texto con cifras); la opción, un texto de la lista
        $numero = is_int($numero) || is_string($numero)
            ? filter_var($numero, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;
        if ($numero === false || !in_array($opcion, Pregunta::OPCIONES, true)) {
            throw new QuizException('Respuesta no válida.');
        }
        $jugador->responder($numero, $opcion);
        Pantalla::alumno($this->response, $jugador);
    }

    // public function salir(): void -> dejar la partida (cerrar la sesión) y volver a la portada
    public function salir(): void
    {
        Sesion::salir();
        $this->response->redirect('index.php');
    }
}
