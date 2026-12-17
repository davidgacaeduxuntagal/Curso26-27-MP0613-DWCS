# CRUD de productos con programación orientada a objetos

Aplicación que gestiona la tabla `productos` de la base de datos `proyecto` con clases.

- `class/`: una clase por tabla (`Usuario`, `Familia`, `Producto`) que hereda de `Conexion` (la conexión PDO,
  compartida por todos los objetos). El fichero se llama igual que la clase: lo necesita la autocarga.
- `public/`: las páginas que se abren en el navegador. Es la única carpeta que debería estar publicada en el
  servidor web (en Apache, el `DocumentRoot`).
- `comun.php`: sesión, `spl_autoload_register()`, manejador de excepciones y funciones de ayuda (`e()`,
  `redirigir()`, `flash()`, token CSRF). `formulario-producto.php` y `vista-formulario.php`: lo que comparten
  crear y actualizar.

Los invitados ven el listado y el detalle; con **admin / secreto** o **gestor / pass** se puede crear, actualizar y
borrar. Base de datos: `../datos/proyecto.sql`, `../datos/datosProyecto.sql` y `../datos/usuarios.sql`.
Para probarla: `php -S localhost:8000 -t public` desde esta carpeta y abrir http://localhost:8000/listado.php
(o copiar la carpeta a `htdocs` y abrir `.../05-poo-crud/public/listado.php`).
