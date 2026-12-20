<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-06 BÁSICA: El tiempo de las salidas de senderismo (resuelta con htmx, sin Jaxon)
 *  src/funciones.php: funciones auxiliares para escribir los datos en la página. No escriben nada: devuelven
 *  textos. Los datos que llegan de la API pueden faltar (null), así que las que los reciben admiten mixed.
 *  Con htmx el servidor devuelve HTML: htmlPrevision() y htmlAviso() son los trozos (fragmentos) que
 *  public/prever.php envía al navegador, y todo lo que llevan dentro pasa por e().
 */
declare(strict_types=1);

// función auxiliar e(string $texto): string -> el texto escapado para escribirlo en HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// función htmlAviso(string $texto): string -> el párrafo #aviso "fuera de banda" (hx-swap-oob): vacío, o con el texto como error
function htmlAviso(string $texto): string
{
    // hx-swap-oob="true": htmx no mete este párrafo en #tempo (el destino de la petición), sino que sustituye
    // entero (outerHTML) el elemento de la página que tiene su mismo id: <p id="aviso">. Así una sola respuesta
    // cambia dos sitios, como hacían los dos comandos de Jaxon (html en #tempo y assign en #aviso).
    $clase = $texto === '' ? 'aviso' : 'aviso error';
    return '<p id="aviso" class="' . $clase . '" role="status" hx-swap-oob="true">' . e($texto) . '</p>';
}

// función auxiliar grados(mixed $valor): string -> "14,3 °C" (o "–" si el dato no es un número)
function grados(mixed $valor): string
{
    if (!is_int($valor) && !is_float($valor)) {
        return '–';
    }
    return number_format($valor, 1, ',', '.') . ' °C';
}

// función auxiliar milimetros(mixed $valor): string -> "2,5 mm" (o "–" si el dato no es un número)
function milimetros(mixed $valor): string
{
    if (!is_int($valor) && !is_float($valor)) {
        return '–';
    }
    return number_format($valor, 1, ',', '.') . ' mm';
}

// función auxiliar textoTiempo(mixed $codigo): string -> icono y texto del código del tiempo (weather_code de la OMM)
function textoTiempo(mixed $codigo): string
{
    // match compara con ===: un código que no sea un entero de la lista (o null) va al default
    return match ($codigo) {
        0 => '☀️ Despejado',
        1 => '🌤️ Poco nuboso',
        2 => '⛅ Nubes y claros',
        3 => '☁️ Cubierto',
        45, 48 => '🌫️ Niebla',
        51, 53, 55, 56, 57 => '🌦️ Llovizna',
        61, 63, 66 => '🌧️ Lluvia',
        65, 67 => '🌧️ Lluvia fuerte',
        71, 73, 75, 77 => '❄️ Nieve',
        80, 81 => '🌦️ Chubascos',
        82 => '⛈️ Chubascos fuertes',
        85, 86 => '🌨️ Chubascos de nieve',
        95, 96, 99 => '⛈️ Tormenta',
        default => '❔ Sin datos',
    };
}

// función auxiliar nombreDia(mixed $fecha): string -> "2026-12-15" pasa a "martes 15 de diciembre"
function nombreDia(mixed $fecha): string
{
    if (!is_string($fecha)) {
        return '–';
    }
    $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
    if ($dia === false) {
        return $fecha;                                          // no es una fecha: se deja como llega
    }
    $formato = new IntlDateFormatter('es_ES', IntlDateFormatter::NONE, IntlDateFormatter::NONE,
        'Europe/Madrid', IntlDateFormatter::GREGORIAN, "EEEE d 'de' MMMM");
    return $formato->format($dia) ?: $fecha;                    // format() devuelve false si falla
}

// función htmlPrevision(array $concello, array $prevision): string -> el HTML de la previsión: el tiempo de ahora y la tabla de los 3 días
function htmlPrevision(array $concello, array $prevision): string
{
    $actual = $prevision['datos']['current'];
    $diario = $prevision['datos']['daily'];

    $html = '<h2>' . e($concello['nombre']) . ' · ' . e($concello['ruta']) . '</h2>'
        . '<p class="ahora">Ahora: <strong>' . e(grados($actual['temperature_2m'] ?? null)) . '</strong> · '
        . e(textoTiempo($actual['weather_code'] ?? null)) . '</p>'
        . '<table><thead><tr><th>Día</th><th>Tiempo</th><th>Máxima</th><th>Mínima</th><th>Lluvia</th></tr></thead><tbody>';
    // columnas paralelas: los datos del día $i están en la posición $i de cada columna de "daily"
    for ($i = 0; $i < OpenMeteo::DIAS; $i++) {
        $html .= '<tr><td>' . e(nombreDia($diario['time'][$i])) . '</td>'
            . '<td>' . e(textoTiempo($diario['weather_code'][$i])) . '</td>'
            . '<td class="num">' . e(grados($diario['temperature_2m_max'][$i])) . '</td>'
            . '<td class="num">' . e(grados($diario['temperature_2m_min'][$i])) . '</td>'
            . '<td class="num">' . e(milimetros($diario['precipitation_sum'][$i])) . '</td></tr>';
    }
    $html .= '</tbody></table>';

    $nota = 'Datos de Open-Meteo descargados a las ' . date('H:i', $prevision['hora']);
    // la nota avisa si los datos salen de la caché
    if ($prevision['cache']) {
        $nota .= ' (copia guardada: esta vez no se ha llamado al servicio)';
    }
    return $html . '<p class="nota">' . e($nota) . '.</p>';
}
