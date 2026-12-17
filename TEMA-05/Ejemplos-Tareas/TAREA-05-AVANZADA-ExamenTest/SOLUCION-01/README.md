# TAREA-05 AVANZADA: Examen tipo test — SOLUCIÓN-01

Enfoque: **programada a partir del autómata** de `../DIAGRAMA ESTADO-TRANSICION/Automata-ExamenTest.pdf`
(4 estados, 7 eventos entrantes, uno de ellos **interno**, y 7 transiciones). El estado y sus variables están en
**`$_SESSION`**.

- `automata.php`: las constantes, `PAGINAS` (la página de cada estado), la tabla `AUTOMATA[estado][evento]` y
  `transitar()`, con un `case` por transición.
- `comun.php`: la sesión, `exigirEstado()` (el control de acceso: cada página exige su estado), `eventoInterno()`
  (el tiempo), las validaciones, la corrección y la cabecera con el mensaje flash.
- `evento.php`: el único destino de los formularios; no escribe nada: evento interno, `transitar()` y redirección.
- `index.php`, `pregunta.php`, `revision.php` y `resultado.php`: una página por estado.
- `preguntas.php`: las preguntas (un `return` con el array). `config.php`: la duración y la cookie.

Cómo probarla: copia la carpeta a `htdocs` o lanza `php -S localhost:8000` en ella y abre http://localhost:8000.
Para no esperar 10 minutos al probar el tiempo límite:

    EXAMEN_SEGUNDOS=20 php -S localhost:8000          (en PowerShell: $env:EXAMEN_SEGUNDOS = 20; php -S localhost:8000)

## Construcción paso a paso

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición a partir del autómata, solo con TODOs (`preguntas.php` ya trae los datos). |
| paso2 | La sesión, los estados con su página y el control de acceso por estado. |
| paso3 | `evento.php` (POST, redirección, GET, con mensajes flash), la tabla, `transitar()` y T1 *Empezar*. |
| paso4 | T2 *Responder* y T3 *Ir*: el formulario con la respuesta guardada y la navegación. |
| paso5 | T4 *Revisar*, T5 *Entregar* (con las preguntas en blanco), la corrección y T7 *Salir*. |
| paso6 | El tiempo límite: T6, el evento interno, y la recarga automática. |
| **paso7 (último)** | **Solución completa.** Añade PL0 (el contador `paso` contra las páginas anticuadas) y la cookie del nombre. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o ficheros, botón derecho y *Comparar seleccionados*.

**Terminal** (desde esta carpeta):

    git diff --no-index "PASO A PASO/paso5" "PASO A PASO/paso6"
    git diff --no-index "PASO A PASO/paso6/automata.php" "PASO A PASO/paso7/automata.php"

## Propuesta de uso en clase

1. Entregar el enunciado y pedir el **autómata** antes de programar. Preguntar qué desaparece respecto al tema 2
   (comprobar el estado recibido) y qué aparece (la página anticuada, el evento que nadie manda).
2. Entregar el **paso3** (se puede empezar, pero no responder) y pedir las transiciones.
3. Al corregir, revisar el diff **paso5 → paso6**: son 32 líneas y cambian el comportamiento de todas las páginas.
   Poner un punto de ruptura en `eventoInterno()` y cambiar `fin` en el panel de variables para provocar el evento.
4. Con el **paso6**, abrir el examen en dos pestañas y responder en las dos; después, lo mismo con el **paso7**.
5. Quitar el `<meta http-equiv="refresh">` con las herramientas del navegador y comprobar que el tiempo se acaba
   igual.
