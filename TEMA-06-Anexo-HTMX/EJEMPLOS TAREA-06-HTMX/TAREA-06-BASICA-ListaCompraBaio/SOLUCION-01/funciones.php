<?php
/*
 * funciones.php: las funciones de la lista de la compra (datos, validación, HTML y seguridad).
 * Solo funciones: no escribe nada.
 *
 * La lista la COMPARTEN el cocinero y los camareros (cada uno desde su móvil), así que no puede ir en la sesión
 * (cada navegador tiene la suya): se guarda en un fichero JSON del servidor, datos/lista.json:
 *     {"siguienteId": 6, "productos": [{"id": 1, "producto": "Pan de Cea", "cantidad": 4, "unidad": "unidades",
 *                                       "comprado": false}, ...]}
 * Mientras no existe (nadie ha cambiado nada todavía), la lista es la de datos/lista-inicial.json.
 */
declare(strict_types=1);

// función e(string $texto): string -> el texto escapado para escribirlo en HTML (también en los fragmentos para htmx)
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ---------------------------------------------------------------------------------------------------------------
// Los datos: leer y guardar datos/lista.json
// ---------------------------------------------------------------------------------------------------------------

// función decodificarLista(string $json): ?array -> la lista del JSON, o null si está vacío o estropeado
function decodificarLista(string $json): ?array
{
    try {
        $lista = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return null;                                // fichero vacío (recién creado) o estropeado
    }
    if (!is_array($lista) || !is_int($lista['siguienteId'] ?? null) || !is_array($lista['productos'] ?? null)) {
        return null;
    }
    return $lista;
}

// función listaInicial(): array -> la lista de datos/lista-inicial.json (o una vacía si no se puede leer)
function listaInicial(): array
{
    $json = is_file(FICHERO_INICIAL) ? file_get_contents(FICHERO_INICIAL) : false;
    return decodificarLista($json === false ? '' : $json) ?? ['siguienteId' => 1, 'productos' => []];
}

// función leerLista(): array -> la lista del fichero (si todavía no existe, la inicial)
function leerLista(): array
{
    if (!is_file(FICHERO_LISTA)) {
        return listaInicial();                      // nadie ha cambiado nada todavía
    }
    // leer con un bloqueo compartido (LOCK_SH): si alguien está guardando, se espera a que termine
    $fichero = fopen(FICHERO_LISTA, 'r');
    flock($fichero, LOCK_SH);                       // varios pueden leer a la vez, pero nadie escribe mientras
    $json = stream_get_contents($fichero);
    flock($fichero, LOCK_UN);
    fclose($fichero);
    return decodificarLista($json === false ? '' : $json) ?? listaInicial();
}

// función codificarLista(array $lista): string -> el JSON que se guarda (legible y con las tildes tal cual)
function codificarLista(array $lista): string
{
    return json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}

// funciones abrirLista(), leerAbierta(), guardarAbierta() y cerrarLista(): leer, cambiar y guardar con el MISMO bloqueo exclusivo
/*
 * Para cambiar la lista hay que leerla, cambiarla y guardarla. Si se hiciera con leerLista() y guardarLista()
 * (cada una con su bloqueo), el cocinero y un camarero que pulsan a la vez leerían los dos la misma lista, cada uno
 * añadiría su producto y el segundo en guardar BORRARÍA el producto del primero. Por eso el fichero se abre UNA vez,
 * se bloquea en exclusiva (LOCK_EX) y no se suelta hasta haber guardado: el segundo espera en flock() y después
 * lee ya la lista con el cambio del primero.
 */

/** Abre datos/lista.json (lo crea si no existe) y lo bloquea en exclusiva. @return resource */
function abrirLista()
{
    $fichero = fopen(FICHERO_LISTA, 'c+');          // c+: leer y escribir; lo crea si no existe y NO lo vacía
    flock($fichero, LOCK_EX);                       // espera hasta que nadie más lo esté usando
    return $fichero;
}

