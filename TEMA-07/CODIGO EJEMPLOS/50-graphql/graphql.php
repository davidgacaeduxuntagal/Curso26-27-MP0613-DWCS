<?php
/*
 * 50-graphql/graphql.php
 *  GRAPHQL: esquema, consultas, variables, alias y fragmentos, errores, mutaciones, introspección, REST frente
 *  a GraphQL, el problema N+1, límites de profundidad y GraphQL por HTTP, con la carta del Bar Baio.
 *  Clases y funciones: GraphQL\GraphQL::executeQuery, ExecutionResult::toArray, GraphQL\Utils\BuildSchema,
 *  GraphQL\Error\UserError, GraphQL\Deferred, GraphQL\Validator\Rules (QueryDepth, QueryComplexity,
 *  DisableIntrospection), Baio\EsquemaGraphQL
 *  Ejecutar: php graphql.php (mejor con el depurador). No usa la red: la base de datos es SQLite en memoria
 *  (09-comun-api/src/Baio/BaseDatos.php) y el último bloque arranca web/index.php con "php -S".
 *
 *  GraphQL (Facebook, 2015; hoy de la GraphQL Foundation) es un LENGUAJE DE CONSULTA para APIs. Hay un
 *  único punto de entrada (POST /graphql) y el CLIENTE escribe exactamente qué datos quiere, con sus
 *  relaciones, en una sola petición. El servidor publica un ESQUEMA con tipos (el contrato) y escribe
 *  "resolutores" que obtienen cada campo. En PHP se usa la librería webonyx/graphql-php (Composer).
 *
 *  Cómo trabajar este fichero:
 *   1. La librería webonyx/graphql-php está en 09-comun-api/vendor (si lo borras: composer install allí).
 *   2. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración; con F11
 *      en consultar() puedes llegar a los resolutores de 09-comun-api/src/Baio/EsquemaGraphQL.php.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/../09-comun-api/utilidades.php';

use Baio\ApiCarta;
use Baio\BaseDatos;
use Baio\EsquemaGraphQL;
use Baio\RepositorioPlatos;
use GraphQL\GraphQL;
use GraphQL\Type\Schema;
use GraphQL\Validator\DocumentValidator;
use GraphQL\Validator\Rules\DisableIntrospection;
use GraphQL\Validator\Rules\QueryComplexity;
use GraphQL\Validator\Rules\QueryDepth;

$repositorio = new RepositorioPlatos(BaseDatos::abrir());
$esquema = EsquemaGraphQL::crear($repositorio);

/** Ejecuta una consulta GraphQL y devuelve la respuesta como array (lo que se enviaría en JSON). */
function consultar(Schema $esquema, string $consulta, ?array $variables = null, array $contexto = [], ?array $reglas = null): array
{
    return GraphQL::executeQuery($esquema, $consulta, null, $contexto, $variables, null, null, $reglas)->toArray();
}

// ---------------------------------------------------------------------------------------------
// El esquema — Tipos, campos y argumentos en SDL
// ENLACE: https://graphql.org/learn/schema/
// ENUNCIADO EJEMPLO: el contrato de la API GraphQL de la carta (src/Baio/EsquemaGraphQL.php).
// NOTA: Query = lo que se puede LEER; Mutation = lo que se puede CAMBIAR. "String!" = no puede ser
//       null; "[Plato!]!" = una lista (no nula) de platos (no nulos). "input" = tipo para ARGUMENTOS.
// ---------------------------------------------------------------------------------------------
titulo('El esquema');
$tipos = array_keys(array_filter($esquema->getTypeMap(), fn($t, $nombre) => !str_starts_with($nombre, '__'), ARRAY_FILTER_USE_BOTH));
ver('tipos', $tipos);                                        // (ver salida)
ver('campos de Plato', array_keys($esquema->getType('Plato')->getFields())); // ['id', 'nombre', 'precio', 'vegetariano', 'alergenos', 'categoria', 'opiniones', 'puntuacionMedia']
ver('tipo de Query.platos', (string) $esquema->getQueryType()->getField('platos')->getType()); // "[Plato!]!"

// ---------------------------------------------------------------------------------------------
// La primera consulta — Pedir SOLO los campos que se van a usar
// ENLACE: https://graphql.org/learn/queries/
// ENUNCIADO EJEMPLO: el menú del día solo necesita nombre y precio de 3 platos.
// NOTA: la respuesta tiene LA MISMA FORMA que la consulta y va dentro de "data".
// ---------------------------------------------------------------------------------------------
titulo('Primera consulta');
$respuesta = consultar($esquema, '{ platos(limite: 3) { nombre precio } }');
ver('respuesta', $respuesta);                                          // (ver salida)
ver('JSON', json_encode($respuesta, JSON_UNESCAPED_UNICODE)); // (ver salida)

