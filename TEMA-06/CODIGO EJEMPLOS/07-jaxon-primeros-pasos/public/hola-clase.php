<?php
/*
 * 07-jaxon-primeros-pasos/public/hola-clase.php
 * Lo mismo que hola-funcion.php, pero registrando una CLASE: Jaxon crea en la página el objeto JavaScript
 * JaxonHolaMundo con un método por cada método PÚBLICO de la clase: JaxonHolaMundo.decirHola(...).
 *
 *  - La clase hereda de Jaxon\App\FuncComponent: así tiene la propiedad $this->response, la respuesta de la
 *    petición, a la que sus métodos añaden las órdenes (no devuelven nada: void).
 *  - Los métodos private y protected NO se pueden llamar desde el navegador: si alguien fabrica la petición a
 *    mano (jxncall={"type":"class","name":"HolaMundo","method":"texto",...}), Jaxon 5 la rechaza ("Trying to call
 *    the excluded method texto") y el try / catch responde 400. Lo mismo con los métodos públicos que la clase
 *    hereda de FuncComponent. Aun así, en la clase registrada pon solo los métodos pensados para el navegador
 *    (y los auxiliares, privados); la lógica de la aplicación, en otras clases o funciones.
 *  - El try / catch de processRequest(): si se pide una clase o un método que no existe, Jaxon lanza una
 *    excepción; sin capturarla, el navegador recibiría un "Fatal error" con rutas del servidor.
 *  - En cada petición Jaxon crea un objeto nuevo de la clase: no guardes datos en sus propiedades entre llamadas
 *    (para eso está la sesión o la base de datos).
 *  - La respuesta usa alert() (ventana del navegador) y html() (atajo de assign(id, 'innerHTML', ...)).
 *  - Registra clases SIN espacio de nombres: con Jaxon 5, una clase como Tienda\HolaMundo genera el JavaScript,
 *    pero sus peticiones fallan en el servidor (error 500).
 *
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/07-jaxon-primeros-pasos/public/hola-clase.php
 */
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Jaxon\App\FuncComponent;
use Jaxon\Jaxon;
use function Jaxon\jaxon;

class HolaMundo extends FuncComponent
{
    public function decirHola(bool $mayusculas): void
    {
        $this->response->alert($this->texto($mayusculas));
        $this->response->html('ultimo', 'Último saludo: ' . date('H:i:s'));
    }

    // Método auxiliar: privado, Jaxon no lo publica en JavaScript ni deja llamarlo con una petición
    private function texto(bool $mayusculas): string
    {
        return $mayusculas ? '¡HOLA, MUNDO!' : '¡hola, mundo!';
    }
}

// 1. El objeto Jaxon; 2. registrar la clase; 3. procesar la petición antes de escribir nada
$jaxon = jaxon();
$jaxon->register(Jaxon::CALLABLE_CLASS, HolaMundo::class);
try {
    if ($jaxon->canProcessRequest()) {
        $jaxon->processRequest();
    }
} catch (Throwable $ex) {   // función o método que no existe o no permitido, parámetro de otro tipo...
    error_log('Jaxon: ' . $ex->getMessage());   // el detalle va al log; al navegador, nada de rutas ni código
    http_response_code(400);
    exit('Petición no válida.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hola mundo con Jaxon (clase)</title>
    <?= $jaxon->getCss() ?>
</head>
<body>
<button type="button" onclick="JaxonHolaMundo.decirHola(false)">Enviar minúsculas</button>
<button type="button" onclick="JaxonHolaMundo.decirHola(true)">ENVIAR MAYÚSCULAS</button>
<p id="ultimo"></p>
<?php
// 4. El JavaScript de Jaxon, al final de la página
echo $jaxon->getJs();
echo $jaxon->getScript();
?>
</body>
</html>
