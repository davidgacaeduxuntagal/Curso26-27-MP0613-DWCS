# Requisitos — TAREA-05 (MEDIA): Inscripción en la carrera solidaria "Rodeira Corre"

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5, parte 1**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R14) del que procede cada uno. Los criterios de aceptación
suponen un navegador sin cookies de la aplicación (sesión nueva).

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| Asistente | Formulario largo repartido en varias pantallas (etapas) que se rellenan en orden. |
| Etapa | Cada pantalla del asistente: 1 datos (`index.php`), 2 carrera (`carrera.php`), 3 resumen (`resumen.php`). |
| Sesión | Datos que el servidor guarda para un navegador concreto, identificado por la cookie `PHPSESSID`. Se leen y escriben en `$_SESSION`. |
| Cookie | Dato pequeño que guarda el **navegador** y envía en cada petición (`$_COOKIE`). El usuario puede verlo y cambiarlo. |
| Mensaje *flash* | Mensaje que una página deja en la sesión para que la siguiente lo muestre una sola vez. |
| PRG | *Post/Redirect/Get*: después de procesar un POST se redirige con `Location`, para que recargar no repita la operación. |
| Edad el día de la carrera | Años cumplidos el 22/11/2026. |

---

## 1. Requisitos funcionales

### RF-01. Iniciar la sesión
| | |
|---|---|
| **Origen** | R1 |
| **Descripción** | Todas las páginas incluyen `comun.php`, que llama a `session_start()` antes de cualquier salida. |
| **Criterios de aceptación** | La primera respuesta de `index.php` incluye la cabecera `Set-Cookie: PHPSESSID=…`. Ninguna página muestra el aviso *headers already sent*. |

### RF-02. Mensajes *flash*
| | |
|---|---|
| **Origen** | R3 |
| **Descripción** | `guardarMensaje()` guarda `['tipo' => …, 'texto' => …]` en `$_SESSION['mensaje']`; `sacarMensaje()` lo devuelve y lo borra. `index.php` y `carrera.php` lo muestran como alerta de Bootstrap. |
| **Criterios de aceptación** | Después de confirmar, `index.php` muestra "¡Inscripción confirmada!"; si se recarga la página, el mensaje ya no sale. |

### RF-03. Etapa 1: datos personales
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Formulario POST con nombre, apellidos, correo y fecha de nacimiento, validado en el servidor. Si es correcto se guarda en `$_SESSION['inscripcion']['datos']` y se redirige a `carrera.php`. |
| **Reglas** | Nombre: 2-40 letras, espacios, `-` o `'`. Apellidos: 2-60. Correo: `FILTER_VALIDATE_EMAIL`. Fecha: `AAAA-MM-DD` real. Edad el día de la carrera: de 6 a 99 años. Un campo que llega como array cuenta como vacío. |
| **Salida** | Errores debajo de cada campo (`is-invalid`) y los valores escritos se mantienen. |
| **Criterios de aceptación** | `nombre=A, apellidos=(vacío), email=x, nacimiento=2026-13-01` → los cuatro errores. `nombre=<script>alert(1)</script>` → error de nombre y el valor sale escapado (no aparece `<script>alert(1)`). `nacimiento=2022-01-01` → "Para correr hay que tener entre 6 y 99 años … (tendrías 4)". Lucía Pérez Lago, `lucia@correo.es`, `2016-05-10` → pasa a la etapa 2. |

### RF-04. Etapa 2: distancias según la edad
| | |
|---|---|
| **Origen** | R2, R5 |
| **Descripción** | Muestra nombre y edad del corredor, los tres radios de distancia (desactivados los no permitidos), la talla y el dorsal solidario. Valida y guarda en `$_SESSION['inscripcion']['carrera']`; después redirige a `resumen.php`. |
| **Criterios de aceptación** | Para Lucía (nacida el 10/05/2016) sale "tendrás 10 años" y las distancias de 5 y 10 km con "no disponible para tu edad". `distancia=10k` → "Esa distancia no está permitida para tu edad.". `talla=XXL` → "Elige una talla de la lista.". `distancia[]=1k` → "Elige una distancia.". `distancia=1k, talla=S, solidario=on` → pasa al resumen. |

### RF-05. Etapa 3: resumen y precio
| | |
|---|---|
| **Origen** | R2, R6 |
| **Descripción** | Tabla con los datos, la edad, la distancia, la talla, el dorsal solidario y el precio = precio de la distancia + 3,00 € si es solidario. |
| **Criterios de aceptación** | Lucía, 1 km, talla S, solidario → "Carrera infantil (1 km)", "Talla S", "Sí (+3,00 €)" y precio **3,00 €**. Ana García (nacida el 03/03/1990), 10 km, sin solidario → "36 años" y **12,00 €**. |

### RF-06. Control de acceso a las etapas
| | |
|---|---|
| **Origen** | R7 |
| **Descripción** | Cada etapa comprueba en la sesión que las anteriores están hechas; si no, redirige con un mensaje *flash*. |
| **Criterios de aceptación** | Con la sesión vacía, `carrera.php` y `resumen.php` llevan a `index.php` con "Primero tienes que rellenar tus datos.". Con solo la etapa 1 hecha, `resumen.php` lleva a `carrera.php` con "Primero tienes que elegir tu carrera.". |

