<?php
/*
 * e06-BD.php
 *  BASES DE DATOS (6): ORGANIZAR EL CÓDIGO CON CLASES (PATRÓN REPOSITORIO)
 *  Clases (en e06-src/): Producto (readonly), ProductoRepositorio (todo el SQL), NombreCortoRepetido
 *  (excepción propia). Se ven: inyección de dependencias, spl_autoload_register, paginación, búsqueda
 *  (apartado 6 de los apuntes)
 *
 *  Si cada página escribe su propio SQL, la misma consulta acaba copiada en cinco sitios (y corregida en
 *  cuatro). Un repositorio reúne el SQL de una tabla en una clase con métodos de nombre claro: las páginas
 *  de la tarea solo llaman a buscar(), pagina(), crear(), actualizar() o borrar().
 *
 *  Necesita la base de datos "proyecto" del tema (datos/proyecto-completo.sql) y MariaDB arrancado.
 *  Los cambios se hacen dentro de una transacción que se deshace al final.
 *
 *  Cómo trabajar este fichero:
 *   1. Pon un punto de ruptura en la primera línea de código y ejecuta en modo depuración.
 *   2. Avanza con F10 y entra con F11 en los métodos del repositorio para ver el SQL que ejecutan.
 *   3. Los comentarios a la derecha indican el resultado esperado.
 */
require_once __DIR__ . '/utilidades.php';

spl_autoload_register(function (string $clase): void {
    $fichero = __DIR__ . '/e06-src/' . $clase . '.php';
    if (is_file($fichero)) {
        require $fichero;
    }
});

// ---------------------------------------------------------------------------------------------
// new ProductoRepositorio($pdo) — La conexión se le pasa al crearlo
// ENLACE: https://www.php.net/manual/es/language.oop5.decon.php#language.oop5.decon.constructor.promotion
// ENUNCIADO EJEMPLO: listado.php, detalle.php, crear.php... crean el repositorio con la misma conexión.
// NOTA: el repositorio no crea la conexión: la recibe (inyección de dependencias). Así todas las páginas
//       comparten una, y para probar se le puede dar otra (por ejemplo, la de una base de datos de pruebas).
// ---------------------------------------------------------------------------------------------
titulo('Crear el repositorio');
$pdo = conexionEjemplos();
$productos = new ProductoRepositorio($pdo);
ver('clase', get_class($productos));                                  // "ProductoRepositorio"

// ---------------------------------------------------------------------------------------------
// buscar — Un producto como objeto, o null
// ENLACE: https://www.php.net/manual/es/language.oop5.properties.php#language.oop5.properties.readonly-properties
// ENUNCIADO EJEMPLO: detalle.php?id=1 y detalle.php?id=999.
// NOTA: los nombres de las columnas (nombre_corto) no coinciden con los de las propiedades (nombreCorto):
//       por eso Producto::desdeFila() hace la traducción en lugar de usar FETCH_CLASS.
// ---------------------------------------------------------------------------------------------
titulo('buscar');
$consola = $productos->buscar(1);
ver('producto 1', $consola->nombre . ' (' . $consola->nombreCorto . ')'); // "Nintendo 3DS negro (3DSNG)"
ver('precio', $consola->precioFormateado());                          // "270,00 €"
ver('producto 999', $productos->buscar(999));                         // NULL
verError('cambiar una propiedad readonly', fn() => $consola->pvp = '1.00'); // "Error: Cannot modify readonly property Producto::$pvp"

