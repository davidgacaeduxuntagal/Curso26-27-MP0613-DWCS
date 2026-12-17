# Tienda online con sesiones (código de partida)

La tienda que ya conoces: login con `password_verify()`, listado de productos, cesta en la sesión, pago simulado y
cierre de sesión, sobre la base de datos `proyecto`. Es el punto de partida para añadirle funciones que usen un
servicio web (por ejemplo, consultar en qué tiendas hay unidades de un producto con el servicio SOAP de la carpeta
`20-servicio-tienda`).

| Página | Qué hace |
|---|---|
| `conexion.php` | Conexión PDO a la base de datos `proyecto` y funciones comunes (`consultarProducto()`, `e()`, `redirigir()`, `exigirLogin()`). |
| `cabeza-html.php`, `cabecera.php` | Trozos de HTML comunes: `<head>` con Bootstrap 5 / Font Awesome 6 (CDN) y la barra con la cesta, el usuario y "Salir". |
| `login.php` | Formulario de acceso; guarda el usuario en `$_SESSION['nombre']`. |
| `listado.php` | Productos con un botón "Añadir" (POST); los id elegidos se guardan en `$_SESSION['cesta']`. |
| `cesta.php` | Resumen de la cesta y total. |
| `pagar.php` | Fin de la compra simulado: vacía la cesta. |
| `cerrar.php` | Cierra la sesión por completo. |

Para probarla: carga `../datos/proyecto.sql`, `../datos/datosProyecto.sql` y `../datos/usuarios.sql`, copia la
carpeta a `htdocs` (o `php -S 127.0.0.1:8000` en esta carpeta) y entra con **admin / secreto** o **gestor / pass**.
Si tu MySQL usa otro puerto, cámbialo en `conexion.php`.
