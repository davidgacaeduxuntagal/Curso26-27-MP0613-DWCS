<?php
/*
 * PanelProfesor: la clase que registra Jaxon para el profesorado (Jaxon::CALLABLE_CLASS). En JavaScript se llama
 * JaxonPanelProfesor.entrar(...), JaxonPanelProfesor.abrir()...
 * Hereda de Jaxon\App\FuncComponent: cada método no devuelve nada (void) y añade sus órdenes a $this->response, la
 * respuesta que Jaxon envía al navegador al terminar.
 * Cada método se puede llamar desde el navegador, y no solo desde nuestra página: cualquiera puede escribir
 * JaxonPanelProfesor.terminar() en la consola o enviar un POST a ajax.php. Por eso cada método comprueba la sesión
 * y el rol, valida sus argumentos y escapa el HTML que envía (las vistas usan e()).
 * Aquí solo están los métodos que puede llamar el navegador: lo que dibuja el panel está en QuizAula\Pantalla.
 * (Jaxon rechaza las llamadas a los métodos privados y a los heredados de FuncComponent, pero cualquier método
 * público que pusiéramos aquí se podría llamar a mano.)
 * Sin namespace: Jaxon no sabe llamar a una clase registrada con espacio de nombres (Composer la carga con "classmap").
 */
declare(strict_types=1);

use Jaxon\App\FuncComponent;
use QuizAula\Modelo\Profesor;
use QuizAula\Sesion;
use QuizAula\Modelo\Cuestionario;
use QuizAula\Modelo\Partida;
use QuizAula\Pantalla;
use QuizAula\QuizException;

// class PanelProfesor extends FuncComponent: los métodos que puede llamar la página del profesorado (ninguno más)
class PanelProfesor extends FuncComponent
{
    // public function entrar($formulario): void -> acceso con usuario y contraseña (password_verify); si es correcto, a profesor.php
    public function entrar(mixed $formulario = null): void
    {
        $usuario = trim(campo($formulario, 'usuario'));
        $clave = campo($formulario, 'clave');
        if ($usuario === '' || $clave === '') {
            $this->response->html('error', 'Escribe el usuario y la contraseña.');
            return;
        }
        $profesor = Profesor::buscarPorUsuario($usuario);
        if ($profesor === null || !$profesor->claveCorrecta($clave)) {
            $this->response->html('error', 'Usuario o contraseña incorrectos.');     // sin decir cuál de los dos falla
            $this->response->assign('clave', 'value', '');
            return;
        }
        Sesion::entrar(Sesion::PROFESOR, $profesor->id);
        $this->response->redirect('profesor.php');      // un header('Location') no serviría: lo recibiría Jaxon, no la ventana
    }

    // public function salir(): void -> cerrar la sesión y volver al formulario de acceso
    public function salir(): void
    {
        Sesion::salir();
        $this->response->redirect('profesor.php');
    }

    // public function estado(): void -> dibujar el panel (al cargar la página; desde el paso 6, también el sondeo cada 2 s)
    public function estado(): void
    {
        $profesorId = Sesion::id(Sesion::PROFESOR);
        if ($profesorId === null) {
            Pantalla::sinPermiso($this->response);
            return;
        }
        Pantalla::panel($this->response, $profesorId);
    }

    // public function crearPartida($cuestionario): void -> empezar una partida con un cuestionario SUYO, si no tiene otra en marcha
    public function crearPartida(mixed $cuestionario = null): void
    {
        $profesorId = Sesion::id(Sesion::PROFESOR);
        if ($profesorId === null) {
            Pantalla::sinPermiso($this->response);
            return;
        }
        // el argumento llega con su tipo JSON: se admite un número o un texto con cifras ("2"); true, 1.5, un array... no
        $id = is_int($cuestionario) || is_string($cuestionario)
            ? filter_var($cuestionario, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;
        $elegido = $id === false ? null : Cuestionario::buscarDelProfesor($id, $profesorId);
        if ($elegido === null || $elegido->preguntas === 0) {
            throw new QuizException('Ese cuestionario no existe.');
        }
        $ultima = Partida::ultimaDe($profesorId);
        if ($ultima !== null && $ultima->enCurso()) {
            throw new QuizException('Ya tienes una partida en marcha: termínala antes de empezar otra.');
        }
        Partida::crear($profesorId, $elegido);
        Pantalla::panel($this->response, $profesorId);
    }

    // public function abrir(): void -> abrir la pregunta actual de SU partida en curso (solo si está preparada, en Espera)
    public function abrir(): void
    {
        $profesorId = Sesion::id(Sesion::PROFESOR);
        if ($profesorId === null) {
            Pantalla::sinPermiso($this->response);
            return;
        }
        if (!Partida::enCursoDe($profesorId)->abrir()) {
            throw new QuizException('Solo se puede abrir una pregunta que está preparada.');
        }
        Pantalla::panel($this->response, $profesorId);
    }

    // public function cerrar(): void -> cerrar la pregunta (solo si está abierta)
    public function cerrar(): void
    {
        $profesorId = Sesion::id(Sesion::PROFESOR);
        if ($profesorId === null) {
            Pantalla::sinPermiso($this->response);
            return;
        }
        if (!Partida::enCursoDe($profesorId)->cerrar()) {
            throw new QuizException('Solo se puede cerrar una pregunta abierta.');
        }
        Pantalla::panel($this->response, $profesorId);
    }

    // public function siguiente(): void -> pasar a la pregunta siguiente (o terminar tras la última); solo con la pregunta cerrada
    public function siguiente(): void
    {
        $profesorId = Sesion::id(Sesion::PROFESOR);
        if ($profesorId === null) {
            Pantalla::sinPermiso($this->response);
            return;
        }
        if (!Partida::enCursoDe($profesorId)->siguiente()) {
            throw new QuizException('Cierra la pregunta antes de pasar a la siguiente.');
        }
        Pantalla::panel($this->response, $profesorId);
    }

    // public function terminar(): void -> terminar la partida en cualquier momento
    public function terminar(): void
    {
        $profesorId = Sesion::id(Sesion::PROFESOR);
        if ($profesorId === null) {
            Pantalla::sinPermiso($this->response);
            return;
        }
        Partida::enCursoDe($profesorId)->terminar();
        Pantalla::panel($this->response, $profesorId);
    }
}