// ---------------------------------------------------------------------------------------------
// contar y pagina — El listado paginado, con búsqueda y orden
// ENLACE: https://mariadb.com/kb/en/limit/
// ENUNCIADO EJEMPLO: listado.php muestra 5 productos por página con enlaces "anterior" y "siguiente".
// NOTA: el número de páginas sale de contar(): ceil(total / porPagina). La búsqueda escapa los comodines
//       de LIKE y el orden pasa por una lista blanca (ver e03-BD.php): lo que llega de la URL nunca se pega
//       en el SQL.
// ---------------------------------------------------------------------------------------------
titulo('contar y pagina');
$porPagina = 5;
$total = $productos->contar();
ver('productos', $total);                                             // 26
ver('páginas de 5', (int) ceil($total / $porPagina));                  // 6
$nombres = fn(array $lista) => array_map(fn(Producto $p) => $p->nombreCorto, $lista);
ver('página 2 por nombre', $nombres($productos->pagina(2, $porPagina))); // ['PIXMAIP4850', 'PIXMAMP252', 'PWSHTA3100PT', 'ZENMP48GB300', 'STYLUSSX515W']
ver('página 6 (la última)', $nombres($productos->pagina(6, $porPagina))); // ['TSSD16GBC10J'] (solo queda 1)
ver('página 7 (no existe)', $productos->pagina(7, $porPagina));       // []
ver('los 3 más caros', $nombres($productos->pagina(1, 3, '', 'precio', true))); // ['PBELLI810323', 'ACERAX3950', 'PS3320GB']
ver('buscando "kst"', $productos->contar('kst'));                      // 3
ver('buscando "kst", por precio', $nombres($productos->pagina(1, 10, 'kst', 'precio'))); // ['KSTMSDHC8GB', 'KSTDT101G2', 'KSTDTG332GBR']
ver('orden que no existe', $nombres($productos->pagina(1, 2, '', 'pvp; DROP TABLE productos'))); // ['ACERAX3950', 'ARCLPMP32GBN'] (por nombre)

// ---------------------------------------------------------------------------------------------
// familias — Las opciones del <select>
// ENUNCIADO EJEMPLO: el formulario de crear.php y update.php de la tarea.
// ---------------------------------------------------------------------------------------------
titulo('familias');
$familias = $productos->familias();
ver('número', count($familias));                                      // 15
ver('primera', array_key_first($familias) . ' => ' . reset($familias)); // "CAMARA => Cámaras digitales"

// ---------------------------------------------------------------------------------------------
// crear, actualizar y borrar
// ENLACE: https://www.php.net/manual/es/language.exceptions.extending.php
// ENUNCIADO EJEMPLO: las páginas crear.php, update.php y borrar.php de la tarea.
// NOTA: el repositorio convierte el error 1062 en una excepción NombreCortoRepetido: la página la captura
//       y muestra el mensaje junto al campo, sin saber nada de códigos de MariaDB. La excepción original
//       se guarda como "anterior" (getPrevious) para el registro de errores.
// ---------------------------------------------------------------------------------------------
titulo('crear, actualizar y borrar');
$pdo->beginTransaction();
$nuevo = new Producto(null, 'Ratón inalámbrico', 'RATONW', 'Ratón óptico con receptor USB', '12.95', 'ORDENA');
$guardado = $productos->crear($nuevo);
ver('id del nuevo', $guardado->id > 26);                               // true (el número depende de las veces que se haya ejecutado)
ver('lo encuentra', $productos->buscar($guardado->id)?->nombreCorto);  // "RATONW"
try {
    $productos->crear(new Producto(null, 'Otra consola', '3DSNG', null, '99.00', 'CONSOL'));
} catch (NombreCortoRepetido $e) {
    ver('repetido', $e->getMessage());                                 // "Ya existe un producto con el nombre corto 3DSNG"
    ver('error original', $e->getPrevious()->errorInfo[1]);            // 1062
}
$rebajado = new Producto($guardado->id, $guardado->nombre, $guardado->nombreCorto, $guardado->descripcion, '9.95', $guardado->familia);
ver('actualizar', $productos->actualizar($rebajado));                  // true
ver('actualizar sin cambios', $productos->actualizar($rebajado));      // true (existe, aunque no cambie nada)
ver('nuevo precio', $productos->buscar($guardado->id)->precioFormateado()); // "9,95 €"
ver('actualizar uno que no existe', $productos->actualizar($rebajado->conId(999))); // false
ver('borrar', $productos->borrar($guardado->id));                      // true
ver('borrar otra vez', $productos->borrar($guardado->id));             // false
$pdo->rollBack();
ver('productos tras deshacer', $productos->contar());                  // 26
