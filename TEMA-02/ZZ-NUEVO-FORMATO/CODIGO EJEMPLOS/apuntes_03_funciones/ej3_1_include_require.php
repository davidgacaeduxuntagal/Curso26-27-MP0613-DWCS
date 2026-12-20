<?php
/*
 * ej3_1_include_require.php — Diferencias entre include, require, include_once y require_once
 * ENLACE: https://www.php.net/manual/es/function.include.php
 * ENLACE: https://www.php.net/manual/es/function.require-once.php
 */
// include de un fichero que no existe: Warning y el script CONTINÚA (devuelve false)
$resultado = @include __DIR__ . '/no_existe.php';   // la @ oculta el aviso solo para este ejemplo
var_dump($resultado);                                // bool(false)
echo "Después del include sigo aquí\n";              // Después del include sigo aquí

// *_once: la segunda vez no se vuelve a incluir (y devuelve true)
var_dump(require_once __DIR__ . '/funciones.inc.php');   // int(1)
var_dump(require_once __DIR__ . '/funciones.inc.php');   // bool(true)  (ya estaba incluido)
var_dump(esPrimo(7));                                    // bool(true)

// Un fichero incluido puede devolver un valor con return: muy usado para ficheros de configuración
$config = require __DIR__ . '/config.php';
echo "Conectar a {$config['servidor']} con el usuario {$config['usuario']}\n";   // Conectar a localhost con el usuario gestor

// require de un fichero que no existe: Warning y después lanza un Error. Si nadie lo captura, es un
// "Fatal error: Uncaught Error: Failed opening required ..." y el script SE DETIENE
try {
    @require __DIR__ . '/no_existe.php';
} catch (Error $e) {
    // Desde PHP 8.0 ese Error se puede capturar con try/catch (se ve en el apartado de excepciones)
    echo get_class($e), ": ", substr($e->getMessage(), 0, 24), "...\n";   // Error: Failed opening required ...
}
echo "Como hemos capturado el Error, el script sigue\n";
