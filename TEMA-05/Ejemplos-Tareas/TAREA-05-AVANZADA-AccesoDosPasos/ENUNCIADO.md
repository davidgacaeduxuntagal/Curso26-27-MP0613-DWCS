# TAREA-05 (nivel AVANZADO): Acceso en dos pasos

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5 (parte 1)**

## Caso práctico

La secretaría del instituto quiere una **zona privada** para el alumnado y el profesorado. **Juan** pide algo más
que usuario y contraseña: un **código de verificación** como segundo paso, **bloqueo** si alguien prueba
contraseñas, cierre de la sesión por **inactividad** y, para no molestar, la opción de **confiar en el navegador**
de casa.

**Carlos** empieza a escribir condiciones y se pierde. **María** le propone lo de siempre: «dibuja los estados. Un
navegador está **anónimo**, **a medias**, **dentro** o **bloqueado**. Lo demás son flechas».

## Enunciado

Diseña con el método de los **diagramas de estado-transición ampliados** (`Claude/tema-02/DIAGRAMAS
ESTADO-TRANSICION/00-Metodo`) el autómata del **acceso** y programa **a partir de él** la zona privada. El estado y
sus variables están en **`$_SESSION`**. No hay base de datos: los usuarios están en `usuarios.php` (un `return`
con el array), con la contraseña guardada como hash de `password_hash()`.

Usuarios de prueba: `uxia` / `Rodeira-1` (alumnado) y `breixo` / `Rodeira-2` (profesorado).

### Parte 1: el diseño

- **R1. Autómata.** Entrega, antes del código, el **diagrama de estado-transición ampliado** (con los **eventos
  internos** que produce el paso del tiempo) y las tablas de **descriptores**, **eventos-estados** y
  **transiciones**, con la **comprobación de los predicados**. Indica qué página corresponde a cada estado.
- **R2. Código que sigue el autómata.** Constantes, la tabla `AUTOMATA[estado][evento]` y **una** función
  `transitar()` con un `case` por transición. Como en el examen tipo test: una página por estado que **exige** su
  estado, y un único destino para los formularios (`evento.php`) que redirige y deja el aviso como mensaje flash.

### Parte 2: el acceso

- **R3. Primer paso.** Usuario y contraseña, comprobada con `password_verify()`. Si falla, el aviso es **el mismo**
  tanto si no existe el usuario como si la contraseña es incorrecta. Si es correcta, el usuario **todavía no está
  dentro**: se genera un código de 6 cifras con `random_int()`, que vale 2 minutos, y se pasa al segundo paso.
- **R4. Segundo paso.** La página del código explica que se ha «enviado» y enlaza con `buzon.php`, un **buzón
  simulado** que lo muestra (solo mientras se espera el código). Se puede **verificar**, pedir **otro código** (el
  anterior deja de valer) o **cancelar**. Un código caducado devuelve al primer paso.
- **R5. Entrar y salir.** Al entrar se llama a `session_regenerate_id(true)`. La zona privada saluda por el nombre
  y muestra un contenido distinto según el **rol**; `actas.php` es solo para el profesorado (los demás vuelven a la
  zona privada con un aviso). *Cerrar la sesión* devuelve al primer paso.
- **R6. Fallos y bloqueo.** Tres fallos seguidos (de contraseña o de código) **bloquean** el acceso 30 segundos. El
  aviso de cada fallo dice cuántos intentos quedan. Bloqueado, la página de acceso no muestra el formulario, dice
  cuánto falta y se recarga sola; nada de lo que se envíe sirve. Acertar la contraseña pone el contador a cero.
- **R7. Eventos internos.** *FinBloqueo* (ha pasado el tiempo de bloqueo) e *Inactividad* (más de 5 minutos sin
  pedir ninguna página estando dentro) los genera el programa al principio de **cualquier** petición. Después, el
  evento que mande el navegador se atiende en el estado que haya quedado.
- **R8. Navegador de confianza (cookie firmada).** Al verificar el código se puede marcar *Confiar en este
  navegador durante 30 días*: se guarda una cookie `usuario|caducidad|firma` (`httponly`, `samesite`), donde la
  firma es un `hash_hmac()` con una clave del servidor. Con esa cookie, **ese usuario** entra sin segundo paso. La
  zona privada dice hasta cuándo vale y permite **olvidar** el navegador al salir. Una cookie de otro usuario,
  caducada o con la firma cambiada no sirve.
- **R9. Entradas no válidas.** Un evento que el estado no admite no hace nada y se avisa. Los eventos internos no se
  pueden mandar desde un formulario. Ninguna entrada produce avisos de PHP ni se muestra sin escapar.

### Pistas

- Para que la respuesta tarde lo mismo exista o no el usuario, ejecuta siempre `password_verify()`, con un hash de
  relleno cuando no existe.
- Compara el código y la firma con `hash_equals()`.
- Lee las duraciones de variables de entorno para probar sin esperar:
  `define('SEGUNDOS_BLOQUEO', (int) (getenv('ACCESO_BLOQUEO') ?: 30));`.
- Estando dentro, cada petición es actividad: anota su hora.

### Ampliaciones opcionales

- Limitar cuántos códigos se pueden pedir.
- Obligar a cambiar la contraseña en el primer acceso.
- Guardar los fallos por usuario en un fichero o en una base de datos (bloquear la cuenta y no solo el navegador).

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Diagrama (con los eventos internos), tablas y comprobación de predicados (R1) | 2,00 |
| 2. Tabla, `transitar()`, una página por estado y `evento.php` con redirección (R2) | 1,25 |
| 3. Primer paso con `password_verify()` y aviso único (R3) | 1,00 |
| 4. Segundo paso: código, caducidad, reenviar y cancelar (R4) | 1,25 |
| 5. Entrar con identificador nuevo, contenido por rol y salir (R5) | 1,00 |
| 6. Fallos, bloqueo y eventos internos de tiempo (R6, R7) | 1,50 |
| 7. Navegador de confianza con cookie firmada (R8) | 1,50 |
| 8. Entradas no válidas, salida escapada y código documentado (R9) | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

- **Autómata**: [`DIAGRAMA ESTADO-TRANSICION/Automata-AccesoDosPasos.pdf`](DIAGRAMA%20ESTADO-TRANSICION/Automata-AccesoDosPasos.pdf)
  (y `.html`). Contiene el análisis, el diagrama, las tablas, la comprobación de predicados, el paso del autómata
  al código y las pruebas.
- **Código**: [`SOLUCION-01`](SOLUCION-01/), con su construcción paso a paso en
  [`SOLUCION-01/PASO A PASO`](SOLUCION-01/PASO%20A%20PASO/).
