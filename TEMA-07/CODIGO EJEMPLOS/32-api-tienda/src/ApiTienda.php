<?php
/*
 * Tienda\ApiTienda
 *  La API REST de la tienda sobre la base de datos "proyecto". Ofrece lo mismo que el servicio SOAP de la
 *  tienda (getPVP, getStock, getFamilias, getProductosFamilia) y además permite gestionar los productos y
 *  el stock. La usan public/index.php (el servidor de verdad) y los ejemplos 33 a 40, que la llaman "sin
 *  servidor" con pedir($api, 'GET', '/api/v1/productos/3').
 *
 *  Recursos y rutas (todas bajo $prefijo, '/api/v1'):
 *    GET    /                                 índice de la API con enlaces
 *    GET    /familias                         lista de familias                 (getFamilias)
 *    GET    /familias/{cod}                   una familia
 *    GET    /familias/{cod}/productos         productos de la familia, paginados (getProductosFamilia)
 *    GET    /productos                        lista filtrada, ordenada y paginada (?familia=&pvp_min=&pvp_max=
 *                                             &q=&orden=-pvp,nombre&pagina=&por_pagina=&campos=id,nombre)
 *    POST   /productos                        crear (rol admin)                  -> 201 + Location
 *    GET    /productos/{id}                   un producto con su pvp (ETag; If-None-Match -> 304)   (getPVP)
 *    PUT    /productos/{id}                   sustituirlo entero (admin; If-Match -> 412 si ha cambiado)
 *    PATCH  /productos/{id}                   cambiar algunos campos (admin o gestor; JSON Merge Patch)
 *    DELETE /productos/{id}                   borrar (admin)                     -> 204
 *    GET    /productos/{id}/stock             unidades en cada tienda (clave de API o token)
 *    GET    /productos/{id}/stock/{tienda}    unidades en una tienda (clave de API o token)   (getStock)
 *    PUT    /productos/{id}/stock/{tienda}    fijar las unidades (admin o gestor) -> 200, o 201 si no había fila
 *    GET    /tiendas  y  /tiendas/{id}        las tiendas
 *    POST   /auth/token                       usuario y contraseña -> token JWT (Bearer)
 *
 *  Quién puede hacer qué: leer el catálogo (familias, productos, precios, tiendas) es público; el stock
 *  solo lo ven las aplicaciones con clave de API (cabecera X-Api-Key) o los usuarios con token; los cambios
 *  exigen token: "admin" puede todo y el resto de usuarios (rol "gestor") cambian precios y stock.
 */
declare(strict_types=1);

namespace Tienda;

use Api\ErrorHttp;
use Api\Jwt;
use Api\Peticion;
use Api\Respuesta;
use Api\Router;

final class ApiTienda
{
    public const POR_PAGINA = 10;
    public const MAX_POR_PAGINA = 50;
    public const DURACION_TOKEN = 3600;
    public const MAX_UNIDADES = 100000;

    /** La tabla usuarios no tiene una columna de rol: aquí, "admin" es administrador y el resto, gestores. */
    private const ROLES = ['admin' => 'admin'];

    /** Campos de un producto que se pueden pedir con ?campos= en las listas. */
    private const CAMPOS_LISTA = ['id', 'nombre', 'nombre_corto', 'descripcion', 'pvp', 'familia', '_links'];

    /**
     * @param string                $claveJwt  clave secreta para firmar los tokens (de claves.php)
     * @param array<string, array>  $clavesApi huella sha256 de cada clave de API => datos del cliente
     * @param string                $prefijo   parte fija de las rutas ('/api/v1': la versión va en la URL)
     * @param int|null              $instante  "ahora" fijo (para que los ejemplos den siempre lo mismo); null = la hora real
     */
    public function __construct(
        private readonly RepositorioTienda $repositorio,
        private readonly string $claveJwt,
        private readonly array $clavesApi = [],
        private readonly string $prefijo = '/api/v1',
        private readonly ?int $instante = null,
    ) {
    }

    /** La API tal como la usa public/index.php: conexión, secretos de claves.php y prefijo /api/v1. */
    public static function crear(?int $instante = null): self
    {
        $claves = Conexion::claves();
        return new self(new RepositorioTienda(Conexion::abrir()), $claves['jwt'], $claves['claves_api'] ?? [], '/api/v1', $instante);
    }