// ---------------------------------------------------------------------------------------------
// Argumentos y relaciones — Varios recursos en UNA petición
// ENLACE: https://graphql.org/learn/queries/#arguments
// ENUNCIADO EJEMPLO: la ficha del plato en la app: nombre, categoría y su última opinión.
// NOTA: en REST serían dos o tres peticiones (/platos/1, /platos/1/opiniones...). Aquí el cliente
//       "navega" las relaciones dentro de la consulta.
// ---------------------------------------------------------------------------------------------
titulo('Argumentos y relaciones');
$ficha = consultar($esquema, '{ plato(id: 1) { nombre categoria { nombre } puntuacionMedia opiniones(limite: 1) { autor texto } } }');
ver('ficha', json_encode($ficha['data'], JSON_UNESCAPED_UNICODE)); // (ver salida)
$vegetarianos = consultar($esquema, '{ platos(vegetariano: true, precioMax: 5.5) { nombre } }');
ver('vegetarianos <= 5,5 €', array_column($vegetarianos['data']['platos'], 'nombre')); // ['Tarta de Santiago', 'Filloas', 'Queixo con marmelo']

// ---------------------------------------------------------------------------------------------
// Variables — La consulta fija, los valores aparte
// ENLACE: https://graphql.org/learn/queries/#variables
// ENUNCIADO EJEMPLO: la app pide la ficha del plato que toca el usuario.
// NOTA: NUNCA construir la consulta concatenando lo que escribe el usuario (sería como la inyección
//       SQL). Se declara la variable con su tipo ($id: ID!) y se envía en "variables".
// ---------------------------------------------------------------------------------------------
titulo('Variables');
$consulta = 'query VerPlato($id: ID!) { plato(id: $id) { nombre precio } }';
ver('id 9', consultar($esquema, $consulta, ['id' => 9])['data']); // (ver salida)
$sinVariable = consultar($esquema, $consulta, []);
ver('sin la variable', $sinVariable['errors'][0]['message']); // "Variable "$id" of required type "ID!" was not provided."

// ---------------------------------------------------------------------------------------------
// Alias y fragmentos — Pedir dos veces el mismo campo y reutilizar trozos
// ENLACE: https://graphql.org/learn/queries/#fragments
// ENUNCIADO EJEMPLO: comparar el plato más barato y el más caro en la misma pantalla.
// NOTA: "barato:" es un alias (el nombre que tendrá en la respuesta); "...Resumen" inserta el fragmento.
// ---------------------------------------------------------------------------------------------
titulo('Alias y fragmentos');
$comparar = consultar($esquema, <<<'GRAPHQL'
    {
      barato: plato(id: 12) { ...Resumen }
      caro: plato(id: 9) { ...Resumen }
    }
    fragment Resumen on Plato { nombre precio }
    GRAPHQL);
ver('alias', json_encode($comparar['data'], JSON_UNESCAPED_UNICODE)); // "{"barato":{"nombre":"Filloas","precio":4.5},"caro":{"nombre":"Merluza á galega","precio":16}}"

// ---------------------------------------------------------------------------------------------
// Errores — Datos parciales y "errors" (casi siempre con HTTP 200)
// ENLACE: https://graphql.org/learn/validation/
// ENLACE: https://spec.graphql.org/October2021/#sec-Errors
// ENUNCIADO EJEMPLO: un campo mal escrito, un plato que no existe y una mutación sin permiso.
// NOTA: si la consulta no es válida, no se ejecuta nada (solo "errors"). Si falla un resolutor, ese
//       campo vale null y el resto de "data" llega igual (si el campo es no nulo, "!", el null "sube"
//       hasta el primer padre que admita null). UserError = mensaje para el cliente; otros errores
//       salen como "Internal server error" (sin detalles internos).
// ---------------------------------------------------------------------------------------------
titulo('Errores');
$malEscrito = consultar($esquema, '{ platos { nombr } }');
ver('campo mal escrito', $malEscrito['errors'][0]['message']); // "Cannot query field "nombr" on type "Plato". Did you mean "nombre"?"
ver('¿hay data?', array_key_exists('data', $malEscrito));    // false
$noExiste = consultar($esquema, '{ plato(id: 99) { nombre } }');
ver('plato 99', $noExiste);                                            // (ver salida)
$parcial = consultar($esquema, 'mutation { a: crearOpinion(platoId: 2, opinion: {autor: "Ana", puntuacion: 5, texto: "Boísimos"}) { id } b: cambiarPrecio(id: 2, precio: 7) { precio } }');
ver('data parcial', $parcial['data']);                                 // (ver salida)
ver('error', $parcial['errors'][0]['message']);              // "Sin permiso: hace falta un token de admin"

