# Jugadores de un equipo (solución de ejemplo con Composer, Blade, Faker y códigos de barras)

| Carpeta / fichero | Contenido |
|---|---|
| `composer.json` | Dependencias: `eftec/bladeone` (plantillas Blade), `fakerphp/faker` (datos de prueba), `picqer/php-barcode-generator` (códigos de barras); autoload PSR-4 `Clases\` → `src/`. |
| `sql/tabla.sql` | Base de datos `practicaUnidad5` y tabla `jugadores` (dorsal único o NULL, código de barras único). |
| `src/` | `Conexion` (abstracta, conexión compartida) y `Jugadores` (consultas, `create()`, `eanValido()`). |
| `arranque.php` | Sesión, autoload, BladeOne, `redirigir()` y `flash()`. |
| `public/` | `index.php` (instalación o listado), `instalacion.php`, `crearDatos.php` (POST, Faker), `jugadores.php`, `fcrear.php`, `generarCode.php`, `crearJugador.php`. |
| `views/` | Plantilla común y vistas `vinstalacion`, `vjugadores`, `vcrear`. |

Instalación: `mysql -u root -p < sql/tabla.sql`, `composer install` y `php -S localhost:8000 -t public`
(http://localhost:8000). En Linux, el servidor web necesita escribir en `cache/`.
