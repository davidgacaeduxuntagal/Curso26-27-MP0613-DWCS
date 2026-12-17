<?php
/*
 * Baio\ApiCarta
 *  La API REST de la carta del Bar Baio, completa. La usan los ejemplos (llamando a despachar() con una
 *  Peticion creada a mano, sin servidor) para comparar REST con GraphQL y gRPC (50-graphql, 54-elegir-estilo).
 *
 *  Recursos y rutas (todas bajo $prefijo, por ejemplo '/v1'):
 *    GET    /                         índice de la API con enlaces
 *    GET    /categorias               lista de categorías
 *    GET    /platos                   lista filtrada, ordenada y paginada (?categoria=&vegetariano=&precio_max=
 *                                     &q=&sin=&orden=-precio,nombre&pagina=&por_pagina=&campos=id,nombre)
 *    POST   /platos                   crear (rol admin)                     -> 201 + Location
 *    GET    /platos/{id}              un plato (ETag; If-None-Match -> 304)
 *    PUT    /platos/{id}              sustituir entero (admin; If-Match -> 412 si ha cambiado)
 *    PATCH  /platos/{id}              cambiar algunos campos (admin o sala; JSON Merge Patch)
 *    DELETE /platos/{id}              borrar (admin)                        -> 204
 *    GET    /platos/{id}/opiniones    opiniones del plato
 *    POST   /platos/{id}/opiniones    añadir una opinión (público)          -> 201
 *    POST   /auth/token               usuario y clave -> token JWT (Bearer)
 */
declare(strict_types=1);

namespace Baio;

use Api\ErrorHttp;
use Api\Jwt;
use Api\Peticion;
use Api\Respuesta;
use Api\Router;

final class ApiCarta
{
    public const POR_PAGINA = 5;
    public const MAX_POR_PAGINA = 50;

    /**
     * @param string   $claveJwt  clave secreta para firmar los tokens (en un proyecto real, fuera del código)
     * @param string   $prefijo   parte fija de las rutas ('/v1' para versionar la API)
     * @param int|null $instante  "ahora" fijo (para que los ejemplos den siempre lo mismo); null = la hora real
     */
    public function __construct(
        private readonly RepositorioPlatos $repositorio,
        private readonly string $claveJwt,
        private readonly string $prefijo = '',
        private readonly ?int $instante = null,
    ) {
    }

    /** El router con todas las rutas de la API. */
    public function router(): Router
    {
        $p = $this->prefijo;
        $router = new Router();
        $router->get("$p/", [$this, 'indice'])
            ->get("$p/categorias", fn() => ['datos' => $this->repositorio->categorias()])
            ->get("$p/platos", [$this, 'listarPlatos'])
            ->post("$p/platos", [$this, 'crearPlato'])
            ->get("$p/platos/{id:\d+}", [$this, 'verPlato'])
            ->put("$p/platos/{id:\d+}", [$this, 'sustituirPlato'])
            ->patch("$p/platos/{id:\d+}", [$this, 'modificarPlato'])
            ->delete("$p/platos/{id:\d+}", [$this, 'borrarPlato'])
            ->get("$p/platos/{id:\d+}/opiniones", [$this, 'listarOpiniones'])
            ->post("$p/platos/{id:\d+}/opiniones", [$this, 'crearOpinion'])
            ->post("$p/auth/token", [$this, 'crearToken']);
        return $router;
    }

    /** Atajo: crea el router y atiende la petición. */
    public function despachar(Peticion $peticion): Respuesta
    {
        return $this->router()->despachar($peticion);
    }

    // ---- acciones -----------------------------------------------------------------------------------

    public function indice(Peticion $peticion): array
    {
        $p = $this->prefijo;
        return [
            'nombre' => 'API de la carta del Bar Baio',
            'version' => '1.0',
            '_links' => [
                'self' => ['href' => "$p/"],
                'categorias' => ['href' => "$p/categorias"],
                'platos' => ['href' => "$p/platos{?categoria,vegetariano,precio_max,q,sin,orden,pagina,por_pagina,campos}", 'templated' => true],
                'token' => ['href' => "$p/auth/token", 'method' => 'POST'],
            ],
        ];
    }

