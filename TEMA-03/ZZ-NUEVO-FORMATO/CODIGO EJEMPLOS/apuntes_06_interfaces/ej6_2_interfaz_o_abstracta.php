<?php
/*
 * ej6_2_interfaz_o_abstracta.php — ¿Interfaz o clase abstracta? Usuarios de la tienda
 */
// #region usuario
// Si queremos definir en un único sitio las propiedades comunes a Cliente y Empleado: clase abstracta
abstract class Usuario
{
    public function __construct(public string $dni, protected string $nombre)
    {
    }

    abstract public function rol(): string;

    public function presentarse(): string // código común a todas las hijas
    {
        return "{$this->nombre} ({$this->rol()})";
    }
}
class Cliente extends Usuario
{
    public function rol(): string
    {
        return 'cliente';
    }
}
class Empleado extends Usuario
{
    public function rol(): string
    {
        return 'empleado';
    }
}
foreach ([new Cliente('11111111H', 'Antía'), new Empleado('22222222J', 'Xoán')] as $usuario) {
    echo $usuario->presentarse(), "\n";   // Antía (cliente) / Xoán (empleado)
}
// #endregion

// #region pago
// Si lo común es lo que "saben hacer" clases sin relación entre sí: interfaz
interface MetodoPago
{
    public function cobrar(float $importe): string;
    public function nombre(): string;
}

class PagoTarjeta implements MetodoPago
{
    public function __construct(private string $numero)
    {
    }

    public function cobrar(float $importe): string
    {
        return 'TPV-' . substr($this->numero, -4) . '-' . number_format($importe, 2, '', '');
    }

    public function nombre(): string
    {
        return 'tarjeta **** ' . substr($this->numero, -4);
    }
}

class PagoBizum implements MetodoPago
{
    public function __construct(private string $telefono)
    {
    }

    public function cobrar(float $importe): string
    {
        return 'BZM-' . $this->telefono . '-' . number_format($importe, 2, '', '');
    }

    public function nombre(): string
    {
        return 'Bizum ' . $this->telefono;
    }
}

function finalizarCompra(float $total, MetodoPago $pago): string   // la interfaz como TIPO
{
    return 'Cobrados ' . $total . ' € con ' . $pago->nombre() . ' (' . $pago->cobrar($total) . ')';
}
echo finalizarCompra(59.90, new PagoBizum('600123123')), "\n";
// Cobrados 59.9 € con Bizum 600123123 (BZM-600123123-5990)
echo finalizarCompra(120, new PagoTarjeta('4111111111111111')), "\n";
// Cobrados 120 € con tarjeta **** 1111 (TPV-1111-12000)
// #endregion
