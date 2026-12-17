# TAREA-06 (nivel BÁSICO): El tiempo de las salidas de senderismo

**CFGS Desarrollo de Aplicaciones Web — MP0613 Desarrollo web en entorno servidor — Aplicaciones web dinámicas: PHP y JavaScript (AJAX con Jaxon)**

## Caso práctico

**Sendeiros de Rodeira** es la asociación de senderismo del IES de Rodeira, en Cangas. Una vez al mes organizan
una salida: la Costa da Vela, el Camiño dos Faros en Fisterra, la Devesa da Rogueira en O Courel, las pallozas de
Piornedo en Os Ancares... Y la semana anterior, la pregunta de siempre en el grupo: "¿va a llover?". Cada uno mira
una aplicación distinta, de un pueblo distinto, y nadie se pone de acuerdo.

La coordinadora le pide a **BK Programación** que la web de la asociación enseñe el tiempo de los próximos días en
el concello de la salida. **Juan** encuentra **Open-Meteo**, un servicio meteorológico gratuito y sin registro:

—No hay que copiar nada a mano: Open-Meteo tiene una **API web**. Le pides una URL con la latitud y la longitud y
te contesta con un JSON con la previsión. Lo llamamos **desde PHP**, que así guardamos una copia un rato y no le
hacemos cien peticiones si cien socios abren la página a la vez.

—Y que no haya que recargar la página al cambiar de concello —añade **María**—. Eso con **Jaxon**: registras una
clase y desde JavaScript llamas a sus métodos como si estuvieran en el navegador.

**Carlos** se encarga de programarla.

## Enunciado

Programa una página en PHP que muestre la previsión del tiempo de los concellos de las salidas de la asociación.
Un desplegable con los concellos y, al elegir uno, una llamada **AJAX con Jaxon 5** a un método de una clase PHP
que consulta **desde el servidor** la API de Open-Meteo y devuelve la tabla de los próximos 3 días.

Restricciones:

- **Composer** con `jaxon-php/jaxon-core` `^5.0` (Jaxon 5, que necesita PHP 8.1 o posterior). Entrega `composer.json` y `composer.lock`, **nunca**
  `vendor/`.
- Jaxon con una **clase registrada** (`Jaxon::CALLABLE_CLASS`) que hereda de `Jaxon\App\FuncComponent`, no con
  funciones sueltas.
- La API se llama **desde PHP** con `file_get_contents()` (nada de cURL ni de `fetch` a Open-Meteo desde el
  navegador).
- Sin base de datos: los concellos son una constante; la caché, ficheros.
- Estilos en un `estilos.css` propio (sin CDN) y JavaScript propio en un fichero `.js`.

Estructura que se propone:

| Fichero | Contenido |
|---|---|
| `composer.json` | Jaxon y el autoload de `src/`. |
| `public/index.php` | La página: registra la clase en Jaxon, atiende las peticiones de Jaxon y dibuja el desplegable. |
| `public/tempo.js` | Llama a `JaxonTempo.prever(id)` al elegir un concello. |
| `public/estilos.css` | Los estilos. |
| `src/config.php` | Constantes: concellos, próxima salida, datos de la API, caché. |
| `src/funciones.php` | `e()` y las funciones que dan formato a los datos y escriben el HTML de la previsión. |
| `src/OpenMeteo.php` | Clase que construye la URL, descarga la respuesta, la comprueba y gestiona la caché. |
| `src/Tempo.php` | Clase que se registra en Jaxon (`extends FuncComponent`), con el método `prever()`. |

### Antes de empezar: ¿qué es una API web?

Una **API web** es una dirección (URL) que, en vez de devolver una página para personas, devuelve **datos** para
programas, normalmente en **JSON**. Lo que quieres se lo dices en la **query string** (`?nombre=valor&...`). Abre
esta URL en el navegador:

<https://api.open-meteo.com/v1/forecast?latitude=42.2641&longitude=-8.7846&current=temperature_2m,weather_code&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum&timezone=Europe%2FMadrid&forecast_days=3>