    /** El router con todas las rutas de la API. */
    public function router(): Router
    {
        $p = $this->prefijo;
        return (new Router())
            ->get("$p/", [$this, 'indice'])
            ->get("$p/familias", [$this, 'listarFamilias'])
            ->get("$p/familias/{cod:[A-Za-z0-9]+}", [$this, 'verFamilia'])
            ->get("$p/familias/{cod:[A-Za-z0-9]+}/productos", [$this, 'productosDeFamilia'])
            ->get("$p/productos", [$this, 'listarProductos'])
            ->post("$p/productos", [$this, 'crearProducto'])
            ->get("$p/productos/{id:\d+}", [$this, 'verProducto'])
            ->put("$p/productos/{id:\d+}", [$this, 'sustituirProducto'])
            ->patch("$p/productos/{id:\d+}", [$this, 'modificarProducto'])
            ->delete("$p/productos/{id:\d+}", [$this, 'borrarProducto'])
            ->get("$p/productos/{id:\d+}/stock", [$this, 'verStock'])
            ->get("$p/productos/{id:\d+}/stock/{tienda:\d+}", [$this, 'verUnidades'])
            ->put("$p/productos/{id:\d+}/stock/{tienda:\d+}", [$this, 'fijarUnidades'])
            ->get("$p/tiendas", [$this, 'listarTiendas'])
            ->get("$p/tiendas/{id:\d+}", [$this, 'verTienda'])
            ->post("$p/auth/token", [$this, 'crearToken']);
    }

    /** Atajo: crea el router y atiende la petición. */
    public function despachar(Peticion $peticion): Respuesta
    {
        return $this->router()->despachar($peticion);
    }

    // ---- acciones: catálogo (público) ---------------------------------------------------------------

    public function indice(Peticion $peticion): array
    {
        $p = $this->prefijo;
        return [
            'nombre' => 'API REST de la tienda',
            'version' => '1.0',
            '_links' => [
                'self' => ['href' => "$p/"],
                'familias' => ['href' => "$p/familias"],
                'productos' => ['href' => "$p/productos{?familia,pvp_min,pvp_max,q,orden,pagina,por_pagina,campos}", 'templated' => true],
                'tiendas' => ['href' => "$p/tiendas"],
                'token' => ['href' => "$p/auth/token", 'method' => 'POST'],
            ],
        ];
    }

    public function listarFamilias(Peticion $peticion): Respuesta
    {
        $datos = array_map(fn(array $f) => $f + ['_links' => [
            'self' => ['href' => "{$this->prefijo}/familias/{$f['cod']}"],
            'productos' => ['href' => "{$this->prefijo}/familias/{$f['cod']}/productos"],
        ]], $this->repositorio->familias());
        // Las familias casi nunca cambian: se pueden guardar 10 minutos en cualquier caché
        return $this->condicional($peticion, ['datos' => $datos], 'public, max-age=600');
    }

    public function verFamilia(Peticion $peticion): Respuesta
    {
        $familia = $this->familiaOError($peticion->parametros['cod']);
        $cuerpo = $familia + [
            'productos' => $this->repositorio->contarProductos(['familia' => $familia['cod']]),
            '_links' => [
                'self' => ['href' => "{$this->prefijo}/familias/{$familia['cod']}"],
                'productos' => ['href' => "{$this->prefijo}/familias/{$familia['cod']}/productos"],
                'familias' => ['href' => "{$this->prefijo}/familias"],
            ],
        ];
        return $this->condicional($peticion, $cuerpo, 'public, max-age=600');
    }

    /** /familias/{cod}/productos = /productos?familia={cod}, pero con 404 si la familia no existe. */
    public function productosDeFamilia(Peticion $peticion): Respuesta
    {
        $familia = $this->familiaOError($peticion->parametros['cod']);
        return $this->listar($peticion, ['familia' => $familia['cod']]);
    }

    public function listarProductos(Peticion $peticion): Respuesta
    {
        return $this->listar($peticion, []);
    }

    public function verProducto(Peticion $peticion): Respuesta
    {
        $producto = $this->productoOError((int) $peticion->parametros['id']);
        // no-cache: el cliente puede guardar la copia, pero tiene que preguntar SIEMPRE (con If-None-Match)
        return $this->condicional($peticion, $this->conEnlaces($producto), 'no-cache');
    }

    public function listarTiendas(Peticion $peticion): array
    {
        $datos = array_map(fn(array $t) => $t + ['_links' => ['self' => ['href' => "{$this->prefijo}/tiendas/{$t['id']}"]]],
                           $this->repositorio->tiendas());
        return ['datos' => $datos];
    }