### RF-07. Volver atrás
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Los enlaces *Atrás* vuelven a la etapa anterior, que se rellena con lo guardado en la sesión. |
| **Criterios de aceptación** | Después de la etapa 1 de Lucía, `index.php` muestra `value="Lucía"`; en `carrera.php` sigue marcada la distancia elegida. |

### RF-08. Confirmar la inscripción
| | |
|---|---|
| **Origen** | R9 |
| **Descripción** | Al confirmar se genera el código `RC-XXXXXX` (6 caracteres hexadecimales en mayúsculas), se borra `$_SESSION['inscripcion']` y se redirige a `index.php` con el mensaje de confirmación. |
| **Criterios de aceptación** | El mensaje contiene "¡Inscripción confirmada! Tu código es RC-". El formulario de `index.php` vuelve a estar vacío. Pedir `resumen.php` después lleva a `index.php` con "Primero tienes que rellenar tus datos.". |

### RF-09. Cancelar la inscripción
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | `cancelar.php` con `accion=cancelar` (POST) borra el asistente de la sesión y vuelve a `index.php`. Por GET no hace nada (solo redirige). |
| **Criterios de aceptación** | Después de cancelar sale "Inscripción cancelada." y `resumen.php` ya no deja entrar. `GET cancelar.php` vuelve a `index.php` sin ningún mensaje. |

### RF-10. Recordar al corredor con una cookie
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | Si al confirmar se marca "Recordar…", se guarda la cookie `corredor` (JSON con nombre, apellidos y correo; 30 días; `httponly`; `samesite=Lax`). Si existe y es válida y el asistente está vacío, `index.php` saluda y rellena esos tres campos. |
| **Criterios de aceptación** | Ana confirma con la casilla marcada → `index.php` muestra "Hola de nuevo, Ana.", `value="García"` y `value="ana@correo.es"`. Si se confirma sin marcarla, no se crea la cookie. Una cookie `corredor` con un texto que no es JSON o sin alguno de los tres campos se ignora (sin avisos). |

### RF-11. Olvidar al corredor
| | |
|---|---|
| **Origen** | R12 |
| **Descripción** | `cancelar.php` con `accion=olvidar` caduca la cookie y vuelve a `index.php`. |
| **Criterios de aceptación** | Sale "Hemos olvidado tus datos en este navegador." y ya no aparecen el saludo ni `value="García"`. |

### RF-12. Inscripciones de la sesión
| | |
|---|---|
| **Origen** | R13 |
| **Descripción** | Cada confirmación añade `['codigo', 'corredor', 'distancia', 'precio']` a `$_SESSION['confirmadas']`. `index.php` muestra la tabla y el total. |
| **Criterios de aceptación** | Después de inscribir a Lucía (3,00 €) y a Ana (12,00 €), la tabla tiene las dos filas y "Total a pagar el día de la carrera" **15,00 €**. |

### RF-13. Cerrar la sesión
| | |
|---|---|
| **Origen** | R14 |
| **Descripción** | `cancelar.php` con `accion=cerrar` llama a `session_unset()` y `session_regenerate_id(true)` y vuelve a `index.php` con un mensaje. |
| **Criterios de aceptación** | Sale "Sesión cerrada." y ya no aparece la tabla de inscripciones. La cookie `PHPSESSID` del navegador ha cambiado de valor. |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | La aplicación está escrita en **PHP 8** y funciona en XAMPP o con `php -S`. | Tema 1 |
| RNF-02 | El estado entre páginas se guarda en `$_SESSION`; no se usan campos ocultos para el estado ni base de datos. | Enunciado |
| RNF-03 | Ficheros: `comun.php`, `index.php`, `carrera.php`, `resumen.php` y `cancelar.php`. | Enunciado |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-04 | Distancias, tallas, suplemento y fecha de la carrera son **constantes** en `comun.php`; ninguna página repite esos datos. | R2 |
| RNF-05 | Cada página tiene primero la lógica (comprobar, validar, guardar, redirigir) y después el HTML. | Buenas prácticas |
| RNF-06 | Código comentado, nombres en castellano y funciones auxiliares cortas (`e()`, `irA()`, `campo()`, `precio()`...). | Rúbrica |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-07 | Toda salida de datos del usuario (incluida la cookie) pasa por `htmlspecialchars`. | Tema 2 |
| RNF-08 | Se valida en el servidor todo lo que llega: campos de los formularios **y** el contenido de la cookie. | R5, R11 |
| RNF-09 | La cookie se guarda solo con el consentimiento del usuario, con `httponly` y `samesite=Lax`. | R11 |
| RNF-10 | Las acciones que cambian datos (confirmar, cancelar, olvidar, cerrar) se hacen por POST. | R10 |
| RNF-11 | Ninguna entrada (vacía, con arrays, con HTML) produce avisos de PHP. | Normas del módulo |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-12 | Bootstrap 5 y Font Awesome 6 (por CDN); barra de progreso con la etapa actual. | Enunciado |
| RNF-13 | Los formularios conservan lo escrito tanto si hay errores como al volver atrás. | R4, R8 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-14 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta `TEMA-05`, con capturas de las tres etapas, del mensaje de confirmación y de la cookie en las herramientas del navegador. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Guardar las inscripciones en una base de datos (con la sesión solo se ven las del propio navegador).
- Plazas limitadas por distancia, descuentos por número de inscripciones, caducidad del asistente.
- Enviar el código de inscripción por correo electrónico.
