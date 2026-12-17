# Requisitos — TAREA-06 (BÁSICA): El tiempo de las salidas de senderismo

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

Este documento detalla los requisitos de la tarea descrita en [ENUNCIADO.md](ENUNCIADO.md). La columna
**Origen** indica el requisito del enunciado (R1…R11) del que procede cada uno. Los valores de los criterios de
aceptación son los de las respuestas reales de Open-Meteo guardadas en `SOLUCION-01/respuestas` (15/12/2026, con
`MODO_SIN_RED=1`); con red, los números serán los del día en que se pruebe.

- **Requisitos funcionales (RF)**: *qué* debe hacer la aplicación.
- **Requisitos no funcionales (RNF)**: *cómo* debe hacerlo (tecnología, calidad, seguridad, organización del código…).

## Glosario

| Término | Significado |
|---|---|
| API web | URL que devuelve datos (aquí JSON) para que los use un programa; lo que se pide va en la *query string*. |
| Open-Meteo | Servicio meteorológico gratuito, sin clave: `https://api.open-meteo.com/v1/forecast`. |
| Columnas paralelas | Forma de `daily` en la respuesta: un array por variable; los datos del día `i` están en la posición `i` de cada uno. |
| `weather_code` | Código del tiempo de la Organización Meteorológica Mundial (0 despejado, 3 cubierto, 80 chubascos, 95 tormenta...). |
| Jaxon | Librería PHP (aquí, Jaxon 5) que convierte los métodos públicos de una clase PHP en funciones JavaScript (`JaxonTempo.prever(...)`) que hacen la petición AJAX y aplican la respuesta. |
| `FuncComponent` | Clase de Jaxon 5 de la que hereda la clase registrada; le da `$this->response`. |
| Respuesta de Jaxon | Lista de comandos (`html`, `assign`, `clear`...) que el método escribe en `$this->response` y el navegador aplica a la página. |
| Caché | Copia de la última respuesta de cada concello, en un fichero, que se reutiliza durante 30 minutos. |
| Modo sin red | Con `MODO_SIN_RED=1`, la aplicación lee respuestas guardadas en lugar de llamar a Open-Meteo (pruebas automáticas). |

---

## 1. Requisitos funcionales

### RF-01. Página con los concellos
| | |
|---|---|
| **Origen** | R1, R2 |
| **Descripción** | `public/index.php` muestra la próxima salida, el desplegable con los 8 concellos, los contenedores `#aviso` y `#tempo` y la cita de Open-Meteo. |
| **Criterios de aceptación** | Sale "Próxima salida: **Camiño dos Faros** (Fisterra)"; la opción `<option value="fisterra" selected>Fisterra · Camiño dos Faros</option>` está elegida; están `Folgoso do Courel · Devesa da Rogueira` y `Ribadeo · Praia das Catedrais`; al pie, "Open-Meteo.com". |

### RF-02. Llamada con Jaxon
| | |
|---|---|
| **Origen** | R3, R4 |
| **Descripción** | La clase `Tempo` (`extends FuncComponent`) está registrada en Jaxon; la página incluye el JavaScript de Jaxon (con `JaxonTempo.prever`) y `tempo.js`, que llama a `JaxonTempo.prever(id)` al cargar y al cambiar de concello. |
| **Criterios de aceptación** | El código de la página carga `jaxon.core.js` (jaxon-js 5), contiene `JaxonTempo = {` con `prever: (...args) => ...` y, después, `<script src="tempo.js"></script>`. Al abrirla, en F12 → Red hay un POST a `index.php` con el campo `jxncall` = `{"type":"class","name":"Tempo","method":"prever","args":["fisterra"]}`, la respuesta es `{"jxn":{"commands":[...]}}` y en la página aparece la previsión de Fisterra. Al elegir Cangas se ve "Consultando el tiempo de Cangas · Costa da Vela e Cabo Home..." y después su previsión, sin recargar la página. |

