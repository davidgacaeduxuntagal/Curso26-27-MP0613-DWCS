<?php
/*
 * 39-cliente-jaxon/public/index.php
 *  El catálogo de la tienda en una página con Jaxon: el navegador llama por AJAX a los métodos de la clase
 *  Catalogo (src/Catalogo.php) y esos métodos usan la API REST de la tienda desde el servidor, con cURL. La
 *  primera vez la página se dibuja en el servidor (las familias también vienen de la API).
 *
 *  Arrancar, en dos terminales (php -S atiende una petición cada vez: la página y la API van en servidores
 *  distintos, porque mientras la página espera a la API, su servidor está ocupado):
 *    1) la API (en 32-api-tienda):  php -S 127.0.0.1:8032 -t public public/index.php
 *    2) esta página (en 39-cliente-jaxon):  php -S 127.0.0.1:8039 -t public
 *  y abrir http://127.0.0.1:8039. Usuarios: gestor / pass y admin / secreto.
 *  Necesita claves.php (copia de claves.ejemplo.php) con la URL de la API y la clave de API de esta web.
 *  Con Jaxon 5, los métodos de Catalogo no devuelven nada: escriben en $this->response (src/Catalogo.php). El
 *  JavaScript de Jaxon (jaxon.core.js y chibi.js, de jaxon-js 5) se carga desde una CDN: hace falta Internet en el
 *  navegador.
 */
declare(strict_types=1);

session_start();
require __DIR__ . '/../vendor/autoload.php';

use Api\ErrorApi;
use Jaxon\Jaxon;
use function Jaxon\jaxon;

// Jaxon: registrar la clase y, si la petición es de Jaxon, responder (antes de cualquier salida)
$jaxon = jaxon();
$jaxon->register(Jaxon::CALLABLE_CLASS, Catalogo::class);      // en JavaScript: JaxonCatalogo.metodo(...)
try {                                                          // canProcessRequest() ya lee la petición (jxncall)
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();                              // responde con JSON y termina el script
    }
} catch (Throwable $e) {                // un método que no existe o no se puede llamar, argumentos de otro tipo...
    error_log('Petición Jaxon rechazada: ' . $e->getMessage());       // el detalle, al registro; al navegador, nada
    http_response_code(400);
    exit;
}

try {
    $familias = Pagina::opcionesFamilias();
    $error = '';
} catch (ErrorApi $e) {
    $familias = '<option value="">todas</option>';
    $error = Pagina::aviso($e);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda — catálogo con Jaxon</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 1000px; margin: 1rem auto; padding: 0 1rem; background: #f7f8fa; color: #222; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { border-bottom: 1px solid #ddd; padding: .35rem .5rem; text-align: left; }
        td.num { text-align: right; }
        .error { color: #b00020; }
        .ok { color: #2e7d32; }
        #ficha { background: #fff; border: 1px solid #ccc; border-radius: 6px; padding: 0 1rem; margin-top: 1rem; }
        #ficha:empty { display: none; }
    </style>
</head>
<body>
<h1>Catálogo de la tienda</h1>
<p>Esta página solo habla con su servidor (Jaxon); es el servidor el que llama a la API REST de la tienda con cURL,
    con la clave de API de la web y, para cambiar precios, con el token del usuario guardado en la sesión.</p>
<div id="sesion"><?= Pagina::sesionHtml() ?></div>
<?= $error ?>
<p>
    <label>Familia
        <select id="familia" onchange="JaxonCatalogo.productos(this.value, 1)"><?= $familias ?></select>
    </label>
</p>
<div id="productos"></div>
<p id="paginacion"></p>
<div id="ficha"></div>

<?php
echo $jaxon->getJs();                                          // la librería de Jaxon (desde la CDN)
echo $jaxon->getScript();                                      // la configuración y JaxonCatalogo
?>
<script>
    JaxonCatalogo.productos('', 1);                            // la primera página de todos los productos
</script>
</body>
</html>
