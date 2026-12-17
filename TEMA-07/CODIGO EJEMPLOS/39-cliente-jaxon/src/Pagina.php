<?php
/*
 * 39-cliente-jaxon/src/Pagina.php
 *  Lo que necesitan la clase Catalogo y index.php y que NO debe poder llamar el navegador: la configuración
 *  (claves.php), el cliente de la API (Api\ClienteRest, con cURL) y los trozos de HTML de la página. Todo lo
 *  que viene de la API se escapa con htmlspecialchars (e()) antes de meterlo en el HTML.
 */
declare(strict_types=1);

use Api\ClienteRest;
use Api\ErrorApi;

class Pagina
{
    public const POR_PAGINA = 8;

    public static function config(): array
    {
        static $config = null;
        return $config ??= require __DIR__ . '/../claves.php';
    }

    /** Un cliente de la API (con el token del usuario si se da). */
    public static function api(?string $token = null): ClienteRest
    {
        $api = new ClienteRest(self::config()['api_url'], reintentos: 1, tiempoMaximo: 5);
        $api->usarToken($token);
        return $api;
    }

    public static function e(string|int|float|null $texto): string
    {
        return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Un campo de un formulario (jaxon.getFormValues): '' si falta o no es texto (lo envía el navegador). */
    public static function campo(array $formulario, string $nombre): string
    {
        $valor = $formulario[$nombre] ?? '';
        return is_string($valor) || is_int($valor) || is_float($valor) ? (string) $valor : '';
    }

    /** Las opciones del desplegable de familias. */
    public static function opcionesFamilias(): string
    {
        $html = '<option value="">todas</option>';
        foreach (self::api()->get('/familias')->datos()['datos'] as $f) {
            $html .= '<option value="' . self::e($f['cod']) . '">' . self::e($f['nombre']) . '</option>';
        }
        return $html;
    }

    public static function sesionHtml(): string
    {
        if (isset($_SESSION['usuario'])) {
            return 'Sesión de <strong>' . self::e($_SESSION['usuario']) . '</strong> '
                . '<button type="button" onclick="JaxonCatalogo.salir()">Salir</button>';
        }
        return '<form id="fLogin" onsubmit="JaxonCatalogo.entrar(jaxon.getFormValues(\'fLogin\')); return false;">'
            . '<input name="usuario" value="gestor" required> <input name="clave" type="password" value="pass" required> '
            . '<button>Entrar</button> (para cambiar precios)</form>';
    }

    /** Mensaje para el usuario según el código de la API (sin detalles técnicos). */
    public static function aviso(ErrorApi $e): string
    {
        $texto = match (true) {
            $e->estado === 0 => 'El catálogo no está disponible ahora mismo. Inténtalo más tarde.',
            $e->estado === 401 => 'Usuario o contraseña incorrectos, o la sesión ha caducado.',
            $e->estado === 403 => 'Tu usuario no puede hacer esto.',
            $e->estado === 404 => 'No existe.',
            $e->estado === 422 => 'Datos no válidos: ' . implode('; ', $e->errores()),
            default => 'No se ha podido completar la operación.',
        };
        return '<p class="error">' . self::e($texto) . '</p>';
    }

    public static function tablaProductos(array $productos): string
    {
        if ($productos === []) {
            return '<p>No hay productos.</p>';
        }
        $filas = '';
        foreach ($productos as $p) {
            $filas .= '<tr><td>' . self::e($p['id']) . '</td><td>' . self::e($p['nombre']) . '</td><td>' . self::e($p['familia'])
                . '</td><td class="num">' . number_format($p['pvp'], 2, ',', '.') . ' €</td>'
                . '<td><button type="button" onclick="JaxonCatalogo.ficha(' . (int) $p['id'] . ')">Ficha</button></td></tr>';
        }
        return '<table><thead><tr><th>Id</th><th>Producto</th><th>Familia</th><th>PVP</th><th></th></tr></thead><tbody>'
            . $filas . '</tbody></table>';
    }

    public static function paginacion(string $familia, array $meta): string
    {
        // json_encode convierte el código en un literal de JavaScript; htmlspecialchars lo protege dentro del atributo
        $boton = fn(string $texto, int $pagina, bool $activo) => '<button type="button"' . ($activo ? '' : ' disabled')
            . ' onclick="JaxonCatalogo.productos(' . self::e(json_encode($familia)) . ", $pagina)\">$texto</button>";
        return $boton('◀', $meta['pagina'] - 1, $meta['pagina'] > 1)
            . " página {$meta['pagina']} de {$meta['paginas']} ({$meta['total']} productos) "
            . $boton('▶', $meta['pagina'] + 1, $meta['pagina'] < $meta['paginas']);
    }

    public static function fichaHtml(array $producto, array $stock): string
    {
        $filas = '';
        foreach ($stock['tiendas'] as $t) {
            $filas .= '<tr><td>' . self::e($t['nombre']) . '</td><td class="num">' . (int) $t['unidades'] . '</td></tr>';
        }
        return '<h2>' . self::e($producto['nombre']) . ' <small>(' . self::e($producto['nombre_corto']) . ')</small></h2>'
            . '<p>' . nl2br(self::e($producto['descripcion'] ?? '')) . '</p>'
            . '<form id="fPvp" onsubmit="JaxonCatalogo.cambiarPvp(jaxon.getFormValues(\'fPvp\')); return false;">'
            . '<input type="hidden" name="id" value="' . (int) $producto['id'] . '">'
            . 'PVP: <input name="pvp" value="' . self::e(number_format($producto['pvp'], 2, '.', '')) . '" size="8"> € '
            . '<button>Cambiar precio</button></form><div id="mensaje"></div>'
            . '<table><thead><tr><th>Tienda</th><th>Unidades</th></tr></thead><tbody>' . $filas
            . '</tbody></table><p>Total: ' . (int) $stock['total'] . ' unidades</p>';
    }
}
