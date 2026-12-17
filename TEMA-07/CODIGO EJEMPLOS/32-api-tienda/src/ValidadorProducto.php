<?php
/*
 * Tienda\ValidadorProducto
 *  Valida el JSON de un producto que llega a la API (POST, PUT y PATCH) y devuelve los datos "limpios"
 *  (solo los campos conocidos, con el tipo correcto) y los errores de cada campo. Reglas:
 *    nombre        texto obligatorio, de 1 a 200 caracteres
 *    nombre_corto  texto obligatorio, de 1 a 50 caracteres: letras MAYÚSCULAS sin tildes y números (3DSNG)
 *    descripcion   texto (hasta 5000 caracteres) o null
 *    pvp           número mayor que 0 y menor que 100 000, con 2 decimales como mucho ("12,50" no vale)
 *    familia       código de una familia que exista (CONSOL, TV...)
 *  - En un PATCH (parcial) no hace falta ningún campo, pero los que llegan se validan igual; un null
 *    borra el campo (JSON Merge Patch), y solo se puede borrar la descripción.
 *  - "id" es de solo lectura: se ignora. Cualquier otro campo desconocido es un error (así nadie "cuela"
 *    campos que no debería: asignación masiva).
 */
declare(strict_types=1);

namespace Tienda;

final class ValidadorProducto
{
    public const CAMPOS = ['nombre', 'nombre_corto', 'descripcion', 'pvp', 'familia'];

    /**
     * @param array<string, mixed> $datos     el JSON recibido
     * @param list<string>         $familias  códigos de familia válidos
     * @return array{0: array<string, mixed>, 1: array<string, string>} [datos limpios, errores por campo]
     */
    public static function validar(array $datos, array $familias, bool $parcial = false): array
    {
        $limpios = [];
        $errores = [];
        unset($datos['id']);                                          // de solo lectura: lo pone el servidor
        foreach (array_diff(array_keys($datos), self::CAMPOS) as $desconocido) {
            $errores[$desconocido] = 'Campo desconocido';
        }
        foreach (self::CAMPOS as $campo) {
            if (!array_key_exists($campo, $datos)) {
                if (!$parcial && $campo !== 'descripcion') {
                    $errores[$campo] = 'Obligatorio';
                }
                continue;
            }
            $valor = $datos[$campo];
            if ($valor === null && $campo !== 'descripcion') {
                $errores[$campo] = 'No puede quedar vacío';
                continue;
            }
            $error = match ($campo) {
                'nombre' => is_string($valor) && mb_strlen(trim($valor)) >= 1 && mb_strlen(trim($valor)) <= 200
                    ? null : 'Texto de 1 a 200 caracteres',
                'nombre_corto' => is_string($valor) && preg_match('/^[A-Z0-9]{1,50}$/', $valor)
                    ? null : 'De 1 a 50 letras mayúsculas (sin tildes) o números',
                'descripcion' => $valor === null || is_string($valor) && mb_strlen($valor) <= 5000
                    ? null : 'Texto de hasta 5000 caracteres o null',
                'pvp' => (is_int($valor) || is_float($valor)) && $valor > 0 && $valor < 100000 && round($valor, 2) == $valor
                    ? null : 'Número mayor que 0 y menor que 100000, con 2 decimales como mucho',
                'familia' => is_string($valor) && in_array($valor, $familias, true)
                    ? null : 'Familia desconocida',
            };
            if ($error !== null) {
                $errores[$campo] = $error;
                continue;
            }
            $limpios[$campo] = match ($campo) {
                'nombre' => trim($valor),
                'pvp' => (float) $valor,
                default => $valor,
            };
        }
        return [$limpios, $errores];
    }
}