    public function verTienda(Peticion $peticion): array
    {
        $tienda = $this->tiendaOError((int) $peticion->parametros['id']);
        return $tienda + ['_links' => ['self' => ['href' => "{$this->prefijo}/tiendas/{$tienda['id']}"]]];
    }

    // ---- acciones: stock (clave de API o token) -----------------------------------------------------

    public function verStock(Peticion $peticion): Respuesta
    {
        $this->exigirLectorDeStock($peticion);
        $id = (int) $peticion->parametros['id'];
        $this->productoOError($id);
        $tiendas = array_map(fn(array $s) => $s + ['_links' => [
            'self' => ['href' => "{$this->prefijo}/productos/$id/stock/{$s['tienda']}"],
            'tienda' => ['href' => "{$this->prefijo}/tiendas/{$s['tienda']}"],
        ]], $this->repositorio->stock($id));
        $cuerpo = [
            'producto' => $id,
            'total' => array_sum(array_column($tiendas, 'unidades')),
            'tiendas' => $tiendas,
            '_links' => ['producto' => ['href' => "{$this->prefijo}/productos/$id"]],
        ];
        return $this->condicional($peticion, $cuerpo, 'private, no-cache');   // private: solo el cliente, no cachés compartidas
    }

    public function verUnidades(Peticion $peticion): array
    {
        $this->exigirLectorDeStock($peticion);
        [$id, $tienda] = $this->productoYTienda($peticion);
        return $this->stockDe($id, $tienda, $this->repositorio->unidades($id, $tienda));
    }

    /** PUT = "deja las unidades en este valor": repetirlo da lo mismo (idempotente). 201 si la fila no existía. */
    public function fijarUnidades(Peticion $peticion): Respuesta
    {
        $this->exigirRol($peticion, 'admin', 'gestor');
        [$id, $tienda] = $this->productoYTienda($peticion);
        $datos = $peticion->json();
        $unidades = $datos['unidades'] ?? null;
        $errores = [];
        if (!is_int($unidades) || $unidades < 0 || $unidades > self::MAX_UNIDADES) {
            $errores['unidades'] = 'Obligatorio: un número entero de 0 a ' . self::MAX_UNIDADES;
        }
        foreach (array_diff(array_keys($datos), ['unidades', 'producto', 'tienda']) as $desconocido) {
            $errores[$desconocido] = 'Campo desconocido';
        }
        if ($errores !== []) {
            throw new ErrorHttp(422, 'Datos no válidos', 'Revisa los campos marcados', ['errores' => $errores]);
        }
        $existia = $this->repositorio->fijarUnidades($id, $tienda, $unidades);
        $cuerpo = $this->stockDe($id, $tienda, $unidades);
        return $existia
            ? Respuesta::json($cuerpo)
            : Respuesta::json($cuerpo, 201, ['Location' => $cuerpo['_links']['self']['href']]);
    }

    // ---- acciones: gestión de productos (token) -----------------------------------------------------

    public function crearProducto(Peticion $peticion): Respuesta
    {
        $this->exigirRol($peticion, 'admin');
        [$limpios, $errores] = ValidadorProducto::validar($peticion->json(), $this->codigosFamilia());
        if ($errores !== []) {
            throw new ErrorHttp(422, 'Datos no válidos', 'Revisa los campos marcados', ['errores' => $errores]);
        }
        $this->nombreCortoLibre($limpios['nombre_corto']);
        $id = $this->repositorio->crearProducto($limpios);
        $producto = $this->conEnlaces($this->repositorio->producto($id));
        return Respuesta::json($producto, 201, [
            'Location' => "{$this->prefijo}/productos/$id",
            'ETag' => self::etag($producto),
        ]);
    }

    public function sustituirProducto(Peticion $peticion): Respuesta
    {
        $this->exigirRol($peticion, 'admin');
        return $this->guardarCambios($peticion, false);
    }

    public function modificarProducto(Peticion $peticion): Respuesta
    {
        $this->exigirRol($peticion, 'admin', 'gestor');
        return $this->guardarCambios($peticion, true);
    }

    public function borrarProducto(Peticion $peticion): Respuesta
    {
        $this->exigirRol($peticion, 'admin');
        $id = (int) $peticion->parametros['id'];
        if (!$this->repositorio->borrarProducto($id)) {
            throw new ErrorHttp(404, 'No encontrado', "No existe el producto $id");
        }
        return Respuesta::vacia(204);
    }

