<?php
/*
 * src/Ajax/Tablon.php: la clase que publica Jaxon. En JavaScript: JaxonTablon.filtrar(...), JaxonTablon.crear(...)...
 *  - Hereda de Jaxon\App\FuncComponent: los métodos no devuelven nada (void) y escriben las órdenes en la respuesta
 *    de la petición, $this->response (html, assign, prepend, remove, alert, call, redirect...).
 *  - Va SIN espacio de nombres: Jaxon 5 no sabe atender las llamadas a una clase con namespace registrada con
 *    CALLABLE_CLASS (Composer la carga con "classmap").
 *  - Jaxon 5 rechaza las llamadas a los métodos privados y protegidos y a los que se heredan de FuncComponent,
 *    pero CUALQUIER método público de esta clase se puede llamar desde el navegador. Por eso aquí solo están los
 *    cuatro métodos que llama la página, cada uno con todas sus comprobaciones, y las ayudas que comparten están en
 *    otra clase que no se registra (AyudasTablon).
 *  - Jaxon crea un objeto nuevo en cada petición: lo que deba durar está en la sesión o en la base de datos.
 *  - Todo lo que llega a un método viene del navegador (cualquiera puede llamarlo desde la consola con otros
 *    valores, y llegan con su tipo de JSON: texto, número, true, null, array...): cada método comprueba la sesión,
 *    el rol y los argumentos antes de hacer nada.
 */
declare(strict_types=1);

use Jaxon\App\FuncComponent;
use Tic\Modelo\Estado;
use Tic\Modelo\Incidencias;

// class Tablon extends FuncComponent
class Tablon extends FuncComponent
{
    // public filtrar(mixed $filtro): las incidencias del aula, el estado y el texto del formulario fFiltro
    public function filtrar(mixed $filtro = null): void
    {
        $usuario = AyudasTablon::usuario($this->response);
        if ($usuario === null) {
            return;
        }
        // jaxon.getFormValues('fFiltro') llega como array asociativo de textos: ['aula' => '3', 'estado' => '', 'texto' => 'pc']
        $filtro = is_array($filtro) ? $filtro : [];
        $todoTexto = array_filter($filtro, 'is_string') === $filtro;          // nada de aula: 3, aula: ['1'], estado: true...
        $aula = AyudasTablon::texto($filtro, 'aula');
        $estado = AyudasTablon::texto($filtro, 'estado');
        $texto = AyudasTablon::texto($filtro, 'texto');
        // '' = todas; si no, el aula debe existir y el estado estar en la lista blanca del enum
        $aulaId = $aula === '' ? null : filter_var($aula, FILTER_VALIDATE_INT);
        $estadoElegido = $estado === '' ? null : Estado::desde($estado);
        if (!$todoTexto || $aulaId === false || ($aulaId !== null && !isset(Incidencias::aulas()[$aulaId]))
            || ($estado !== '' && $estadoElegido === null) || mb_strlen($texto) > 50) {
            $this->response->alert('El filtro no es válido.');
            return;
        }

        $incidencias = Incidencias::listar($aulaId, $estadoElegido, $texto);
        $filas = '';
        foreach ($incidencias as $incidencia) {
            $filas .= filaIncidencia($incidencia, $usuario);
        }
        $this->response->html('cuerpo', $filas);
        $this->response->html('sinResultados', $incidencias === [] ? 'No hay incidencias con ese filtro.' : '');
        $this->response->clear('mensaje');
    }

    // TODO: public crear(mixed $datos): dar de alta la incidencia del formulario fNueva (errores junto a cada campo)

    // TODO: public cambiarEstado(mixed $id, mixed $estado, mixed $comentario): SOLO la coordinación, y solo al estado siguiente

    // TODO: public borrar(mixed $id): quien la creó, mientras esté abierta, o la coordinación
}
