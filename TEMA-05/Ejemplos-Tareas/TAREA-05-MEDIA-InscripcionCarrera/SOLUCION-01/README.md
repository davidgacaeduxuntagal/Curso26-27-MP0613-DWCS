# TAREA-05 MEDIA: Inscripción en la carrera "Rodeira Corre" — SOLUCIÓN-01

**Enfoque**: una página por etapa del asistente y un fichero común. Todo el estado está en el servidor, en la
sesión; la cookie solo guarda, si el usuario lo permite, su nombre y su correo para la próxima vez.

| Fichero | Qué hace |
|---|---|
| `comun.php` | `session_start()`, constantes (`DISTANCIAS`, `TALLAS`, `SUPLEMENTO_SOLIDARIO`, `FECHA_CARRERA`...) y funciones: `e()`, `irA()`, `campo()`, `guardarMensaje()` / `sacarMensaje()`, `edadEnLaCarrera()`, `distanciaPermitida()`, `precio()`, `euros()` y `corredorRecordado()` (lee y **valida** la cookie). |
| `index.php` | Etapa 1: datos personales → `$_SESSION['inscripcion']['datos']`. Saludo al corredor recordado y tabla de inscripciones de la sesión. |
| `carrera.php` | Etapa 2: distancia según la edad, talla y dorsal solidario → `$_SESSION['inscripcion']['carrera']`. |
| `resumen.php` | Etapa 3: resumen y precio; *Confirmar* crea el código, la cookie (si se marca) y la fila en `$_SESSION['confirmadas']`. |
| `cancelar.php` | Sin HTML: acciones por POST (`cancelar`, `olvidar`, `cerrar`) y vuelta a `index.php`. |

Contenido de la sesión mientras se rellena el asistente:

```php
$_SESSION = [
    'inscripcion' => [
        'datos'   => ['nombre' => 'Lucía', 'apellidos' => 'Pérez Lago', 'email' => '…', 'nacimiento' => '2016-05-10'],
        'carrera' => ['distancia' => '1k', 'talla' => 'S', 'solidario' => true],
    ],
    'confirmadas' => [ ['codigo' => 'RC-3FA09C', 'corredor' => 'Ana García', 'distancia' => '10k', 'precio' => 12.0] ],
    'mensaje'     => ['tipo' => 'success', 'texto' => '¡Inscripción confirmada! …'],    // solo hasta que se muestra
];
```

## Cómo probarla

Desde esta carpeta, `php -S localhost:8000` y abre http://localhost:8000 (o copia la carpeta a `htdocs`). Para
ver la sesión y la cookie: herramientas del navegador → *Aplicación* → *Cookies* (`PHPSESSID`, `corredor`), y la
cabecera `Set-Cookie` en la pestaña *Red*. Prueba también a quitar el `disabled` de un radio con el inspector y
enviar el formulario: el servidor lo rechaza.

## Construcción paso a paso

La carpeta [`PASO A PASO`](PASO%20A%20PASO/) tiene la aplicación completa tal como queda al terminar cada paso.
Todos los pasos se pueden ejecutar: lo que aún no está hecho no aparece.

| Paso | Qué se añade |
|---|---|
| paso1 | Descomposición del problema: cada fichero con sus TODO y el esqueleto HTML de cada etapa, sin código PHP. |
| paso2 | `comun.php` (sesión, constantes, `e()`, `irA()`, `campo()`, mensajes *flash*) y la etapa 1: validación, errores por campo, formulario pegajoso, guardar en la sesión y redirigir. |
| paso3 | Etapa 2: control de acceso, edad el día de la carrera, distancias desactivadas según la edad y validación en el servidor de lo que se podría manipular. |
| paso4 | Etapa 3 y `cancelar.php`: resumen, `precio()`, confirmar (código, borrar el asistente, PRG) y cancelar por POST. |
| paso5 | Cookie `corredor`: casilla de consentimiento, `setcookie()` con `httponly` y `samesite`, `corredorRecordado()` que valida la cookie, saludo, datos rellenados y "olvidar mis datos". |
| **paso6 (último)** | **Solución completa.** Lista de inscripciones confirmadas en la sesión con el total, y cerrar la sesión (`session_unset()` + `session_regenerate_id(true)`). |

## Cómo comparar dos pasos

**Visual Studio Code**: selecciona las dos carpetas o los dos ficheros, botón derecho y *Comparar seleccionados*
(para carpetas enteras, la extensión *Compare Folders*).

**Terminal**, desde esta carpeta (las comillas son necesarias por los espacios):

```bash
git diff --no-index "PASO A PASO/paso1" "PASO A PASO/paso2"
```

```bash
git diff --no-index --stat "PASO A PASO/paso4" "PASO A PASO/paso5"
```

## Propuesta de uso en clase

1. Entregar el enunciado y el **paso1**, y pedir que se completen los TODO en orden.
2. Si alguien se atasca, darle el paso siguiente como pista.
3. Al corregir, revisar en clase:
   - paso2 → paso3 en `carrera.php`: por qué hay que volver a comprobar en el servidor la distancia aunque el
     radio esté desactivado;
   - paso3 → paso4 en `resumen.php`: por qué se borra el asistente y se redirige después de confirmar (¿qué
     pasaría al recargar la página si no?);
   - paso4 → paso5: diferencia entre lo que guarda la **sesión** (en el servidor) y la **cookie** (en el
     navegador, que el usuario puede cambiar), y por qué la cookie solo se crea con su permiso.
