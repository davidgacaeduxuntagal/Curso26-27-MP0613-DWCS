<?php
/*
 * src/TiendaAjax.php — La clase que se registra en Jaxon: sus métodos públicos se llaman desde JavaScript
 * (JaxonTiendaAjax.familia(...), JaxonTiendaAjax.stock(...)). Cada uno valida sus argumentos, pide los datos al
 * servicio SOAP de la tienda (ClienteTienda) y añade a la respuesta las órdenes para cambiar la página.
 * Jaxon 5: la clase hereda de FuncComponent y sus métodos no devuelven nada (void): escriben en $this->response,
 * que Jaxon envía al navegador al terminar. Los argumentos llegan con su tipo JSON (texto, número...), pero los
 * escribe el navegador: se declaran mixed y se validan.
 * Todo el HTML que se devuelve se escapa con e(): los datos del servicio tampoco son de fiar.
 * Así el navegador habla con ESTA página (AJAX) y esta página habla con el servicio (SOAP): el navegador nunca
 * llama al servicio web directamente.
 */
declare(strict_types=1);

use Jaxon\App\FuncComponent;

function e(string|int|float|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

class TiendaAjax extends FuncComponent
{
    /** Pinta la tabla con los productos de una familia. */
    public function familia(mixed $codigo = null): void
    {
        $this->response->html('stock', '');
        if (!is_string($codigo) || !preg_match('/^[A-Z0-9]{1,6}$/', $codigo)) {
            $this->response->html('productos', '<p>Elige una familia.</p>');
            return;
        }
        try {
            $productos = ClienteTienda::productos($codigo);
        } catch (RuntimeException $ex) {
            $this->response->html('productos', '<p class="error">' . e($ex->getMessage()) . '</p>');
            return;
        }
        if ($productos === []) {
            $this->response->html('productos', '<p>Esa familia no tiene productos.</p>');
            return;
        }
        $filas = '';
        foreach ($productos as $p) {
            $filas .= '<tr><td>' . e($p->nombre_corto) . '</td><td>' . e($p->nombre) . '</td>'
                . '<td class="numero">' . e(number_format((float) $p->pvp, 2, ',', '.')) . ' €</td>'
                . '<td><button type="button" data-producto="' . (int) $p->id . '">Stock</button></td></tr>';
        }
        $this->response->html('productos', '<table><tr><th>Código</th><th>Producto</th><th>PVP</th><th></th></tr>'
            . $filas . '</table>');
    }

    /** Escribe cuántas unidades de un producto hay en una tienda. */
    public function stock(mixed $producto = null, mixed $tienda = null): void
    {
        // primero el tipo (filter_var convierte true en 1 y acepta 1.0) y después el valor
        $producto = is_int($producto) || is_string($producto)
            ? filter_var($producto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
        $tienda = is_int($tienda) || is_string($tienda)
            ? filter_var($tienda, FILTER_VALIDATE_INT) : false;
        if ($producto === false || $tienda === false || !isset(ClienteTienda::TIENDAS[$tienda])) {
            $this->response->html('stock', '<p class="error">Elige un producto y una tienda.</p>');
            return;
        }
        try {
            $unidades = ClienteTienda::stock($producto, $tienda);
            $texto = 'Unidades del producto ' . $producto . ' en ' . ClienteTienda::TIENDAS[$tienda]
                . ': ' . $unidades;
            $this->response->html('stock', '<p class="resultado">' . e($texto) . '</p>');
        } catch (RuntimeException $ex) {
            $this->response->html('stock', '<p class="error">' . e($ex->getMessage()) . '</p>');
        }
    }
}