### RF-03. Validar el concello
| | |
|---|---|
| **Origen** | R5 |
| **Descripción** | `prever()` solo acepta un texto que sea una clave de los concellos. |
| **Criterios de aceptación** | `prever` con `'abc'`, `'Fisterra'` (mayúscula), `'cangas '` (con espacio), `''`, `3`, `3.5`, `null`, `true`, `'__proto__'`, `['fisterra']`, `{"id": "fisterra"}`, `'<script>alert(1)</script>'` o sin argumentos → `#tempo` vacío y "Elige un concello de la lista." en `#aviso` con la clase `aviso error`; ningún `<script>` en la respuesta y ningún aviso de PHP. Una petición de Jaxon fabricada a mano con un método o una clase que no existen o no se pueden llamar (`"method":"borrar"`, `"method":"paginator"` o `"initComponent"`, heredados de `FuncComponent`, `"name":"OpenMeteo"`, `{"type":"func","name":"htmlPrevision"}`) o con unos `args` que no son una lista → código 400 "Petición no válida." sin mensajes de PHP. Un `jxncall` mal formado → la página normal. |

### RF-04. Mostrar la previsión
| | |
|---|---|
| **Origen** | R6, R7, R8, R9 |
| **Descripción** | Con un id válido, se pide la previsión a Open-Meteo desde PHP y se dibuja en `#tempo`; `#aviso` se vacía. |
| **Criterios de aceptación** | Fisterra: título `Fisterra · Camiño dos Faros`; "Ahora: **13,5 °C** · ⛅ Nubes y claros"; filas "martes 15 de diciembre · 🌦️ Chubascos · 14,6 °C · 11,8 °C · 0,5 mm", "miércoles 16 de diciembre · 🌦️ Chubascos · 14,6 °C · 11,0 °C · 19,3 mm" y "jueves 17 de diciembre · ⛈️ Tormenta · 14,5 °C · 10,6 °C · 20,0 mm"; nota "Datos de Open-Meteo descargados a las ...". Cangas: "Ahora: **14,4 °C** · 🌤️ Poco nuboso"; martes ☁️ Cubierto 15,1 °C / 8,0 °C / 0,0 mm; miércoles 🌦️ Chubascos 14,1 °C / 11,0 °C / 19,2 mm; jueves ⛈️ Tormenta 14,9 °C / 10,0 °C / 33,2 mm. Los siete concellos con respuesta guardada se ven igual de bien. |

### RF-05. El servicio no responde
| | |
|---|---|
| **Origen** | R10 |
| **Descripción** | Si la descarga falla (sin conexión, tiempo agotado, error HTTP, JSON incorrecto o incompleto), se avisa sin detalles técnicos. |
| **Criterios de aceptación** | Sin red, Ribadeo (no tiene respuesta guardada) → `#tempo` vacío y "Ahora mismo no se puede consultar el tiempo de Ribadeo: el servicio no responde. Inténtalo dentro de un rato." con la clase `aviso error`; ningún *Warning* ni *Fatal error*. Con red y la URL de la API cambiada por un dominio que no existe, lo mismo con cualquier concello. |

### RF-06. Caché de 30 minutos
| | |
|---|---|
| **Origen** | R11 |
| **Descripción** | La respuesta correcta de cada concello se guarda en `cache/tempo-ID.json` y se reutiliza mientras tenga menos de 30 minutos. |
| **Criterios de aceptación** | Primera consulta de Allariz → nota sin "copia guardada" y aparece `cache/tempo-allariz.json`. Segunda consulta → "(copia guardada: esta vez no se ha llamado al servicio)" y en el depurador no se llega a `descargar()`. Cervantes, entre medias, se descarga (cada concello tiene su copia). Pasado el tiempo de la caché (en las pruebas automáticas, 2 segundos con `TEMPO_CACHE_SEGUNDOS=2`), Allariz se descarga otra vez. Ribadeo, que falla, falla también la segunda vez (los fallos no se guardan). |

---

