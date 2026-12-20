# TAREA-04 AVANZADA: Duelo en red — SOLUCIÓN-01

Enfoque: **programada a partir del autómata** de `../DIAGRAMA ESTADO-TRANSICION/Automata-DueloEnRed.pdf`
(6 estados, 5 eventos entrantes, uno de ellos **interno**, y 5 transiciones). Es el autómata de **cada partida**:
su estado está en la fila de la tabla `partidas` y los eventos llegan de **dos navegadores**.

- `automata.php` tiene las constantes, la tabla `AUTOMATA[estado][evento]`, `crear()` (T1) y `transitar()`: una
  **transacción** que lee la fila con `SELECT ... FOR UPDATE`, hace el `switch` de las transiciones dentro del
  **bucle del evento interno** (si la partida queda en ST3, la tabla dice qué transición lo atiende) y guarda todas
  las variables de estado con un `UPDATE`. ST3 nunca se guarda.
- `funciones.php` tiene `clave()` y `quien()`: sin sesiones, cada jugador se identifica con una clave calculada con
  `hash_hmac()` que viaja en la URL.
- `partida.php` es la misma página para el jugador A, para el B y para un espectador: solo escribe la jugada de
  quien la mira.
- `bd.php` tiene la conexión y las consultas de lectura (entre ellas la clasificación, con `UNION ALL` y
  `GROUP BY`).

Cómo probarla: ejecuta `../duelo.sql` (phpMyAdmin o `mysql -u root -p < duelo.sql`), copia la carpeta a `htdocs`
o lanza `php -S localhost:8000` en ella y abre http://localhost:8000 en **dos navegadores** (o en una ventana
normal y otra privada). Los datos de conexión están en `config.php`.

## Construcción paso a paso

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición a partir del autómata, solo con TODOs. |
| paso2 | Conexión PDO, los estados y los eventos, y la portada con las partidas que esperan rival y las que se están jugando. |
| paso3 | T1 *Crear*, la clave de cada jugador (`clave()`, `quien()`) y la página de la partida según su estado y según quién la mira. |
| paso4 | El autómata en la base de datos: la tabla, `transitar()` con transacción, `FOR UPDATE` y el bucle del evento interno, y T2 *Unirse*. |
| paso5 | T3 *Jugar* y T4, el evento interno: resolver la ronda en la misma petición y terminar la partida. |
| **paso6 (último)** | **Solución completa.** Añade T5 *Abandonar*, la recarga automática de quien espera y la clasificación. |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o ficheros, botón derecho y *Comparar seleccionados*.

**Terminal** (desde esta carpeta):

    git diff --no-index "PASO A PASO/paso4/automata.php" "PASO A PASO/paso5/automata.php"
    git diff --no-index --stat "PASO A PASO/paso5" "PASO A PASO/paso6"

## Propuesta de uso en clase

1. Entregar el enunciado y pedir el **autómata de una partida** antes de programar. Discutir si «falta A» y «falta
   B» deben ser estados o variables de estado.
2. Entregar el **paso3** (se pueden crear partidas y verlas, pero no jugar) y pedir `transitar()`.
3. Al corregir, revisar el diff **paso4 → paso5** y depurar la segunda jugada de una ronda con un punto de ruptura
   en el `do … while`: se ve la segunda vuelta, con T4.
4. Con el código fuente de la página de un jugador delante, buscar la jugada del rival: no está.
5. Jugar por parejas con el **paso6**. Después, quitar el `FOR UPDATE` y preguntar qué puede pasar si los dos
   pulsan a la vez. Para verlo, añadir `sleep(3);` justo después de leer la partida en `transitar()` y jugar los
   dos en menos de 3 segundos, con el Apache de XAMPP (`php -S` atiende las peticiones de una en una y no sirve
   para esto): cada petición guarda su jugada y borra la del otro, y la ronda no se resuelve nunca. Con el
   `FOR UPDATE`, la segunda espera a la primera y la ronda se resuelve.

Comprobado al preparar la tarea con dos procesos de PHP a la vez sobre 10 partidas y una pausa de 0,4 s después de
la lectura: sin `FOR UPDATE`, las 10 pierden una jugada; con él, las 10 rondas se resuelven bien.