/** La lista del fichero ya abierto y bloqueado. @param resource $fichero */
function leerAbierta($fichero): array
{
    rewind($fichero);
    $json = stream_get_contents($fichero);
    return decodificarLista($json === false ? '' : $json) ?? listaInicial();   // recién creado (vacío): la inicial
}

/** Reescribe el fichero ya abierto y bloqueado con la lista nueva. @param resource $fichero */
function guardarAbierta($fichero, array $lista): void
{
    ftruncate($fichero, 0);                         // vaciarlo: el JSON nuevo puede ser más corto que el viejo
    rewind($fichero);
    fwrite($fichero, codificarLista($lista));
    fflush($fichero);
}

/** Suelta el bloqueo y cierra el fichero (los demás ya pueden usarlo). @param resource $fichero */
function cerrarLista($fichero): void
{
    flock($fichero, LOCK_UN);
    fclose($fichero);
}

// ---------------------------------------------------------------------------------------------------------------
// La validación: todo lo que llega viene del cliente (como con Jaxon): tipos, longitudes, rangos y que exista
// ---------------------------------------------------------------------------------------------------------------

// función textoProducto(mixed $valor): string -> el nombre del producto sin espacios de sobra ('' si no es un texto válido)
function textoProducto(mixed $valor): string
{
    if (!is_string($valor) || !mb_check_encoding($valor, 'UTF-8')) {
        return '';                                  // falta, es un array (producto[]=x) o no es UTF-8 válido
    }
    // validación completa: sin espacios repetidos dentro ("Queixo   de Arzúa" -> "Queixo de Arzúa")
    $valor = preg_replace('/\s+/u', ' ', $valor) ?? '';
    return trim($valor);
}

// función numeroCantidad(mixed $valor): ?float -> la cantidad como número con 2 decimales como mucho (null si no es un número)
function numeroCantidad(mixed $valor): ?float
{
    if (!is_string($valor)) {
        return null;                                // falta o es un array (cantidad[]=1)
    }
    // validación completa: admitir la coma decimal, que es la que escribimos ("1,5")
    $valor = str_replace(',', '.', $valor);
    $numero = filter_var($valor, FILTER_VALIDATE_FLOAT);    // "abc", "", "1e999", "NAN" -> false
    return $numero === false ? null : round($numero, 2);
}

// función validarAlta(string $producto, ?float $cantidad, mixed $unidad): array -> los mensajes de error (vacío si todo está bien)
function validarAlta(string $producto, ?float $cantidad, mixed $unidad): array
{
    $errores = [];
    $largo = mb_strlen($producto);                  // caracteres, no bytes: "Té" tiene 2
    if ($largo < PRODUCTO_MIN || $largo > PRODUCTO_MAX) {
        $errores[] = 'El producto tiene que tener entre ' . PRODUCTO_MIN . ' y ' . PRODUCTO_MAX . ' caracteres.';
    }
    if ($cantidad === null || $cantidad <= 0 || $cantidad > CANTIDAD_MAX) {
        $errores[] = 'La cantidad tiene que ser un número mayor que 0 y no mayor que ' . CANTIDAD_MAX . '.';
    }
    if (!in_array($unidad, UNIDADES, true)) {       // true: comparación estricta (tipo y valor)
        $errores[] = 'Elige la unidad en la lista: ' . implode(', ', UNIDADES) . '.';
    }
    return $errores;
}

// función buscarProducto(array $lista, mixed $id): ?int -> la posición del producto con ese id (null si el id no vale o no existe)
function buscarProducto(array $lista, mixed $id): ?int
{
    $id = is_string($id) ? filter_var($id, FILTER_VALIDATE_INT) : false;   // "abc", "1.5", id[]=1 -> false
    if ($id === false) {
        return null;
    }
    foreach ($lista['productos'] as $posicion => $producto) {
        if ($producto['id'] === $id) {
            return $posicion;
        }
    }
    return null;                                    // no existe (o ya lo ha borrado otro compañero)
}

