<?php
/*
 * QuizAula\Modelo\Estado: los estados de una partida (los mismos valores que el ENUM de la columna partidas.estado).
 *   Espera -> (abrir) -> Abierta -> (cerrar) -> Cerrada -> (siguiente) -> Espera de la pregunta siguiente...
 *   y, después de la última pregunta (o con "terminar" en cualquier momento), Terminada.
 */
declare(strict_types=1);

namespace QuizAula\Modelo;

// enum Estado: string con los casos Espera, Abierta, Cerrada y Terminada
enum Estado: string
{
    case Espera = 'espera';
    case Abierta = 'abierta';
    case Cerrada = 'cerrada';
    case Terminada = 'terminada';

    // public function texto(): string -> el texto que ve el profesor
    public function texto(): string
    {
        return match ($this) {
            self::Espera => 'Preparada: todavía no se puede responder',
            self::Abierta => 'Abierta: se admiten respuestas',
            self::Cerrada => 'Cerrada',
            self::Terminada => 'Partida terminada',
        };
    }
}
