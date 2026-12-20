<?php
/*
 * Baio\CargadorOpiniones
 *  Un "DataLoader" mínimo: mientras GraphQL recorre la lista de platos, cada plato APUNTA su id (pedir);
 *  la primera vez que alguien necesita el resultado (obtener), se cargan las opiniones de TODOS los ids
 *  apuntados con una sola consulta. Así 20 platos no son 20 consultas, sino una.
 */
declare(strict_types=1);

namespace Baio;

final class CargadorOpiniones
{
    /** @var array<int, true> ids pendientes de cargar */
    private array $pendientes = [];

    /** @var array<int, list<array>> plato_id => opiniones ya cargadas */
    private array $cargadas = [];

    public function __construct(private readonly RepositorioPlatos $repositorio)
    {
    }

    public function pedir(int $platoId): void
    {
        if (!array_key_exists($platoId, $this->cargadas)) {
            $this->pendientes[$platoId] = true;
        }
    }

    public function obtener(int $platoId): array
    {
        if ($this->pendientes !== []) {                          // una consulta para todos los pendientes
            $this->cargadas += $this->repositorio->opinionesDeVarios(array_keys($this->pendientes));
            $this->pendientes = [];
        }
        return $this->cargadas[$platoId] ?? [];
    }
}
