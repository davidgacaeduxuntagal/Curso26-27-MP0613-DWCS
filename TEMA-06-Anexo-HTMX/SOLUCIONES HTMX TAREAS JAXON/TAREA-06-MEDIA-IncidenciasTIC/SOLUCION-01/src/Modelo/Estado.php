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

    // public static desde(mixed $valor): ?self -> lista blanca: el estado de un valor que llega del navegador, o null
    public static function desde(mixed $valor): ?self
    {
        return is_string($valor) ? self::tryFrom($valor) : null;
    }

    // public siguiente(): ?self -> el único estado al que se puede pasar (abierta -> en curso -> resuelta)
    public function siguiente(): ?self
    {
        return match ($this) {
            self::Abierta => self::EnCurso,
            self::EnCurso => self::Resuelta,
            self::Resuelta => null,
        };
    }
}