    /** POST /auth/token: cambia usuario y contraseña (una sola vez) por un token que caduca en una hora. */
    public function crearToken(Peticion $peticion): array
    {
        $datos = $peticion->json();
        $usuario = $datos['usuario'] ?? null;
        $clave = $datos['clave'] ?? null;
        if (!is_string($usuario) || !is_string($clave) || !$this->repositorio->comprobarUsuario($usuario, $clave)) {
            throw new ErrorHttp(401, 'Credenciales incorrectas', 'Usuario o contraseña no válidos', [], ['WWW-Authenticate' => 'Bearer realm="tienda"']);
        }
        $rol = self::ROLES[$usuario] ?? 'gestor';
        $token = Jwt::crear(['sub' => $usuario, 'rol' => $rol], $this->claveJwt, self::DURACION_TOKEN, $this->instante);
        return ['token_type' => 'Bearer', 'access_token' => $token, 'expires_in' => self::DURACION_TOKEN];
    }

    // ---- ayudantes públicos -------------------------------------------------------------------------

    /** ETag "fuerte": una huella del contenido. Cambia en cuanto cambia cualquier dato. */
    public static function etag(array $datos): string
    {
        return '"' . substr(sha1(json_encode($datos)), 0, 16) . '"';
    }

    /**
     * Comprueba el token Bearer y el rol. 401 si no hay token o no es válido ("¿quién eres?");
     * 403 si el usuario no tiene permiso ("sé quién eres, pero no puedes").
     */
    public function exigirRol(Peticion $peticion, string ...$roles): array
    {
        $usuario = $this->usuarioDelToken($peticion)
            ?? throw new ErrorHttp(401, 'Falta autenticación', 'Envía la cabecera Authorization: Bearer <token> (pídelo en POST /auth/token)', [], ['WWW-Authenticate' => 'Bearer realm="tienda"']);
        if (!in_array($usuario['rol'] ?? '', $roles, true)) {
            throw new ErrorHttp(403, 'Sin permiso', 'Tu rol (' . ($usuario['rol'] ?? '?') . ') no permite esta operación');
        }
        $peticion->atributos['usuario'] = $usuario;
        return $usuario;
    }

    /**
     * El cliente de la clave de API (X-Api-Key) o null. En claves.php se guarda la HUELLA sha256 de cada
     * clave, nunca la clave, y se compara con hash_equals (tarda lo mismo acierte o no: no da pistas).
     */
    public function clienteDeClave(?string $clave): ?array
    {
        if ($clave === null || $clave === '') {
            return null;
        }
        $huella = hash('sha256', $clave);
        foreach ($this->clavesApi as $guardada => $cliente) {
            if (hash_equals((string) $guardada, $huella)) {
                return $cliente;
            }
        }
        return null;
    }

    // ---- ayudantes privados -------------------------------------------------------------------------

    /** Los datos del token si hay "Authorization: Bearer ..." (401 si el token no vale); null si no hay. */
    private function usuarioDelToken(Peticion $peticion): ?array
    {
        $autorizacion = $peticion->cabecera('Authorization');
        if ($autorizacion === null) {
            return null;
        }
        if (!preg_match('/^Bearer\s+(\S+)$/i', $autorizacion, $m)) {
            throw new ErrorHttp(401, 'Falta autenticación', 'Formato: Authorization: Bearer <token>', [], ['WWW-Authenticate' => 'Bearer realm="tienda"']);
        }
        return Jwt::verificar($m[1], $this->claveJwt, $this->instante);
    }

    /** Para ver el stock: una clave de API válida o un token válido (de cualquier rol). */
    private function exigirLectorDeStock(Peticion $peticion): void
    {
        $clave = $peticion->cabecera('X-Api-Key');
        if ($clave !== null) {
            $peticion->atributos['cliente'] = $this->clienteDeClave($clave)
                ?? throw new ErrorHttp(401, 'Clave de API no válida', 'Revisa la cabecera X-Api-Key', [], ['WWW-Authenticate' => 'Bearer realm="tienda"']);
            return;
        }
        $peticion->atributos['usuario'] = $this->usuarioDelToken($peticion)
            ?? throw new ErrorHttp(401, 'Falta autenticación', 'El stock solo lo ven las aplicaciones con clave de API (X-Api-Key) o los usuarios con token', [], ['WWW-Authenticate' => 'Bearer realm="tienda"']);
    }

