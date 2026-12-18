<?php
/*
 * ej7_traits.php — Traits: reutilizar código en clases que no están emparentadas
 * ENLACE: https://www.php.net/manual/es/language.oop5.traits.php
 */
date_default_timezone_set('Europe/Madrid');

// #region traits
trait ConFechas
{
    private ?DateTimeImmutable $creado = null;

    public function marcarCreado(string $fecha = 'now'): void
    {
        $this->creado = new DateTimeImmutable($fecha);
    }

    public function fechas(): string
    {
        return 'Creado el ' . $this->creado?->format('d/m/Y');
    }
}

trait ConLog
{
    private array $log = [];

    public function registrar(string $mensaje): void
    {
        $this->log[] = static::class . ': ' . $mensaje;   // static::class: la clase que usa el trait
    }

    public function fechas(): string      // ¡el mismo nombre que en ConFechas!
    {
        return count($this->log) . ' entradas en el registro';
    }

    public function verLog(): array
    {
        return $this->log;
    }
}

class PedidoTienda
{
    use ConFechas, ConLog {
        ConFechas::fechas insteadof ConLog;    // si los dos tienen fechas(), se usa la de ConFechas...
        ConLog::fechas as resumenLog;          // ...y la de ConLog, con otro nombre
    }
}

class Incidencia                          // otra clase sin relación con PedidoTienda
{
    use ConLog;
}
// #endregion

// #region uso
$pedido = new PedidoTienda();
$pedido->marcarCreado('2026-12-18');
$pedido->registrar('Pedido creado');
$pedido->registrar('Pago recibido');
echo $pedido->fechas(), "\n";             // Creado el 18/12/2026
echo $pedido->resumenLog(), "\n";         // 2 entradas en el registro
$incidencia = new Incidencia();
$incidencia->registrar('Pantalla rota');
print_r($incidencia->verLog());           // [Incidencia: Pantalla rota]
print_r(class_uses($pedido));             // [ConFechas => ConFechas, ConLog => ConLog]
var_dump($pedido instanceof ConLog);      // bool(false): un trait no es un tipo
// #endregion

// #region abstracto
// Un trait puede exigir métodos (abstractos) y tener miembros estáticos
trait Identificable
{
    private static int $contador = 0;

    abstract protected function prefijo(): string;

    public function nuevoId(): string
    {
        return $this->prefijo() . '-' . ++self::$contador;
    }
}
class Factura
{
    use Identificable;

    protected function prefijo(): string
    {
        return 'FAC';
    }
}
$f = new Factura();
echo $f->nuevoId(), " ", $f->nuevoId(), "\n";   // FAC-1 FAC-2
// #endregion
