# Listados con Blade

Listados de productos y familias de la base de datos `proyecto` separando la lógica (clases en `src/`, con el
namespace `Clases`) de la presentación (plantillas Blade en `views/`).

| Carpeta | Contenido |
|---|---|
| `public/` | `productos.php` y `familias.php`: los controladores (lo único accesible desde el navegador). |
| `src/` | `Conexion`, `Familia`, `Producto` (namespace `Clases`, autoload PSR-4 de Composer). |
| `views/` | `plantillas/plantilla1.blade.php` (esqueleto común) y las dos vistas. |
| `cache/` | Plantillas compiladas por BladeOne (el servidor web necesita permiso de escritura). |
| `vendor/` | Lo crea Composer. |

Instalación: `composer install` en esta carpeta (crea `vendor/`; usa `eftec/bladeone`, la versión de Blade que
funciona sin Laravel). En Linux: `chmod 775 cache` y que el grupo sea el del servidor web (`www-data`).
Prueba: `php -S localhost:8000 -t public` y abre http://localhost:8000/productos.php.