// ---------------------------------------------------------------------------------------------
// Mutaciones — Cambiar datos (con input y contexto de usuario)
// ENLACE: https://graphql.org/learn/queries/#mutations
// ENUNCIADO EJEMPLO: un cliente deja una opinión; María (admin) cambia un precio.
// NOTA: el usuario autenticado llega en el "contexto" (en la web, del token Bearer: web/index.php).
//       Tras cambiar, la mutación devuelve el objeto y el cliente elige qué campos ver.
// ---------------------------------------------------------------------------------------------
titulo('Mutaciones');
$opinar = 'mutation Opinar($plato: ID!, $o: OpinionNueva!) { crearOpinion(platoId: $plato, opinion: $o) { id autor puntuacion } }';
$nueva = consultar($esquema, $opinar, ['plato' => 2, 'o' => ['autor' => 'Esteban', 'puntuacion' => 4, 'texto' => 'Picaban moito']]);
ver('opinión creada', $nueva['data']['crearOpinion']);                 // (ver salida)
$mala = consultar($esquema, $opinar, ['plato' => 2, 'o' => ['autor' => 'Esteban', 'puntuacion' => '4', 'texto' => 'x']]);
ver('puntuación como texto', $mala['errors'][0]['message']); // "Variable "$o" got invalid value "4" at "o.puntuacion"; Int cannot represent non-integer value: "4""
$precio = consultar($esquema, 'mutation { cambiarPrecio(id: 2, precio: 6.5) { nombre precio } }', null, ['usuario' => ['sub' => 'maria', 'rol' => 'admin']]);
ver('con rol admin', $precio['data']);                                 // (ver salida)

// ---------------------------------------------------------------------------------------------
// Introspección — El esquema se puede consultar con GraphQL
// ENLACE: https://graphql.org/learn/introspection/
// ENUNCIADO EJEMPLO: las herramientas (GraphiQL, Postman) autocompletan gracias a esto.
// NOTA: muy útil al desarrollar; en producción muchas APIs la desactivan (DisableIntrospection) para no
//       regalar el mapa completo a un atacante.
// ---------------------------------------------------------------------------------------------
titulo('Introspección');
$tipo = consultar($esquema, '{ __type(name: "Opinion") { fields { name } } }');
ver('campos de Opinion', array_column($tipo['data']['__type']['fields'], 'name')); // ['id', 'autor', 'puntuacion', 'texto', 'fecha']
$reglas = [...DocumentValidator::allRules(), new DisableIntrospection(DisableIntrospection::ENABLED)];
$prohibida = consultar($esquema, '{ __schema { types { name } } }', null, [], $reglas);
ver('con DisableIntrospection', $prohibida['errors'][0]['message']); // "GraphQL introspection is not allowed, but the query contained __schema or __type"

// ---------------------------------------------------------------------------------------------
// REST frente a GraphQL — Peticiones y bytes para la misma pantalla
// ENLACE: https://graphql.org/learn/best-practices/
// ENUNCIADO EJEMPLO: la portada de la app: nombre y media de 5 platos con el autor de su última opinión.
// NOTA: con REST hay "under-fetching" (hacen falta 1 + 5 peticiones) y "over-fetching" (cada respuesta
//       trae campos que no se usan). Con GraphQL, una petición con lo justo. A cambio, la caché HTTP
//       (ETag, 304) es más difícil: todo va por POST a la misma URL.
// ---------------------------------------------------------------------------------------------
titulo('REST frente a GraphQL');
$rest = new ApiCarta(new RepositorioPlatos(BaseDatos::abrir()), 'clave', '');
$peticionesRest = 0;
$bytesRest = 0;
$lista = pedir($rest, 'GET', '/platos?por_pagina=5');
$peticionesRest++;
$bytesRest += strlen($lista->cuerpo);
foreach ($lista->datos()['datos'] as $plato) {
    $opiniones = pedir($rest, 'GET', "/platos/{$plato['id']}/opiniones");
    $peticionesRest++;
    $bytesRest += strlen($opiniones->cuerpo);
}
$graphql = consultar(EsquemaGraphQL::crear(new RepositorioPlatos(BaseDatos::abrir())), '{ platos(limite: 5) { nombre puntuacionMedia opiniones(limite: 1) { autor } } }');
ver('REST: peticiones y bytes', [$peticionesRest, $bytesRest]); // [6, 1893]
ver('GraphQL: peticiones y bytes', [1, strlen(json_encode($graphql, JSON_UNESCAPED_UNICODE))]); // [1, 403]

