<?php
/*
 * 39-cliente-jaxon/src/Catalogo.php
 *  La clase que se registra en Jaxon (Jaxon::CALLABLE_CLASS): el navegador llama a sus métodos por AJAX
 *  (JaxonCatalogo.productos('CONSOL', 1)...) y cada método llama a su vez a la API REST de la tienda DESDE EL
 *  SERVIDOR con Api\ClienteRest (cURL) y pone en la página el HTML que corresponda.
 *  Jaxon 5: la clase hereda de Jaxon\App\FuncComponent y sus métodos no devuelven nada (void): añaden órdenes a
 *  $this->response, que Jaxon envía al navegador al terminar.
 *
 *  Diferencias con el cliente de 38-cliente-fetch (el navegador habla directamente con la API):
 *   - aquí el navegador solo habla con NUESTRO servidor: no hace falta CORS;
 *   - la clave de API (claves.php) y el token del usuario (en $_SESSION) se quedan en el servidor: el
 *     navegador nunca los ve. Por eso esta página puede enseñar el stock a cualquiera (lo pide con la clave
 *     de API de la web) y solo pide iniciar sesión para cambiar precios;
 *   - todo lo que viene de la API se escapa con htmlspecialchars antes de meterlo en el HTML.
 *  Cada método público de esta clase es una puerta abierta al navegador (Jaxon 5 rechaza los private y protected,
 *  y los heredados de FuncComponent, pero cualquiera puede pedir los públicos con los argumentos que quiera):
 *  por eso aquí solo están los métodos que se llaman desde la página, y la configuración, el cliente de la API y
 *  el HTML están en otra clase (src/Pagina.php), que no se registra. Los argumentos llegan con su tipo JSON
 *  (texto, número, y los formularios de jaxon.getFormValues como array asociativo): se validan igual.
 */
declare(strict_types=1);

use Api\ErrorApi;
use Jaxon\App\FuncComponent;

class Catalogo extends FuncComponent
{
    /** La tabla de productos de una familia ('' = todas), página $pagina. */
    public function productos(string $familia = '', int $pagina = 1): void
    {
        try {
            $consulta = ['pagina' => max(1, $pagina), 'por_pagina' => Pagina::POR_PAGINA, 'orden' => 'nombre'];
            $ruta = $familia === '' ? '/productos' : '/familias/' . rawurlencode($familia) . '/productos';
            $datos = Pagina::api()->get($ruta, $consulta)->datos();
            $this->response->html('productos', Pagina::tablaProductos($datos['datos']));
            $this->response->html('paginacion', Pagina::paginacion($familia, $datos['meta']));
        } catch (ErrorApi $e) {
            $this->response->html('productos', Pagina::aviso($e));
            $this->response->html('paginacion', '');
        }
    }

    /** La ficha de un producto: datos, precio (con su formulario) y stock en cada tienda. */
    public function ficha(int $id): void
    {
        try {
            $api = Pagina::api();
            $producto = $api->get("/productos/$id");
            $_SESSION['etags'][$id] = $producto->cabecera('ETag');          // para el If-Match del PATCH
            $stock = $api->enviar('GET', "/productos/$id/stock", null,
                ['X-Api-Key' => Pagina::config()['api_clave']])->datos();     // con la clave de API
            $this->response->html('ficha', Pagina::fichaHtml($producto->datos(), $stock));
        } catch (ErrorApi $e) {
            $this->response->html('ficha', Pagina::aviso($e));
        }
    }

    /** Inicia sesión: el token que devuelve la API se guarda en la sesión de PHP (no en el navegador). */
    public function entrar(array $formulario): void
    {
        $usuario = Pagina::campo($formulario, 'usuario');
        try {
            $datos = Pagina::api()->post('/auth/token', [
                'usuario' => $usuario,
                'clave' => Pagina::campo($formulario, 'clave'),
            ])->datos();
            session_regenerate_id(true);                                      // como en cualquier inicio de sesión
            $_SESSION['token'] = $datos['access_token'];
            $_SESSION['usuario'] = $usuario;
            $this->response->html('sesion', Pagina::sesionHtml());
        } catch (ErrorApi $e) {
            $this->response->html('sesion', Pagina::sesionHtml() . Pagina::aviso($e));
        }
    }

    public function salir(): void
    {
        unset($_SESSION['token'], $_SESSION['usuario']);
        $this->response->html('sesion', Pagina::sesionHtml());
    }

    /** Cambia el precio con PATCH + If-Match; si otra persona lo cambió antes (412), vuelve a leer la ficha. */
    public function cambiarPvp(array $formulario): void
    {
        $id = (int) Pagina::campo($formulario, 'id');
        $pvp = filter_var(str_replace(',', '.', Pagina::campo($formulario, 'pvp')), FILTER_VALIDATE_FLOAT);
        if (!isset($_SESSION['token'])) {
            $this->response->html('mensaje', '<p class="error">Inicia sesión para cambiar precios.</p>');
            return;
        }
        if ($pvp === false) {
            $this->response->html('mensaje', '<p class="error">Escribe un precio válido.</p>');
            return;
        }
        try {
            $api = Pagina::api($_SESSION['token']);
            $api->patch("/productos/$id", ['pvp' => $pvp], ['If-Match' => $_SESSION['etags'][$id] ?? '*']);
            $this->ficha($id);                                                // vuelve a pintar la ficha
            $this->response->html('mensaje', '<p class="ok">Precio guardado.</p>');
        } catch (ErrorApi $e) {
            if ($e->estado === 401) {                                         // el token ha caducado
                unset($_SESSION['token'], $_SESSION['usuario']);
                $this->response->html('sesion', Pagina::sesionHtml());
            }
            if ($e->estado === 412) {
                $this->ficha($id);
                $this->response->html('mensaje', '<p class="error">Otra persona había cambiado el producto: este es el precio actual.</p>');
                return;
            }
            $this->response->html('mensaje', Pagina::aviso($e));
        }
    }
}
