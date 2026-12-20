# TAREA-05 AVANZADA: Acceso en dos pasos — SOLUCIÓN-01

Enfoque: **programada a partir del autómata** de `../DIAGRAMA ESTADO-TRANSICION/Automata-AccesoDosPasos.pdf`
(4 estados, 7 eventos entrantes, **dos de ellos internos**, y 7 transiciones). Es el autómata de la **sesión de un
navegador**: anónimo, esperando el código, dentro o bloqueado.

- `automata.php`: las constantes, `PAGINAS`, la tabla `AUTOMATA[estado][evento]`, `transitar()` y las acciones
  (`nuevoCodigo()`, `entrar()`, `salir()`, `bloquear()`, `confiarEnNavegador()`) y el predicado de la cookie
  firmada (`confianzaHasta()`).
- `comun.php`: la sesión, `exigirEstado()` (cada página exige su estado), `eventoInterno()` (fin del bloqueo e
  inactividad) y la cabecera con el mensaje flash.
- `evento.php`: el único destino de los formularios; no escribe nada.
- `index.php` (anónimo y bloqueado), `codigo.php` y `buzon.php` (esperando el código), `privado.php` y `actas.php`
  (dentro; `actas.php` exige además el rol).
- `usuarios.php`: los usuarios con el hash de su contraseña. Contraseñas de prueba: `Rodeira-1` (uxia) y
  `Rodeira-2` (breixo).

Cómo probarla: copia la carpeta a `htdocs` o lanza `php -S localhost:8000` en ella y abre http://localhost:8000.
Para probar el bloqueo, la caducidad del código y la inactividad sin esperar:

    ACCESO_BLOQUEO=10 ACCESO_CODIGO=20 ACCESO_INACTIVIDAD=15 php -S localhost:8000

(en PowerShell, `$env:ACCESO_BLOQUEO = 10` y las demás antes de `php -S localhost:8000`).

## Construcción paso a paso

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición a partir del autómata, solo con TODOs (`usuarios.php` ya trae los datos). |
| paso2 | La sesión, los estados con su página y el control de acceso por estado. |
| paso3 | `evento.php`, la tabla, `transitar()` y el primer paso: T1 (`password_verify()`), el código, el buzón simulado y T4 *Cancelar*. |
| paso4 | El segundo paso: T2 *Verificar* (caducidad y código), `entrar()` con identificador nuevo, la zona privada según el rol, T3 *Reenviar* y T5 *Salir*. |
| paso5 | El tiempo y los fallos: el contador de intentos, el bloqueo y los dos eventos internos (T6 y T7). |
| **paso6 (último)** | **Solución completa.** Añade el navegador de confianza: la cookie firmada (PL3, AC7) y «olvidar este navegador». |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o ficheros, botón derecho y *Comparar seleccionados*.

**Terminal** (desde esta carpeta):

    git diff --no-index "PASO A PASO/paso4" "PASO A PASO/paso5"
    git diff --no-index "PASO A PASO/paso5/automata.php" "PASO A PASO/paso6/automata.php"

## Propuesta de uso en clase

1. Entregar el enunciado y pedir el **autómata** antes de programar. Preguntar por qué hace falta el estado
   «esperando el código» y qué pasaría si, tras la contraseña, se guardara ya el usuario en la sesión.
2. Entregar el **paso3** y, antes de seguir, intentar entrar en `privado.php` con la contraseña correcta y sin el
   código.
3. Al corregir, revisar el diff **paso4 → paso5** (los eventos internos) y, con las duraciones acortadas, esperar
   al fin del bloqueo sin tocar nada: la página se recarga sola.
4. Con el **paso6**, mirar la cookie con las herramientas del navegador, cambiarle el usuario o la fecha y volver a
   entrar: pide el código.
5. Discutir la caja «Debes conocer» del documento del autómata: el bloqueo está en la sesión, así que bloquea al
   navegador y no a la cuenta.