| Parámetro | Significado |
|---|---|
| `latitude`, `longitude` | El lugar (Cangas: 42.2641, -8.7846). |
| `current` | Las variables del tiempo **actual** que quieres, separadas por comas. |
| `daily` | Las variables **diarias**: código del tiempo, máxima, mínima y lluvia del día. |
| `timezone` | La zona horaria de las fechas (la `/` va codificada: `%2F`). |
| `forecast_days` | Cuántos días (hoy incluido). |

Y esta es la respuesta (recortada), de un 15 de diciembre:

```json
{
    "latitude": 42.28246,
    "longitude": -8.831389,
    "timezone": "Europe/Madrid",
    "current_units": { "temperature_2m": "°C", "weather_code": "wmo code" },
    "current": { "time": "2026-12-15T13:30", "interval": 900, "temperature_2m": 14.4, "weather_code": 1 },
    "daily_units": { "temperature_2m_max": "°C", "precipitation_sum": "mm" },
    "daily": {
        "time": ["2026-12-15", "2026-12-16", "2026-12-17"],
        "weather_code": [3, 80, 95],
        "temperature_2m_max": [15.1, 14.1, 14.9],
        "temperature_2m_min": [8.0, 11.0, 10.0],
        "precipitation_sum": [0.0, 19.2, 33.2]
    }
}
```

Fíjate en `daily`: no es una lista de días, son **columnas paralelas**. Los datos del día `i` están en la posición
`i` de cada columna: el 16 de diciembre (`time[1]`) tiene código `80` (chubascos), máxima `14.1`, mínima `11.0` y
`19.2` mm de lluvia. Con `json_decode($texto, true)` se convierte en un array de PHP y se recorre con un `for`.

Si la petición está mal (por ejemplo, `latitude=abc`), Open-Meteo contesta con un error HTTP 400 y el cuerpo
`{"error": true, "reason": "..."}`. Y, como cualquier servicio de Internet, puede tardar o no contestar.

Open-Meteo es gratuito para uso no comercial, sin clave, y pide que se cite la fuente: "Datos meteorológicos:
Open-Meteo.com (CC BY 4.0)".

### Bloque 1: la página y Jaxon

- **R1. Concellos.** En `src/config.php`, una constante con los concellos de las salidas (el id es la clave):

  | Id | Concello | Ruta | Latitud | Longitud |
  |---|---|---|---:|---:|
  | `cangas` | Cangas | Costa da Vela e Cabo Home | 42.2641 | -8.7846 |
  | `baiona` | Baiona | Camiño Portugués da Costa | 42.1167 | -8.85 |
  | `fisterra` | Fisterra | Camiño dos Faros | 42.9049 | -9.2629 |
  | `santiago` | Santiago de Compostela | Última etapa do Camiño Inglés | 42.8805 | -8.5457 |
  | `allariz` | Allariz | Paseo fluvial do Arnoia | 42.1904 | -7.8018 |
  | `folgoso` | Folgoso do Courel | Devesa da Rogueira | 42.5888 | -7.1954 |
  | `cervantes` | Cervantes | Pallozas de Piornedo (Os Ancares) | 42.8693 | -7.0626 |
  | `ribadeo` | Ribadeo | Praia das Catedrais | 43.537 | -7.041 |

  Y otra con el id de la **próxima salida** (`fisterra`).
- **R2. La página.** `public/index.php` muestra el nombre de la asociación, "Próxima salida: **Camiño dos Faros**
  (Fisterra)", un `<select id="concello">` con una opción por concello (`value` = id; texto
  `Fisterra · Camiño dos Faros`), con la próxima salida **elegida**, un párrafo vacío `id="aviso"`, un
  `<div id="tempo">` vacío y, al pie, la cita de Open-Meteo.