    /** La lista de productos (con o sin familia fija): filtros, orden, página y campos validados. */
    private function listar(Peticion $peticion, array $filtros): Respuesta
    {
        $errores = [];
        $filtros += $this->filtros($peticion, $errores);
        $orden = $this->orden($peticion->consulta('orden') ?? 'id', $errores);
        $pagina = $this->entero($peticion, 'pagina', 1, 1, 100000, $errores);
        $porPagina = $this->entero($peticion, 'por_pagina', self::POR_PAGINA, 1, self::MAX_POR_PAGINA, $errores);
        $campos = $this->campos($peticion->consulta('campos'), $errores);
        if ($errores !== []) {
            throw new ErrorHttp(400, 'Parámetros no válidos', 'Revisa los parámetros de la consulta', ['errores' => $errores]);
        }

        $total = $this->repositorio->contarProductos($filtros);
        $paginas = max(1, (int) ceil($total / $porPagina));
        $productos = $this->repositorio->productos($filtros, $orden, $porPagina, ($pagina - 1) * $porPagina);
        $datos = array_map(fn(array $p) => $this->recortar($this->conEnlaces($p), $campos), $productos);

        $enlaces = $this->enlacesPaginacion($peticion, $pagina, $paginas);
        $cuerpo = [
            'datos' => $datos,
            'meta' => ['pagina' => $pagina, 'por_pagina' => $porPagina, 'total' => $total, 'paginas' => $paginas],
            '_links' => array_map(fn(string $url) => ['href' => $url], $enlaces),
        ];
        $link = implode(', ', array_map(fn(string $rel, string $url) => "<$url>; rel=\"$rel\"", array_keys($enlaces), $enlaces));
        return Respuesta::json($cuerpo, 200, ['Link' => $link, 'X-Total-Count' => (string) $total]);
    }

    /**
     * GET condicional: calcula el ETag del cuerpo y, si el cliente ya tiene esa versión (If-None-Match),
     * responde 304 sin cuerpo (ahorra la transferencia).
     */
    private function condicional(Peticion $peticion, array $cuerpo, string $cacheControl): Respuesta
    {
        $etiqueta = self::etag($cuerpo);
        $cabeceras = ['ETag' => $etiqueta, 'Cache-Control' => $cacheControl];
        if ($this->coincide($peticion->cabecera('If-None-Match'), $etiqueta)) {
            return Respuesta::vacia(304, $cabeceras);
        }
        return Respuesta::json($cuerpo, 200, $cabeceras);
    }

    /** PUT (entero) y PATCH (parcial) comparten casi todo: condición If-Match, validación y guardado. */
    private function guardarCambios(Peticion $peticion, bool $parcial): Respuesta
    {
        $id = (int) $peticion->parametros['id'];
        $actual = $this->conEnlaces($this->productoOError($id));
        $condicion = $peticion->cabecera('If-Match');
        if ($condicion !== null && !$this->coincide($condicion, self::etag($actual))) {
            throw new ErrorHttp(412, 'El producto ha cambiado', 'Otra persona lo modificó después de que lo leyeras: vuelve a pedirlo', [], ['ETag' => self::etag($actual)]);
        }
        [$limpios, $errores] = ValidadorProducto::validar($peticion->json(), $this->codigosFamilia(), $parcial);
        if ($errores !== []) {
            throw new ErrorHttp(422, 'Datos no válidos', 'Revisa los campos marcados', ['errores' => $errores]);
        }
        if (!$parcial) {
            $limpios += ['descripcion' => null];                      // PUT: lo que no se envía no se conserva
        }
        if (isset($limpios['nombre_corto']) && $limpios['nombre_corto'] !== $actual['nombre_corto']) {
            $this->nombreCortoLibre($limpios['nombre_corto']);
        }
        $this->repositorio->modificarProducto($id, $limpios);
        $producto = $this->conEnlaces($this->repositorio->producto($id));
        return Respuesta::json($producto, 200, ['ETag' => self::etag($producto)]);
    }

    private function productoOError(int $id): array
    {
        return $this->repositorio->producto($id) ?? throw new ErrorHttp(404, 'No encontrado', "No existe el producto $id");
    }

    private function familiaOError(string $cod): array
    {
        return $this->repositorio->familia($cod) ?? throw new ErrorHttp(404, 'No encontrada', "No existe la familia $cod");
    }

    private function tiendaOError(int $id): array
    {
        return $this->repositorio->tienda($id) ?? throw new ErrorHttp(404, 'No encontrada', "No existe la tienda $id");
    }

