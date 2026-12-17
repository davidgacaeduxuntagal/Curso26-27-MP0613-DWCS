# Acceso con login a los listados (sesiones + Blade)

Amplía el ejemplo `06-blade-listados`: solo los usuarios validados pueden ver los productos y las familias.

| Fichero | Qué hace |
|---|---|
| `arranque.php` | Sesión, autoload de Composer, objeto `BladeOne`, `redirigir()` y `exigirLogin()`. |
| `public/login.php` | Muestra la vista `vistaLogin` (con el error de la sesión, si lo hay). |
| `public/validar.php` | *Action* del formulario: comprueba con `Clases\Usuario::isValido()` y redirige. |
| `public/portada.php` | Dos botones: productos y familias. |
| `public/productos.php`, `public/familias.php` | Listados (con `exigirLogin()`). |
| `public/cerrar.php` | Cierra la sesión (POST). |
| `views/` | `plantillas/plantilla1` (usuario + "Salir"), `plantillas/cabeza` (CSS) y las vistas. |

Instalación: `composer install`; base de datos `../datos/*.sql`; prueba con `php -S localhost:8000 -t public` y
http://localhost:8000/login.php (**admin / secreto** o **gestor / pass**).
