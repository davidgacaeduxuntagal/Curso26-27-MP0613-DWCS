# TAREA-05 AVANZADA: Escape del instituto — SOLUCIÓN-01

Enfoque: el autómata de `../DIAGRAMA ESTADO-TRANSICION/Automata-EscapeInstituto.pdf` (8 estados, 11 eventos
entrantes, uno de ellos **interno**, y 14 transiciones) está escrito **como datos**, y lo ejecuta un motor que no
sabe nada del juego.

- `src/Automata.php` (`Escape\Automata`): el motor. Recibe la tabla de eventos-estados, la tabla de transiciones y
  los eventos internos; `recibir()` busca la celda, ejecuta el primer camino cuyo predicado se cumple y comprueba
  los eventos internos. No tiene ningún `switch`.
- `src/Aventura.php` (`Escape\Aventura`): la definición. Constantes, textos y las dos tablas como arrays; los
  predicados y las acciones son funciones flecha.
- `src/Partida.php` (`Escape\Partida`): el estado y las variables de estado. Se guarda en `$_SESSION['partida']`.
- `src/Vista.php` (`Escape\Vista`): envuelve Blade.
- `public/index.php`: la única página. POST: evento al motor y redirección. GET: la vista del estado.
- `views/`: `plantilla`, `portada`, `sala` (los botones salen de la tabla) y `final`.

Cómo probarla:

    composer install
    php -S localhost:8000 -t public

y abrir http://localhost:8000. Con Composer 2.9 o posterior, `philo/laravel-blade` solo se instala con
`"audit": {"block-insecure": false}` en `config` (ya está en `composer.json`). Ni la solución ni los pasos llevan
`vendor/`: hay que hacer `composer install` en la carpeta que se quiera probar.

Solución del juego (11 movimientos, 12 si se lee el tablón): registrar el aula, abrir, conserjería, registrar, (leer el tablón), volver,
biblioteca, registrar, volver, vestíbulo, teclear `0613` y abrir.

## Construcción paso a paso

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición a partir del autómata, solo con TODOs. |
| paso2 | Composer (autoload PSR-4 y Blade), `Vista`, la plantilla y la portada, y `Partida` guardada en la sesión. |
| paso3 | El motor: `Automata` ejecuta una tabla de eventos-estados y una tabla de transiciones que recibe como datos (todavía sin juego). |
| paso4 | El juego: `Aventura` define las tablas (T1 a T3: empezar y salir del aula); eventos por POST y la vista de una sala con los botones que salen de la tabla. |
| paso5 | El resto del mapa y los finales (T4 a T12 y T14): solo filas nuevas en las tablas y una vista; el motor no se toca. |
| **paso6 (último)** | **Solución completa.** Añade el evento interno (T13, la ronda): una columna en la tabla, una transición y seis líneas en el motor. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o ficheros, botón derecho y *Comparar seleccionados*.

**Terminal** (desde esta carpeta):

    git diff --no-index "PASO A PASO/paso4/src" "PASO A PASO/paso5/src"
    git diff --no-index --stat "PASO A PASO/paso5" "PASO A PASO/paso6"

## Propuesta de uso en clase

1. Entregar el enunciado y pedir el **autómata** antes de programar: es el más grande de los que han hecho, pero
   cada sala se piensa por separado.
2. Entregar el **paso3** (el motor, sin juego) y pedir `Aventura` con las tablas de su diseño: no tienen que
   programar el autómata, tienen que **copiarlo**.
3. Al corregir, revisar el diff **paso4 → paso5**: `src/Automata.php` y `public/index.php` casi no cambian (en la
   página, solo la elección de la vista del final), y el juego pasa de dos salas a cinco.
4. Poner un punto de ruptura en `Automata::camino()` y pulsar *Abrir la puerta* en el vestíbulo sin la llave, con
   ella, y con ella y la alarma desactivada: se ve qué camino se elige cada vez.
5. Pedir una sala nueva (el gimnasio) y comprobar que nadie ha tocado el motor.