    /** [id del producto, id de la tienda] de la ruta, con 404 si alguno no existe. */
    private function productoYTienda(Peticion $peticion): array
    {
        $id = (int) $peticion->parametros['id'];
        $tienda = (int) $peticion->parametros['tienda'];
        $this->productoOError($id);
        $this->tiendaOError($tienda);
        return [$id, $tienda];
    }

    private function stockDe(int $id, int $tienda, int $unidades): array
    {
        return ['producto' => $id, 'tienda' => $tienda, 'unidades' => $unidades, '_links' => [
            'self' => ['href' => "{$this->prefijo}/productos/$id/stock/$tienda"],
            'producto' => ['href' => "{$this->prefijo}/productos/$id"],
            'tienda' => ['href' => "{$this->prefijo}/tiendas/$tienda"],
        ]];
    }

    /** @return list<string> */
    private function codigosFamilia(): array
    {
        return array_column($this->repositorio->familias(), 'cod');
    }

    /** 409 Conflict si ya hay otro producto con ese nombre corto (la columna es UNIQUE). */
    private function nombreCortoLibre(string $nombreCorto): void
    {
        $otro = $this->repositorio->productoPorNombreCorto($nombreCorto);
        if ($otro !== null) {
            throw new ErrorHttp(409, 'Conflicto', "Ya existe un producto con el nombre corto $nombreCorto",
                ['existente' => "{$this->prefijo}/productos/{$otro['id']}"]);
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

    private function conEnlaces(array $producto): array
    {
        $url = "{$this->prefijo}/productos/{$producto['id']}";
        return $producto + ['_links' => [
            'self' => ['href' => $url],
            'familia' => ['href' => "{$this->prefijo}/familias/{$producto['familia']}"],
            'stock' => ['href' => "$url/stock"],
        ]];
    }

    /** Filtros de la consulta, validados. */
    private function filtros(Peticion $peticion, array &$errores): array
    {
        $filtros = [];
        foreach ($peticion->consulta as $nombre => $valor) {
            if (!is_string($valor)) {                                  // ?pagina[]=1 llega como array
                $errores[$nombre] = 'Debe ser un único valor';
            }
        }
        $familia = $peticion->consulta('familia');
        if ($familia !== null) {
            in_array($familia, $this->codigosFamilia(), true) ? $filtros['familia'] = $familia : $errores['familia'] = 'Familia desconocida';
        }
        foreach (['pvp_min' => 'pvpMin', 'pvp_max' => 'pvpMax'] as $parametro => $filtro) {
            $texto = $peticion->consulta($parametro);
            if ($texto !== null) {
                $valor = filter_var($texto, FILTER_VALIDATE_FLOAT);
                $valor === false || $valor < 0 ? $errores[$parametro] = 'Debe ser un número positivo (con punto decimal)' : $filtros[$filtro] = $valor;
            }
        }
        $texto = $peticion->consulta('q');
        if ($texto !== null && trim($texto) !== '') {
            mb_strlen($texto) > 100 ? $errores['q'] = 'Como mucho 100 caracteres' : $filtros['buscar'] = trim($texto);
        }
        return $filtros;
    }

    /** "-pvp,nombre" -> [['pvp','DESC'], ['nombre','ASC']] (solo campos de la lista blanca). */
    private function orden(string $texto, array &$errores): array
    {
        $orden = [];
        foreach (explode(',', $texto) as $parte) {
            $sentido = str_starts_with($parte, '-') ? 'DESC' : 'ASC';
            $campo = ltrim($parte, '-+');
            if (!array_key_exists($campo, RepositorioTienda::ORDENABLES)) {
                $errores['orden'] = 'Se puede ordenar por: ' . implode(', ', array_keys(RepositorioTienda::ORDENABLES));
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

    /** ?campos=id,nombre,pvp -> solo esos campos; sin ?campos, todos menos la descripción (que es larga). */
    private function campos(?string $texto, array &$errores): array
    {
        if ($texto === null) {
            return array_values(array_diff(self::CAMPOS_LISTA, ['descripcion']));
        }
        $campos = array_map('trim', explode(',', $texto));
        $desconocidos = array_diff($campos, self::CAMPOS_LISTA);
        if ($desconocidos !== []) {
            $errores['campos'] = 'Campos desconocidos: ' . implode(', ', $desconocidos);
        }
        return $campos;
    }

    private function recortar(array $producto, array $campos): array
    {
        return array_intersect_key($producto, array_flip($campos));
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
}
