<?php
/*
 * Baio\ValidadorPlato
 *  Valida el JSON que llega para crear (POST), sustituir (PUT) o modificar (PATCH) un plato.
 *  Devuelve los datos limpios y la lista de errores por campo, que la API envía con un 422.
 *  Ojo con los TIPOS: en JSON "12.5" (texto) no es lo mismo que 12.5 (número); una API seria no
 *  adivina: rechaza el texto y explica qué esperaba.
 */
declare(strict_types=1);

namespace Baio;

final class ValidadorPlato
{
    /** Campos que el cliente puede enviar pero que no cambia (los pone el servidor): se ignoran. */
    private const SOLO_LECTURA = ['id', 'version', 'actualizado', '_links'];

    /**
     * @param list<string> $categorias categorías que existen
     * @param bool $parcial true en PATCH: solo se validan los campos que llegan
     * @return array{0: array<string, mixed>, 1: array<string, string>} [datos limpios, errores]
     */
    public static function validar(array $datos, array $categorias, bool $parcial = false): array
    {
        $limpios = [];
        $errores = [];

        foreach (array_keys($datos) as $campo) {
            if (!in_array($campo, ['nombre', 'categoria', 'precio', 'vegetariano', 'alergenos', ...self::SOLO_LECTURA], true)) {
                $errores[$campo] = 'Campo desconocido';
            }
        }

        if (array_key_exists('nombre', $datos) || !$parcial) {
            $nombre = $datos['nombre'] ?? null;
            if (!is_string($nombre) || mb_strlen(trim($nombre)) < 3 || mb_strlen(trim($nombre)) > 60) {
                $errores['nombre'] = 'Obligatorio: un texto de 3 a 60 caracteres';
            } else {
                $limpios['nombre'] = trim($nombre);
            }
        }

        if (array_key_exists('categoria', $datos) || !$parcial) {
            $categoria = $datos['categoria'] ?? null;
            if (!is_string($categoria) || !in_array($categoria, $categorias, true)) {
                $errores['categoria'] = 'Obligatoria: una de ' . implode(', ', $categorias);
            } else {
                $limpios['categoria'] = $categoria;
            }
        }

        if (array_key_exists('precio', $datos) || !$parcial) {
            $precio = $datos['precio'] ?? null;
            if (!is_int($precio) && !is_float($precio)) {
                $errores['precio'] = 'Obligatorio: un número (sin comillas)';
            } elseif ($precio <= 0 || $precio > 100 || round($precio, 2) != $precio) {
                $errores['precio'] = 'Debe estar entre 0,01 y 100 y tener como mucho 2 decimales';
            } else {
                $limpios['precio'] = (float) $precio;
            }
        }

        if (array_key_exists('vegetariano', $datos) || !$parcial) {
            $vegetariano = $datos['vegetariano'] ?? false;          // en PUT/POST, si no se envía: false
            if (!is_bool($vegetariano)) {
                $errores['vegetariano'] = 'Debe ser true o false';
            } else {
                $limpios['vegetariano'] = $vegetariano;
            }
        }

        if (array_key_exists('alergenos', $datos) || !$parcial) {
            $alergenos = $datos['alergenos'] ?? [];
            $validos = is_array($alergenos) && array_is_list($alergenos)
                && count(array_filter($alergenos, 'is_string')) === count($alergenos)   // antes de array_diff: un [] dentro daría un aviso
                && array_diff($alergenos, BaseDatos::ALERGENOS) === [];
            if (!$validos) {
                $errores['alergenos'] = 'Debe ser una lista con algunos de: ' . implode(', ', BaseDatos::ALERGENOS);
            } else {
                $limpios['alergenos'] = array_values(array_unique($alergenos));
            }
        }

        return [$limpios, $errores];
    }
}