- **R3. Jaxon.** La clase `Tempo` (en `src/Tempo.php`, sin espacio de nombres) hereda de `Jaxon\App\FuncComponent`
  y se registra con `jaxon()->register(Jaxon::CALLABLE_CLASS, Tempo::class)`. Su método `prever()` no devuelve
  nada (`: void`): escribe los comandos en la respuesta de Jaxon, `$this->response`. Si la petición es de Jaxon, se atiende con
  `canProcessRequest()` / `processRequest()` **antes de escribir nada**. La página incluye `getJs()` y `getScript()` y,
  después, `tempo.js`.
- **R4. JavaScript.** `tempo.js`, al cambiar el desplegable **y nada más cargar la página**, escribe en `#aviso`
  "Consultando el tiempo de Fisterra · Camiño dos Faros..." (con `textContent`) y llama a
  `JaxonTempo.prever(id)`. No dibuja nada más: lo que se ve lo escriben los comandos de la respuesta de Jaxon.
- **R5. Validar el id.** `prever($idConcello)` recibe lo que mande el navegador: puede ser un número, un array,
  nada o un `<script>`. Solo acepta un **texto** que sea una clave de la constante de concellos. Si no, vacía
  `#tempo` y escribe en `#aviso` "Elige un concello de la lista." con el estilo de error (`assign` de `textContent` y
  de `className`).

### Bloque 2: la API de Open-Meteo

- **R6. La URL.** Un método construye la URL de la API con `http_build_query()` a partir de un array con los
  parámetros de la tabla de arriba (3 días, zona `Europe/Madrid`).
- **R7. La petición.** Se descarga con `file_get_contents()` y un contexto de `stream_context_create()` con un
  **tiempo máximo de espera de 5 segundos** y un **User-Agent** que identifique la aplicación (por ejemplo
  `MP0613-DWCS-ejemplo/1.0`, sin datos personales). La respuesta se convierte con `json_decode(..., true, 512,
  JSON_THROW_ON_ERROR)` y se comprueba que no es un error de Open-Meteo y que trae `current` y las cinco columnas de
  `daily` con al menos 3 valores.
- **R8. La previsión.** Si todo va bien, `prever()` escribe en `#tempo` (comando `html`) y vacía `#aviso`
  (`clear`):
  - el título `Fisterra · Camiño dos Faros`;
  - "Ahora: **13,5 °C** · ⛅ Nubes y claros" (temperatura y tiempo actuales);
  - una tabla con los 3 días: día, tiempo (icono y texto), máxima, mínima y lluvia, con un decimal y coma
    (`14,6 °C`, `19,3 mm`). Si falta un valor (`null`), `–`;
  - una nota: "Datos de Open-Meteo descargados a las 13:30.".

  **Todo** el HTML que se devuelve se escapa con `htmlspecialchars()`, aunque los datos vengan de nuestra
  constante o de Open-Meteo.
- **R9. Tiempo y fechas en castellano.** El código del tiempo (`weather_code`, de la Organización Meteorológica
  Mundial) se convierte en icono y texto con un `match`:

  | Código | Texto | Código | Texto |
  |---|---|---|---|
  | 0 | ☀️ Despejado | 61, 63, 66 | 🌧️ Lluvia |
  | 1 | 🌤️ Poco nuboso | 65, 67 | 🌧️ Lluvia fuerte |
  | 2 | ⛅ Nubes y claros | 71, 73, 75, 77 | ❄️ Nieve |
  | 3 | ☁️ Cubierto | 80, 81 | 🌦️ Chubascos |
  | 45, 48 | 🌫️ Niebla | 82 | ⛈️ Chubascos fuertes |
  | 51, 53, 55, 56, 57 | 🌦️ Llovizna | 85, 86 | 🌨️ Chubascos de nieve |
  | 95, 96, 99 | ⛈️ Tormenta | otro | ❔ Sin datos |

  Las fechas salen como "miércoles 16 de diciembre" (`IntlDateFormatter`).
- **R10. Si el servicio no responde.** Sin conexión, si tarda más de 5 segundos, si contesta con un error o con
  algo que no es el JSON esperado: **sin avisos de PHP**, `#tempo` vacío y en `#aviso`, con el estilo de error, "Ahora
  mismo no se puede consultar el tiempo de Fisterra: el servicio no responde. Inténtalo dentro de un rato.". El
  detalle técnico, con `error_log()`, nunca al usuario.

