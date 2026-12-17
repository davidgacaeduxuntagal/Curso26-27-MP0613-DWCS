<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo (resuelta con htmx, sin Jaxon)
 *  src/OpenMeteo.php: el "cliente" de la API web de Open-Meteo. Construye la URL con sus parámetros, descarga la
 *  respuesta (o la lee de la caché, o de las respuestas guardadas en el modo sin red) y la convierte en un array.
 *  No escribe nada: si algo falla, lanza una RuntimeException y quien la llama decide qué mensaje enseña.
 *  No sabe nada de htmx ni de cómo se enseñan los datos: con Jaxon era exactamente la misma clase.
 *  (Sin Composer: no hay dependencias; public/prever.php la carga con require.)
 */
declare(strict_types=1);

// class OpenMeteo: pide a la API web la previsión de un concello
final class OpenMeteo
{
    // constantes: las variables que se piden (cada una es una "columna" de la respuesta) y los días
    public const DIAS = 3;
    private const ACTUALES = ['temperature_2m', 'weather_code'];
    private const DIARIAS = ['weather_code', 'temperature_2m_max', 'temperature_2m_min', 'precipitation_sum'];

    // public static function url(array $concello): string -> la URL de la API con los parámetros en la query string
    public static function url(array $concello): string
    {
        $parametros = [
            'latitude' => $concello['lat'],
            'longitude' => $concello['lon'],
            'current' => implode(',', self::ACTUALES),
            'daily' => implode(',', self::DIARIAS),
            'timezone' => 'Europe/Madrid',
            'forecast_days' => self::DIAS,
        ];
        // http_build_query une los parámetros con & y los codifica: "Europe/Madrid" -> "Europe%2FMadrid", "," -> "%2C"
        return URL_PREVISION . '?' . http_build_query($parametros);
    }

    // public function prevision(string $id): array -> ['datos' => respuesta de la API como array, 'hora' => cuándo se descargó...]
    public function prevision(string $id): array
    {
        $concello = CONCELLOS[$id] ?? throw new RuntimeException("Concello desconocido: $id");
        // 1) si hay una copia en la caché de menos de 30 minutos, se usa esa (sin llamar al servicio)
        $fichero = CARPETA_CACHE . "/tempo-$id.json";
        if (is_file($fichero) && time() - filemtime($fichero) < CACHE_SEGUNDOS) {
            try {
                return ['datos' => self::decodificar(file_get_contents($fichero)), 'hora' => filemtime($fichero), 'cache' => true];
            } catch (RuntimeException) {
                // la copia está estropeada: se descarga otra vez
            }
        }

        // 2) descargar la respuesta y convertirla en un array (si falla, la excepción sigue hacia arriba)
        $texto = $this->descargar(self::url($concello));
        $datos = self::decodificar($texto);

        // 3) guardar la respuesta (ya comprobada) en la caché para las próximas consultas
        if (!is_dir(CARPETA_CACHE)) {
            mkdir(CARPETA_CACHE, 0777, true);
        }
        file_put_contents($fichero, $texto, LOCK_EX);
        return [
            'datos' => $datos,
            'hora' => time(),
            'cache' => false,
        ];
    }

    // private function descargar(string $url): string -> el texto de la respuesta (o el guardado, sin red)
    private function descargar(string $url): string
    {
        if (MODO_SIN_RED) {
            // la respuesta real guardada para esta URL (grabar_respuestas.php las nombra con el md5 de la URL)
            $fichero = CARPETA_RESPUESTAS . '/' . md5($url) . '.json';
            if (!is_file($fichero)) {
                throw new RuntimeException("Modo sin red: no hay ninguna respuesta guardada para $url");
            }
            return file_get_contents($fichero);
        }
        $contexto = stream_context_create([
            'http' => [
                'timeout' => SEGUNDOS_ESPERA,        // no esperar más de 5 segundos
                'user_agent' => AGENTE_USUARIO,      // identificarse ante el servicio
                'ignore_errors' => true,             // con un error HTTP (400...) devuelve igualmente el cuerpo: Open-Meteo explica en él qué falla
            ],
        ]);
        // La @ evita el aviso (Warning) de PHP cuando no hay conexión o se acaba el tiempo: el fallo se trata aquí.
        $texto = @file_get_contents($url, false, $contexto);
        if ($texto === false || $texto === '') {
            throw new RuntimeException("El servicio no responde: $url");
        }
        return $texto;
    }

    // private static function decodificar(string $texto): array -> el JSON como array, comprobando que trae lo que se pidió
    private static function decodificar(string $texto): array
    {
        try {
            $datos = json_decode($texto, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $ex) {
            throw new RuntimeException('La respuesta no es JSON: ' . $ex->getMessage());
        }
        if (!is_array($datos) || !empty($datos['error'])) {
            // si la petición está mal, Open-Meteo contesta {"error": true, "reason": "..."}
            throw new RuntimeException('Open-Meteo responde con un error: ' . (is_array($datos) ? ($datos['reason'] ?? '') : ''));
        }
        // "daily" trae columnas paralelas: time[i], weather_code[i], temperature_2m_max[i]... son los datos del día i
        foreach (['time', ...self::DIARIAS] as $columna) {
            $valores = $datos['daily'][$columna] ?? null;
            if (!is_array($valores) || !array_is_list($valores) || count($valores) < self::DIAS) {
                throw new RuntimeException("A la respuesta le falta la columna daily.$columna");
            }
        }
        if (!is_array($datos['current'] ?? null)) {
            throw new RuntimeException('A la respuesta le falta current');
        }
        return $datos;
    }
}
