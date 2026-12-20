<?php
/*
 * >>> PASO 3 de 4: la primera API web: pedir la previsión a Open-Meteo desde PHP (URL, file_get_contents, json_decode), dibujar la tabla y avisar si el servicio no responde <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo
 *  src/Tempo.php: la clase que se registra en Jaxon (Jaxon::CALLABLE_CLASS). Hereda de Jaxon\App\FuncComponent y
 *  sus métodos públicos se pueden llamar desde el navegador: JaxonTempo.prever('fisterra'). Los métodos no
 *  devuelven nada: añaden comandos a la respuesta de Jaxon ($this->response), que Jaxon envía al terminar.
 *  - Todo lo que llega a prever() viene del navegador: se valida antes de usarlo.
 *  - Todo el HTML que se devuelve se escapa con e(), igual que si se escribiera en la página con PHP.
 *  - En esta clase solo va lo que el navegador puede llamar: cada método público es una función de JavaScript que
 *    cualquiera puede llamar desde la consola, con los argumentos que quiera. Las funciones auxiliares
 *    (htmlPrevision()...) están fuera, en funciones.php. (Jaxon 5 no ejecuta los métodos privados o protegidos ni
 *    los heredados de FuncComponent aunque alguien fabrique la petición a mano: responde con un error.)
 *  (Sin espacio de nombres: Jaxon no sabe atender una clase con espacio de nombres registrada con CALLABLE_CLASS.
 *  Composer la carga sola: "psr-4": {"": "src/"}.)
 */
declare(strict_types=1);

use Jaxon\App\FuncComponent;

// class Tempo extends FuncComponent: la clase que se registra en Jaxon (en JavaScript, JaxonTempo)
class Tempo extends FuncComponent
{
    // public function prever(mixed $idConcello = null): void -> la previsión del concello en #tempo (o un aviso en #aviso), con $this->response
    public function prever(mixed $idConcello = null): void
    {
        // 1) validar el id: llega del navegador y puede ser cualquier cosa (un número, un array, nada, un <script>...)
        if (!is_string($idConcello) || !isset(CONCELLOS[$idConcello])) {
            $this->response->clear('tempo');
            // textContent: el navegador lo escribe como texto, no como HTML (no hace falta escaparlo)
            $this->response->assign('aviso', 'textContent', 'Elige un concello de la lista.');
            $this->response->assign('aviso', 'className', 'aviso error');
            return;
        }
        $concello = CONCELLOS[$idConcello];

        // 2) pedir la previsión a Open-Meteo; si el servicio no responde, un aviso claro (sin detalles técnicos)
        try {
            $prevision = (new OpenMeteo())->prevision($idConcello);
        } catch (RuntimeException $ex) {
            error_log($ex->getMessage());           // el detalle técnico va al registro de errores del servidor
            $this->response->clear('tempo');
            $this->response->assign('aviso', 'textContent', "Ahora mismo no se puede consultar el tiempo de {$concello['nombre']}: "
                . 'el servicio no responde. Inténtalo dentro de un rato.');
            $this->response->assign('aviso', 'className', 'aviso error');
            return;
        }

        // 3) dibujar la previsión en #tempo y borrar el aviso ("Consultando...")
        $this->response->html('tempo', htmlPrevision($concello, $prevision));
        $this->response->clear('aviso');
    }
}
