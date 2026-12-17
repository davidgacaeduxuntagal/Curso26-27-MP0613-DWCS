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

// TODO: class Tablon extends FuncComponent
    // TODO: public filtrar(mixed $filtro): las incidencias del aula, el estado y el texto del formulario fFiltro
    // TODO: public crear(mixed $datos): dar de alta la incidencia del formulario fNueva (errores junto a cada campo)
    // TODO: public cambiarEstado(mixed $id, mixed $estado, mixed $comentario): SOLO la coordinación, y solo al estado siguiente
    // TODO: public borrar(mixed $id): quien la creó, mientras esté abierta, o la coordinación
