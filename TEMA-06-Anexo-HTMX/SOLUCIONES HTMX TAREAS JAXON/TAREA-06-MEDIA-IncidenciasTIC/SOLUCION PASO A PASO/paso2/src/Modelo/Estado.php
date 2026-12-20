<?php
/*
 * src/Modelo/Estado.php: los estados de una incidencia. Los valores son los del ENUM de la tabla incidencias.
 */
// enum Estado: string con los casos Abierta ('abierta'), EnCurso ('en_curso') y Resuelta ('resuelta')
declare(strict_types=1);

namespace Tic\Modelo;

enum Estado: string
{
    case Abierta = 'abierta';
    case EnCurso = 'en_curso';
    case Resuelta = 'resuelta';

    // public etiqueta(): string -> el texto para la página ("En curso")
    public function etiqueta(): string
    {
        return match ($this) {
            self::Abierta => 'Abierta',
            self::EnCurso => 'En curso',
            self::Resuelta => 'Resuelta',
        };
    }

    // TODO: public static desde(mixed $valor): ?self -> lista blanca: el estado de un valor que llega del navegador, o null

    // TODO: public siguiente(): ?self -> el único estado al que se puede pasar (abierta -> en curso -> resuelta)
}
