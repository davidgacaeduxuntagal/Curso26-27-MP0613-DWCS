<?php
/*
 * Perdidos\Plantillas: envuelve BladeOne (eftec/bladeone) para que cada página solo tenga que escribir
 * (new Plantillas())->mostrar('listado', [...datos...]). Añade a todas las vistas lo que necesita la
 * plantilla común (el mensaje flash, el conserje identificado y el token CSRF).
 */
// tipos estrictos, namespace Perdidos y las clases que se usan
declare(strict_types=1);

namespace Perdidos;

use eftec\bladeone\BladeOne;

// final class Plantillas: un objeto BladeOne con las carpetas views/ y cache/
final class Plantillas
{
    // private BladeOne $blade
    private BladeOne $blade;

    // __construct(): crea BladeOne con rutas absolutas (__DIR__): funcionan se llame desde la página que se llame
    public function __construct()
    {
        // views/: las plantillas *.blade.php;  cache/: las plantillas ya compiladas a PHP (las crea BladeOne)
        // MODE_AUTO: vuelve a compilar una plantilla solo si ha cambiado desde la última vez
        $this->blade = new BladeOne(__DIR__ . '/../views', __DIR__ . '/../cache', BladeOne::MODE_AUTO);
    }

    // public function mostrar(string $vista, array $datos = []): void -> pinta la vista con sus datos y los comunes
    public function mostrar(string $vista, array $datos = []): void
    {
        // el mensaje flash (sale una sola vez: sacar() lo borra de la sesión)
        $datos['mensaje'] = Sesion::sacar('mensaje');
        // el conserje identificado (o null) y el token CSRF para los formularios POST
        $datos['conserje'] = Sesion::conserje();
        $datos['token'] = Sesion::token();
        // run() compila la vista (si hace falta) y devuelve el HTML. Los nombres usan puntos en vez de /:
        // 'listado' es views/listado.blade.php y 'plantillas.base', views/plantillas/base.blade.php
        echo $this->blade->run($vista, $datos);
    }
}