    public function listarPlatos(Peticion $peticion): Respuesta
    {
        $errores = [];
        $filtros = $this->filtros($peticion, $errores);
        $orden = $this->orden($peticion->consulta('orden') ?? 'id', $errores);
        $pagina = $this->entero($peticion, 'pagina', 1, 1, 10000, $errores);
        $porPagina = $this->entero($peticion, 'por_pagina', self::POR_PAGINA, 1, self::MAX_POR_PAGINA, $errores);
        $campos = $this->campos($peticion->consulta('campos'), $errores);
        if ($errores !== []) {
            throw new ErrorHttp(400, 'Parámetros no válidos', 'Revisa los parámetros de la consulta', ['errores' => $errores]);
        }

        $total = $this->repositorio->contar($filtros);
        $paginas = max(1, (int) ceil($total / $porPagina));
        $platos = $this->repositorio->listar($filtros, $orden, $porPagina, ($pagina - 1) * $porPagina);
        $datos = array_map(fn(array $plato) => $this->recortar($this->conEnlaces($plato), $campos), $platos);

        $enlaces = $this->enlacesPaginacion($peticion, $pagina, $paginas);
        $cuerpo = [
            'datos' => $datos,
            'meta' => ['pagina' => $pagina, 'por_pagina' => $porPagina, 'total' => $total, 'paginas' => $paginas],
            '_links' => array_map(fn(string $url) => ['href' => $url], $enlaces),
        ];
        $link = implode(', ', array_map(fn(string $rel, string $url) => "<$url>; rel=\"$rel\"", array_keys($enlaces), $enlaces));
        return Respuesta::json($cuerpo, 200, ['Link' => $link, 'X-Total-Count' => (string) $total]);
    }

    public function verPlato(Peticion $peticion): Respuesta
    {
        $plato = $this->platoOError((int) $peticion->parametros['id']);
        $etiqueta = self::etag($plato);
        // Petición condicional: si el cliente ya tiene esta versión, 304 sin cuerpo (ahorra transferencia)
        if ($this->coincide($peticion->cabecera('If-None-Match'), $etiqueta)) {
            return Respuesta::vacia(304, ['ETag' => $etiqueta, 'Cache-Control' => 'no-cache']);
        }
        return Respuesta::json($this->conEnlaces($plato), 200, ['ETag' => $etiqueta, 'Cache-Control' => 'no-cache']);
    }

    public function crearPlato(Peticion $peticion): Respuesta
    {
        $this->exigirRol($peticion, 'admin');
        [$limpios, $errores] = ValidadorPlato::validar($peticion->json(), $this->repositorio->categorias());
        if ($errores !== []) {
            throw new ErrorHttp(422, 'Datos no válidos', 'Revisa los campos marcados', ['errores' => $errores]);
        }
        $this->nombreLibre($limpios['nombre']);
        $id = $this->repositorio->crear($limpios, $this->fecha());
        $plato = $this->repositorio->buscar($id);
        return Respuesta::json($this->conEnlaces($plato), 201, [
            'Location' => "{$this->prefijo}/platos/$id",
            'ETag' => self::etag($plato),
        ]);
    }

    public function sustituirPlato(Peticion $peticion): Respuesta
    {
        $this->exigirRol($peticion, 'admin');
        return $this->guardarCambios($peticion, false);
    }

    public function modificarPlato(Peticion $peticion): Respuesta
    {
        $this->exigirRol($peticion, 'admin', 'sala');
        return $this->guardarCambios($peticion, true);
    }

    public function borrarPlato(Peticion $peticion): Respuesta
    {
        $this->exigirRol($peticion, 'admin');
        $id = (int) $peticion->parametros['id'];
        if (!$this->repositorio->borrar($id)) {
            throw new ErrorHttp(404, 'No encontrado', "No existe el plato $id");
        }
        return Respuesta::vacia(204);
    }

    public function listarOpiniones(Peticion $peticion): array
    {
        $id = (int) $peticion->parametros['id'];
        $this->platoOError($id);
        return ['datos' => $this->repositorio->opiniones($id)];
    }

    public function crearOpinion(Peticion $peticion): Respuesta
    {
        $id = (int) $peticion->parametros['id'];
        $this->platoOError($id);
        $datos = $peticion->json();
        $errores = [];
        $autor = is_string($datos['autor'] ?? null) ? trim($datos['autor']) : '';
        if (mb_strlen($autor) < 2 || mb_strlen($autor) > 40) {
            $errores['autor'] = 'Obligatorio: de 2 a 40 caracteres';
        }
        $puntuacion = $datos['puntuacion'] ?? null;
        if (!is_int($puntuacion) || $puntuacion < 1 || $puntuacion > 5) {
            $errores['puntuacion'] = 'Obligatoria: un número entero de 1 a 5';
        }
        $texto = is_string($datos['texto'] ?? null) ? trim($datos['texto']) : '';
        if ($texto === '' || mb_strlen($texto) > 500) {
            $errores['texto'] = 'Obligatorio: como mucho 500 caracteres';
        }
        if ($errores !== []) {
            throw new ErrorHttp(422, 'Datos no válidos', 'Revisa los campos marcados', ['errores' => $errores]);
        }
        $nuevo = $this->repositorio->crearOpinion($id, $autor, $puntuacion, $texto, substr($this->fecha(), 0, 10));
        $opinion = ['id' => $nuevo, 'autor' => $autor, 'puntuacion' => $puntuacion, 'texto' => $texto];
        return Respuesta::json($opinion, 201, ['Location' => "{$this->prefijo}/platos/$id/opiniones/$nuevo"]);
    }

