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

    // public crear(mixed $datos): dar de alta la incidencia del formulario fNueva (errores junto a cada campo)
    public function crear(mixed $datos = null): void
    {
        $usuario = AyudasTablon::usuario($this->response);
        if ($usuario === null) {
            return;
        }
        $datos = is_array($datos) ? $datos : [];
        $aulaId = filter_var(AyudasTablon::texto($datos, 'aula'), FILTER_VALIDATE_INT);
        $equipo = AyudasTablon::texto($datos, 'equipo');
        $descripcion = AyudasTablon::texto($datos, 'descripcion');

        // validar en el servidor (aunque el navegador ya valide con required y maxlength)
        $errores = ['aula' => '', 'equipo' => '', 'descripcion' => ''];
        if ($aulaId === false || !isset(Incidencias::aulas()[$aulaId])) {
            $errores['aula'] = 'Elige un aula de la lista.';
        }
        if (mb_strlen($equipo) < 2 || mb_strlen($equipo) > 40) {
            $errores['equipo'] = 'Escribe el equipo (de 2 a 40 caracteres): PC-07, proyector...';
        }
        if (mb_strlen($descripcion) < 10 || mb_strlen($descripcion) > 500) {
            $errores['descripcion'] = 'Describe el problema (de 10 a 500 caracteres).';
        }
        // cada mensaje en el <span> de su campo (vacío si ese campo está bien)
        foreach ($errores as $campo => $error) {
            $this->response->assign("error-$campo", 'innerHTML', e($error));
        }
        if (array_filter($errores) !== []) {
            $this->response->clear('mensaje');
            return;
        }

        $id = Incidencias::crear($aulaId, $equipo, $descripcion, $usuario->id);
        $this->response->prepend('cuerpo', 'innerHTML', filaIncidencia(Incidencias::buscar($id), $usuario));
        $this->response->clear('sinResultados');
        // limpiar el formulario
        $this->response->assign('nueva-aula', 'value', '');
        $this->response->assign('nueva-equipo', 'value', '');
        $this->response->assign('nueva-descripcion', 'value', '');
        $this->response->html('mensaje', "Incidencia n.º $id registrada.");
        AyudasTablon::contadores($this->response);
    }

    // public cambiarEstado(mixed $id, mixed $estado, mixed $comentario): SOLO la coordinación, y solo al estado siguiente
    public function cambiarEstado(mixed $id = null, mixed $estado = null, mixed $comentario = null): void
    {
        $usuario = AyudasTablon::usuario($this->response);
        if ($usuario === null) {
            return;
        }
        if (!$usuario->esCoordinacion()) {
            $this->response->alert('Solo la coordinación TIC puede cambiar el estado de una incidencia.');
            return;
        }
        $id = AyudasTablon::id($id);
        $incidencia = $id === null ? null : Incidencias::buscar($id);
        if ($incidencia === null) {
            $this->response->alert('Esa incidencia no existe.');
            return;
        }
        $actual = Estado::from($incidencia['estado']);
        $nuevo = Estado::desde($estado);
        if ($nuevo === null || $nuevo !== $actual->siguiente()) {
            $this->response->alert($actual === Estado::Resuelta
                ? 'Esa incidencia ya está resuelta.'
                : 'Una incidencia «' . $actual->etiqueta() . '» solo puede pasar a «' . $actual->siguiente()->etiqueta() . '».');
            return;
        }
        $comentario = is_string($comentario) ? trim($comentario) : '';
        if ($nuevo === Estado::Resuelta && (mb_strlen($comentario) < 5 || mb_strlen($comentario) > 300)) {
            $this->response->html('error-comentario', 'Explica cómo se ha resuelto (de 5 a 300 caracteres).');
            return;
        }
        if (!Incidencias::cambiarEstado($id, $actual, $nuevo, $nuevo === Estado::Resuelta ? $comentario : null)) {
            $this->response->alert('Alguien acaba de cambiar esa incidencia. Recarga la página.');
            return;
        }

        // la fila cambia de contenido y de clase (color), sin rehacer la tabla
        $this->response->html("inc-$id", celdasIncidencia(Incidencias::buscar($id), $usuario));
        $this->response->assign("inc-$id", 'className', 'estado-' . $nuevo->value);
        if ($nuevo === Estado::Resuelta) {
            $this->response->call('cerrarResolver');         // la función de tablon.js que cierra la ventana
        }
        $this->response->html('mensaje', "Incidencia n.º $id: " . $nuevo->etiqueta() . '.');
        AyudasTablon::contadores($this->response);
    }

    // public borrar(mixed $id): quien la creó, mientras esté abierta, o la coordinación
    public function borrar(mixed $id = null): void
    {
        $usuario = AyudasTablon::usuario($this->response);
        if ($usuario === null) {
            return;
        }
        $id = AyudasTablon::id($id);
        $incidencia = $id === null ? null : Incidencias::buscar($id);
        if ($incidencia === null) {
            $this->response->alert('Esa incidencia no existe.');
            return;
        }
        if (!$usuario->puedeBorrar($incidencia)) {
            $this->response->alert('Solo puedes borrar las incidencias que has creado tú y mientras están abiertas.');
            return;
        }
        if (!Incidencias::borrar($id, $usuario->esCoordinacion() ? null : $usuario->id)) {
            $this->response->alert('Alguien acaba de cambiar esa incidencia. Recarga la página.');
            return;
        }
        $this->response->remove("inc-$id");
        $this->response->html('mensaje', "Incidencia n.º $id borrada.");
        AyudasTablon::contadores($this->response);
    }
}