// ---------------------------------------------------------------------------------------------
// El problema N+1 — Una consulta SQL por cada elemento de la lista
// ENLACE: https://github.com/graphql/dataloader
// ENUNCIADO EJEMPLO: la misma portada, pero con los 13 platos.
// NOTA: el resolutor de "opiniones" se ejecuta UNA VEZ POR PLATO: 1 consulta para la lista + 13 (o
//       26, con dos campos que leen opiniones). La solución es cargar por lotes (Deferred + un
//       "DataLoader", src/Baio/CargadorOpiniones.php): se apuntan los ids y se piden todos juntos.
// ---------------------------------------------------------------------------------------------
titulo('N+1');
$portada = '{ platos(limite: 13) { nombre puntuacionMedia opiniones(limite: 1) { autor } } }';
foreach (['una consulta por plato' => false, 'por lotes' => true] as $etiqueta => $lotes) {
    $repo = new RepositorioPlatos(BaseDatos::abrir());
    $esquemaPrueba = EsquemaGraphQL::crear($repo, $lotes);
    $repo->consultas = 0;
    consultar($esquemaPrueba, $portada);
    ver("consultas SQL ($etiqueta)", $repo->consultas);      // 27
}

// ---------------------------------------------------------------------------------------------
// Proteger el servidor — Limitar profundidad y complejidad
// ENLACE: https://webonyx.github.io/graphql-php/security/
// ENUNCIADO EJEMPLO: alguien envía una consulta que anida categorías y platos sin fin.
// NOTA: el cliente decide la consulta... también uno malintencionado. QueryDepth rechaza las demasiado
//       profundas y QueryComplexity las que piden demasiados campos, ANTES de ejecutarlas.
//       (webonyx no cuenta el primer campo ni los del final: { a { b { c } } } tiene profundidad 1.)
// ---------------------------------------------------------------------------------------------
titulo('Profundidad');
$reglas = [...DocumentValidator::allRules(), new QueryDepth(4), new QueryComplexity(300)];
$normal = consultar($esquema, '{ categorias { nombre platos { nombre } } }', null, [], $reglas);
ver('consulta normal', isset($normal['data']));              // true
$abusiva = '{ categorias { platos { categoria { platos { categoria { platos { categoria { platos { nombre } } } } } } } } }';
$rechazada = consultar($esquema, $abusiva, null, [], $reglas);
ver('consulta abusiva', $rechazada['errors'][0]['message']); // "Max query depth should be 4 but got 7."

// ---------------------------------------------------------------------------------------------
// GraphQL por HTTP — POST /graphql con {"query", "variables"}
// ENLACE: https://graphql.org/learn/serving-over-http/
// ENUNCIADO EJEMPLO: la aplicación web/index.php, arrancada aquí en segundo plano.
// NOTA: siempre la misma URL y siempre POST con JSON. La respuesta suele ser 200 aunque traiga
//       "errors": el cliente debe mirar el cuerpo, no solo el código.
// ---------------------------------------------------------------------------------------------
titulo('Por HTTP');
@unlink(rutaDatos('graphql-http.sqlite'));                            // empezar con la carta de siempre
$servidor = servidorLocal(__DIR__ . '/web', 'index.php', ['BAIO_BD' => rutaDatos('graphql-http.sqlite')]);
function graphqlHttp(string $url, string $consulta, array $variables = []): array
{
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_POSTFIELDS => json_encode(['query' => $consulta, 'variables' => (object) $variables]),
    ]);
    $cuerpo = curl_exec($curl);
    return [curl_getinfo($curl, CURLINFO_RESPONSE_CODE), json_decode($cuerpo, true)];
}
[$estado, $datos] = graphqlHttp("$servidor/graphql", 'query($id: ID!) { plato(id: $id) { nombre precio } }', ['id' => 5]);
ver('estado', $estado);                                      // 200
ver('data', $datos['data']);                                           // (ver salida)
[$estado, $datos] = graphqlHttp("$servidor/graphql", '{ platos { nombr } }');
ver('error de consulta: estado', $estado);                   // 200
