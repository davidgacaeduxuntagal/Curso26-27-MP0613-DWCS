# Requisitos — TAREA-05 (AVANZADA): Acceso en dos pasos

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Tema 5 (parte 1)**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R9) del que procede cada uno. Los criterios de aceptación se
aplican en el orden en que están escritos, en una misma sesión.

## Glosario

| Término | Significado |
|---|---|
| Acceso a medias | La contraseña era correcta, pero falta el código: el usuario todavía no está dentro. |
| Buzón simulado | Página que muestra el código que en una aplicación real se enviaría por correo o SMS. |
| Evento interno | *FinBloqueo* e *Inactividad*: los produce el paso del tiempo, no un formulario. |
| Navegador de confianza | El que tiene una cookie firmada por el servidor para un usuario: no necesita el segundo paso. |

---

## 1. Requisitos funcionales

### RF-01. Diseño con el autómata y control de acceso
| | |
|---|---|
| **Origen** | R1, R2 |
| **Descripción** | Una página por estado; `evento.php` redirige. |
| **Criterios de aceptación** | Sin entrar, `privado.php`, `codigo.php`, `buzon.php`, `actas.php` y `evento.php` (GET) muestran la página de acceso. Un evento que el estado no admite (*Entrar* a medias o dentro, un POST sin botón): "Eso no se puede hacer ahora.". |

### RF-02. Primer paso
| | |
|---|---|
| **Origen** | R3, R9 |
| **Descripción** | Contraseña con `password_verify()`; aviso único. |
| **Criterios de aceptación** | `uxia` con contraseña mala, `nadie` con una buena, arrays o `<script>` como usuario: siempre "Usuario o contraseña incorrectos" (sin `<script>` en la página). `uxia` / `Rodeira-1`: "Verificación en dos pasos", "Hola, Uxía Rey. La contraseña es correcta."; `privado.php` e `index.php` siguen mostrando la página del código. |

### RF-03. Segundo paso
| | |
|---|---|
| **Origen** | R4 |
| **Descripción** | Código de 6 cifras con caducidad; buzón simulado; reenviar y cancelar. |
| **Criterios de aceptación** | `buzon.php`: "Tu código de verificación es" y 6 cifras. *Cancelar*: el formulario de acceso, y `buzon.php` ya no muestra ningún código. Código `abc`: "Código incorrecto". *Enviar otro código*: "Te hemos enviado un código nuevo. El anterior ya no vale." y el anterior da "Código incorrecto". El código nuevo: la zona privada. Verificar pasado el tiempo del código: "El código ha caducado: vuelve a identificarte.". |

### RF-04. Zona privada, roles y salir
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | Contenido según el rol; página solo para el profesorado. |
| **Criterios de aceptación** | Uxía: "Hola, Uxía Rey (alumnado).", "Tus notas del primer trimestre"; `actas.php`: "Esa página es solo para el profesorado.". Breixo: "Tus grupos" y `actas.php` con "Pendiente de firma". *Cerrar la sesión*: "Has cerrado la sesión." y `privado.php` vuelve a mostrar el acceso. |

### RF-05. Fallos, bloqueo y eventos internos
| | |
|---|---|
| **Origen** | R6, R7 |
| **Descripción** | Contador, bloqueo temporal, fin del bloqueo e inactividad. |
| **Criterios de aceptación** | Tres contraseñas malas: "...Te quedan 2 intentos.", "...Te queda 1 intento.", "Demasiados intentos fallidos." con "Acceso bloqueado. Podrás volver a intentarlo dentro de" y sin el campo de la contraseña. Bloqueado, la contraseña buena: "Eso no se puede hacer ahora."; `privado.php`: "Acceso bloqueado". Pasado el bloqueo, la contraseña buena: "Verificación en dos pasos". Tres códigos malos: bloqueado otra vez; pasado el tiempo, `index.php`: "Ya puedes volver a intentarlo.". Dentro, dos peticiones separadas menos que el plazo: sigue dentro; una pasado el plazo (una página o *Cerrar la sesión*): "Sesión cerrada por inactividad.". |

### RF-06. Navegador de confianza
| | |
|---|---|
| **Origen** | R8 |
| **Descripción** | Cookie firmada que evita el segundo paso a un usuario. |
| **Criterios de aceptación** | Verificar con la casilla: "Este navegador es de confianza hasta el" y la casilla "Olvidar este navegador". Salir y entrar con contraseña mala: "Usuario o contraseña incorrectos" (la cookie no sustituye a la contraseña). Con la buena: la zona privada sin pedir código. `breixo` en ese navegador: se le pide el código. Uxía sale con *Olvidar* y vuelve a entrar: se le pide el código. |

---

## 2. Requisitos no funcionales

| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8 (XAMPP o `php -S`); sesiones y cookies; sin base de datos ni JavaScript. | Tema 5 |
| RNF-02 | De las contraseñas solo se guarda el hash de `password_hash()`. | R3 |
| RNF-03 | Con la contraseña correcta y sin el código no se puede ver ninguna página privada. | R3, R4 |
| RNF-04 | Identificador de sesión nuevo al entrar y al salir; cookies con `httponly` y `samesite`. | R5, R8 |
| RNF-05 | La cookie de confianza no se puede falsificar ni alargar sin la clave del servidor. | R8 |
| RNF-06 | Después de cada POST se redirige; todo lo que llega se valida y toda la salida se escapa. | R2, R9 |
| RNF-07 | El diagrama y las tablas se entregan en PDF junto al código, en el repositorio privado de GitHub del alumno (carpeta `TEMA-05`). | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Límite de reenvíos.
- Cambio de contraseña obligatorio.
- Bloqueo por usuario guardado fuera de la sesión.