// ---------------------------------------------------------------------------------------------------------------
// El HTML que se repite: la página (index.php) y las respuestas a htmx (acciones.php) usan las MISMAS funciones
// ---------------------------------------------------------------------------------------------------------------

// función formatearCantidad(int|float $cantidad): string -> la cantidad como la escribimos: 4, 1,5, 0,25
function formatearCantidad(int|float $cantidad): string
{
    return str_replace('.', ',', (string) round($cantidad, 2));
}

// función htmlFila(array $producto): string -> el <li> de un producto, con la plantilla parciales/fila.php
function htmlFila(array $producto): string
{
    ob_start();                                     // lo que escribe la plantilla se guarda en vez de enviarse...
    require __DIR__ . '/parciales/fila.php';        // ... (la plantilla ve la variable $producto)...
    return (string) ob_get_clean();                 // ... y se devuelve como texto
}

// función htmlContador(array $lista, bool $oob = false): string -> "Quedan N productos por comprar." (en las respuestas, con hx-swap-oob)
function htmlContador(array $lista, bool $oob = false): string
{
    $pendientes = 0;
    foreach ($lista['productos'] as $producto) {
        if (!$producto['comprado']) {
            $pendientes++;
        }
    }
    $texto = match (true) {
        $lista['productos'] === [] => 'La lista está vacía.',
        $pendientes === 0 => '¡Ya está todo comprado!',
        $pendientes === 1 => 'Queda <strong>1</strong> producto por comprar.',
        default => 'Quedan <strong>' . $pendientes . '</strong> productos por comprar.',
    };
    // hx-swap-oob="true": htmx busca en la página el elemento con el mismo id (#contador) y lo sustituye por este
    return '<p id="contador"' . ($oob ? ' hx-swap-oob="true"' : '') . '>' . $texto . '</p>';
}

// función htmlErrores(array $errores, bool $oob = false): string -> la caja #errores con los mensajes (vacía si no hay)
function htmlErrores(array $errores, bool $oob = false): string
{
    $html = '<div id="errores" role="alert"' . ($oob ? ' hx-swap-oob="true"' : '') . '>';
    if ($errores !== []) {
        $html .= '<ul>';
        foreach ($errores as $error) {
            $html .= '<li>' . e($error) . '</li>';
        }
        $html .= '</ul>';
    }
    return $html . '</div>';                       // sin espacios dentro si está vacía: #errores:empty en el CSS
}

// función responderErrores(array $errores, int $codigo): never -> responde 422 (o 400, 403) con la caja de errores para #errores y termina
function responderErrores(array $errores, int $codigo): never
{
    http_response_code($codigo);
    header('HX-Retarget: #errores');                // htmx: no lo metas en el hx-target del elemento, sino en #errores...
    header('HX-Reswap: outerHTML');                 // ... y sustituye la caja entera
    echo htmlErrores($errores);
    exit;
}

// ---------------------------------------------------------------------------------------------------------------
// La seguridad: sesión y token CSRF
// ---------------------------------------------------------------------------------------------------------------

// función iniciarSesion(): void -> session_start() con la cookie HttpOnly (JavaScript no la lee) y SameSite=Lax
function iniciarSesion(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
    }
}

// función tokenCsrf(): string -> el token CSRF de la sesión (se crea la primera vez con random_bytes)
function tokenCsrf(): string
{
    if (!is_string($_SESSION['csrf'] ?? null)) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// función tokenValido(string $token): bool -> ¿es el token de la sesión? (hash_equals: compara sin dar pistas con el tiempo)
function tokenValido(string $token): bool
{
    $deLaSesion = $_SESSION['csrf'] ?? null;        // sin sesión (o sin token en ella) no vale ninguno
    return is_string($deLaSesion) && hash_equals($deLaSesion, $token);
}