### Bloque 3: la caché

- **R11. Caché de 30 minutos.** La respuesta de cada concello se guarda en `cache/tempo-ID.json` (con `LOCK_EX`;
  la carpeta se crea si no existe) **después** de comprobar que es correcta. Si al consultar un concello su fichero
  tiene menos de 30 minutos (`filemtime()`), se usa sin llamar al servicio, y la nota lo dice: "Datos de Open-Meteo
  descargados a las 13:30 (copia guardada: esta vez no se ha llamado al servicio).". Los fallos no se guardan.

### Pistas

- Mira primero la URL en el navegador (Firefox enseña el JSON con colores y plegado) y cambia sus parámetros.
- `http_build_query(['latitude' => 42.2641, 'timezone' => 'Europe/Madrid'])` da
  `latitude=42.2641&timezone=Europe%2FMadrid`: ya codifica la `/` y las comas.
- El contexto:

  ```php
  $contexto = stream_context_create(['http' => ['timeout' => 5, 'user_agent' => 'MP0613-DWCS-ejemplo/1.0', 'ignore_errors' => true]]);
  $texto = @file_get_contents($url, false, $contexto);       // false si no hay conexión
  ```

  `ignore_errors` hace que, con un error HTTP 400, devuelva igualmente el cuerpo (con el `reason`). La `@` evita el
  *Warning* de PHP cuando no hay conexión: el fallo lo tratas tú comprobando `false`.
- Para separar "qué pasó" de "qué se enseña", la clase que habla con la API puede lanzar una `RuntimeException`
  y `prever()` capturarla y elegir el mensaje.
- La clase registrada, con Jaxon 5:

  ```php
  use Jaxon\App\FuncComponent;

  class Tempo extends FuncComponent
  {
      public function prever(mixed $idConcello = null): void
      {
          // ... validar, consultar ...
          $this->response->html('tempo', $tabla);    // una respuesta puede llevar varios comandos
          $this->response->clear('aviso');
      }
  }
  ```

  `$this->response->assign('aviso', 'textContent', $texto)` escribe texto sin interpretar el HTML. Para salir antes
  (por ejemplo, si el id no vale), `return;` después de escribir el aviso.
- **Solo lo que se llama desde el navegador en la clase registrada**: cada método público de `Tempo` es una función
  de JavaScript que cualquiera puede llamar desde la consola con los argumentos que quiera. Jaxon 5 rechaza los
  métodos privados o protegidos y los heredados de `FuncComponent` aunque alguien fabrique la petición a mano (lanza
  una excepción, que tu `try/catch` convierte en un 400), pero las funciones auxiliares quedan más claras fuera (en
  `funciones.php` o en otra clase sin registrar).
- Sin espacio de nombres y con `"autoload": {"psr-4": {"": "src/"}}` en `composer.json`, Composer carga
  `src/Tempo.php` cuando Jaxon necesita la clase `Tempo` (registrada con `CALLABLE_CLASS`, una clase con espacio de
  nombres no funciona).
- En F12 → Red verás cada llamada a `JaxonTempo.prever(...)` como un POST a `index.php` con un único campo,
  `jxncall`, que lleva la llamada en JSON (`{"type":"class","name":"Tempo","method":"prever","args":["fisterra"]}`),
  y la respuesta `{"jxn":{"commands":[...]}}` (`node.assign`, `node.clear`...). Los argumentos llegan con su tipo
  (texto, número, `null`, lista...): por eso `prever()` declara `mixed` y lo comprueba. Desde la consola puedes
  llamar tú: `JaxonTempo.prever(3)`, `JaxonTempo.prever('<b>x</b>')`.
- Si buscas ejemplos de Jaxon en Internet, muchos son de **Jaxon 4**: allí la clase no hereda de nada y cada
  método crea y devuelve la respuesta (`$r = jaxon()->newResponse(); ...; return $r;`). En Jaxon 5 eso ya no se
  escribe así.
