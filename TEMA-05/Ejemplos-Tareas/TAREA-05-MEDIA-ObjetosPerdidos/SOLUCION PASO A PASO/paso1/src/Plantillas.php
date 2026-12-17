<?php
/*
 * Perdidos\Plantillas: envuelve BladeOne (eftec/bladeone) para que cada página solo tenga que escribir
 * (new Plantillas())->mostrar('listado', [...datos...]). Añade a todas las vistas lo que necesita la
 * plantilla común (el mensaje flash, el conserje identificado y el token CSRF).
 */
// TODO: tipos estrictos, namespace Perdidos y las clases que se usan

// TODO: final class Plantillas: un objeto BladeOne con las carpetas views/ y cache/
    // TODO: private BladeOne $blade
    // TODO: __construct(): crea BladeOne con rutas absolutas (__DIR__): funcionan se llame desde la página que se llame
    // TODO: public function mostrar(string $vista, array $datos = []): void -> pinta la vista con sus datos y los comunes
        // TODO: el mensaje flash (sale una sola vez: sacar() lo borra de la sesión)
        // TODO: el conserje identificado (o null) y el token CSRF para los formularios POST
