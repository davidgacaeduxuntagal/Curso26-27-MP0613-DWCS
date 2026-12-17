<?php
/*
 * Api\Router
 *  El "enrutador" de una API REST: guarda qué función atiende cada combinación de MÉTODO + RUTA y, al
 *  llegar una petición, elige la función, saca los parámetros de la ruta ({id}) y devuelve su respuesta.
 *  Además:
 *   - 404 si ninguna ruta coincide; 405 (con la cabecera Allow) si la ruta existe pero no con ese método;
 *   - OPTIONS automático (204 + Allow) y HEAD automático (el GET sin cuerpo);
 *   - convierte cualquier ErrorHttp en su respuesta application/problem+json y cualquier otro error en
 *     un 500 que NO enseña detalles internos (se guardan en $ultimoError para depurar);
 *   - "middleware": funciones que envuelven a todas las rutas (CORS, autenticación, límite de peticiones,
 *     registro...). Cada una recibe la petición y $siguiente, y decide si continúa o responde ella.
 *  Es una versión mínima de lo que hacen Slim, FastRoute o el router de Laravel.
 */
declare(strict_types=1);

namespace Api;

final class Router
{
    /** @var list<array{metodo: string, patron: string, regex: string, accion: callable}> */
    private array $rutas = [];

    /** @var list<callable(Peticion, callable): Respuesta> */
    private array $middleware = [];

    /** Último error inesperado (500): para verlo en el depurador o registrarlo. */
    public ?\Throwable $ultimoError = null;

    /**
     * Registra una ruta. El patrón admite parámetros: '/platos/{id}' (cualquier texto sin /) o
     * '/platos/{id:\d+}' (solo los que cumplen la expresión regular).
     */
    public function agregar(string $metodo, string $patron, callable $accion): self
    {
        $regex = preg_replace_callback(
            '#\{(\w+)(?::([^}]+))?\}#',
            fn(array $m) => '(?P<' . $m[1] . '>' . ($m[2] ?? '[^/]+') . ')',
            $patron
        );
        $this->rutas[] = ['metodo' => strtoupper($metodo), 'patron' => $patron, 'regex' => '#^' . $regex . '$#', 'accion' => $accion];
        return $this;
    }

    public function get(string $patron, callable $accion): self    { return $this->agregar('GET', $patron, $accion); }
    public function post(string $patron, callable $accion): self   { return $this->agregar('POST', $patron, $accion); }
    public function put(string $patron, callable $accion): self    { return $this->agregar('PUT', $patron, $accion); }
    public function patch(string $patron, callable $accion): self  { return $this->agregar('PATCH', $patron, $accion); }
    public function delete(string $patron, callable $accion): self { return $this->agregar('DELETE', $patron, $accion); }

    /** Añade un middleware: function (Peticion $p, callable $siguiente): Respuesta. */
    public function usar(callable $middleware): self
    {
        $this->middleware[] = $middleware;
        return $this;
    }

    /** Atiende una petición y devuelve SIEMPRE una respuesta (nunca lanza excepciones). */
    public function despachar(Peticion $peticion): Respuesta
    {
        // La cadena de middleware: el primero que se añadió es la capa más externa (como una cebolla).
        // Cada capa recibe un ErrorHttp de las de dentro ya convertido en respuesta (así, por ejemplo,
        // la capa CORS también añade sus cabeceras a un 401 o a un 429).
        $siguiente = fn(Peticion $p): Respuesta => self::atrapar(fn() => $this->rutear($p));
        foreach (array_reverse($this->middleware) as $capa) {
            $interior = $siguiente;
            $siguiente = fn(Peticion $p): Respuesta => self::atrapar(fn() => $capa($p, $interior));
        }
        try {
            return $siguiente($peticion);
        } catch (ErrorHttp $error) {
            return $error->aRespuesta();
        } catch (\Throwable $error) {
            $this->ultimoError = $error;
            return (new ErrorHttp(500, 'Error interno', 'Inténtalo más tarde'))->aRespuesta();
        }
    }

    /** Ejecuta una capa y convierte su ErrorHttp en la respuesta de error correspondiente. */
    private static function atrapar(callable $capa): Respuesta
    {
        try {
            return $capa();
        } catch (ErrorHttp $error) {
            return $error->aRespuesta();
        }
    }

    /** Busca la ruta y ejecuta su acción. Las acciones devuelven una Respuesta o datos (que se envían en JSON). */
    private function rutear(Peticion $peticion): Respuesta
    {
        $permitidos = [];
        foreach ($this->rutas as $ruta) {
            if (!preg_match($ruta['regex'], $peticion->ruta, $coincidencias)) {
                continue;
            }
            $permitidos[] = $ruta['metodo'];
            if ($ruta['metodo'] !== $peticion->metodo && !($peticion->metodo === 'HEAD' && $ruta['metodo'] === 'GET')) {
                continue;
            }
            $peticion->parametros = array_filter($coincidencias, 'is_string', ARRAY_FILTER_USE_KEY);
            $resultado = ($ruta['accion'])($peticion);
            $respuesta = $resultado instanceof Respuesta ? $resultado : Respuesta::json($resultado);
            if ($peticion->metodo === 'HEAD') {                   // HEAD = las cabeceras del GET, sin cuerpo
                $respuesta = new Respuesta($respuesta->estado, $respuesta->cabeceras, '');
            }
            return $respuesta;
        }
        if ($permitidos === []) {
            throw new ErrorHttp(404, 'No encontrado', "No existe la ruta {$peticion->ruta}");
        }
        $permitidos = array_values(array_unique($permitidos));
        if (in_array('GET', $permitidos, true)) {
            $permitidos[] = 'HEAD';
        }
        $permitidos[] = 'OPTIONS';
        $allow = implode(', ', $permitidos);
        if ($peticion->metodo === 'OPTIONS') {
            return Respuesta::vacia(204, ['Allow' => $allow]);
        }
        throw new ErrorHttp(405, 'Método no permitido', "{$peticion->metodo} no se admite en {$peticion->ruta}", [], ['Allow' => $allow]);
    }

    /** Lista de rutas "MÉTODO patrón" (para documentar la API o comprobarla). */
    public function rutas(): array
    {
        return array_map(fn(array $r) => $r['metodo'] . ' ' . $r['patron'], $this->rutas);
    }
}