- Para probar el R10, desconecta la red (o cambia por un momento el dominio de la URL por uno que no exista) y elige
  un concello.
- Para trabajar sin conexión (y para pruebas automáticas que no dependan de Internet), la solución propuesta tiene un
  **modo sin red**: con la variable de entorno `MODO_SIN_RED=1`, en vez de llamar a Open-Meteo lee respuestas reales
  guardadas en ficheros. No es obligatorio.

### Ampliaciones opcionales

- **Cualquier concello**: un campo de texto que busque el lugar con la API de geocodificación de Open-Meteo
  (`https://geocoding-api.open-meteo.com/v1/search?name=Lugo&language=es&count=5&countryCode=ES`; devuelve
  `results` con `name`, `latitude`, `longitude`, `admin1`, `admin2`...) y otro método de `Tempo` que pinte los
  resultados para elegir uno. Valida y limita el texto (2 a 40 caracteres) y escapa los nombres que devuelve.
- Si el servicio falla pero hay una copia antigua en la caché, enseñarla con un aviso ("datos de las 9:15; el
  servicio no responde").
- Añadir la probabilidad de lluvia (`precipitation_probability_max`) y el viento (`wind_speed_10m_max`) y un
  consejo para la salida ("lleva chubasquero" si llueve más de 5 mm).
- Un enlace para compartir el tiempo de un concello (`?concello=folgoso`), validado igual que en Jaxon.

## Ejemplo de criterios de puntuación

| Criterio | Puntos |
|---|---:|
| 1. Concellos y próxima salida en constantes; página con el desplegable (la próxima salida elegida) y la cita de Open-Meteo (R1, R2). | 1,00 |
| 2. Composer y Jaxon 5: clase registrada con `CALLABLE_CLASS` que hereda de `FuncComponent`, `processRequest()` antes de cualquier salida, `getJs()` / `getScript()` (R3). | 1,25 |
| 3. `tempo.js`: llamada al cambiar el desplegable y al cargar, con el aviso "Consultando..." (R4). | 0,75 |
| 4. Validación del id recibido por Jaxon, sin avisos con ninguna entrada (R5). | 1,00 |
| 5. URL con `http_build_query` y petición con `file_get_contents` y un contexto con timeout y User-Agent (R6, R7). | 1,50 |
| 6. `json_decode` con `JSON_THROW_ON_ERROR` y comprobación de la respuesta (R7). | 0,75 |
| 7. Tabla de 3 días y tiempo actual recorriendo las columnas paralelas, con formatos, iconos y fechas en castellano (R8, R9). | 1,50 |
| 8. Mensaje claro si el servicio no responde, sin avisos de PHP ni detalles técnicos (R10). | 0,75 |
| 9. Caché de 30 minutos en fichero, solo con respuestas correctas, y nota que lo indica (R11). | 1,00 |
| 10. Seguridad (todo el HTML devuelto escapado, nada auxiliar en la clase registrada), comentarios y presentación. | 0,50 |
| **Total** | **10,00** |

## Solución propuesta

En [`SOLUCION-01`](SOLUCION-01/) (explicada en su [README](SOLUCION-01/README.md)) y construida en 4 pasos en
[`SOLUCION PASO A PASO`](SOLUCION%20PASO%20A%20PASO/): `paso1` (solo TODO), `paso2` (la página, los concellos y
Jaxon 5 con la clase `Tempo` registrada, que valida el id y responde con un texto provisional), `paso3` (la API de
Open-Meteo desde PHP, la tabla y el aviso si el servicio no responde) y `paso4` (caché, iconos y fechas en castellano
= solución completa). Instálala con `composer install` y arráncala con `php -S localhost:8000 -t public`. Pon un
punto de ruptura en `OpenMeteo::prevision()` y elige un concello en la página: el depurador se para en la petición
AJAX y puedes ver el array `$datos` con las columnas de `daily`.