    public function crearToken(Peticion $peticion): array
    {
        $datos = $peticion->json();
        $usuario = $datos['usuario'] ?? null;
        $clave = $datos['clave'] ?? null;
        $rol = is_string($usuario) && is_string($clave) ? $this->repositorio->comprobarUsuario($usuario, $clave) : null;
        if ($rol === null) {
            throw new ErrorHttp(401, 'Credenciales incorrectas', 'Usuario o contraseña no válidos');
        }
        $token = Jwt::crear(['sub' => $usuario, 'rol' => $rol], $this->claveJwt, 3600, $this->instante);
        return ['token_type' => 'Bearer', 'access_token' => $token, 'expires_in' => 3600];
    }

    // ---- ayudantes ----------------------------------------------------------------------------------

    /** ETag "fuerte": huella del contenido. Cambia en cuanto cambia cualquier dato del plato. */
    public static function etag(array $plato): string
    {
        return '"' . substr(sha1(json_encode($plato)), 0, 16) . '"';
    }

    /**
     * Comprueba el token Bearer y el rol. 401 si no hay token o no es válido ("¿quién eres?");
     * 403 si el usuario no tiene permiso ("sé quién eres, pero no puedes").
     */
    public function exigirRol(Peticion $peticion, string ...$roles): array
    {
        $autorizacion = $peticion->cabecera('Authorization') ?? '';
        if (!preg_match('/^Bearer\s+(\S+)$/i', $autorizacion, $m)) {
            throw new ErrorHttp(401, 'Falta autenticación', 'Envía la cabecera Authorization: Bearer <token>', [], ['WWW-Authenticate' => 'Bearer realm="baio"']);
        }
        $usuario = Jwt::verificar($m[1], $this->claveJwt, $this->instante);
        if (!in_array($usuario['rol'] ?? '', $roles, true)) {
            throw new ErrorHttp(403, 'Sin permiso', 'Tu rol no permite esta operación');
        }
        $peticion->atributos['usuario'] = $usuario;
        return $usuario;
    }

    /** PUT (entero) y PATCH (parcial) comparten casi todo: condición If-Match, validación y guardado. */
    private function guardarCambios(Peticion $peticion, bool $parcial): Respuesta
    {
        $id = (int) $peticion->parametros['id'];
        $actual = $this->platoOError($id);
        $condicion = $peticion->cabecera('If-Match');
        if ($condicion !== null && !$this->coincide($condicion, self::etag($actual))) {
            throw new ErrorHttp(412, 'El plato ha cambiado', 'Otra persona lo modificó después de que lo leyeras: vuelve a pedirlo', [], ['ETag' => self::etag($actual)]);
        }
        [$limpios, $errores] = ValidadorPlato::validar($peticion->json(), $this->repositorio->categorias(), $parcial);
        if ($errores !== []) {
            throw new ErrorHttp(422, 'Datos no válidos', 'Revisa los campos marcados', ['errores' => $errores]);
        }
        if (isset($limpios['nombre']) && $limpios['nombre'] !== $actual['nombre']) {
            $this->nombreLibre($limpios['nombre']);
        }
        $this->repositorio->modificar($id, $limpios, $this->fecha());
        $plato = $this->repositorio->buscar($id);
        return Respuesta::json($this->conEnlaces($plato), 200, ['ETag' => self::etag($plato)]);
    }

    private function platoOError(int $id): array
    {
        return $this->repositorio->buscar($id) ?? throw new ErrorHttp(404, 'No encontrado', "No existe el plato $id");
    }

    private function nombreLibre(string $nombre): void
    {
        foreach ($this->repositorio->listar(['buscar' => $nombre], [], 100) as $plato) {
            if (mb_strtolower($plato['nombre']) === mb_strtolower($nombre)) {
                throw new ErrorHttp(409, 'Conflicto', "Ya existe un plato llamado «{$plato['nombre']}»", ['existente' => "{$this->prefijo}/platos/{$plato['id']}"]);
            }
        }
    }

    /** ¿El valor de If-None-Match / If-Match incluye esta etiqueta? (puede ser una lista o "*"). */
    private function coincide(?string $cabecera, string $etiqueta): bool
    {
        if ($cabecera === null) {
            return false;
        }
        $lista = array_map(fn(string $e) => preg_replace('#^W/#', '', trim($e)), explode(',', $cabecera));
        return in_array('*', $lista, true) || in_array($etiqueta, $lista, true);
    }

