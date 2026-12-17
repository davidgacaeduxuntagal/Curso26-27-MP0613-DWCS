<?php
/*
 * Polideportivo\Servicio\ReservaServicio: las REGLAS de las reservas (la capa de negocio). No sabe nada de HTML
 * ni de $_POST: recibe datos ya convertidos a su tipo, pide lo que necesita a los repositorios y, si una regla no
 * se cumple, lanza una ReservaException con un mensaje para el usuario.
 */
declare(strict_types=1);

namespace Polideportivo\Servicio;

use Polideportivo\Calendario;
use Polideportivo\Modelo\Reserva;
use Polideportivo\Modelo\Usuario;
use Polideportivo\Repositorio\PistaRepositorio;
use Polideportivo\Repositorio\ReservaRepositorio;
use Polideportivo\ReservaException;

// final class ReservaServicio
final class ReservaServicio
{
    // const MAX_RESERVAS_DIA = 2 -> reservas que puede tener un vecino el mismo día (el administrador, sin límite)
    public const MAX_RESERVAS_DIA = 2;

    // public static function reservar(Usuario $usuario, int $pistaId, string $fecha, int $hora): Reserva -> comprueba las reglas y guarda
    public static function reservar(Usuario $usuario, int $pistaId, string $fecha, int $hora): Reserva
    {
        $pista = PistaRepositorio::buscar($pistaId);
        if ($pista === null) {
            throw new ReservaException('Esa pista no existe.');
        }
        if (Calendario::fechaValida($fecha) === null) {
            throw new ReservaException(sprintf('Solo se puede reservar de hoy a dentro de %d días.', Calendario::DIAS - 1));
        }
        if (!in_array($hora, Calendario::horas(), true)) {
            throw new ReservaException(sprintf('Las pistas se reservan por horas, de %d:00 a %d:00.',
                Calendario::APERTURA, Calendario::CIERRE));
        }
        if (Calendario::yaEmpezada($fecha, $hora)) {
            throw new ReservaException('Esa hora ya ha pasado.');
        }
        if (!$usuario->esAdmin()
            && ReservaRepositorio::contarDelDia($usuario->id, $fecha) >= self::MAX_RESERVAS_DIA) {
            throw new ReservaException(sprintf('No puedes tener más de %d reservas el mismo día.', self::MAX_RESERVAS_DIA));
        }
        // ¿y si la pista ya está cogida? No se pregunta antes: se intenta el INSERT y, si el UNIQUE lo rechaza
        // (error 1062), el repositorio lanza la ReservaException. Así no falla ni con dos peticiones a la vez
        $id = ReservaRepositorio::reservar($pista->id, $usuario->id, $fecha, $hora);
        return new Reserva($id, $pista->id, $usuario->id, $fecha, $hora, $pista->nombre, $usuario->nombre, $pista->precioHora);
    }

    // public static function cancelar(Usuario $usuario, int $id): Reserva -> solo las propias (el administrador, todas) y si no han empezado
    public static function cancelar(Usuario $usuario, int $id): Reserva
    {
        $reserva = ReservaRepositorio::buscar($id);
        if ($reserva === null) {
            throw new ReservaException('Esa reserva no existe.');
        }
        if ($reserva->usuarioId !== $usuario->id && !$usuario->esAdmin()) {
            throw new ReservaException('Solo puedes cancelar tus propias reservas.');
        }
        if ($reserva->haEmpezado()) {
            throw new ReservaException('Esa reserva ya ha empezado o ya ha pasado: no se puede cancelar.');
        }
        // el DELETE vuelve a filtrar por el usuario (salvo para el administrador): nadie borra lo que no es suyo
        if (!ReservaRepositorio::cancelar($id, $usuario->esAdmin() ? null : $usuario->id)) {
            throw new ReservaException('Esa reserva no existe.');
        }
        return $reserva;
    }
}
