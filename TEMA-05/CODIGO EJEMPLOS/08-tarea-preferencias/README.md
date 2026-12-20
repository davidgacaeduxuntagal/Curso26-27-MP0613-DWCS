# Preferencias del usuario en la sesión (solución de ejemplo)

Dos páginas que comparten las preferencias guardadas en `$_SESSION['preferencias']`:

- `preferencias.php`: tres cuadros desplegables (idioma, perfil público, zona horaria) que muestran seleccionado lo
  guardado; el botón "Establecer preferencias" las valida y guarda y vuelve a la página con el mensaje
  "Preferencias de usuario guardadas.".
- `mostrar.php`: muestra las preferencias; "Borrar" las elimina ("Preferencias borradas." o "Debes fijar primero
  las preferencias." si no había) y "Establecer" vuelve al formulario.
- `opciones.php`: las listas de opciones (un único sitio para las dos páginas) y las funciones `e()` y `redirigir()`.

Prueba: `php -S localhost:8000` en esta carpeta y abre http://localhost:8000/preferencias.php.
