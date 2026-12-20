<?php
/*
 * 14-jaxon4/public/index.php
 * Para saber más: si encuentras código de Jaxon 4 (la versión anterior; muchos tutoriales y proyectos la usan).
 * Es el hola mundo de 07-jaxon-primeros-pasos (una función y una clase) escrito con Jaxon 4
 * ("jaxon-php/jaxon-core": "^4.0" en composer.json). Compáralos; lo que cambia de la 4 a la 5:
 *
 *  1. En Jaxon 4 las funciones y métodos CREAN la respuesta con jaxon()->newResponse() y la DEVUELVEN
 *     (return $respuesta; tipo Jaxon\Response\Response). En Jaxon 5 no devuelven nada (void): añaden las órdenes a
 *     la respuesta de la petición, jaxon()->getResponse() en una función o $this->response en una clase.
 *  2. En Jaxon 4 la clase registrada es una clase normal; en Jaxon 5 hereda de Jaxon\App\FuncComponent.
 *  3. Jaxon 4 tiene $respuesta->script('código JavaScript'); en Jaxon 5 no existe: se llama a una función de la
 *     página con call('funcion', ...) o se escribe la expresión en PHP con exec(jo('console')->log(...)).
 *  4. La petición de Jaxon 4 envía jxnfun=holaMundo (o jxncls=HolaMundo y jxnmthd=decirHola) y los argumentos en
 *     jxnargs[0], jxnargs[1]..., como texto con un prefijo de tipo (S = string, N = número, B = booleano...).
 *     Jaxon 5 envía un único parámetro jxncall con un JSON: {"type":"func","name":"holaMundo","args":[true]}, y los
 *     argumentos llegan con su tipo (número, true / false, objeto...). Míralo en F12 > Red.
 *  5. La respuesta de Jaxon 4 es {"jxnobj":[{"cmd":"as","id":"div1","prop":"innerHTML","data":"..."}]}; la de
 *     Jaxon 5, {"jxn":{"commands":[{"name":"node.assign","args":{"id":"div1","attr":"innerHTML","value":"..."}}]}}.
 *  6. Jaxon 4 carga un fichero JavaScript (jaxon-js 4: jaxon.core.js); Jaxon 5, dos (jaxon-js 5: chibi.js y
 *     jaxon.core.js), los dos desde el CDN. Jaxon 5 permite además escribir las llamadas en PHP (rq(), attr()...).
 *  7. ¡Seguridad! Jaxon 4 solo publica en JavaScript los métodos públicos, pero si alguien fabrica la petición a
 *     mano (jxncls=HolaMundo&jxnmthd=limpiar) ejecuta también los private y protected de la clase registrada.
 *     Jaxon 5 los rechaza. Si mantienes código de Jaxon 4: en la clase registrada, solo los métodos que se pueden
 *     llamar desde el navegador; la lógica auxiliar, en otras clases o funciones. (Aquí limpiar() es privado para
 *     mostrarlo: pedido a mano se ejecuta; es inofensivo y, como no devuelve una respuesta, el try / catch
 *     responde 400. En Jaxon 5 ni siquiera llega a ejecutarse.)
 * Lo que NO cambia: use Jaxon\Jaxon y jaxon(), register(), canProcessRequest() / processRequest() antes de escribir
 * nada (con su try / catch), getJs() y getScript(), las funciones jaxon_holaMundo(...) y JaxonHolaMundo.decirHola(...)
 * y las órdenes de la respuesta (assign, html, alert, call...).
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/14-jaxon4/public/
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Jaxon\Jaxon;
use Jaxon\Response\Response;
use function Jaxon\jaxon;

// 1. Una función: crea la respuesta y la devuelve
function holaMundo(bool $mayusculas): Response
{
    $texto = $mayusculas ? '¡HOLA, MUNDO!' : '¡Hola, mundo!';
    $respuesta = jaxon()->newResponse();
    $respuesta->assign('div1', 'innerHTML', $texto);
    return $respuesta;
}

// 2. Una clase normal: cada método crea y devuelve su respuesta
class HolaMundo
{
    public function decirHola(mixed $nombre): Response
    {
        $respuesta = jaxon()->newResponse();
        // html() pone el contenido como HTML: el nombre lo ha escrito el usuario, se escapa
        $respuesta->html('div2', 'Hola, ' . htmlspecialchars($this->limpiar($nombre), ENT_QUOTES, 'UTF-8'));
        return $respuesta;
    }

    // Privado, pero Jaxon 4 lo ejecutaría si alguien lo pide a mano (ver el punto 7)
    private function limpiar(mixed $nombre): string
    {
        $nombre = is_string($nombre) ? trim($nombre) : '';
        return $nombre === '' ? 'mundo' : $nombre;
    }
}

$jaxon = jaxon();
$jaxon->register(Jaxon::CALLABLE_FUNCTION, 'holaMundo');
$jaxon->register(Jaxon::CALLABLE_CLASS, HolaMundo::class);

try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();      // envía la respuesta y termina (igual en Jaxon 5)
    }
} catch (Throwable $ex) {  // petición fabricada a mano: función o método inexistente, parámetros de otro tipo...
    error_log('Jaxon: ' . $ex->getMessage());
    http_response_code(400);
    exit('Petición no válida.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Si encuentras código de Jaxon 4</title>
</head>
<body>
<h1>Jaxon 4</h1>

<h2>Una función</h2>
<div id="div1">&nbsp;</div>
<button type="button" onclick="jaxon_holaMundo(true)">Saludar en MAYÚSCULAS</button>
<button type="button" onclick="jaxon_holaMundo(false)">Saludar en minúsculas</button>

<h2>Una clase</h2>
<input type="text" id="nombre" placeholder="Tu nombre">
<button type="button" onclick="JaxonHolaMundo.decirHola(document.getElementById('nombre').value)">Saludar</button>
<div id="div2">&nbsp;</div>

<?php
echo $jaxon->getJs();          // jaxon-js 4 (un fichero) desde el CDN
echo $jaxon->getScript();
?>
</body>
</html>
