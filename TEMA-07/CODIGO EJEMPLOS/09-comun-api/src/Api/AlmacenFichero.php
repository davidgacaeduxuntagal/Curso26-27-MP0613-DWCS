<?php
/*
 * Api\AlmacenFichero
 *  Un "array" que se guarda en un fichero JSON (con bloqueo, para que dos peticiones a la vez no se
 *  pisen). Lo usa el límite de peticiones de la aplicación web: cada petición es un proceso PHP nuevo
 *  y un array normal se perdería al terminar. En producción se usaría Redis o APCu.
 */
declare(strict_types=1);

namespace Api;

final class AlmacenFichero implements \ArrayAccess
{
    public function __construct(private readonly string $fichero, private readonly int $maximoClaves = 1000)
    {
    }

    public function offsetExists(mixed $clave): bool
    {
        return array_key_exists($clave, $this->leer());
    }

    public function offsetGet(mixed $clave): mixed
    {
        return $this->leer()[$clave] ?? null;
    }

    public function offsetSet(mixed $clave, mixed $valor): void
    {
        $f = fopen($this->fichero, 'c+');
        flock($f, LOCK_EX);
        $datos = json_decode(stream_get_contents($f) ?: '{}', true) ?: [];
        $datos[$clave] = $valor;
        if (count($datos) > $this->maximoClaves) {             // no crecer sin fin: se quitan las más antiguas
            $datos = array_slice($datos, -$this->maximoClaves, null, true);
        }
        ftruncate($f, 0);
        rewind($f);
        fwrite($f, json_encode($datos));
        flock($f, LOCK_UN);
        fclose($f);
    }

    public function offsetUnset(mixed $clave): void
    {
        $datos = $this->leer();
        unset($datos[$clave]);
        file_put_contents($this->fichero, json_encode($datos), LOCK_EX);
    }

    private function leer(): array
    {
        if (!is_file($this->fichero)) {
            return [];
        }
        return json_decode((string) file_get_contents($this->fichero), true) ?: [];
    }
}
