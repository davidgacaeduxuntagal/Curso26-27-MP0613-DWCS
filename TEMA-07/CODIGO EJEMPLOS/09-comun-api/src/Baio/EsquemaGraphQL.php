<?php
/*
 * Baio\EsquemaGraphQL
 *  La carta del Bar Baio como API GraphQL, con la librería webonyx/graphql-php (composer).
 *  Se escribe primero el ESQUEMA en SDL (el lenguaje de esquemas de GraphQL: tipos, campos y
 *  argumentos) y después los RESOLUTORES: la función que obtiene cada campo que no sale "solo" del array.
 *  Lo usan 50-graphql/graphql.php y la aplicación 50-graphql/web.
 *
 *  $lotes = true carga las opiniones de todos los platos en una sola consulta (GraphQL\Deferred, la
 *  idea de DataLoader); con false se ve el problema "N+1": una consulta por cada plato.
 */
declare(strict_types=1);

namespace Baio;

use GraphQL\Deferred;
use GraphQL\Error\UserError;
use GraphQL\Type\Definition\ResolveInfo;
use GraphQL\Type\Schema;
use GraphQL\Utils\BuildSchema;

final class EsquemaGraphQL
{
    public const SDL = <<<'GRAPHQL'
        "La carta del Bar Baio"
        type Query {
          "Platos de la carta (filtrados)"
          platos(categoria: String, vegetariano: Boolean, precioMax: Float, limite: Int = 20): [Plato!]!
          "Un plato por su id (null si no existe)"
          plato(id: ID!): Plato
          categorias: [Categoria!]!
        }

        type Mutation {
          "Añade una opinión a un plato (público)"
          crearOpinion(platoId: ID!, opinion: OpinionNueva!): Opinion!
          "Cambia el precio de un plato (solo admin). null si no se puede"
          cambiarPrecio(id: ID!, precio: Float!): Plato
        }

        type Plato {
          id: ID!
          nombre: String!
          precio: Float!
          vegetariano: Boolean!
          alergenos: [Alergeno!]!
          categoria: Categoria!
          "Las opiniones, de la más reciente a la más antigua"
          opiniones(limite: Int): [Opinion!]!
          "Media de las puntuaciones (null si no hay opiniones)"
          puntuacionMedia: Float
        }

        type Categoria {
          nombre: String!
          platos: [Plato!]!
        }

        type Opinion {
          id: ID!
          autor: String!
          puntuacion: Int!
          texto: String!
          fecha: String!
        }

        input OpinionNueva {
          autor: String!
          puntuacion: Int!
          texto: String!
        }

        enum Alergeno {
          gluten crustaceos huevo pescado cacahuetes soja leche
          frutos_cascara apio mostaza sesamo sulfitos altramuces moluscos
        }
        GRAPHQL;

    public static function crear(RepositorioPlatos $repositorio, bool $lotes = true): Schema
    {
        $cargador = new CargadorOpiniones($repositorio);

        // Opiniones de un plato, pasadas por $calcular: una consulta por plato (N+1) o, por lotes, se
        // apunta el plato y se devuelve un Deferred ("ya te lo daré"): GraphQL lo resuelve al final
        $opinionesDe = function (array $plato, callable $calcular) use ($repositorio, $cargador, $lotes): mixed {
            if (!$lotes) {
                return $calcular($repositorio->opiniones($plato['id']));
            }
            $cargador->pedir($plato['id']);
            return new Deferred(fn() => $calcular($cargador->obtener($plato['id'])));
        };

        // Resolutores: tipo => campo => function ($valorPadre, $argumentos, $contexto, ResolveInfo $info)
        // Los campos que no aparecen aquí se leen del array del padre con el mismo nombre (id, nombre...).
        $resolutores = [
            'Query' => [
                'platos' => function ($raiz, array $args) use ($repositorio): array {
                    $filtros = array_filter([
                        'categoria' => $args['categoria'] ?? null,
                        'vegetariano' => $args['vegetariano'] ?? null,
                        'precioMax' => $args['precioMax'] ?? null,
                    ], fn($v) => $v !== null);
                    $limite = max(1, min(50, $args['limite']));      // nunca más de 50 (protege al servidor)
                    return $repositorio->listar($filtros, [], $limite);
                },
                'plato' => fn($raiz, array $args) => $repositorio->buscar((int) $args['id']),
                'categorias' => fn() => array_map(fn(string $c) => ['nombre' => $c], $repositorio->categorias()),
            ],
            'Mutation' => [
                'crearOpinion' => function ($raiz, array $args) use ($repositorio): array {
                    $id = (int) $args['platoId'];
                    $o = $args['opinion'];
                    if ($repositorio->buscar($id) === null) {
                        throw new UserError("No existe el plato $id");
                    }
                    if ($o['puntuacion'] < 1 || $o['puntuacion'] > 5 || trim($o['autor']) === '' || trim($o['texto']) === '') {
                        throw new UserError('La puntuación va de 1 a 5 y el autor y el texto son obligatorios');
                    }
                    $nuevo = $repositorio->crearOpinion($id, trim($o['autor']), $o['puntuacion'], trim($o['texto']));
                    return ['id' => $nuevo, 'fecha' => '2026-10-23'] + $o;
                },
                'cambiarPrecio' => function ($raiz, array $args, array $contexto) use ($repositorio): array {
                    if (($contexto['usuario']['rol'] ?? '') !== 'admin') {
                        throw new UserError('Sin permiso: hace falta un token de admin');
                    }
                    if ($args['precio'] <= 0 || $args['precio'] > 100) {
                        throw new UserError('El precio debe estar entre 0,01 y 100');
                    }
                    if (!$repositorio->modificar((int) $args['id'], ['precio' => $args['precio']])) {
                        throw new UserError("No existe el plato {$args['id']}");
                    }
                    return $repositorio->buscar((int) $args['id']);
                },
            ],
            'Plato' => [
                'categoria' => fn(array $plato) => ['nombre' => $plato['categoria']],
                'opiniones' => fn(array $plato, array $args) => $opinionesDe($plato, function (array $opiniones) use ($args): array {
                    $opiniones = array_reverse($opiniones);
                    return isset($args['limite']) ? array_slice($opiniones, 0, max(0, $args['limite'])) : $opiniones;
                }),
                'puntuacionMedia' => fn(array $plato) => $opinionesDe($plato, function (array $opiniones): ?float {
                    return $opiniones === [] ? null : round(array_sum(array_column($opiniones, 'puntuacion')) / count($opiniones), 2);
                }),
            ],
            'Categoria' => [
                'platos' => fn(array $categoria) => $repositorio->listar(['categoria' => $categoria['nombre']]),
            ],
        ];

        // BuildSchema crea los tipos a partir del SDL; el "decorador" engancha los resolutores de cada tipo
        return BuildSchema::build(self::SDL, function (array $config) use ($resolutores): array {
            $tipo = $config['name'];
            if (isset($resolutores[$tipo])) {
                $config['resolveField'] = function ($padre, array $args, $contexto, ResolveInfo $info) use ($resolutores, $tipo) {
                    $resolutor = $resolutores[$tipo][$info->fieldName] ?? null;
                    if ($resolutor !== null) {
                        return $resolutor($padre, $args, $contexto ?? [], $info);
                    }
                    return is_array($padre) ? ($padre[$info->fieldName] ?? null) : null;
                };
            }
            return $config;
        });
    }
}