## 2. Requisitos no funcionales

### Tecnología y arquitectura
| Id | Requisito | Origen |
|---|---|---|
| RNF-01 | PHP 8.2 (sin avisos en 8.4/8.5); funciona con `php -S localhost:8000 -t public` o en XAMPP. Sin base de datos. | Enunciado |
| RNF-02 | Composer con `jaxon-php/jaxon-core` `^5.0` (Jaxon 5) y autoload PSR-4 de `src/`; se entregan `composer.json` y `composer.lock`, no `vendor/`. | R3 |
| RNF-03 | La API se llama desde PHP con `file_get_contents()` y `stream_context_create()` (timeout de 5 s y User-Agent identificativo sin datos personales); la URL se construye con `http_build_query()`. | R6, R7 |
| RNF-04 | El JSON se decodifica con `JSON_THROW_ON_ERROR` y se comprueba su estructura antes de usarlo o de guardarlo en la caché. | R7, R11 |
| RNF-05 | Se respetan las condiciones de Open-Meteo: uso no comercial, caché para no repetir peticiones y cita de la fuente (CC BY 4.0). | R2, R11 |

### Organización y mantenibilidad del código
| Id | Requisito | Origen |
|---|---|---|
| RNF-06 | Los concellos, la próxima salida, la URL de la API, el User-Agent, el tiempo de espera y la duración de la caché son constantes de `src/config.php`. | R1 |
| RNF-07 | La clase que habla con la API (`OpenMeteo`) no escribe nada ni conoce Jaxon: avisa de los fallos con excepciones. La clase registrada (`Tempo`) decide qué se enseña. | R7, R10 |
| RNF-08 | `processRequest()` va antes de cualquier salida; `tempo.js` se carga después de `getJs()` y `getScript()`. | R3, R4 |

### Seguridad
| Id | Requisito | Origen |
|---|---|---|
| RNF-09 | Todo lo que llega a `prever()` se valida contra la constante de concellos; ningún dato del cliente se usa para construir rutas de ficheros ni URLs sin validar. | R5, R11 |
| RNF-10 | Todo el HTML que devuelve Jaxon pasa por `htmlspecialchars()` (función `e()`); los avisos se escriben con `assign` de `textContent`. | R5, R8 |
| RNF-11 | La clase registrada en Jaxon solo tiene los métodos que el navegador puede llamar: cada método público es una función de JavaScript que cualquiera puede llamar con cualquier argumento. (Jaxon 5 rechaza los privados, los protegidos y los heredados de `FuncComponent` si se piden a mano; el `try/catch` responde 400.) | R3 |
| RNF-12 | Ningún aviso ni error de PHP con ninguna entrada ni con el servicio caído; al usuario no se le muestran mensajes técnicos (van a `error_log()`). | R5, R10 |

### Usabilidad y presentación
| Id | Requisito | Origen |
|---|---|---|
| RNF-13 | Estilos en un `estilos.css` propio; los avisos de error y de "Consultando..." se distinguen por el color y `#aviso` no ocupa sitio cuando está vacío. | R4, R5 |
| RNF-14 | Temperaturas y lluvia con un decimal y coma; fechas en castellano; iconos y textos del tiempo. | R8, R9 |

### Entrega
| Id | Requisito | Origen |
|---|---|---|
| RNF-15 | El trabajo se entrega en el repositorio privado de GitHub del alumno, en la carpeta de esta unidad, sin `vendor/` ni el contenido de `cache/`. | Normas del módulo |

---

## 3. Fuera de alcance (ampliaciones opcionales)

- Buscar cualquier concello con la API de geocodificación de Open-Meteo.
- Enseñar la copia antigua de la caché, con un aviso, cuando el servicio no responde.
- Probabilidad de lluvia, viento y consejos para la salida.
- Enlace para compartir el tiempo de un concello (`?concello=folgoso`).
- Llamar a Open-Meteo desde el navegador con `fetch` (aquí se pide hacerlo desde PHP).
