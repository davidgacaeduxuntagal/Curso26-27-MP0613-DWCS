<?php
/*
 * funciones.php — Funciones auxiliares de la página y del servicio (no escriben nada).
 */
// tipos estrictos
declare(strict_types=1);

// function e(string $texto): string -> escapar un texto para escribirlo en HTML
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// function textoDe(string $campo, string $defecto): string -> un campo GET como texto (sin avisos si falta o si es un array)
function textoDe(string $campo, string $defecto = ''): string
{
    $valor = $_GET[$campo] ?? $defecto;
    return is_string($valor) ? trim($valor) : '';                    // ?importe[]=1 llega como array: no vale
}

// function cargarTabla(): TablaCambios -> la tabla del día: caché de hoy, descarga del BCE o copia guardada
function cargarTabla(): TablaCambios
{
    if (!MODO_SIN_RED) {
        // 1) si ya lo descargamos hoy, no volvemos a molestar al BCE (publica los cambios una vez al día)
        if (is_file(CACHE_BCE) && date('Y-m-d', (int) filemtime(CACHE_BCE)) === date('Y-m-d')) {
            try {
                return TablaCambios::desdeXml((string) file_get_contents(CACHE_BCE));
            } catch (RuntimeException) {
                // la caché está estropeada: se descarga otra vez
            }
        }
        // 2) descargar el XML del día (como mucho 5 segundos; la @ evita el aviso si no hay red)
        $contexto = stream_context_create(['http' => ['timeout' => 5, 'user_agent' => AGENTE_USUARIO]]);
        $xml = @file_get_contents(URL_BCE, false, $contexto);
        if ($xml !== false) {
            try {
                $tabla = TablaCambios::desdeXml($xml);               // solo se guarda si es un XML válido
                if (!is_dir(dirname(CACHE_BCE))) {
                    @mkdir(dirname(CACHE_BCE), 0777, true);
                }
                @file_put_contents(CACHE_BCE, $xml, LOCK_EX);        // si no se puede guardar, se descargará otra vez
                return $tabla;
            } catch (RuntimeException) {
                // el BCE ha respondido algo que no es el XML esperado: usamos la copia
            }
        }
    }
    // 3) la copia guardada en datos/ (sin red, en las pruebas o si falla la descarga)
    if (!is_file(COPIA_BCE)) {
        throw new RuntimeException('No se encuentra la copia guardada de los cambios.');
    }
    return TablaCambios::desdeXml((string) file_get_contents(COPIA_BCE));
}

// function nombreMoneda(string $codigo): string -> "PLN — Esloti polaco" (o solo el código si no tiene nombre)
function nombreMoneda(string $codigo): string
{
    return isset(NOMBRES_MONEDAS[$codigo]) ? $codigo . ' — ' . NOMBRES_MONEDAS[$codigo] : $codigo;
}

// formatos: importes con 2 decimales, cambios con 4 y fechas AAAA-MM-DD como DD/MM/AAAA
function formatoImporte(float $importe): string
{
    return number_format($importe, 2, ',', '.');                     // 41214.2 -> "41.214,20"
}

function formatoCambio(float $cambio): string
{
    return number_format($cambio, 4, ',', '.');                      // 4.4663 -> "4,4663"
}

function formatoFecha(string $fecha): string
{
    $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
    return $dia === false ? $fecha : $dia->format('d/m/Y');          // "2026-12-14" -> "14/12/2026"
}

// TODO: function urlServicio(): string -> dirección de servidor.php: la variable de entorno URL_SERVICIO o la de esta misma carpeta

// TODO: function crearCliente(): SoapClient -> cliente SOAP sin WSDL (location, uri, trace); con SOAP_LOCAL=1, un ClienteSoapLocal

// TODO: function xmlConSangria(string $xml): string -> el mensaje SOAP con una etiqueta por línea (si no es XML, tal cual)
