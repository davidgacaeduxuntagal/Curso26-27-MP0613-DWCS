<?php
/*
 * QuizAula\Pantalla: añade a la respuesta de Jaxon (la que recibe como parámetro: $this->response de PanelProfesor o
 * de PantallaAlumno) las órdenes que dibujan las pantallas (los bloques del panel del profesor y de la pantalla del
 * alumno) y los avisos de "sin permiso". NO se registra en Jaxon: sus métodos no se pueden llamar desde el navegador.
 * Las clases registradas solo tienen los métodos que llama el navegador; lo auxiliar está aquí. Jaxon no deja llamar
 * a los métodos privados de una clase registrada, pero un método PÚBLICO auxiliar en ella (un panel(int
 * $profesorId), por ejemplo) se podría llamar desde la consola con el id de otro profesor.
 */
declare(strict_types=1);

namespace QuizAula;

use Jaxon\Response\Response;
use QuizAula\Modelo\Cuestionario;
use QuizAula\Modelo\Partida;
use QuizAula\Modelo\Jugador;

// final class Pantalla (solo métodos static)
final class Pantalla
{
    // public static function sinPermiso(Response $respuesta): void -> aviso y vuelta al formulario de acceso del profesorado
    public static function sinPermiso(Response $respuesta): void
    {
        $respuesta->alert('Tu sesión ha terminado o no tienes permiso: vuelve a entrar.');
        $respuesta->redirect('profesor.php');
    }

    // public static function panel(Response $respuesta, int $profesorId): void -> los bloques del panel, leídos de la base de datos: partida (y, desde el paso 5, respuestas y clasificación)
    public static function panel(Response $respuesta, int $profesorId): void
    {
        $ultima = Partida::ultimaDe($profesorId);
        $partida = $ultima !== null && $ultima->enCurso() ? $ultima : null;
        bloque($respuesta, 'partida', fragmento('panel-partida', [
            'ultima' => $ultima,
            'partida' => $partida,
            'pregunta' => $partida?->pregunta(),
            'cuestionarios' => $partida === null ? Cuestionario::delProfesor($profesorId) : [],
            // los alias de los jugadores que se han unido
            'jugadores' => $partida?->jugadores() ?? [],
        ]));
        // respuestas recibidas y % de cada opción; la clasificación (también la final, si ha terminado)
        bloque($respuesta, 'respuestas', fragmento('panel-respuestas', [
            'partida' => $partida,
            'pregunta' => $partida?->pregunta(),
            'recuento' => $partida?->recuento() ?? [],
            'jugadores' => count($partida?->jugadores() ?? []),
        ]));
        bloque($respuesta, 'clasificacion', fragmento('clasificacion', [
            'clasificacion' => $ultima?->clasificacion() ?? [],
            'limite' => null,
            'yo' => null,
        ]));
    }

    // public static function fuera(Response $respuesta): void -> aviso y a la portada (el alumno no está en ninguna partida)
    public static function fuera(Response $respuesta): void
    {
        $respuesta->alert('No estás en ninguna partida: escribe su código y tu alias.');
        $respuesta->redirect('index.php');
    }

    // public static function alumno(Response $respuesta, Jugador $jugador): void -> los bloques de la pantalla del alumno: pregunta (y, desde el paso 5, el marcador)
    public static function alumno(Response $respuesta, Jugador $jugador): void
    {
        $partida = $jugador->partida();
        $pregunta = $partida->pregunta();
        bloque($respuesta, 'pregunta', fragmento('alumno-pregunta', [
            'partida' => $partida,
            'pregunta' => $pregunta,
            'mia' => $jugador->respuestaA($pregunta),
        ]));
        // el marcador: sus puntos, su puesto y los cinco primeros
        $clasificacion = $partida->clasificacion();
        $puesto = array_search($jugador->alias, array_column($clasificacion, 'alias'), true);
        bloque($respuesta, 'marcador', fragmento('alumno-marcador', [
            'clasificacion' => $clasificacion,
            'alias' => $jugador->alias,
            'puesto' => $puesto === false ? 0 : $puesto + 1,
            'puntos' => $puesto === false ? 0 : $clasificacion[$puesto]['puntos'],
        ]));
        // si la partida ha terminado, el navegador deja de preguntar (llama a la función detenerSondeo() de alumno.js)
        if (!$partida->enCurso()) {
            $respuesta->call('detenerSondeo');
        }
    }
}
