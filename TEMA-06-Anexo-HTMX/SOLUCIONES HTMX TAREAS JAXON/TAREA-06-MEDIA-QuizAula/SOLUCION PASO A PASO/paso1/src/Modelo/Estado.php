<?php
/*
 * QuizAula\Modelo\Estado: los estados de una partida (los mismos valores que el ENUM de la columna partidas.estado).
 *   Espera -> (abrir) -> Abierta -> (cerrar) -> Cerrada -> (siguiente) -> Espera de la pregunta siguiente...
 *   y, después de la última pregunta (o con "terminar" en cualquier momento), Terminada.
 */

// TODO: enum Estado: string con los casos Espera, Abierta, Cerrada y Terminada
    // TODO: public function texto(): string -> el texto que ve el profesor