    private function conEnlaces(array $plato): array
    {
        $url = "{$this->prefijo}/platos/{$plato['id']}";
        return $plato + ['_links' => ['self' => ['href' => $url], 'opiniones' => ['href' => "$url/opiniones"]]];
    }

    /** Filtros de la consulta, validados. */
    private function filtros(Peticion $peticion, array &$errores): array
    {
        $filtros = [];
        $categoria = $peticion->consulta('categoria');
        if ($categoria !== null) {
            if (!in_array($categoria, $this->repositorio->categorias(), true)) {
                $errores['categoria'] = 'Categoría desconocida';
            }
            $filtros['categoria'] = $categoria;
        }
        $vegetariano = $peticion->consulta('vegetariano');
        if ($vegetariano !== null) {
            $valor = filter_var($vegetariano, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
            $valor === null ? $errores['vegetariano'] = 'Debe ser true o false' : $filtros['vegetariano'] = $valor;
        }
        $precioMax = $peticion->consulta('precio_max');
        if ($precioMax !== null) {
            $valor = filter_var($precioMax, FILTER_VALIDATE_FLOAT);
            $valor === false || $valor <= 0 ? $errores['precio_max'] = 'Debe ser un número positivo' : $filtros['precioMax'] = $valor;
        }
        $texto = $peticion->consulta('q');
        if ($texto !== null && trim($texto) !== '') {
            $filtros['buscar'] = trim($texto);
        }
        $sin = $peticion->consulta('sin');
        if ($sin !== null) {
            in_array($sin, BaseDatos::ALERGENOS, true) ? $filtros['sinAlergeno'] = $sin : $errores['sin'] = 'Alérgeno desconocido';
        }
        foreach ($peticion->consulta as $nombre => $valor) {
            if (!is_string($valor)) {                               // ?pagina[]=1 llega como array
                $errores[$nombre] = 'Debe ser un único valor';
            }
        }
        return $filtros;
    }

    /** "-precio,nombre" -> [['precio','DESC'], ['nombre','ASC']] (solo campos de la lista blanca). */
    private function orden(string $texto, array &$errores): array
    {
        $orden = [];
        foreach (explode(',', $texto) as $parte) {
            $sentido = str_starts_with($parte, '-') ? 'DESC' : 'ASC';
            $campo = ltrim($parte, '-+');
            if (!array_key_exists($campo, RepositorioPlatos::ORDENABLES)) {
                $errores['orden'] = 'Se puede ordenar por: ' . implode(', ', array_keys(RepositorioPlatos::ORDENABLES));
                return [];
            }
            $orden[] = [$campo, $sentido];
        }
        return $orden;
    }

    private function entero(Peticion $peticion, string $nombre, int $porDefecto, int $min, int $max, array &$errores): int
    {
        $texto = $peticion->consulta($nombre);
        if ($texto === null) {
            return $porDefecto;
        }
        $valor = filter_var($texto, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
        if ($valor === false) {
            $errores[$nombre] = "Debe ser un entero entre $min y $max";
            return $porDefecto;
        }
        return $valor;
    }

    /** ?campos=id,nombre,precio -> solo esos campos en la respuesta (null = todos). */
    private function campos(?string $texto, array &$errores): ?array
    {
        if ($texto === null) {
            return null;
        }
        $permitidos = ['id', 'nombre', 'categoria', 'precio', 'vegetariano', 'alergenos', 'version', 'actualizado', '_links'];
        $campos = array_map('trim', explode(',', $texto));
        $desconocidos = array_diff($campos, $permitidos);
        if ($desconocidos !== []) {
            $errores['campos'] = 'Campos desconocidos: ' . implode(', ', $desconocidos);
        }
        return $campos;
    }

    private function recortar(array $plato, ?array $campos): array
    {
        return $campos === null ? $plato : array_intersect_key($plato, array_flip($campos));
    }

    /** Enlaces first/prev/self/next/last conservando los demás parámetros de la consulta. */
    private function enlacesPaginacion(Peticion $peticion, int $pagina, int $paginas): array
    {
        $url = fn(int $n): string => $peticion->ruta . '?' . http_build_query(['pagina' => $n] + $peticion->consulta);
        $enlaces = ['self' => $url($pagina), 'first' => $url(1)];
        if ($pagina > 1) {
            $enlaces['prev'] = $url(min($pagina - 1, $paginas));
        }
        if ($pagina < $paginas) {
            $enlaces['next'] = $url($pagina + 1);
        }
        $enlaces['last'] = $url($paginas);
        return $enlaces;
    }

    private function fecha(): string
    {
        return date('c', $this->instante ?? time());
    }
}
