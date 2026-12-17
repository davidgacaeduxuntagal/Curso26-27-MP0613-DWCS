# Ejemplos de código: sesiones, autenticación y aplicaciones por capas

Código de los apuntes, actualizado a PHP 8 (probado con PHP 8.2 y MariaDB 10.4 del XAMPP del aula).

## Antes de empezar

1. Crea la base de datos con los scripts de `datos/`, en este orden (phpMyAdmin → Importar, o
   `mysql -u root -p < fichero.sql`):
   - `proyecto.sql`: base de datos `proyecto`, sus tablas y el usuario `gestor` / `secreto`;
   - `datosProyecto.sql`: familias, productos, tiendas y stocks;
   - `usuarios.sql`: tabla `usuarios` con los usuarios de prueba **admin / secreto** y **gestor / pass**
     (contraseñas guardadas con `password_hash()`).
2. Copia esta carpeta a `htdocs` o ejecuta `php -S localhost:8000` en ella (en los proyectos con carpeta `public/`,
   `php -S localhost:8000 -t public`).
3. Si tu MySQL / MariaDB no usa el puerto 3306 (en algunos XAMPP es el 3307), cámbialo en la conexión del ejemplo.
   Los estilos (Bootstrap 5 y Font Awesome 6) se cargan desde un CDN: hace falta conexión a Internet para verlos.

## Contenido

| Carpeta | Contenido | Apartado de los apuntes |
|---|---|---|
| `01-autenticacion` | `c1_2.php` (variables `PHP_AUTH_*`), `c1_2b.php` (pedir credenciales con `header()`), `e1_2.php` (usuario fijo), `e1_3.php` (usuarios de la base de datos con `password_verify()`), `crear-hash.php`, `ejemplo.htaccess` | 1 |
| `02-cookies` | `e2.php`: instante de la última visita en una cookie | 2 |
| `03-sesiones` | `visitas.php` (contador y array en la sesión) y `e3_2.php` (registro de visitas con autenticación HTTP) | 3 |
| `comun` | `conexion-proyecto.php`: conexión y comprobación de credenciales de los ejemplos 02 y 03 | 2 y 3 |
| `04-tienda-sesiones` | Tienda online: login, listado, cesta, pago y cierre de sesión | 3.5 y 4 |
| `05-poo-crud` | CRUD de productos con clases en `class/`, autocarga, token CSRF y mensajes *flash* | 6 |
| `06-blade-listados` | Listados de productos y familias con namespaces, Composer y Blade (`eftec/bladeone`) | 7 |
| `07-blade-login` | Ejercicio resuelto: acceso con login a los listados con Blade | 7.5 |
| `08-tarea-preferencias` | Solución de ejemplo: preferencias del usuario guardadas en la sesión | 3 |
| `09-tarea-jugadores` | Solución de ejemplo: jugadores de un equipo con Composer, Blade, Faker y códigos de barras EAN-13 (`sql/tabla.sql`) | 7 |

Los proyectos con Composer (`06`, `07` y `09`) incluyen `vendor/` para que funcionen sin instalar nada; si lo
borras, vuelve a crearlo con `composer install`. En Linux, el servidor web necesita permiso de escritura en su
carpeta `cache/`.
